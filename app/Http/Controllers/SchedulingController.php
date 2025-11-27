<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Schedule;
use App\Models\Post;
use App\Models\Platform;
use App\Models\AudienceEngagement;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class SchedulingController extends Controller
{
    public function index()
    {
        // Get all schedules (not just active ones) for better visibility
        $schedules = Schedule::where('user_id', Auth::id())
            ->latest()
            ->get();
        
        // Get scheduled posts
        $posts = Post::where('user_id', Auth::id())
            ->where('status', 'scheduled')
            ->with(['platform', 'contentType'])
            ->orderBy('scheduled_time')
            ->get();

        $warningSchedule = Schedule::where('user_id', Auth::id())
            ->where('is_active', true)
            ->whereBetween('end_date', [Carbon::today(), Carbon::today()->addDays(7)])
            ->orderBy('end_date', 'asc')
            ->first();
        
        return view('scheduling', compact('schedules', 'posts', 'warningSchedule'));
    }

    public function show($id)
    {
        $schedule = Schedule::where('user_id', Auth::id())->find($id);
        if (!$schedule) {
            return response()->json(['error' => 'Schedule not found'], 404);
        }

        return response()->json([
            'id' => $schedule->id,
            'period' => $schedule->period,
            'start_date' => $schedule->start_date->format('Y-m-d'),
            'end_date' => $schedule->end_date->format('Y-m-d'),
            'is_active' => $schedule->is_active,
            'schedule' => $schedule->generated_schedule,
            'created_at' => $schedule->created_at->toIso8601String(),
        ]);
    }

    public function generateSchedule(Request $request)
    {
        $request->validate([
            'period' => 'required|in:weekly,monthly',
            'start_date' => 'required|date',
        ]);

        // Get user's platforms
        $platforms = Platform::pluck('name')->toArray();
        if (empty($platforms)) {
            $platforms = ['Instagram', 'TikTok', 'YouTube'];
        }

        // Calculate end date based on period
        $startDate = Carbon::parse($request->start_date);
        $endDate = clone $startDate;
        
        if ($request->period === 'weekly') {
            $endDate->addDays(7);
        } else {
            $endDate->addDays(30);
        }

        // Get engagement data for AI analysis
        $engagements = AudienceEngagement::where('user_id', Auth::id())
            ->latest()
            ->limit(30)
            ->get()
            ->map(function ($e) {
                return [
                    'active_hours' => $e->active_hours ?? [],
                    'interactions' => $e->interactions ?? [],
                    'trending_topics' => $e->trending_topics ?? [],
                ];
            })
            ->toArray();

        // Get optimal hours from AI (with fallback)
        $optimalHours = [9, 14, 18, 20]; // Default optimal hours
        try {
            $aiServiceUrl = config('services.ai_service.url');
            $response = Http::timeout(5)->post($aiServiceUrl . '/analyze_engagement', $engagements);
            if ($response->successful()) {
                $analysis = $response->json();
                $optimalHours = $analysis['optimal_posting_hours'] ?? $optimalHours;
            }
        } catch (\Exception $e) {
            // Use defaults - AI service not available
        }

        // Generate schedule data
        $generatedSchedule = [];
        
        // Try to get schedule from AI service
        try {
            $aiServiceUrl = config('services.ai_service.url');
            $response = Http::timeout(10)->post($aiServiceUrl . '/generate_schedule', [
                'period' => $request->period,
                'platforms' => $platforms,
                'optimal_hours' => $optimalHours,
                'start_date' => $request->start_date,
            ]);

            if ($response->successful()) {
                $scheduleData = $response->json();
                $generatedSchedule = $scheduleData['schedule'] ?? [];
            } else {
                // Generate default schedule if AI service fails
                $generatedSchedule = $this->generateDefaultSchedule($request->period, $startDate, $endDate, $platforms, $optimalHours);
            }
        } catch (\Exception $e) {
            // Generate default schedule if AI service is not available
            $generatedSchedule = $this->generateDefaultSchedule($request->period, $startDate, $endDate, $platforms, $optimalHours);
        }

        // Save schedule (always save, even without AI service)
        try {
            $schedule = Schedule::create([
                'user_id' => Auth::id(),
                'period' => $request->period,
                'start_date' => $startDate->format('Y-m-d'),
                'end_date' => $endDate->format('Y-m-d'),
                'generated_schedule' => $generatedSchedule,
                'is_active' => true,
            ]);

            return redirect()->route('scheduling')->with('success', 'Jadwal berhasil di-generate!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error menyimpan schedule: ' . $e->getMessage());
        }
    }

    private function generateDefaultSchedule($period, $startDate, $endDate, $platforms, $optimalHours)
    {
        $schedule = [];
        $currentDate = clone $startDate;
        $days = $period === 'weekly' ? 7 : 30;
        
        // Generate schedule for each day
        for ($i = 0; $i < $days; $i++) {
            $daySchedule = [];
            
            // Generate posts for each platform
            foreach ($platforms as $platform) {
                // Generate 1-2 posts per day per platform at optimal hours
                $postsPerDay = rand(1, 2);
                $numHours = min($postsPerDay, count($optimalHours));
                
                // Randomly select hours from optimal hours
                $selectedHours = [];
                $availableHours = $optimalHours;
                for ($j = 0; $j < $numHours && !empty($availableHours); $j++) {
                    $randomIndex = array_rand($availableHours);
                    $selectedHours[] = $availableHours[$randomIndex];
                    unset($availableHours[$randomIndex]);
                    $availableHours = array_values($availableHours);
                }
                
                foreach ($selectedHours as $hour) {
                    $postTime = clone $currentDate;
                    $postTime->setTime($hour, rand(0, 59));
                    
                    $daySchedule[] = [
                        'platform' => $platform,
                        'time' => $postTime->format('Y-m-d H:i:s'),
                        'type' => ['Photo', 'Video', 'Story'][rand(0, 2)],
                        'recommended' => true,
                    ];
                }
            }
            
            if (!empty($daySchedule)) {
                $schedule[$currentDate->format('Y-m-d')] = $daySchedule;
            }
            
            $currentDate->addDay();
        }
        
        return $schedule;
    }

    public function getPostingTimes(Request $request)
    {
        $platform = $request->get('platform', 'Instagram');
        
        $engagements = AudienceEngagement::where('user_id', Auth::id())
            ->whereHas('platform', function($q) use ($platform) {
                $q->where('name', $platform);
            })
            ->latest()
            ->limit(30)
            ->get()
            ->map(function ($e) {
                return [
                    'active_hours' => $e->active_hours ?? [],
                ];
            })
            ->toArray();

        try {
            $aiServiceUrl = config('services.ai_service.url');
            $response = Http::post($aiServiceUrl . '/recommend_posting_times', [
                'platform' => $platform,
                'engagements' => $engagements,
            ]);

            if ($response->successful()) {
                return response()->json($response->json());
            }
        } catch (\Exception $e) {
            // Return defaults
        }

        return response()->json([
            'platform' => $platform,
            'recommended_times' => [
                ['hour' => 9, 'time_range' => '09:00 - 10:00', 'confidence' => 0.7],
                ['hour' => 14, 'time_range' => '14:00 - 15:00', 'confidence' => 0.7],
                ['hour' => 18, 'time_range' => '18:00 - 19:00', 'confidence' => 0.7],
            ],
        ]);
    }
}


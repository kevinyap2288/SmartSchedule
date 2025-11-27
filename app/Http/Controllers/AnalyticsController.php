<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\AudienceEngagement;
use App\Models\Campaign;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class AnalyticsController extends Controller
{
    public function index()
    {
        // Get all posts for analysis (not just with actual_performance)
        $allPosts = Post::where('user_id', Auth::id())
            ->with(['contentType', 'platform'])
            ->get();
        
        // Get posts with actual performance for detailed insights
        $posts = $allPosts->filter(function($post) {
            return !empty($post->actual_performance);
        })->map(function ($post) {
            $perf = $post->actual_performance ?? [];
            return [
                'content_type' => $post->contentType->type_name ?? 'Unknown',
                'platform' => $post->platform->name ?? 'Unknown',
                'likes' => $perf['likes'] ?? 0,
                'comments' => $perf['comments'] ?? 0,
                'reach' => $perf['reach'] ?? 0,
                'engagement_rate' => $perf['engagement_rate'] ?? 0,
            ];
        })->toArray();

        $contentInsights = null;
        if (!empty($posts)) {
            try {
                $aiServiceUrl = config('services.ai_service.url');
                $response = Http::post($aiServiceUrl . '/content_insights', [
                    'posts' => $posts,
                ]);

                if ($response->successful()) {
                    $contentInsights = $response->json();
                }
            } catch (\Exception $e) {
                // Generate default insights from data
                $contentInsights = $this->generateDefaultContentInsights($posts);
            }
        } else {
            // Generate insights from all posts even without performance data
            $contentInsights = $this->generateDefaultContentInsights($allPosts);
        }

        // Get engagement analysis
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

        $engagementAnalysis = null;
        if (!empty($engagements)) {
            try {
                $aiServiceUrl = config('services.ai_service.url');
                $response = Http::post($aiServiceUrl . '/analyze_engagement', $engagements);
                if ($response->successful()) {
                    $engagementAnalysis = $response->json();
                } else {
                    $engagementAnalysis = $this->generateDefaultEngagementAnalysis($engagements);
                }
            } catch (\Exception $e) {
                $engagementAnalysis = $this->generateDefaultEngagementAnalysis($engagements);
            }
        } else {
            // Generate default engagement analysis
            $engagementAnalysis = $this->generateDefaultEngagementAnalysis([]);
        }

        // Get post statistics
        $postStats = [
            'total_posts' => $allPosts->count(),
            'scheduled_posts' => $allPosts->where('status', 'scheduled')->count(),
            'posted_posts' => $allPosts->where('status', 'posted')->count(),
            'draft_posts' => $allPosts->where('status', 'draft')->count(),
        ];

        return view('analytics', compact('contentInsights', 'engagementAnalysis', 'postStats', 'allPosts'));
    }

    private function generateDefaultContentInsights($posts)
    {
        if (empty($posts)) {
            return [
                'most_effective_type' => 'Belum ada data',
                'content_analysis' => [],
                'recommendations' => [
                    'insight' => 'Mulai posting konten untuk mendapatkan insights!'
                ]
            ];
        }

        // Group by content type
        $grouped = [];
        foreach ($posts as $post) {
            $type = is_array($post) ? ($post['content_type'] ?? 'Unknown') : ($post->contentType->type_name ?? 'Unknown');
            if (!isset($grouped[$type])) {
                $grouped[$type] = [
                    'total_likes' => 0,
                    'total_comments' => 0,
                    'total_reach' => 0,
                    'post_count' => 0,
                ];
            }
            
            if (is_array($post)) {
                $grouped[$type]['total_likes'] += $post['likes'] ?? 0;
                $grouped[$type]['total_comments'] += $post['comments'] ?? 0;
                $grouped[$type]['total_reach'] += $post['reach'] ?? 0;
                $grouped[$type]['post_count'] += 1;
            }
        }

        // Calculate averages
        $contentAnalysis = [];
        $maxEngagement = 0;
        $bestType = 'Unknown';
        
        foreach ($grouped as $type => $data) {
            $avgReach = $data['post_count'] > 0 ? $data['total_reach'] / $data['post_count'] : 0;
            $avgEngagement = $data['post_count'] > 0 ? (($data['total_likes'] + $data['total_comments']) / $data['total_reach']) * 100 : 0;
            
            $contentAnalysis[$type] = [
                'avg_engagement_rate' => number_format($avgEngagement, 2),
                'avg_reach' => number_format($avgReach, 0),
                'total_likes' => $data['total_likes'],
                'post_count' => $data['post_count'],
            ];
            
            if ($avgEngagement > $maxEngagement) {
                $maxEngagement = $avgEngagement;
                $bestType = $type;
            }
        }

        return [
            'most_effective_type' => $bestType,
            'content_analysis' => $contentAnalysis,
            'recommendations' => [
                'insight' => 'Fokus pada konten tipe "' . $bestType . '" untuk engagement yang lebih baik.'
            ]
        ];
    }

    private function generateDefaultEngagementAnalysis($engagements)
    {
        // Default optimal hours
        $optimalHours = [9, 14, 18, 20];
        
        // Extract hours from engagements if available
        if (!empty($engagements)) {
            $hours = [];
            foreach ($engagements as $eng) {
                if (isset($eng['active_hours']) && is_array($eng['active_hours'])) {
                    $hours = array_merge($hours, $eng['active_hours']);
                }
            }
            if (!empty($hours)) {
                $hourCounts = array_count_values($hours);
                arsort($hourCounts);
                $optimalHours = array_slice(array_keys($hourCounts), 0, 4);
            }
        }

        return [
            'optimal_posting_hours' => $optimalHours,
            'predicted_interactions' => 1000,
            'trending_topics' => ['Social Media', 'Content Creation', 'Engagement'],
            'insights' => 'Posting pada jam ' . implode(':00, ', $optimalHours) . ':00 untuk engagement optimal.'
        ];
    }
}


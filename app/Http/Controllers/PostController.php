<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Platform;
use App\Models\ContentType;
use App\Models\Campaign;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Config;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::where('user_id', Auth::id())
            ->with(['platform', 'contentType', 'campaign'])
            ->orderBy('scheduled_time', 'desc')
            ->paginate(20);
        
        $platforms = Platform::all();
        $contentTypes = ContentType::all();
        // Get all campaigns for the user
        $campaigns = Campaign::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('posts.index', compact('posts', 'platforms', 'contentTypes', 'campaigns'));
    }

    public function create()
    {
        $platforms = Platform::all();
        $contentTypes = ContentType::all();
        // Get all campaigns for the user
        $campaigns = Campaign::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('posts.create', compact('platforms', 'contentTypes', 'campaigns'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'platform_id' => 'required|exists:platforms,id',
            'content_type_id' => 'nullable|exists:content_types,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'scheduled_time' => 'required|date',
            'campaign_id' => 'nullable|exists:campaigns,id',
        ]);

        // Get historical data for prediction
        $historicalPosts = Post::where('user_id', Auth::id())
            ->where('platform_id', $request->platform_id)
            ->whereNotNull('actual_performance')
            ->latest()
            ->limit(10)
            ->get()
            ->map(function ($post) {
                $perf = $post->actual_performance ?? [];
                return [
                    'likes' => $perf['likes'] ?? 0,
                    'comments' => $perf['comments'] ?? 0,
                    'reach' => $perf['reach'] ?? 0,
                ];
            })
            ->toArray();

        $platform = Platform::find($request->platform_id);
        $contentType = ContentType::find($request->content_type_id);

        // Predict performance
        $predictedPerformance = null;
        try {
            $aiServiceUrl = config('services.ai_service.url');
            $response = Http::post($aiServiceUrl . '/predict_performance', [
                'platform' => $platform->name ?? 'Instagram',
                'content_type' => $contentType->type_name ?? 'Foto',
                'historical_data' => $historicalPosts,
            ]);

            if ($response->successful()) {
                $prediction = $response->json();
                $predictedPerformance = $prediction['predicted_performance'] ?? null;
            }
        } catch (\Exception $e) {
            // Use defaults
            $predictedPerformance = [
                'likes' => 1000,
                'comments' => 50,
                'reach' => 5000,
                'engagement_rate' => 2.0,
            ];
        }

        $post = Post::create([
            'user_id' => Auth::id(),
            'platform_id' => $request->platform_id,
            'content_type_id' => $request->content_type_id,
            'campaign_id' => $request->campaign_id,
            'title' => $request->title,
            'description' => $request->description,
            'scheduled_time' => $request->scheduled_time,
            'predicted_performance' => $predictedPerformance,
            'status' => 'scheduled',
        ]);

        return redirect()->route('posts.index')->with('success', 'Post berhasil dibuat dengan prediksi performa!');
    }

    public function update(Request $request, $id)
    {
        $post = Post::where('user_id', Auth::id())->findOrFail($id);
        
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'scheduled_time' => 'required|date',
            'status' => 'required|in:draft,scheduled,posted,cancelled',
            'campaign_id' => 'nullable|exists:campaigns,id',
        ]);

        $post->update($request->only(['title', 'description', 'scheduled_time', 'status', 'campaign_id']));

        return redirect()->route('posts.index')->with('success', 'Post berhasil diupdate!');
    }

    public function updatePerformance(Request $request, $id)
    {
        $post = Post::where('user_id', Auth::id())->findOrFail($id);
        
        $request->validate([
            'actual_performance' => 'required|array',
            'actual_performance.likes' => 'required|integer|min:0',
            'actual_performance.comments' => 'required|integer|min:0',
            'actual_performance.reach' => 'required|integer|min:0',
        ]);

        $post->update([
            'actual_performance' => $request->actual_performance,
            'actual_post_time' => now(),
            'status' => 'posted',
        ]);

        return redirect()->route('posts.index')->with('success', 'Performa post berhasil diupdate!');
    }

    public function show($id)
    {
        $post = Post::where('user_id', Auth::id())
            ->with(['platform', 'contentType', 'campaign'])
            ->findOrFail($id);
        
        return view('posts.show', compact('post'));
    }

    public function edit($id)
    {
        $post = Post::where('user_id', Auth::id())->findOrFail($id);
        $platforms = Platform::all();
        $contentTypes = ContentType::all();
        // Get all campaigns for the user
        $campaigns = Campaign::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('posts.edit', compact('post', 'platforms', 'contentTypes', 'campaigns'));
    }

    public function destroy($id)
    {
        $post = Post::where('user_id', Auth::id())->findOrFail($id);
        $post->delete();

        return redirect()->route('posts.index')->with('success', 'Post berhasil dihapus!');
    }
}


<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Campaign;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class CampaignController extends Controller
{
    public function index()
    {
        $campaigns = Campaign::where('user_id', Auth::id())
            ->withCount('posts')
            ->latest()
            ->get();
        
        return view('campaigns', compact('campaigns'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'budget' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $campaign = Campaign::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'brand' => $request->brand,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'budget' => $request->budget,
            'description' => $request->description,
            'status' => 'draft',
        ]);

        return redirect()->route('campaigns')->with('success', 'Campaign berhasil dibuat!');
    }

    public function update(Request $request, $id)
    {
        $campaign = Campaign::where('user_id', Auth::id())->findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'budget' => 'required|numeric|min:0',
            'status' => 'required|in:draft,active,completed,cancelled',
        ]);

        $campaign->update($request->all());

        return redirect()->route('campaigns')->with('success', 'Campaign berhasil diupdate!');
    }

    public function compare(Request $request)
    {
        $campaignIds = $request->get('campaign_ids', []);
        
        $campaigns = Campaign::where('user_id', Auth::id())
            ->whereIn('id', $campaignIds)
            ->get()
            ->map(function ($campaign) {
                return [
                    'id' => $campaign->id,
                    'name' => $campaign->name,
                    'brand' => $campaign->brand,
                    'budget' => $campaign->budget,
                    'performance_metrics' => $campaign->performance_metrics ?? [],
                ];
            })
            ->toArray();

        try {
            $aiServiceUrl = config('services.ai_service.url');
            $response = Http::post($aiServiceUrl . '/compare_campaigns', [
                'campaigns' => $campaigns,
            ]);

            if ($response->successful()) {
                return response()->json($response->json());
            }
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }

        return response()->json(['error' => 'Failed to compare campaigns'], 500);
    }

    public function show($id)
    {
        $campaign = Campaign::where('user_id', Auth::id())
            ->with(['posts', 'financialTransactions'])
            ->findOrFail($id);
        
        $posts = $campaign->posts;
        
        return view('campaigns.show', compact('campaign', 'posts'));
    }

    public function destroy($id)
    {
        $campaign = Campaign::where('user_id', Auth::id())->findOrFail($id);
        $campaign->delete();

        return redirect()->route('campaigns')->with('success', 'Campaign berhasil dihapus!');
    }
}


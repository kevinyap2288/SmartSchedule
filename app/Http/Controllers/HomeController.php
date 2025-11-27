<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\FinancialTransaction;
use App\Models\AudienceEngagement;
use App\Models\Campaign;
use App\Models\Team;
use App\Models\Notification;
use App\Models\Schedule;
use App\Models\Post;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class HomeController extends Controller
{
    public function dashboard()
    {
        // Data dinamis untuk dashboard
        $totalIncome = FinancialTransaction::where('user_id', Auth::id())
            ->where('type', 'income')
            ->sum('amount');
        $totalExpenses = FinancialTransaction::where('user_id', Auth::id())
            ->where('type', 'expense')
            ->sum('amount');
        $netProfit = $totalIncome - $totalExpenses;
        
        // Recent posts
        $recentPosts = Post::where('user_id', Auth::id())
            ->latest()
            ->limit(5)
            ->get();
        
        // Upcoming scheduled posts
        $upcomingPosts = Post::where('user_id', Auth::id())
            ->where('status', 'scheduled')
            ->where('scheduled_time', '>=', now())
            ->orderBy('scheduled_time')
            ->limit(5)
            ->get();
        
        // Active campaigns
        $activeCampaigns = Campaign::where('user_id', Auth::id())
            ->where('status', 'active')
            ->count();
        
        // Unread notifications
        $unreadNotifications = Notification::where('user_id', Auth::id())
            ->where('is_read', false)
            ->count();
        
        // Pending tasks
        $pendingTasks = Task::whereHas('project.team', function($q) {
            $q->where('owner_id', Auth::id())
              ->orWhereHas('members', function($q2) {
                  $q2->where('user_id', Auth::id());
              });
        })
        ->where('status', 'pending')
        ->where('due_date', '<=', now()->addDays(7))
        ->count();

        return view('dashboard', compact(
            'totalIncome',
            'totalExpenses',
            'netProfit', 
            'recentPosts', 
            'upcomingPosts', 
            'activeCampaigns',
            'unreadNotifications',
            'pendingTasks'
        ));
    }

    public function settings()
    {
        $user = Auth::user();
        return view('settings', compact('user'));
    }

    public function updateSettings(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'open_router_api_key' => 'nullable|string|max:255',
            'api_key_instagram' => 'nullable|string|max:255',
            'api_key_tiktok' => 'nullable|string|max:255',
        ]);

        $user->update([
            'open_router_api_key' => $request->open_router_api_key,
            // Jika ada field lain untuk API keys, tambahkan di sini
        ]);

        return redirect()->route('settings')->with('success', 'Settings berhasil diperbarui!');
    }
}
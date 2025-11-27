<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SchedulingController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\FinancialController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ChatbotController;
use Illuminate\Support\Facades\Auth;

// Routes untuk guest (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Routes untuk authenticated users
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');
    
    // Scheduling
    Route::get('/scheduling', [SchedulingController::class, 'index'])->name('scheduling');
    Route::post('/scheduling/generate', [SchedulingController::class, 'generateSchedule'])->name('scheduling.generate');
    Route::get('/scheduling/posting-times', [SchedulingController::class, 'getPostingTimes'])->name('scheduling.posting-times');
    Route::get('/scheduling/{id}', [SchedulingController::class, 'show'])->name('scheduling.show');
    
    // Posts
    Route::resource('posts', PostController::class);
    Route::post('/posts/{id}/update-performance', [PostController::class, 'updatePerformance'])->name('posts.update-performance');
    
    // Campaigns
    Route::get('/campaigns', [CampaignController::class, 'index'])->name('campaigns');
    Route::post('/campaigns', [CampaignController::class, 'store'])->name('campaigns.store');
    Route::get('/campaigns/{id}', [CampaignController::class, 'show'])->name('campaigns.show');
    Route::put('/campaigns/{id}', [CampaignController::class, 'update'])->name('campaigns.update');
    Route::delete('/campaigns/{id}', [CampaignController::class, 'destroy'])->name('campaigns.destroy');
    Route::post('/campaigns/compare', [CampaignController::class, 'compare'])->name('campaigns.compare');
    
    // Financial
    Route::get('/financial', [FinancialController::class, 'index'])->name('financial');
    Route::post('/financial/transactions', [FinancialController::class, 'storeTransaction'])->name('financial.transactions.store');
    Route::post('/financial/reports/generate', [FinancialController::class, 'generateReport'])->name('financial.reports.generate');
    
    // Analytics
    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics');
    
    // Teams
    Route::get('/teams', [TeamController::class, 'index'])->name('teams');
    Route::post('/teams', [TeamController::class, 'store'])->name('teams.store');
    Route::post('/teams/{id}/members', [TeamController::class, 'addMember'])->name('teams.members.add');
    Route::delete('/teams/{teamId}/members/{userId}', [TeamController::class, 'removeMember'])->name('teams.members.remove');
    Route::delete('/teams/{id}', [TeamController::class, 'destroy'])->name('teams.destroy');
    
    // Projects
    Route::resource('projects', ProjectController::class);
    
    // Tasks
    Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::put('/tasks/{id}', [TaskController::class, 'update'])->name('tasks.update');
    Route::delete('/tasks/{id}', [TaskController::class, 'destroy'])->name('tasks.destroy');
    
    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
    
    // Settings
    Route::get('/settings', [HomeController::class, 'settings'])->name('settings');
    Route::put('/settings', [HomeController::class, 'updateSettings'])->name('settings.update');
    
    // Chatbot
    Route::get('/chatbot', [ChatbotController::class, 'index'])->name('chatbot.index');
    Route::post('/chatbot/chat', [ChatbotController::class, 'chat'])->name('chatbot.chat');
    
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// Routes untuk admin (hanya admin yang bisa akses)
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('admin.users.store');
    Route::put('/users/{id}', [AdminController::class, 'updateUser'])->name('admin.users.update');
    Route::delete('/users/{id}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
});

// Redirect root ke dashboard jika login, atau login jika belum
Route::get('/', function () {
    return Auth::check() ? redirect()->route('dashboard') : redirect()->route('login');
});

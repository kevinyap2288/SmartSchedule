@extends('layouts.app')

@section('title', 'Dashboard - Smart Scheduler')

@section('content')
<div class="content-section">
    <h1><i class="fas fa-home"></i> Dashboard</h1>
    <p>Selamat datang, {{ Auth::user()->name ?? 'User' }}! Ringkasan performa dan jadwal Anda.</p>
    
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-dollar-sign fa-2x text-success mb-2"></i>
                    <h5 class="card-title">Total Income</h5>
                    <h3 class="text-success">Rp {{ number_format($totalIncome ?? 0, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-chart-line fa-2x text-primary mb-2"></i>
                    <h5 class="card-title">Net Profit</h5>
                    <h3 class="text-primary">Rp {{ number_format($netProfit ?? 0, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-bullhorn fa-2x text-info mb-2"></i>
                    <h5 class="card-title">Active Campaigns</h5>
                    <h3 class="text-info">{{ $activeCampaigns ?? 0 }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-bell fa-2x text-warning mb-2"></i>
                    <h5 class="card-title">Notifications</h5>
                    <h3 class="text-warning">{{ $unreadNotifications ?? 0 }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Posts & Upcoming -->
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5><i class="fas fa-clock"></i> Upcoming Scheduled Posts</h5>
                </div>
                <div class="card-body">
                    @if(isset($upcomingPosts) && $upcomingPosts->count() > 0)
                        <div class="list-group">
                            @foreach($upcomingPosts as $post)
                                <div class="list-group-item">
                                    <h6>{{ $post->title }}</h6>
                                    <small class="text-muted">
                                        <i class="fas fa-calendar"></i> {{ $post->scheduled_time->format('d M Y H:i') }}
                                        | <i class="fas fa-globe"></i> {{ $post->platform->name ?? 'N/A' }}
                                    </small>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted">Tidak ada post yang dijadwalkan</p>
                    @endif
                    <a href="{{ route('posts.index') }}" class="btn btn-primary btn-sm mt-3">Lihat Semua Posts</a>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5><i class="fas fa-tasks"></i> Pending Tasks</h5>
                </div>
                <div class="card-body">
                    <h3 class="text-center">{{ $pendingTasks ?? 0 }}</h3>
                    <p class="text-center text-muted">Tasks dengan deadline dalam 7 hari</p>
                    <a href="{{ route('projects.index') }}" class="btn btn-info btn-sm w-100">Lihat Projects</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-bolt"></i> Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-2">
                            <a href="{{ route('posts.create') }}" class="btn btn-primary w-100">
                                <i class="fas fa-plus"></i> Create Post
                            </a>
                        </div>
                        <div class="col-md-3 mb-2">
                            <a href="{{ route('scheduling') }}" class="btn btn-success w-100">
                                <i class="fas fa-calendar"></i> Generate Schedule
                            </a>
                        </div>
                        <div class="col-md-3 mb-2">
                            <a href="{{ route('campaigns') }}" class="btn btn-info w-100">
                                <i class="fas fa-bullhorn"></i> New Campaign
                            </a>
                        </div>
                        <div class="col-md-3 mb-2">
                            <a href="{{ route('analytics') }}" class="btn btn-warning w-100">
                                <i class="fas fa-chart-bar"></i> View Analytics
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

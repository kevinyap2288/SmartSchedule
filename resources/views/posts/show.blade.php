@extends('layouts.app')

@section('title', 'Post Details - Smart Scheduler')

@section('content')
<div class="content-section">
    <h1><i class="fas fa-eye"></i> Post Details</h1>
    
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5>{{ $post->title }}</h5>
                </div>
                <div class="card-body">
                    <p><strong>Platform:</strong> {{ $post->platform->name ?? 'N/A' }}</p>
                    <p><strong>Content Type:</strong> {{ $post->contentType->type_name ?? 'N/A' }}</p>
                    <p><strong>Description:</strong> {{ $post->description ?? '-' }}</p>
                    <p><strong>Scheduled Time:</strong> {{ $post->scheduled_time->format('d M Y H:i') }}</p>
                    <p><strong>Status:</strong> 
                        <span class="badge bg-{{ $post->status == 'posted' ? 'success' : ($post->status == 'scheduled' ? 'info' : 'secondary') }}">
                            {{ ucfirst($post->status) }}
                        </span>
                    </p>
                    @if($post->campaign)
                        <p><strong>Campaign:</strong> {{ $post->campaign->name }}</p>
                    @endif
                </div>
            </div>

            <!-- Predicted Performance -->
            @if($post->predicted_performance)
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h5><i class="fas fa-crystal-ball"></i> Predicted Performance (AI)</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 text-center">
                            <h4>{{ number_format($post->predicted_performance['likes'] ?? 0) }}</h4>
                            <p class="text-muted">Likes</p>
                        </div>
                        <div class="col-md-3 text-center">
                            <h4>{{ number_format($post->predicted_performance['comments'] ?? 0) }}</h4>
                            <p class="text-muted">Comments</p>
                        </div>
                        <div class="col-md-3 text-center">
                            <h4>{{ number_format($post->predicted_performance['reach'] ?? 0) }}</h4>
                            <p class="text-muted">Reach</p>
                        </div>
                        <div class="col-md-3 text-center">
                            <h4>{{ $post->predicted_performance['engagement_rate'] ?? 0 }}%</h4>
                            <p class="text-muted">Engagement Rate</p>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Actual Performance -->
            @if($post->actual_performance)
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h5><i class="fas fa-chart-line"></i> Actual Performance</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 text-center">
                            <h4>{{ number_format($post->actual_performance['likes'] ?? 0) }}</h4>
                            <p class="text-muted">Likes</p>
                        </div>
                        <div class="col-md-3 text-center">
                            <h4>{{ number_format($post->actual_performance['comments'] ?? 0) }}</h4>
                            <p class="text-muted">Comments</p>
                        </div>
                        <div class="col-md-3 text-center">
                            <h4>{{ number_format($post->actual_performance['reach'] ?? 0) }}</h4>
                            <p class="text-muted">Reach</p>
                        </div>
                        <div class="col-md-3 text-center">
                            <h4>{{ $post->actual_performance['engagement_rate'] ?? 0 }}%</h4>
                            <p class="text-muted">Engagement Rate</p>
                        </div>
                    </div>
                </div>
            </div>
            @else
            <div class="card mb-4">
                <div class="card-header">
                    <h5>Update Actual Performance</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('posts.update-performance', $post->id) }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Likes</label>
                                <input type="number" name="actual_performance[likes]" class="form-control" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Comments</label>
                                <input type="number" name="actual_performance[comments]" class="form-control" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Reach</label>
                                <input type="number" name="actual_performance[reach]" class="form-control" required>
                            </div>
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-save"></i> Update Performance
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            @endif
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5>Actions</h5>
                </div>
                <div class="card-body">
                    <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-warning w-100 mb-2">
                        <i class="fas fa-edit"></i> Edit Post
                    </a>
                    <a href="{{ route('posts.index') }}" class="btn btn-secondary w-100">
                        <i class="fas fa-arrow-left"></i> Back to List
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


@extends('layouts.app')

@section('title', 'Posts - Smart Scheduler')

@section('content')
<div class="content-section">
    <h1><i class="fas fa-newspaper"></i> Posts Management</h1>
    
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <a href="{{ route('posts.create') }}" class="btn btn-primary mb-4">
        <i class="fas fa-plus"></i> Create New Post
    </a>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Platform</th>
                            <th>Content Type</th>
                            <th>Scheduled Time</th>
                            <th>Predicted Performance</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($posts as $post)
                            <tr>
                                <td>{{ $post->title }}</td>
                                <td>{{ $post->platform->name ?? 'N/A' }}</td>
                                <td>{{ $post->contentType->type_name ?? 'N/A' }}</td>
                                <td>{{ $post->scheduled_time->format('d M Y H:i') }}</td>
                                <td>
                                    @if($post->predicted_performance)
                                        <small>
                                            Likes: {{ $post->predicted_performance['likes'] ?? 0 }}<br>
                                            Reach: {{ $post->predicted_performance['reach'] ?? 0 }}
                                        </small>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-{{ $post->status == 'posted' ? 'success' : ($post->status == 'scheduled' ? 'info' : 'secondary') }}">
                                        {{ ucfirst($post->status) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('posts.show', $post->id) }}" class="btn btn-sm btn-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">No posts found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $posts->links() }}
        </div>
    </div>
</div>
@endsection


@extends('layouts.app')

@section('title', 'Notifications - Smart Scheduler')

@section('content')
<div class="content-section">
    <h1><i class="fas fa-bell"></i> Notifications & Reminders</h1>
    
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="mb-3">
        <form action="{{ route('notifications.read-all') }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-check-double"></i> Mark All as Read
            </button>
        </form>
    </div>

    <div class="card">
        <div class="card-header">
            <h5>All Notifications ({{ $unreadCount ?? 0 }} unread)</h5>
        </div>
        <div class="card-body">
            @if(isset($notifications) && $notifications->count() > 0)
                <div class="list-group">
                    @foreach($notifications as $notification)
                        <div class="list-group-item {{ !$notification->is_read ? 'bg-light' : '' }}">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">
                                        @if(!$notification->is_read)
                                            <span class="badge bg-primary me-2">New</span>
                                        @endif
                                        {{ $notification->title }}
                                    </h6>
                                    <p class="mb-1">{{ $notification->message }}</p>
                                    <small class="text-muted">
                                        <i class="fas fa-clock"></i> {{ $notification->created_at->diffForHumans() }}
                                        @if($notification->due_date)
                                            | <i class="fas fa-calendar"></i> Due: {{ $notification->due_date->format('d M Y H:i') }}
                                        @endif
                                    </small>
                                </div>
                                <div>
                                    @if(!$notification->is_read)
                                        <form action="{{ route('notifications.read', $notification->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>
                                    @endif
                                    <form action="{{ route('notifications.destroy', $notification->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                {{ $notifications->links() }}
            @else
                <p class="text-muted text-center">No notifications</p>
            @endif
        </div>
    </div>
</div>
@endsection

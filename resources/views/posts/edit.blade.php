@extends('layouts.app')

@section('title', 'Edit Post - Smart Scheduler')

@section('content')
<div class="content-section">
    <h1><i class="fas fa-edit"></i> Edit Post</h1>
    
    <div class="card">
        <div class="card-body">
            <form action="{{ route('posts.update', $post->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-control" value="{{ $post->title }}" required>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3">{{ $post->description }}</textarea>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Scheduled Time</label>
                        <input type="datetime-local" name="scheduled_time" class="form-control" 
                               value="{{ $post->scheduled_time->format('Y-m-d\TH:i') }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="draft" {{ $post->status == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="scheduled" {{ $post->status == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                            <option value="posted" {{ $post->status == 'posted' ? 'selected' : '' }}>Posted</option>
                            <option value="cancelled" {{ $post->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Campaign (Optional)</label>
                        <select name="campaign_id" class="form-select">
                            <option value="">No Campaign</option>
                            @foreach($campaigns as $campaign)
                                <option value="{{ $campaign->id }}" {{ $post->campaign_id == $campaign->id ? 'selected' : '' }}>
                                    {{ $campaign->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Post
                        </button>
                        <a href="{{ route('posts.show', $post->id) }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection


@extends('layouts.app')

@section('title', 'Teams & Collaboration - Smart Scheduler')

@section('content')
<div class="content-section">
    <h1><i class="fas fa-users"></i> Teams & Collaboration</h1>
    
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Create Team -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5><i class="fas fa-plus"></i> Create New Team</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('teams.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-8 mb-3">
                        <label class="form-label">Team Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Create Team
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Teams List -->
    <div class="card">
        <div class="card-header">
            <h5><i class="fas fa-list"></i> My Teams</h5>
        </div>
        <div class="card-body">
            @if(isset($allTeams) && $allTeams->count() > 0)
                <div class="row">
                    @foreach($allTeams as $team)
                        <div class="col-md-6 mb-3">
                            <div class="card">
                                <div class="card-body">
                                    <h5>{{ $team->name }}</h5>
                                    <p class="text-muted">{{ $team->description ?? 'No description' }}</p>
                                    <p><strong>Owner:</strong> {{ $team->owner->name }}</p>
                                    <p><strong>Projects:</strong> {{ $team->projects->count() ?? 0 }}</p>
                                    <div class="mt-3">
                                        <a href="{{ route('projects.index') }}?team={{ $team->id }}" class="btn btn-sm btn-primary">
                                            <i class="fas fa-folder"></i> View Projects
                                        </a>
                                        @if($team->owner_id == Auth::id())
                                            <form action="{{ route('teams.destroy', $team->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                                    <i class="fas fa-trash"></i> Delete
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-muted">Belum ada team. Buat team baru di atas.</p>
            @endif
        </div>
    </div>
</div>
@endsection

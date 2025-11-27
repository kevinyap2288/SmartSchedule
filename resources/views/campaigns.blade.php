@extends('layouts.app')

@section('title', 'Campaigns & Analysis - Smart Scheduler')

@section('content')
<div class="content-section">
    <h1><i class="fas fa-bullhorn"></i> Campaigns & Analysis</h1>
    
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Create Campaign -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5><i class="fas fa-plus"></i> Create New Campaign</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('campaigns.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Campaign Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Brand</label>
                        <input type="text" name="brand" class="form-control" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Start Date</label>
                        <input type="date" name="start_date" class="form-control" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">End Date</label>
                        <input type="date" name="end_date" class="form-control" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Budget (Rp)</label>
                        <input type="number" name="budget" class="form-control" step="0.01" required>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Create Campaign
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Campaigns List -->
    <div class="card">
        <div class="card-header">
            <h5><i class="fas fa-list"></i> All Campaigns</h5>
        </div>
        <div class="card-body">
            @if(isset($campaigns) && $campaigns->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Brand</th>
                                <th>Period</th>
                                <th>Budget</th>
                                <th>Posts</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($campaigns as $campaign)
                                <tr>
                                    <td>{{ $campaign->name }}</td>
                                    <td>{{ $campaign->brand }}</td>
                                    <td>
                                        {{ $campaign->start_date->format('d M Y') }} - 
                                        {{ $campaign->end_date->format('d M Y') }}
                                    </td>
                                    <td>Rp {{ number_format($campaign->budget, 0, ',', '.') }}</td>
                                    <td>{{ $campaign->posts_count ?? 0 }}</td>
                                    <td>
                                        <span class="badge bg-{{ $campaign->status == 'active' ? 'success' : ($campaign->status == 'completed' ? 'info' : 'secondary') }}">
                                            {{ ucfirst($campaign->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('campaigns.show', $campaign->id) }}" class="btn btn-sm btn-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('campaigns.show', $campaign->id) }}?edit=1" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('campaigns.destroy', $campaign->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted">Belum ada campaign. Buat campaign baru di atas.</p>
            @endif
        </div>
    </div>
</div>
@endsection

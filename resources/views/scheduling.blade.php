@extends('layouts.app')

@section('title', 'Scheduling & Recommendations - Smart Scheduler')

@section('content')
<div class="content-section">
    <h1><i class="fas fa-clock"></i> Scheduling & Recommendations</h1>
    
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(isset($warningSchedule))
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            Jadwal aktif Anda akan berakhir dalam
            <strong>{{ \Carbon\Carbon::now()->diffInDays($warningSchedule->end_date) }}</strong>
            hari (End: {{ $warningSchedule->end_date->format('d M Y') }}).
            <a href="{{ route('notifications') }}" class="alert-link">Lihat notifikasi</a> atau generate jadwal baru.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Generate Schedule -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5><i class="fas fa-magic"></i> Generate Schedule (AI-Powered)</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('scheduling.generate') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Period</label>
                        <select name="period" class="form-select" required>
                            <option value="weekly">Weekly (7 days)</option>
                            <option value="monthly">Monthly (30 days)</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Start Date</label>
                        <input type="date" name="start_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">&nbsp;</label>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-magic"></i> Generate Schedule
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Recommended Posting Times -->
    <div class="card mb-4">
        <div class="card-header bg-info text-white">
            <h5><i class="fas fa-clock"></i> Recommended Posting Times (AI Analysis)</h5>
        </div>
        <div class="card-body">
            <div class="row" id="posting-times">
                <div class="col-md-12 text-center">
                    <p class="text-muted">Loading recommendations...</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Active Schedules -->
    <div class="card mb-4">
        <div class="card-header bg-success text-white">
            <h5><i class="fas fa-calendar-check"></i> Active Schedules</h5>
        </div>
        <div class="card-body">
            @if(isset($schedules) && $schedules->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Period</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Status</th>
                                <th>Created At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($schedules as $schedule)
                                <tr>
                                    <td><strong>#{{ $schedule->id }}</strong></td>
                                    <td>
                                        <span class="badge bg-primary">{{ ucfirst($schedule->period) }}</span>
                                    </td>
                                    <td>
                                        <i class="fas fa-calendar-alt me-1 text-primary"></i>
                                        {{ $schedule->start_date->format('d M Y') }}
                                    </td>
                                    <td>
                                        <i class="fas fa-calendar-times me-1 text-danger"></i>
                                        {{ $schedule->end_date->format('d M Y') }}
                                    </td>
                                    <td>
                                        @if($schedule->is_active)
                                            <span class="badge bg-success">
                                                <i class="fas fa-check-circle me-1"></i>Active
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                <i class="fas fa-pause-circle me-1"></i>Inactive
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            {{ $schedule->created_at->format('d M Y H:i') }}
                                        </small>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-info" onclick="viewSchedule({{ $schedule->id }})" title="View Details">
                                            <i class="fas fa-eye"></i> View
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-calendar-times fa-3x text-muted mb-3 d-block"></i>
                    <p class="text-muted mb-3">Belum ada schedule yang di-generate.</p>
                    <p class="text-muted">Klik tombol "Generate Schedule" di atas untuk membuat jadwal baru.</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Scheduled Posts -->
    <div class="card">
        <div class="card-header">
            <h5><i class="fas fa-list"></i> Scheduled Posts</h5>
        </div>
        <div class="card-body">
            @if(isset($posts) && $posts->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Platform</th>
                                <th>Scheduled Time</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($posts as $post)
                                <tr>
                                    <td>{{ $post->title }}</td>
                                    <td>{{ $post->platform->name ?? 'N/A' }}</td>
                                    <td>{{ $post->scheduled_time->format('d M Y H:i') }}</td>
                                    <td>
                                        <span class="badge bg-{{ $post->status == 'scheduled' ? 'info' : 'secondary' }}">
                                            {{ ucfirst($post->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('posts.show', $post->id) }}" class="btn btn-sm btn-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted">Tidak ada post yang dijadwalkan.</p>
            @endif
        </div>
    </div>
</div>

<script>
// Load posting times recommendations
document.addEventListener('DOMContentLoaded', function() {
    fetch('{{ route("scheduling.posting-times") }}?platform=Instagram')
        .then(response => response.json())
        .then(data => {
            const container = document.getElementById('posting-times');
            if (data.recommended_times && data.recommended_times.length > 0) {
                container.innerHTML = '<div class="row">' +
                    data.recommended_times.map(time => `
                        <div class="col-md-3 mb-3">
                            <div class="card text-center">
                                <div class="card-body">
                                    <h5>${time.time_range}</h5>
                                    <p class="text-muted">Confidence: ${(time.confidence * 100).toFixed(0)}%</p>
                                </div>
                            </div>
                        </div>
                    `).join('') + '</div>';
            }
        });
});

function viewSchedule(id) {
    // Show schedule details in a modal or alert
    // For now, show basic info
    fetch('{{ url("/scheduling") }}/' + id)
        .then(response => response.json())
        .then(data => {
            if (data.schedule) {
                let scheduleDetails = 'Schedule Details:\n\n';
                scheduleDetails += 'Period: ' + data.period + '\n';
                scheduleDetails += 'Start: ' + data.start_date + '\n';
                scheduleDetails += 'End: ' + data.end_date + '\n';
                scheduleDetails += 'Status: ' + (data.is_active ? 'Active' : 'Inactive') + '\n';
                alert(scheduleDetails);
            } else {
                alert('Schedule ID: ' + id + '\n\nDetail view akan segera tersedia.');
            }
        })
        .catch(error => {
            alert('Schedule ID: ' + id + '\n\nDetail view akan segera tersedia.');
        });
}
</script>
@endsection

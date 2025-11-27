@extends('layouts.app')

@section('title', 'Project Details - Smart Scheduler')

@section('content')
<div class="content-section">
    <h1><i class="fas fa-folder"></i> Project: {{ $project->name }}</h1>
    @if(isset($projectDeadlineSoon) && $projectDeadlineSoon)
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            Project ini akan mencapai deadline dalam 2 hari ({{ $project->deadline->format('d M Y') }}).
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(isset($tasksDueSoon) && $tasksDueSoon->count() > 0)
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <i class="fas fa-bell me-2"></i>
            Terdapat {{ $tasksDueSoon->count() }} task yang akan jatuh tempo dalam 2 hari.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5>Project Information</h5>
                </div>
                <div class="card-body">
                    <p><strong>Team:</strong> {{ $project->team->name ?? 'N/A' }}</p>
                    <p><strong>Campaign:</strong> {{ $project->campaign->name ?? 'N/A' }}</p>
                    <p><strong>Description:</strong> {{ $project->description ?? '-' }}</p>
                    <p><strong>Status:</strong> 
                        <span class="badge bg-{{ $project->status == 'completed' ? 'success' : ($project->status == 'in_progress' ? 'info' : 'secondary') }}">
                            {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                        </span>
                    </p>
                    @if($project->deadline)
                        <p><strong>Deadline:</strong> {{ $project->deadline->format('d M Y') }}</p>
                    @endif
                </div>
            </div>

            <!-- Tasks -->
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5><i class="fas fa-tasks"></i> Tasks</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('tasks.store') }}" method="POST" class="mb-4">
                        @csrf
                        <input type="hidden" name="project_id" value="{{ $project->id }}">
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <input type="text" name="title" class="form-control" placeholder="Task title" required>
                            </div>
                            <div class="col-md-3 mb-2">
                                <input type="datetime-local" name="due_date" class="form-control">
                            </div>
                            <div class="col-md-3 mb-2">
                                <button type="submit" class="btn btn-primary w-100">Add Task</button>
                            </div>
                        </div>
                    </form>

                    @if($project->tasks->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>Assigned To</th>
                                        <th>Due Date</th>
                                        <th>Priority</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($project->tasks as $task)
                                        <tr>
                                            <td>{{ $task->title }}</td>
                                            <td>{{ $task->assignedUser->name ?? 'Unassigned' }}</td>
                                            <td>{{ $task->due_date ? $task->due_date->format('d M Y H:i') : '-' }}</td>
                                            <td>
                                                <span class="badge bg-{{ $task->priority == 3 ? 'danger' : ($task->priority == 2 ? 'warning' : 'info') }}">
                                                    {{ $task->priority == 3 ? 'High' : ($task->priority == 2 ? 'Medium' : 'Low') }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ $task->status == 'completed' ? 'success' : ($task->status == 'in_progress' ? 'info' : 'secondary') }}">
                                                    {{ ucfirst($task->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                <form action="{{ route('tasks.update', $task->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="status" value="{{ $task->status == 'pending' ? 'in_progress' : 'completed' }}">
                                                    <button type="submit" class="btn btn-sm btn-success">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                </form>
                                                <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" class="d-inline">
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
                        <p class="text-muted">No tasks yet. Add a task above.</p>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5>Actions</h5>
                </div>
                <div class="card-body">
                    <a href="{{ route('projects.index') }}" class="btn btn-secondary w-100 mb-2">
                        <i class="fas fa-arrow-left"></i> Back to Projects
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


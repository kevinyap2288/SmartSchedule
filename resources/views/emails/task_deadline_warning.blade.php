<!DOCTYPE html>
<html>
<body>
    <h2>Peringatan Task Jatuh Tempo</h2>
    <p>Halo,</p>
    <p>Task berikut akan jatuh tempo dalam <strong>2 hari</strong>:</p>
    <ul>
        <li><strong>Judul:</strong> {{ $task->title }}</li>
        <li><strong>Project:</strong> {{ $task->project->name ?? 'N/A' }}</li>
        <li><strong>Due Date:</strong> {{ $task->due_date ? $task->due_date->format('d M Y H:i') : '-' }}</li>
        <li><strong>Status:</strong> {{ ucfirst($task->status) }}</li>
    </ul>
    <p>Silakan selesaikan sebelum due date.</p>
    <p>Terima kasih.</p>
    <p>
        @if($task->project)
            <a href="{{ route('projects.show', $task->project->id) }}">Lihat Project</a>
        @endif
    </p>
</body>
</html>


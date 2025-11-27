<!DOCTYPE html>
<html>
<body>
    <h2>Peringatan Project Deadline</h2>
    <p>Halo,</p>
    <p>Project berikut akan mencapai deadline dalam <strong>2 hari</strong>:</p>
    <ul>
        <li><strong>Nama Project:</strong> {{ $project->name }}</li>
        <li><strong>Team:</strong> {{ $project->team->name ?? 'N/A' }}</li>
        <li><strong>Deadline:</strong> {{ $project->deadline ? $project->deadline->format('d M Y') : '-' }}</li>
        <li><strong>Status:</strong> {{ ucfirst(str_replace('_', ' ', $project->status)) }}</li>
    </ul>
    <p>Silakan review tasks dan pastikan target tercapai sebelum deadline.</p>
    <p>Terima kasih.</p>
    <p>
        <a href="{{ route('projects.show', $project->id) }}">Lihat Project</a>
    </p>
    </body>
    </html>


<!DOCTYPE html>
<html>
<body>
    <h2>Peringatan Jadwal Akan Berakhir</h2>

    <p>Halo,</p>

    <p>Jadwal anda dengan detail berikut akan berakhir dalam <strong>2 hari</strong>:</p>

    <ul>
        <li><strong>Period:</strong> {{ ucfirst($schedule->period) }}</li>
        <li><strong>Start Date:</strong> {{ $schedule->start_date }}</li>
        <li><strong>End Date:</strong> {{ $schedule->end_date }}</li>
    </ul>

    <p>Silakan buat jadwal baru jika ingin melanjutkan promosi konten Anda.</p>

    <p>Terima kasih.</p>
</body>
</html>

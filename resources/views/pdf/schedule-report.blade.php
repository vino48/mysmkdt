<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Jadwal {{ $class->nama_kelas }}</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #1d63ed; padding-bottom: 10px; }
        .header h1 { font-size: 16px; margin: 0; color: #1d63ed; }
        .header p { margin: 2px 0; color: #666; font-size: 9px; }
        .info { margin-bottom: 15px; }
        .info p { margin: 2px 0; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 5px 8px; }
        th { background: #1d63ed; color: white; font-size: 9px; text-transform: uppercase; text-align: center; }
        td { font-size: 9px; }
        .day-header { background: #f0f4ff; font-weight: bold; }
        .footer { margin-top: 20px; font-size: 8px; color: #999; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h1>SMK DARUT TAQWA PURWOSARI</h1>
        <p>Jl. Raya Purwosari, Pasuruan, Jawa Timur</p>
        <p style="font-size: 12px; font-weight: bold; margin-top: 8px;">JADWAL PELAJARAN</p>
    </div>

    <div class="info">
        <p><strong>Kelas:</strong> {{ $class->nama_kelas }} ({{ $class->competencySkill->nama_kompetensi ?? '-' }})</p>
        <p><strong>Tahun Ajaran:</strong> {{ $academicYear?->tahun_ajaran }} Semester {{ $academicYear?->semester }}</p>
        <p><strong>Wali Kelas:</strong> {{ $class->waliKelas->nama_lengkap ?? '-' }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Hari</th>
                <th>Jam Ke</th>
                <th>Waktu</th>
                <th>Mata Pelajaran</th>
                <th>Guru Pengajar</th>
            </tr>
        </thead>
        <tbody>
            @php $prevDay = ''; @endphp
            @foreach($schedules as $schedule)
            <tr>
                <td class="{{ $schedule->hari != $prevDay ? 'day-header' : '' }}">
                    {{ $schedule->hari != $prevDay ? $schedule->hari : '' }}
                </td>
                <td style="text-align: center;">{{ $schedule->jam_ke }}</td>
                <td style="text-align: center;">{{ substr($schedule->jam_mulai, 0, 5) }} - {{ substr($schedule->jam_selesai, 0, 5) }}</td>
                <td>{{ $schedule->subject->nama_mapel ?? '-' }}</td>
                <td>{{ $schedule->teacher->nama_lengkap ?? '-' }}</td>
            </tr>
            @php $prevDay = $schedule->hari; @endphp
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ now()->format('d/m/Y H:i') }} | SIAKAD DARVIS — SMK Darut Taqwa Purwosari
    </div>
</body>
</html>

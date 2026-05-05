<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Jadwal Guru {{ $teacher->nama_lengkap }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 10pt; margin: 1cm; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h2 { margin: 0; font-size: 14pt; }
        .header h3 { margin: 5px 0; font-size: 12pt; }
        .header p { margin: 3px 0; font-size: 9pt; color: #555; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #333; padding: 5px 8px; text-align: center; font-size: 9pt; }
        th { background: #e8e8e8; font-weight: bold; }
        .day-header { background: #4472C4; color: white; font-weight: bold; text-align: left; }
        .time-col { width: 100px; font-size: 8pt; }
        .empty { color: #999; }
        @media print { body { margin: 0.5cm; } @page { size: A4 portrait; } }
    </style>
</head>
<body>
    <div class="header">
        <h2>SMK DARUT TAQWA</h2>
        <h3>JADWAL MENGAJAR</h3>
        <p><strong>{{ $teacher->nama_lengkap }}</strong> | Kode: {{ $teacher->kode_guru ?? '-' }} | ID: {{ $teacher->id_kepegawaian }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 80px;">HARI</th>
                <th style="width: 40px;">JP</th>
                <th class="time-col">WAKTU</th>
                <th>MATA PELAJARAN</th>
                <th>KELAS</th>
                <th style="width: 80px;">RUANG</th>
            </tr>
        </thead>
        <tbody>
            @php
                $days = ['SABTU', 'MINGGU', 'SENIN', 'SELASA', 'RABU', 'KAMIS'];
                $slots = [
                    1 => '07:00-07:40', 2 => '07:40-08:20', 3 => '08:20-09:00', 4 => '09:00-09:40',
                    5 => '10:00-10:40', 6 => '10:40-11:20', 7 => '11:50-12:30', 8 => '12:30-13:10'
                ];
                $totalJp = 0;
            @endphp

            @foreach($days as $dayName)
                @php
                    $daySchedules = $schedules[$dayName] ?? collect();
                    $hasSchedule = $daySchedules->isNotEmpty();
                @endphp
                @if($hasSchedule)
                    <tr class="day-header">
                        <td colspan="6" style="text-align: left; padding-left: 10px;">{{ $dayName }}</td>
                    </tr>
                    @foreach($daySchedules as $schedule)
                        @php $totalJp++; @endphp
                        <tr>
                            <td></td>
                            <td>{{ $schedule->timeSlot->slot_number ?? '-' }}</td>
                            <td class="time-col">{{ $slots[$schedule->timeSlot->slot_number ?? 1] ?? '-' }}</td>
                            <td style="text-align: left;">{{ $schedule->subject->nama_mapel ?? '-' }}</td>
                            <td>{{ $schedule->classRoom->nama_kelas ?? '-' }}</td>
                            <td>{{ $schedule->ruang_kelas ?? '-' }}</td>
                        </tr>
                    @endforeach
                @endif
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 20px; padding: 10px; background: #f0f0f0; border-radius: 5px;">
        <p style="font-size: 10pt; margin: 0;"><strong>Total Jam Mengajar: {{ $totalJp }} JP/Minggu</strong></p>
    </div>

    <div style="margin-top: 10px; font-size: 8pt; color: #666;">
        <p>Dicetak: {{ now()->format('d/m/Y H:i') }} | 1 JP = 40 menit</p>
    </div>

    <script>window.onload = function() { window.print(); }</script>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Jadwal Kelas {{ $classRoom->nama_kelas }}</title>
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
        .break-row { background: #FFF2CC; font-style: italic; }
        .special-row { background: #E2EFDA; font-weight: bold; }
        .time-col { width: 100px; font-size: 8pt; }
        @media print { body { margin: 0.5cm; } @page { size: A4 landscape; } }
    </style>
</head>
<body>
    <div class="header">
        <h2>SMK DARUT TAQWA</h2>
        <h3>JADWAL PELAJARAN KELAS {{ $classRoom->nama_kelas }}</h3>
        <p>Wali Kelas: {{ $classRoom->waliKelas?->nama_lengkap ?? '-' }} | Ruang: {{ $classRoom->ruang_kelas ?? '-' }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 80px;">HARI</th>
                <th style="width: 40px;">JP</th>
                <th class="time-col">WAKTU</th>
                <th>MATA PELAJARAN</th>
                <th style="width: 60px;">KODE</th>
                <th>GURU</th>
            </tr>
        </thead>
        <tbody>
            @php
                $days = ['SABTU', 'MINGGU', 'SENIN', 'SELASA', 'RABU', 'KAMIS'];
                $slots = [
                    1 => '07:00-07:40', 2 => '07:40-08:20', 3 => '08:20-09:00', 4 => '09:00-09:40',
                    5 => '10:00-10:40', 6 => '10:40-11:20', 7 => '11:50-12:30', 8 => '12:30-13:10'
                ];
            @endphp

            @foreach($days as $dayName)
                <tr class="day-header">
                    <td colspan="6" style="text-align: left; padding-left: 10px;">{{ $dayName }}</td>
                </tr>
                @foreach($slots as $slotNum => $slotTime)
                    @php
                        $schedule = isset($schedules[$dayName]) 
                            ? $schedules[$dayName]->first(fn($s) => $s->timeSlot && $s->timeSlot->slot_number == $slotNum) 
                            : null;
                        $isSpecial = ($dayName == 'SABTU' && $slotNum == 1) || ($dayName == 'SELASA' && in_array($slotNum, [7, 8]));
                    @endphp
                    <tr class="{{ $isSpecial ? 'special-row' : '' }}">
                        <td></td>
                        <td>{{ $slotNum }}</td>
                        <td class="time-col">{{ $slotTime }}</td>
                        @if($isSpecial)
                            <td colspan="3">
                                {{ $dayName == 'SABTU' ? 'RELIGI / DISIPLIN' : 'KEAGAMAAN' }}
                            </td>
                        @elseif($schedule)
                            <td style="text-align: left;">{{ $schedule->subject->nama_mapel ?? '-' }}</td>
                            <td>{{ $schedule->teacher->kode_guru ?? '-' }}</td>
                            <td style="text-align: left; font-size: 8pt;">{{ $schedule->teacher->nama_lengkap ?? '-' }}</td>
                        @else
                            <td>-</td>
                            <td>-</td>
                            <td>-</td>
                        @endif
                    </tr>
                    @if($slotNum == 4)
                        <tr class="break-row"><td></td><td></td><td class="time-col">09:40-10:00</td><td colspan="3">ISTIRAHAT</td></tr>
                    @endif
                    @if($slotNum == 6 && $dayName != 'SELASA')
                        <tr class="break-row"><td></td><td></td><td class="time-col">11:20-11:50</td><td colspan="3">SHOLAT</td></tr>
                    @endif
                @endforeach
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 20px; font-size: 8pt; color: #666;">
        <p>Dicetak: {{ now()->format('d/m/Y H:i') }} | 1 JP = 40 menit</p>
    </div>

    <script>window.onload = function() { window.print(); }</script>
</body>
</html>

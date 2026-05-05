<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Jadwal Mengajar - {{ $user->name }}</title>
    <style>
        @page {
            margin: 1cm;
        }
        body {
            font-family: 'Arial', sans-serif;
            font-size: 11pt;
            margin: 0;
            padding: 0;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h2 {
            margin: 5px 0;
            font-size: 16pt;
        }
        .header p {
            margin: 3px 0;
            font-size: 10pt;
        }
        .info-box {
            margin-bottom: 15px;
            padding: 10px;
            background-color: #f5f5f5;
            border-radius: 5px;
        }
        .info-box table {
            width: 100%;
        }
        .info-box td {
            padding: 3px 5px;
            font-size: 10pt;
        }
        .info-box td:first-child {
            width: 150px;
            font-weight: bold;
        }
        table.schedule {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table.schedule th {
            background-color: #4472C4;
            color: white;
            padding: 8px;
            text-align: center;
            font-size: 10pt;
            border: 1px solid #333;
        }
        table.schedule td {
            padding: 6px;
            text-align: center;
            font-size: 9pt;
            border: 1px solid #999;
        }
        table.schedule tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .empty-slot {
            color: #999;
            font-style: italic;
        }
        .footer {
            margin-top: 20px;
            text-align: right;
            font-size: 9pt;
        }
        .summary {
            margin-top: 15px;
            padding: 10px;
            background-color: #e7f3ff;
            border-left: 4px solid #4472C4;
        }
        .summary p {
            margin: 5px 0;
            font-size: 10pt;
        }
        .status-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 9pt;
            font-weight: bold;
        }
        .status-meet {
            background-color: #28a745;
            color: white;
        }
        .status-under {
            background-color: #ffc107;
            color: #333;
        }
        .status-over {
            background-color: #dc3545;
            color: white;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>JADWAL PELAJARAN</h2>
        <p>SMK Darut Taqwa Purwosari</p>
        <p>Semester {{ ucfirst($dashboard['workload']->semester ?? 'Ganjil') }} - Tahun Ajaran {{ $academicYear->year ?? '2025/2026' }}</p>
    </div>

    <div class="info-box">
        <table>
            <tr>
                <td>Nama Guru</td>
                <td>: {{ $user->name }}</td>
                <td>Total JP per Minggu</td>
                <td>: {{ $dashboard['total_hours'] }} JP</td>
            </tr>
            <tr>
                <td>NIP</td>
                <td>: {{ $user->nip ?? '-' }}</td>
                <td>Target JP</td>
                <td>: {{ $dashboard['workload']->target_hours_per_week ?? 24 }} JP</td>
            </tr>
            <tr>
                <td>Jumlah Kelas Diampu</td>
                <td>: {{ $dashboard['total_classes'] }} Kelas</td>
                <td>Status Beban Kerja</td>
                <td>: 
                    @if(isset($dashboard['workload']))
                        @if($dashboard['workload']->status == 'meet')
                            <span class="status-badge status-meet">✓ Memenuhi Target</span>
                        @elseif($dashboard['workload']->status == 'under')
                            <span class="status-badge status-under">⚠ Kurang dari Target</span>
                        @else
                            <span class="status-badge status-over">⚠ Melebihi Target</span>
                        @endif
                    @else
                        <span class="status-badge status-under">-</span>
                    @endif
                </td>
            </tr>
        </table>
    </div>

    <table class="schedule">
        <thead>
            <tr>
                <th style="width: 12%;">HARI</th>
                <th style="width: 15%;">JAM</th>
                <th style="width: 25%;">MATA PELAJARAN</th>
                <th style="width: 20%;">KELAS</th>
                <th style="width: 18%;">RUANG</th>
            </tr>
        </thead>
        <tbody>
            @php
                $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            @endphp
            @foreach($days as $day)
                @php
                    $daySchedules = $dashboard['schedules'][$day] ?? collect();
                @endphp
                @if($daySchedules->count() > 0)
                    @foreach($daySchedules as $index => $schedule)
                        <tr>
                            @if($index == 0)
                                <td rowspan="{{ $daySchedules->count() }}" style="font-weight: bold; background-color: #e7f3ff;">
                                    {{ $day }}
                                </td>
                            @endif
                            <td>{{ $schedule->jam_mulai }} - {{ $schedule->jam_selesai }}</td>
                            <td style="text-align: left; padding-left: 10px;">{{ $schedule->subject->name ?? '-' }}</td>
                            <td>{{ $schedule->class->name ?? '-' }}</td>
                            <td>{{ $schedule->ruang_kelas ?? '-' }}</td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td style="font-weight: bold; background-color: #e7f3ff;">{{ $day }}</td>
                        <td colspan="4" class="empty-slot">Tidak ada jadwal</td>
                    </tr>
                @endif
            @endforeach
        </tbody>
    </table>

    <div class="summary">
        <p><strong>Mata Pelajaran yang Diampu:</strong></p>
        <p>
            @if(isset($dashboard['subjects']) && count($dashboard['subjects']) > 0)
                {{ implode(', ', $dashboard['subjects']->toArray()) }}
            @else
                -
            @endif
        </p>
    </div>

    <div class="footer">
        <p>Dicetak pada: {{ now()->format('d F Y, H:i') }} WIB</p>
        <p style="margin-top: 30px;">
            Mengetahui,<br>
            Waka Kurikulum
        </p>
        <p style="margin-top: 60px;">
            _______________________
        </p>
    </div>
</body>
</html>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rekap Absensi Siswa {{ $class->nama_kelas }}</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #1d63ed; padding-bottom: 10px; }
        .header h1 { font-size: 16px; margin: 0; color: #1d63ed; }
        .header p { margin: 2px 0; color: #666; font-size: 9px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 4px 6px; text-align: center; font-size: 9px; }
        th { background: #f8f9fa; font-weight: bold; text-transform: uppercase; }
        .text-left { text-align: left; }
        .text-green { color: #16a34a; font-weight: bold; }
        .text-red { color: #dc2626; font-weight: bold; }
        .footer { margin-top: 20px; font-size: 8px; color: #999; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h1>SMK DARUT TAQWA PURWOSARI</h1>
        <p>REKAP ABSENSI SISWA</p>
        <p>Kelas: {{ $class->nama_kelas }} ({{ $class->competencySkill->nama_kompetensi ?? '-' }}) — Periode: {{ \Carbon\Carbon::parse($bulan)->translatedFormat('F Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th class="text-left">Nama Siswa</th>
                <th>Hadir</th>
                <th>Izin</th>
                <th>Sakit</th>
                <th>Alpha</th>
                <th>Total</th>
                <th>%</th>
            </tr>
        </thead>
        <tbody>
            @foreach($students as $i => $student)
            @php
                $att = $attendanceData->get($student->id, ['hadir' => 0, 'izin' => 0, 'sakit' => 0, 'alpha' => 0]);
                $total = array_sum($att);
                $pct = $total > 0 ? round(($att['hadir'] / $total) * 100) : 0;
            @endphp
            <tr>
                <td>{{ $i + 1 }}</td>
                <td class="text-left">{{ $student->nama_lengkap }}</td>
                <td class="text-green">{{ $att['hadir'] }}</td>
                <td>{{ $att['izin'] }}</td>
                <td>{{ $att['sakit'] }}</td>
                <td class="text-red">{{ $att['alpha'] }}</td>
                <td><strong>{{ $total }}</strong></td>
                <td>{{ $pct }}%</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ now()->format('d/m/Y H:i') }} | SIAKAD — SMK Darut Taqwa Purwosari
    </div>
</body>
</html>

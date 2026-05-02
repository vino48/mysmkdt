<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rekap Absensi {{ \Carbon\Carbon::parse($bulan)->translatedFormat('F Y') }}</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #1d63ed; padding-bottom: 10px; }
        .header h1 { font-size: 16px; margin: 0; color: #1d63ed; }
        .header p { margin: 2px 0; color: #666; font-size: 9px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 5px 8px; text-align: center; }
        th { background: #f8f9fa; font-weight: bold; font-size: 9px; text-transform: uppercase; }
        td { font-size: 9px; }
        .text-left { text-align: left; }
        .text-green { color: #16a34a; font-weight: bold; }
        .text-amber { color: #d97706; font-weight: bold; }
        .text-red { color: #dc2626; font-weight: bold; }
        .footer { margin-top: 20px; font-size: 8px; color: #999; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h1>SMK DARUT TAQWA PURWOSARI</h1>
        <p>Jl. Raya Purwosari, Pasuruan, Jawa Timur</p>
        <p style="font-size: 12px; font-weight: bold; margin-top: 8px;">REKAP ABSENSI KEPEGAWAIAN</p>
        <p>Periode: {{ \Carbon\Carbon::parse($bulan)->translatedFormat('F Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th class="text-left">Nama Pegawai</th>
                <th class="text-left">Jabatan</th>
                <th>Hadir</th>
                <th>Terlambat</th>
                <th>Izin</th>
                <th>Sakit</th>
                <th>Alpha</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; @endphp
            @foreach($attendances as $userId => $records)
            @php
                $user = $records->first()->user;
                $hadir = $records->where('status', 'hadir')->count();
                $terlambat = $records->where('status', 'terlambat')->count();
                $izin = $records->where('status', 'izin')->count();
                $sakit = $records->where('status', 'sakit')->count();
                $alpha = $records->where('status', 'alpha')->count();
            @endphp
            <tr>
                <td>{{ $no++ }}</td>
                <td class="text-left">{{ $user->nama_lengkap }}</td>
                <td class="text-left">{{ $user->jabatan ?? '-' }}</td>
                <td class="text-green">{{ $hadir }}</td>
                <td class="text-amber">{{ $terlambat }}</td>
                <td>{{ $izin }}</td>
                <td>{{ $sakit }}</td>
                <td class="text-red">{{ $alpha }}</td>
                <td><strong>{{ $records->count() }}</strong></td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ now()->format('d/m/Y H:i') }} | SIAKAD DARVIS — SMK Darut Taqwa Purwosari
    </div>
</body>
</html>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Sesi Konseling BK</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #033E8C; padding-bottom: 10px; }
        .header h1 { font-size: 16px; margin: 0; color: #033E8C; }
        .header h2 { font-size: 12px; margin: 5px 0 0; font-weight: normal; }
        .header p { font-size: 9px; color: #666; margin: 3px 0 0; }
        .meta { margin-bottom: 15px; font-size: 9px; }
        .meta table { width: 100%; }
        .meta td { padding: 2px 5px; }
        .meta .label { font-weight: bold; width: 120px; }
        table.data { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table.data th { background: #033E8C; color: white; padding: 6px 4px; text-align: left; font-size: 9px; }
        table.data td { border: 1px solid #ddd; padding: 5px 4px; font-size: 9px; vertical-align: top; }
        table.data tr:nth-child(even) { background: #f9f9f9; }
        .badge { display: inline-block; padding: 2px 6px; border-radius: 3px; font-size: 8px; font-weight: bold; }
        .badge-selesai { background: #d1fae5; color: #065f46; }
        .badge-lanjut { background: #fef3c7; color: #92400e; }
        .badge-rujuk { background: #fee2e2; color: #991b1b; }
        .footer { margin-top: 30px; text-align: right; font-size: 9px; }
        .footer .sign { margin-top: 50px; }
        .summary { margin: 15px 0; padding: 10px; background: #f0f9ff; border: 1px solid #bae6fd; border-radius: 4px; }
        .summary h3 { margin: 0 0 5px; font-size: 11px; color: #033E8C; }
        .summary-grid { display: flex; gap: 20px; }
        .summary span { font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h1>SMK DARUT TAQWA PURWOSARI</h1>
        <h2>LAPORAN SESI KONSELING BIMBINGAN KONSELING</h2>
        <p>Jl. Raya Purwosari No. 1, Kab. Pasuruan, Jawa Timur</p>
    </div>

    <div class="meta">
        <table>
            <tr>
                <td class="label">Periode</td>
                <td>: {{ $periode }}</td>
                <td class="label">Tanggal Cetak</td>
                <td>: {{ now()->format('d/m/Y H:i') }}</td>
            </tr>
            <tr>
                <td class="label">Total Sesi</td>
                <td>: {{ $sessions->count() }} sesi</td>
                <td class="label">Dicetak Oleh</td>
                <td>: {{ auth()->user()->nama_lengkap }}</td>
            </tr>
        </table>
    </div>

    <div class="summary">
        <h3>Ringkasan</h3>
        <table style="width:100%">
            <tr>
                <td>Individual: <span>{{ $sessions->where('jenis', 'individual')->count() }}</span></td>
                <td>Kelompok: <span>{{ $sessions->where('jenis', 'kelompok')->count() }}</span></td>
                <td>Klasikal: <span>{{ $sessions->where('jenis', 'klasikal')->count() }}</span></td>
                <td>Home Visit: <span>{{ $sessions->where('jenis', 'home_visit')->count() }}</span></td>
            </tr>
            <tr>
                <td>Pribadi: <span>{{ $sessions->where('bidang', 'pribadi')->count() }}</span></td>
                <td>Sosial: <span>{{ $sessions->where('bidang', 'sosial')->count() }}</span></td>
                <td>Belajar: <span>{{ $sessions->where('bidang', 'belajar')->count() }}</span></td>
                <td>Karir: <span>{{ $sessions->where('bidang', 'karir')->count() }}</span></td>
            </tr>
            <tr>
                <td>Selesai: <span>{{ $sessions->where('status', 'selesai')->count() }}</span></td>
                <td>Lanjut: <span>{{ $sessions->where('status', 'lanjut')->count() }}</span></td>
                <td>Rujuk: <span>{{ $sessions->where('status', 'rujuk')->count() }}</span></td>
                <td></td>
            </tr>
        </table>
    </div>

    <table class="data">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Jenis</th>
                <th>Bidang</th>
                <th>Permasalahan</th>
                <th>Penanganan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sessions as $i => $session)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $session->tanggal->format('d/m/Y') }}</td>
                <td>{{ $session->student->nama_lengkap ?? '-' }}</td>
                <td>{{ $session->student->classRoom->nama_kelas ?? '-' }}</td>
                <td>{{ ucfirst(str_replace('_', ' ', $session->jenis)) }}</td>
                <td>{{ ucfirst($session->bidang) }}</td>
                <td>{{ Str::limit($session->permasalahan, 80) }}</td>
                <td>{{ Str::limit($session->penanganan ?? '-', 60) }}</td>
                <td>
                    <span class="badge badge-{{ $session->status }}">{{ ucfirst($session->status) }}</span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Purwosari, {{ now()->format('d F Y') }}</p>
        <p>Koordinator BK</p>
        <div class="sign">
            <p><strong>{{ auth()->user()->nama_lengkap }}</strong></p>
            <p>NIP. ___________________</p>
        </div>
    </div>
</body>
</html>

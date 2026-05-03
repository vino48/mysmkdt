<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Buku Induk Kelas {{ $kelas->nama_kelas }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Times New Roman', serif; font-size: 9px; color: #333; }
        .page { padding: 10mm 15mm; }
        .kop { text-align: center; border-bottom: 3px double #333; padding-bottom: 6px; margin-bottom: 10px; }
        .kop .yayasan { font-size: 9px; font-weight: bold; text-transform: uppercase; letter-spacing: 2px; }
        .kop .sekolah { font-size: 14px; font-weight: bold; text-transform: uppercase; }
        .kop .alamat { font-size: 8px; color: #555; }
        .title { text-align: center; font-size: 12px; font-weight: bold; text-transform: uppercase; text-decoration: underline; margin: 8px 0 3px; }
        .subtitle { text-align: center; font-size: 10px; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #999; padding: 3px 4px; font-size: 8px; }
        th { background: #e8e8e8; font-weight: bold; text-align: center; text-transform: uppercase; font-size: 7px; }
        tr:nth-child(even) { background: #fafafa; }
        .footer { margin-top: 15px; text-align: right; font-size: 9px; }
        .footer .ttd { margin-top: 40px; font-weight: bold; text-decoration: underline; }
    </style>
</head>
<body>
    <div class="page">
        <div class="kop">
            <div class="yayasan">{{ $kop['nama_yayasan'] ?? 'YAYASAN' }}</div>
            <div class="sekolah">{{ $kop['nama_sekolah'] ?? 'SMK' }}</div>
            <div class="alamat">{{ $kop['alamat_sekolah'] ?? '' }} | NPSN: {{ $kop['npsn'] ?? '-' }}</div>
        </div>

        <div class="title">Buku Induk Siswa</div>
        <div class="subtitle">Kelas: {{ $kelas->nama_kelas }} — {{ $kelas->competencySkill?->nama ?? '' }} — TA {{ $kelas->tahun_ajaran }}</div>

        <table>
            <thead>
                <tr>
                    <th style="width:3%">No</th>
                    <th style="width:7%">NIS</th>
                    <th style="width:8%">NISN</th>
                    <th style="width:14%">Nama Lengkap</th>
                    <th style="width:3%">L/P</th>
                    <th style="width:12%">TTL</th>
                    <th style="width:8%">NIK</th>
                    <th style="width:10%">Alamat</th>
                    <th style="width:9%">Nama Ayah</th>
                    <th style="width:9%">Nama Ibu</th>
                    <th style="width:7%">No. HP Ortu</th>
                    <th style="width:5%">KIP</th>
                    <th style="width:5%">Santri</th>
                </tr>
            </thead>
            <tbody>
                @foreach($students as $i => $s)
                <tr>
                    <td style="text-align:center">{{ $i + 1 }}</td>
                    <td>{{ $s->nis }}</td>
                    <td>{{ $s->nisn ?? '-' }}</td>
                    <td><strong>{{ $s->nama_lengkap }}</strong></td>
                    <td style="text-align:center">{{ $s->jenis_kelamin }}</td>
                    <td>{{ $s->tempat_lahir ?? '-' }}, {{ $s->tanggal_lahir?->format('d/m/Y') ?? '-' }}</td>
                    <td>{{ $s->nik ?? '-' }}</td>
                    <td>{{ Str::limit($s->alamat ?? '-', 25) }}</td>
                    <td>{{ $s->nama_ayah ?? '-' }}</td>
                    <td>{{ $s->nama_ibu ?? '-' }}</td>
                    <td>{{ $s->no_hp_ayah ?? $s->no_hp_ibu ?? '-' }}</td>
                    <td style="text-align:center">{{ $s->penerima_kip ? 'Ya' : '-' }}</td>
                    <td style="text-align:center">{{ $s->is_santri ? 'Ya' : '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <p style="margin-top: 8px; font-size: 8px; color: #777;">Total: {{ $students->count() }} siswa (L: {{ $students->where('jenis_kelamin', 'L')->count() }}, P: {{ $students->where('jenis_kelamin', 'P')->count() }})</p>

        <div class="footer">
            <p>{{ $kop['alamat_sekolah'] ?? '' }}, {{ now()->translatedFormat('d F Y') }}</p>
            <p>Kepala Sekolah,</p>
            <div class="ttd">________________________</div>
            <p>NIP. ________________________</p>
        </div>
    </div>
</body>
</html>

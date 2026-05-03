<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Buku Induk - {{ $student->nama_lengkap }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Times New Roman', serif; font-size: 10px; color: #333; }
        .page { padding: 15mm 20mm; }
        .kop { text-align: center; border-bottom: 3px double #333; padding-bottom: 8px; margin-bottom: 15px; }
        .kop .yayasan { font-size: 10px; font-weight: bold; text-transform: uppercase; letter-spacing: 2px; }
        .kop .sekolah { font-size: 16px; font-weight: bold; text-transform: uppercase; }
        .kop .alamat { font-size: 9px; color: #555; }
        .title { text-align: center; font-size: 14px; font-weight: bold; text-transform: uppercase; text-decoration: underline; margin: 10px 0 15px; }
        .section { font-size: 11px; font-weight: bold; background: #f0f0f0; padding: 4px 8px; margin: 10px 0 5px; border-left: 3px solid #033E8C; }
        table.data { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
        table.data td { padding: 3px 5px; font-size: 10px; vertical-align: top; }
        table.data .label { width: 160px; color: #555; }
        table.data .sep { width: 10px; }
        table.data .value { font-weight: 500; }
        table.bordered { width: 100%; border-collapse: collapse; }
        table.bordered th, table.bordered td { border: 1px solid #ccc; padding: 3px 5px; font-size: 9px; }
        table.bordered th { background: #f5f5f5; font-weight: bold; text-align: center; }
    </style>
</head>
<body>
    <div class="page">
        <div class="kop">
            <div class="yayasan">{{ $kop['nama_yayasan'] ?? 'YAYASAN' }}</div>
            <div class="sekolah">{{ $kop['nama_sekolah'] ?? 'SMK' }}</div>
            <div class="alamat">{{ $kop['alamat_sekolah'] ?? '' }}</div>
            <div class="alamat">NPSN: {{ $kop['npsn'] ?? '-' }} | NSS: {{ $kop['nss'] ?? '-' }}</div>
        </div>

        <div class="title">Buku Induk Siswa</div>

        <div class="section">A. Identitas Peserta Didik</div>
        <table class="data">
            @foreach([
                'Nama Lengkap' => $student->nama_lengkap,
                'NIS' => $student->nis,
                'NISN' => $student->nisn ?? '-',
                'NIK' => $student->nik ?? '-',
                'Jenis Kelamin' => $student->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan',
                'Tempat, Tanggal Lahir' => ($student->tempat_lahir ?? '-') . ', ' . ($student->tanggal_lahir?->translatedFormat('d F Y') ?? '-'),
                'Agama' => $student->agama ?? 'Islam',
                'Alamat' => $student->alamat ?? '-',
                'RT/RW' => ($student->rt ?? '-') . '/' . ($student->rw ?? '-'),
                'Kelurahan/Kecamatan' => ($student->kelurahan ?? '-') . ' / ' . ($student->kecamatan ?? '-'),
                'Kabupaten/Provinsi' => ($student->kabupaten ?? '-') . ' / ' . ($student->provinsi ?? '-'),
                'No. HP' => $student->no_hp ?? '-',
                'Email' => $student->email ?? '-',
            ] as $label => $value)
            <tr><td class="label">{{ $label }}</td><td class="sep">:</td><td class="value">{{ $value }}</td></tr>
            @endforeach
        </table>

        <div class="section">B. Data Pendidikan</div>
        <table class="data">
            @foreach([
                'Kelas' => $student->classRoom?->nama_kelas ?? '-',
                'Kompetensi Keahlian' => $student->classRoom?->competencySkill?->nama ?? '-',
                'Tahun Masuk' => $student->tahun_masuk ?? '-',
                'Sekolah Asal' => $student->sekolah_asal ?? '-',
                'No. Ijazah Sebelumnya' => $student->no_ijazah ?? '-',
                'No. SKHUN' => $student->no_skhun ?? '-',
                'Penerima KIP' => $student->penerima_kip ? 'Ya (No: ' . $student->no_kip . ')' : 'Tidak',
            ] as $label => $value)
            <tr><td class="label">{{ $label }}</td><td class="sep">:</td><td class="value">{{ $value }}</td></tr>
            @endforeach
        </table>

        <div class="section">C. Data Orang Tua / Wali</div>
        <table class="bordered">
            <thead>
                <tr><th>Keterangan</th><th>Ayah</th><th>Ibu</th><th>Wali</th></tr>
            </thead>
            <tbody>
                <tr><td>Nama</td><td>{{ $student->nama_ayah ?? '-' }}</td><td>{{ $student->nama_ibu ?? '-' }}</td><td>{{ $student->nama_wali ?? '-' }}</td></tr>
                <tr><td>NIK</td><td>{{ $student->nik_ayah ?? '-' }}</td><td>{{ $student->nik_ibu ?? '-' }}</td><td>{{ $student->nik_wali ?? '-' }}</td></tr>
                <tr><td>Pendidikan</td><td>{{ $student->pendidikan_ayah ?? '-' }}</td><td>{{ $student->pendidikan_ibu ?? '-' }}</td><td>-</td></tr>
                <tr><td>Pekerjaan</td><td>{{ $student->pekerjaan_ayah ?? '-' }}</td><td>{{ $student->pekerjaan_ibu ?? '-' }}</td><td>{{ $student->pekerjaan_wali ?? '-' }}</td></tr>
                <tr><td>Penghasilan</td><td>{{ $student->penghasilan_ayah ?? '-' }}</td><td>{{ $student->penghasilan_ibu ?? '-' }}</td><td>{{ $student->penghasilan_wali ?? '-' }}</td></tr>
                <tr><td>No. HP</td><td>{{ $student->no_hp_ayah ?? '-' }}</td><td>{{ $student->no_hp_ibu ?? '-' }}</td><td>{{ $student->no_hp_wali ?? '-' }}</td></tr>
            </tbody>
        </table>

        @if($student->achievements->count() > 0)
        <div class="section">D. Prestasi</div>
        <table class="bordered">
            <thead><tr><th>No</th><th>Prestasi</th><th>Tingkat</th><th>Tanggal</th></tr></thead>
            <tbody>
                @foreach($student->achievements as $i => $a)
                <tr><td>{{ $i+1 }}</td><td>{{ $a->nama_prestasi ?? $a->deskripsi ?? '-' }}</td><td>{{ $a->tingkat ?? '-' }}</td><td>{{ $a->tanggal?->format('d/m/Y') }}</td></tr>
                @endforeach
            </tbody>
        </table>
        @endif

        <div style="margin-top: 20px; text-align: right; font-size: 10px;">
            <p>{{ $kop['alamat_sekolah'] ?? '' }}, {{ now()->translatedFormat('d F Y') }}</p>
            <p>Kepala Sekolah,</p>
            <div style="margin-top: 50px;">
                <p style="font-weight: bold; text-decoration: underline;">________________________</p>
                <p>NIP. ________________________</p>
            </div>
        </div>
    </div>
</body>
</html>

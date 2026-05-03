<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ $nomorSurat }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Times New Roman', serif; font-size: 12px; color: #333; line-height: 1.6; }
        .page { padding: 20mm 25mm; }
        .kop { text-align: center; border-bottom: 3px double #333; padding-bottom: 10px; margin-bottom: 20px; }
        .kop .yayasan { font-size: 11px; font-weight: bold; text-transform: uppercase; letter-spacing: 3px; }
        .kop .sekolah { font-size: 18px; font-weight: bold; text-transform: uppercase; margin: 3px 0; }
        .kop .alamat { font-size: 10px; color: #555; }
        .kop .npsn { font-size: 9px; color: #777; margin-top: 3px; }
        .surat-header table { width: 100%; margin-bottom: 15px; }
        .surat-header td { padding: 2px 0; font-size: 12px; vertical-align: top; }
        .surat-header .label { width: 120px; }
        .surat-header .sep { width: 15px; text-align: center; }
        .title { text-align: center; font-size: 14px; font-weight: bold; text-transform: uppercase; text-decoration: underline; margin: 15px 0 5px; }
        .subtitle { text-align: center; font-size: 11px; margin-bottom: 20px; }
        .isi { text-align: justify; line-height: 1.8; margin: 15px 0; }
        .ttd { margin-top: 30px; float: right; text-align: center; width: 250px; }
        .ttd .nama { font-weight: bold; text-decoration: underline; margin-top: 60px; }
        .qr { margin-top: 20px; clear: both; padding-top: 15px; border-top: 1px solid #eee; font-size: 8px; color: #999; }
    </style>
</head>
<body>
    <div class="page">
        <div class="kop">
            <div class="yayasan">{{ $kop['nama_yayasan'] ?? 'YAYASAN PENDIDIKAN' }}</div>
            <div class="sekolah">{{ $kop['nama_sekolah'] ?? 'SMK' }}</div>
            <div class="alamat">{{ $kop['alamat_sekolah'] ?? '' }}</div>
            <div class="alamat">Telp: {{ $kop['telp_sekolah'] ?? '-' }} | Email: {{ $kop['email_sekolah'] ?? '-' }}</div>
            <div class="npsn">NPSN: {{ $kop['npsn'] ?? '-' }} | NSS: {{ $kop['nss'] ?? '-' }}</div>
        </div>

        <div class="title">{{ $template->nama_template }}</div>
        <div class="subtitle">Nomor: {{ $nomorSurat }}</div>

        <p>Yang bertanda tangan di bawah ini, Kepala {{ $kop['nama_sekolah'] ?? 'SMK' }}, menerangkan bahwa:</p>

        <div class="surat-header" style="margin: 15px 0;">
            <table>
                <tr><td class="label">Nama</td><td class="sep">:</td><td><strong>{{ $siswa->nama_lengkap }}</strong></td></tr>
                <tr><td class="label">NIS / NISN</td><td class="sep">:</td><td>{{ $siswa->nis }} / {{ $siswa->nisn ?? '-' }}</td></tr>
                <tr><td class="label">Kelas</td><td class="sep">:</td><td>{{ $siswa->classRoom?->nama_kelas ?? '-' }}</td></tr>
                <tr><td class="label">Kompetensi</td><td class="sep">:</td><td>{{ $siswa->classRoom?->competencySkill?->nama ?? '-' }}</td></tr>
                <tr><td class="label">Tempat, Tgl Lahir</td><td class="sep">:</td><td>{{ $siswa->tempat_lahir ?? '-' }}, {{ $siswa->tanggal_lahir?->translatedFormat('d F Y') ?? '-' }}</td></tr>
                <tr><td class="label">Alamat</td><td class="sep">:</td><td>{{ $siswa->alamat ?? '-' }}</td></tr>
            </table>
        </div>

        <div class="isi">{!! nl2br(e($isiSurat)) !!}</div>

        <p>Demikian surat keterangan ini dibuat untuk dipergunakan sebagaimana mestinya.</p>

        <p style="margin-top: 10px;"><em>Wassalamu'alaikum Wr. Wb.</em></p>

        <div class="ttd">
            <p>{{ $kop['alamat_sekolah'] ?? '' }}, {{ now()->translatedFormat('d F Y') }}</p>
            <p>Kepala Sekolah,</p>
            <p class="nama">________________________</p>
            <p style="font-size: 10px;">NIP. ________________________</p>
        </div>

        @if($letter->qr_code)
        <div class="qr">
            <p>Dokumen ini diverifikasi secara digital melalui Anjungan Cetak Mandiri.</p>
            <p>Kode: {{ $letter->qr_code }}</p>
        </div>
        @endif
    </div>
</body>
</html>

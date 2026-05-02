<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $letter->nomor_surat }}</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #333; line-height: 1.6; }
        .header { text-align: center; border-bottom: 3px double #1d63ed; padding-bottom: 15px; margin-bottom: 25px; }
        .header h1 { font-size: 16px; margin: 0; color: #1d63ed; }
        .header p { margin: 2px 0; font-size: 10px; color: #666; }
        .title { text-align: center; margin: 30px 0; }
        .title h2 { font-size: 14px; text-decoration: underline; margin: 0; }
        .title p { font-size: 10px; color: #666; margin-top: 3px; }
        .content { margin: 20px 40px; }
        .content p { margin: 8px 0; }
        .data-table { margin: 15px 0; }
        .data-table td { padding: 3px 10px; vertical-align: top; font-size: 11px; }
        .data-table td:first-child { width: 140px; }
        .signature { margin-top: 50px; text-align: right; padding-right: 60px; }
        .signature p { margin: 2px 0; }
        .footer { margin-top: 40px; font-size: 9px; color: #999; text-align: center; border-top: 1px solid #eee; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>SMK DARUT TAQWA PURWOSARI</h1>
        <p>Jl. Raya Purwosari, Kec. Purwosari, Kab. Pasuruan, Jawa Timur 67162</p>
        <p>Telp: (0343) 123456 | Email: info@smkdaruttaqwa.sch.id</p>
    </div>

    <div class="title">
        @php
            $jenisTitle = [
                'keterangan_aktif' => 'SURAT KETERANGAN AKTIF',
                'keterangan_lulus' => 'SURAT KETERANGAN LULUS',
                'izin' => 'SURAT IZIN',
                'pindah' => 'SURAT KETERANGAN PINDAH',
            ];
        @endphp
        <h2>{{ $jenisTitle[$letter->jenis] ?? 'SURAT KETERANGAN' }}</h2>
        <p>Nomor: {{ $letter->nomor_surat }}</p>
    </div>

    <div class="content">
        <p>Yang bertanda tangan di bawah ini, Kepala SMK Darut Taqwa Purwosari, menerangkan bahwa:</p>

        <table class="data-table">
            <tr><td>Nama</td><td>: <strong>{{ $letter->student->nama_lengkap }}</strong></td></tr>
            <tr><td>NIS / NISN</td><td>: {{ $letter->student->nis }} / {{ $letter->student->nisn ?? '-' }}</td></tr>
            <tr><td>Kelas</td><td>: {{ $letter->student->classRoom->nama_kelas ?? '-' }}</td></tr>
            <tr><td>Kompetensi Keahlian</td><td>: {{ $letter->student->classRoom->competencySkill->nama_kompetensi ?? '-' }}</td></tr>
            <tr><td>Tempat, Tgl Lahir</td><td>: {{ $letter->student->tempat_lahir ?? '-' }}, {{ $letter->student->tanggal_lahir?->format('d F Y') ?? '-' }}</td></tr>
        </table>

        @if($letter->jenis == 'keterangan_aktif')
        <p>Adalah benar siswa yang masih aktif terdaftar di SMK Darut Taqwa Purwosari pada tahun ajaran {{ now()->year - 1 }}/{{ now()->year }}.</p>
        @elseif($letter->jenis == 'keterangan_lulus')
        <p>Adalah benar telah menyelesaikan pendidikan di SMK Darut Taqwa Purwosari dan dinyatakan LULUS.</p>
        @elseif($letter->jenis == 'izin')
        <p>Diberikan izin untuk tidak mengikuti kegiatan belajar mengajar.</p>
        @elseif($letter->jenis == 'pindah')
        <p>Adalah benar siswa yang bersangkutan telah mengajukan permohonan pindah sekolah.</p>
        @endif

        @if($letter->keperluan)
        <p>Surat ini dibuat untuk keperluan: <strong>{{ $letter->keperluan }}</strong></p>
        @endif

        @if($letter->keterangan)
        <p>Keterangan: {{ $letter->keterangan }}</p>
        @endif

        <p>Demikian surat keterangan ini dibuat untuk dapat dipergunakan sebagaimana mestinya.</p>
    </div>

    <div class="signature">
        <p>Purwosari, {{ $letter->tanggal_terbit->format('d F Y') }}</p>
        <p>Kepala Sekolah,</p>
        <br><br><br>
        <p><strong><u>KH. Ahmad Fauzi</u></strong></p>
        <p style="font-size: 10px;">NIP. -</p>
    </div>

    <div class="footer">
        Dicetak pada: {{ now()->format('d/m/Y H:i') }} | SIAKAD DARVIS — SMK Darut Taqwa Purwosari
    </div>
</body>
</html>

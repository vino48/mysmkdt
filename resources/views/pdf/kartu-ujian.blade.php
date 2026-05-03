<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Kartu Ujian {{ $jenisUjian }} - {{ $kelas->nama_kelas }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, Helvetica, sans-serif; font-size: 9px; color: #333; }
        .page { padding: 8mm 12mm; }
        .card { border: 1.5px solid #333; padding: 10px; margin-bottom: 10px; page-break-inside: avoid; border-radius: 4px; }
        .card-header { border-bottom: 2px double #333; padding-bottom: 6px; margin-bottom: 8px; text-align: center; }
        .card-header .school { font-size: 12px; font-weight: bold; text-transform: uppercase; }
        .card-header .yayasan { font-size: 8px; text-transform: uppercase; letter-spacing: 1px; }
        .card-header .ujian { font-size: 11px; font-weight: bold; margin-top: 4px; text-decoration: underline; }
        .card-header .ta { font-size: 9px; }
        .card-body { display: flex; gap: 10px; }
        .card-photo { width: 22mm; height: 28mm; border: 1px solid #ccc; display: flex; align-items: center; justify-content: center; font-size: 7px; color: #999; text-align: center; background: #f9f9f9; }
        .card-info { flex: 1; }
        .card-info table { width: 100%; }
        .card-info td { padding: 2px 0; font-size: 9px; vertical-align: top; }
        .card-info .label { width: 90px; color: #555; }
        .card-info .sep { width: 10px; text-align: center; }
        .card-info .value { font-weight: 600; }
        .card-footer { margin-top: 8px; display: flex; justify-content: space-between; align-items: flex-end; border-top: 1px solid #eee; padding-top: 6px; }
        .card-footer .rules { font-size: 7px; color: #777; flex: 1; }
        .card-footer .rules li { margin-bottom: 1px; }
        .card-footer .ttd { text-align: center; font-size: 8px; width: 35mm; }
        .card-footer .ttd .line { margin-top: 25px; border-top: 1px solid #333; padding-top: 2px; }
        @if($tanggalMulai)
        .card-schedule { font-size: 8px; color: #555; margin-top: 4px; }
        @endif
    </style>
</head>
<body>
    <div class="page">
        @foreach($students as $siswa)
        <div class="card">
            <div class="card-header">
                <div class="yayasan">{{ $kop['nama_yayasan'] ?? 'YAYASAN PENDIDIKAN' }}</div>
                <div class="school">{{ $kop['nama_sekolah'] ?? 'SMK' }}</div>
                <div style="font-size: 7px; color: #555;">{{ $kop['alamat_sekolah'] ?? '' }} | NPSN: {{ $kop['npsn'] ?? '-' }}</div>
                <div class="ujian">KARTU PESERTA {{ $jenisUjian }}</div>
                <div class="ta">Tahun Ajaran {{ $tahunAjaran }}</div>
            </div>
            
            <div class="card-body">
                <div class="card-photo">
                    Pas<br>Foto<br>3x4
                </div>
                <div class="card-info">
                    <table>
                        <tr><td class="label">Nama Peserta</td><td class="sep">:</td><td class="value">{{ $siswa->nama_lengkap }}</td></tr>
                        <tr><td class="label">NIS</td><td class="sep">:</td><td class="value">{{ $siswa->nis }}</td></tr>
                        <tr><td class="label">NISN</td><td class="sep">:</td><td class="value">{{ $siswa->nisn ?? '-' }}</td></tr>
                        <tr><td class="label">Kelas</td><td class="sep">:</td><td class="value">{{ $siswa->classRoom?->nama_kelas ?? '-' }}</td></tr>
                        <tr><td class="label">Kompetensi</td><td class="sep">:</td><td class="value">{{ $siswa->classRoom?->competencySkill?->nama ?? '-' }}</td></tr>
                        <tr><td class="label">Tempat, Tgl Lahir</td><td class="sep">:</td><td class="value">{{ $siswa->tempat_lahir ?? '-' }}, {{ $siswa->tanggal_lahir?->format('d/m/Y') ?? '-' }}</td></tr>
                        @if($tanggalMulai)
                        <tr><td class="label">Jadwal Ujian</td><td class="sep">:</td><td class="value">{{ \Carbon\Carbon::parse($tanggalMulai)->format('d/m/Y') }} s/d {{ $tanggalSelesai ? \Carbon\Carbon::parse($tanggalSelesai)->format('d/m/Y') : '...' }}</td></tr>
                        @endif
                    </table>
                </div>
            </div>

            <div class="card-footer">
                <div class="rules">
                    <strong>Tata Tertib:</strong>
                    <ol style="padding-left: 12px;">
                        <li>Hadir 15 menit sebelum ujian dimulai</li>
                        <li>Membawa alat tulis sendiri</li>
                        <li>Dilarang membawa HP ke ruang ujian</li>
                        <li>Berpakaian rapi dan sopan</li>
                    </ol>
                </div>
                <div class="ttd">
                    <div>Kepala Sekolah,</div>
                    <div class="line">________________________</div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</body>
</html>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Akademik Bulanan</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; line-height: 1.4; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #033E8C; padding-bottom: 10px; }
        .header h1 { font-size: 18px; margin: 5px 0; color: #033E8C; }
        .header p { margin: 3px 0; color: #666; }
        .section { margin: 15px 0; }
        .section-title { font-size: 13px; font-weight: bold; color: #033E8C; margin-bottom: 8px; border-bottom: 1px solid #ddd; padding-bottom: 3px; }
        .stats-grid { display: table; width: 100%; margin: 10px 0; }
        .stat-box { display: table-cell; width: 25%; padding: 10px; text-align: center; border: 1px solid #ddd; }
        .stat-value { font-size: 20px; font-weight: bold; color: #033E8C; }
        .stat-label { font-size: 10px; color: #666; margin-top: 3px; }
        table { width: 100%; border-collapse: collapse; margin: 10px 0; }
        th { background: #033E8C; color: white; padding: 8px; text-align: left; font-size: 10px; }
        td { padding: 6px 8px; border-bottom: 1px solid #ddd; font-size: 10px; }
        .footer { margin-top: 30px; text-align: right; }
        .signature { margin-top: 50px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN AKADEMIK BULANAN</h1>
        <p>SMK NEGERI 1 CONTOH</p>
        <p>Periode: {{ $bulan }}</p>
        <p>Tahun Ajaran: {{ $tahun_ajaran }}</p>
        <p style="font-size: 9px; color: #999;">Digenerate: {{ $generated_at }}</p>
    </div>

    <div class="section">
        <div class="section-title">REKAP KEHADIRAN SISWA</div>
        <div class="stats-grid">
            <div class="stat-box" style="background: #e8f5e9;">
                <div class="stat-value">{{ $hadir }}</div>
                <div class="stat-label">HADIR</div>
            </div>
            <div class="stat-box" style="background: #e3f2fd;">
                <div class="stat-value">{{ $izin }}</div>
                <div class="stat-label">IZIN</div>
            </div>
            <div class="stat-box" style="background: #fff9c4;">
                <div class="stat-value">{{ $sakit }}</div>
                <div class="stat-label">SAKIT</div>
            </div>
            <div class="stat-box" style="background: #ffebee;">
                <div class="stat-value">{{ $alpha }}</div>
                <div class="stat-label">ALPHA</div>
            </div>
        </div>
        <p style="margin-top: 10px;"><strong>Persentase Kehadiran:</strong> {{ $persentase_kehadiran }}%</p>
        <p><strong>Total Kehadiran Tercatat:</strong> {{ $total_kehadiran }} record</p>
    </div>

    <div class="section">
        <div class="section-title">PRESTASI SISWA</div>
        <p><strong>Total Prestasi:</strong> {{ $total_prestasi }} prestasi</p>
        
        @if($prestasi_list->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Nama Siswa</th>
                        <th>Prestasi</th>
                        <th>Tingkat</th>
                        <th>Peringkat</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($prestasi_list as $prestasi)
                        <tr>
                            <td>{{ $prestasi->tanggal->format('d/m/Y') }}</td>
                            <td>{{ $prestasi->student->nama_lengkap }}</td>
                            <td>{{ $prestasi->nama_prestasi }}</td>
                            <td>{{ strtoupper($prestasi->tingkat) }}</td>
                            <td>{{ $prestasi->peringkat ? 'Juara ' . $prestasi->peringkat : '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p style="color: #999; font-style: italic;">Tidak ada prestasi pada periode ini.</p>
        @endif
    </div>

    <div class="section">
        <div class="section-title">CATATAN WALI KELAS</div>
        <p><strong>Total Catatan:</strong> {{ $total_catatan }} catatan</p>
        <p><strong>Prioritas Tinggi:</strong> {{ $catatan_prioritas_tinggi }} catatan</p>
    </div>

    <div class="section">
        <div class="section-title">JURNAL MENGAJAR</div>
        <p><strong>Total Jurnal Tercatat:</strong> {{ $total_jurnal }} jurnal</p>
    </div>

    <div class="footer">
        <div class="signature">
            <p>Mengetahui,</p>
            <p style="margin-top: 60px; border-top: 1px solid #000; display: inline-block; padding-top: 5px;">
                <strong>Kepala Sekolah</strong>
            </p>
        </div>
    </div>
</body>
</html>

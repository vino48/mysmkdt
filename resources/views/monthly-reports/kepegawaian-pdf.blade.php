<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Kepegawaian Bulanan</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; line-height: 1.4; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #8B3A8C; padding-bottom: 10px; }
        .header h1 { font-size: 18px; margin: 5px 0; color: #8B3A8C; }
        .header p { margin: 3px 0; color: #666; }
        .section { margin: 15px 0; }
        .section-title { font-size: 13px; font-weight: bold; color: #8B3A8C; margin-bottom: 8px; border-bottom: 1px solid #ddd; padding-bottom: 3px; }
        .stats-grid { display: table; width: 100%; margin: 10px 0; }
        .stat-box { display: table-cell; width: 33.33%; padding: 10px; text-align: center; border: 1px solid #ddd; }
        .stat-value { font-size: 20px; font-weight: bold; color: #8B3A8C; }
        .stat-label { font-size: 10px; color: #666; margin-top: 3px; }
        table { width: 100%; border-collapse: collapse; margin: 10px 0; }
        th { background: #8B3A8C; color: white; padding: 8px; text-align: left; font-size: 10px; }
        td { padding: 6px 8px; border-bottom: 1px solid #ddd; font-size: 10px; }
        .footer { margin-top: 30px; text-align: right; }
        .signature { margin-top: 50px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN KEPEGAWAIAN BULANAN</h1>
        <p>SMK NEGERI 1 CONTOH</p>
        <p>Periode: {{ $bulan }}</p>
        <p style="font-size: 9px; color: #999;">Digenerate: {{ $generated_at }}</p>
    </div>

    <div class="section">
        <div class="section-title">TOTAL PENDIDIK DAN TENAGA KEPENDIDIKAN</div>
        <div class="stats-grid">
            <div class="stat-box" style="background: #e8f5e9;">
                <div class="stat-value">{{ $total_guru }}</div>
                <div class="stat-label">GURU</div>
            </div>
            <div class="stat-box" style="background: #e3f2fd;">
                <div class="stat-value">{{ $total_tendik }}</div>
                <div class="stat-label">TENDIK</div>
            </div>
            <div class="stat-box" style="background: #f3e5f5;">
                <div class="stat-value">{{ $total_guru + $total_tendik }}</div>
                <div class="stat-label">TOTAL PTK</div>
            </div>
        </div>
    </div>

    <div class="section">
        <div class="section-title">STATUS KEPEGAWAIAN</div>
        <table>
            <tr>
                <td><strong>PNS</strong></td>
                <td style="text-align: right;">{{ $guru_pns }} orang</td>
            </tr>
            <tr>
                <td><strong>Honorer</strong></td>
                <td style="text-align: right;">{{ $guru_honorer }} orang</td>
            </tr>
            <tr>
                <td><strong>Kontrak</strong></td>
                <td style="text-align: right;">{{ $guru_kontrak }} orang</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">KUALIFIKASI PENDIDIKAN</div>
        <table>
            <tr>
                <td><strong>S2 (Magister)</strong></td>
                <td style="text-align: right;">{{ $guru_s2 }} orang</td>
            </tr>
            <tr>
                <td><strong>S1 (Sarjana)</strong></td>
                <td style="text-align: right;">{{ $guru_s1 }} orang</td>
            </tr>
            <tr>
                <td><strong>D4 (Diploma 4)</strong></td>
                <td style="text-align: right;">{{ $guru_d4 }} orang</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">KEHADIRAN GURU</div>
        <p><strong>Total Kehadiran Tercatat:</strong> {{ $total_kehadiran_guru }} record</p>
        <p><strong>Guru Hadir:</strong> {{ $guru_hadir }} kali</p>
        <p><strong>Persentase Kehadiran:</strong> {{ $persentase_kehadiran_guru }}%</p>
    </div>

    <div class="section">
        <div class="section-title">GAJI</div>
        <p><strong>Total Gaji Dibayarkan:</strong> Rp {{ number_format($total_gaji_dibayar, 0, ',', '.') }}</p>
    </div>

    <div class="section">
        <div class="section-title">DAFTAR GURU AKTIF</div>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>NIP</th>
                    <th>Status</th>
                    <th>Pendidikan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($guru_list as $index => $guru)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $guru->nama_lengkap }}</td>
                        <td>{{ $guru->nip ?? '-' }}</td>
                        <td>{{ $guru->status_kepegawaian }}</td>
                        <td>{{ $guru->pendidikan_terakhir }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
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

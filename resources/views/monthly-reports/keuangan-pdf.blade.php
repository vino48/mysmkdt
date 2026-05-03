<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Keuangan Bulanan</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; line-height: 1.4; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #048ABF; padding-bottom: 10px; }
        .header h1 { font-size: 18px; margin: 5px 0; color: #048ABF; }
        .header p { margin: 3px 0; color: #666; }
        .section { margin: 15px 0; }
        .section-title { font-size: 13px; font-weight: bold; color: #048ABF; margin-bottom: 8px; border-bottom: 1px solid #ddd; padding-bottom: 3px; }
        .stats-grid { display: table; width: 100%; margin: 10px 0; }
        .stat-box { display: table-cell; width: 33.33%; padding: 10px; text-align: center; border: 1px solid #ddd; }
        .stat-value { font-size: 16px; font-weight: bold; color: #048ABF; }
        .stat-label { font-size: 10px; color: #666; margin-top: 3px; }
        table { width: 100%; border-collapse: collapse; margin: 10px 0; }
        th { background: #048ABF; color: white; padding: 8px; text-align: left; font-size: 10px; }
        td { padding: 6px 8px; border-bottom: 1px solid #ddd; font-size: 10px; }
        .text-right { text-align: right; }
        .text-green { color: #22c55e; font-weight: bold; }
        .text-red { color: #ef4444; font-weight: bold; }
        .footer { margin-top: 30px; text-align: right; }
        .signature { margin-top: 50px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN KEUANGAN BULANAN</h1>
        <p>SMK NEGERI 1 CONTOH</p>
        <p>Periode: {{ $bulan }}</p>
        <p style="font-size: 9px; color: #999;">Digenerate: {{ $generated_at }}</p>
    </div>

    <div class="section">
        <div class="section-title">REKAP SPP</div>
        <div class="stats-grid">
            <div class="stat-box" style="background: #e8f5e9;">
                <div class="stat-value">{{ $spp_lunas }}</div>
                <div class="stat-label">LUNAS ({{ $persentase_lunas }}%)</div>
            </div>
            <div class="stat-box" style="background: #ffebee;">
                <div class="stat-value">{{ $spp_belum_bayar }}</div>
                <div class="stat-label">BELUM BAYAR</div>
            </div>
            <div class="stat-box" style="background: #fff9c4;">
                <div class="stat-value">{{ $spp_terlambat }}</div>
                <div class="stat-label">TERLAMBAT</div>
            </div>
        </div>
        <p><strong>Total Tagihan:</strong> {{ $total_tagihan_spp }} siswa</p>
        <p><strong>Total Pemasukan SPP:</strong> <span class="text-green">Rp {{ number_format($total_pemasukan_spp, 0, ',', '.') }}</span></p>
        <p><strong>Total Piutang:</strong> <span class="text-red">Rp {{ number_format($total_piutang, 0, ',', '.') }}</span></p>
    </div>

    <div class="section">
        <div class="section-title">PEMASUKAN</div>
        <table>
            <tr>
                <td><strong>Pemasukan SPP</strong></td>
                <td class="text-right text-green">Rp {{ number_format($total_pemasukan_spp, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td><strong>Dana BOS</strong></td>
                <td class="text-right text-green">Rp {{ number_format($total_bos, 0, ',', '.') }}</td>
            </tr>
            <tr style="background: #e8f5e9;">
                <td><strong>TOTAL PEMASUKAN</strong></td>
                <td class="text-right text-green"><strong>Rp {{ number_format($total_pemasukan, 0, ',', '.') }}</strong></td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">PENGELUARAN</div>
        <table>
            <tr>
                <td><strong>Total Pengeluaran Operasional</strong></td>
                <td class="text-right text-red">Rp {{ number_format($total_pengeluaran, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td><strong>Total Gaji</strong></td>
                <td class="text-right text-red">Rp {{ number_format($total_gaji, 0, ',', '.') }}</td>
            </tr>
        </table>

        @if($pengeluaran_per_kategori->count() > 0)
            <p style="margin-top: 15px;"><strong>Rincian Pengeluaran per Kategori:</strong></p>
            <table>
                <thead>
                    <tr>
                        <th>Kategori</th>
                        <th class="text-right">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pengeluaran_per_kategori as $kategori)
                        <tr>
                            <td>{{ strtoupper($kategori->kategori) }}</td>
                            <td class="text-right">Rp {{ number_format($kategori->total, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <div class="section">
        <div class="section-title">SALDO</div>
        <table>
            <tr style="background: {{ $saldo >= 0 ? '#e8f5e9' : '#ffebee' }};">
                <td><strong>SALDO AKHIR BULAN</strong></td>
                <td class="text-right" style="color: {{ $saldo >= 0 ? '#22c55e' : '#ef4444' }}; font-weight: bold; font-size: 14px;">
                    Rp {{ number_format($saldo, 0, ',', '.') }}
                </td>
            </tr>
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

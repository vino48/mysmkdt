<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Buku Kas Umum - {{ $bulan }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Times New Roman', serif; font-size: 10px; color: #333; }
        .page { padding: 12mm 15mm; }
        .kop { text-align: center; border-bottom: 3px double #333; padding-bottom: 6px; margin-bottom: 12px; }
        .kop .yayasan { font-size: 9px; font-weight: bold; text-transform: uppercase; letter-spacing: 2px; }
        .kop .sekolah { font-size: 14px; font-weight: bold; text-transform: uppercase; }
        .kop .alamat { font-size: 8px; color: #555; }
        .title { text-align: center; font-size: 12px; font-weight: bold; text-transform: uppercase; text-decoration: underline; margin: 8px 0 3px; }
        .subtitle { text-align: center; font-size: 10px; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #999; padding: 3px 5px; font-size: 9px; }
        th { background: #e8e8e8; font-weight: bold; text-align: center; }
        .right { text-align: right; }
        .bold { font-weight: bold; }
        .footer { margin-top: 15px; text-align: right; font-size: 10px; }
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

        <div class="title">Buku Kas Umum (BKU)</div>
        <div class="subtitle">Periode: {{ \Carbon\Carbon::parse($bulan)->translatedFormat('F Y') }}</div>

        <table>
            <thead>
                <tr>
                    <th style="width:4%">No</th>
                    <th style="width:10%">Tanggal</th>
                    <th style="width:12%">Kode</th>
                    <th style="width:8%">No. Bukti</th>
                    <th style="width:30%">Uraian</th>
                    <th style="width:12%">Debit (Rp)</th>
                    <th style="width:12%">Kredit (Rp)</th>
                    <th style="width:12%">Saldo (Rp)</th>
                </tr>
            </thead>
            <tbody>
                <tr class="bold" style="background: #f5f5f5;">
                    <td colspan="5" style="text-align: center;">Saldo Awal</td>
                    <td class="right">-</td>
                    <td class="right">-</td>
                    <td class="right bold">{{ number_format($saldoAwal, 0, ',', '.') }}</td>
                </tr>
                @php $runningSaldo = $saldoAwal; @endphp
                @foreach($transaksi as $i => $trx)
                @php $runningSaldo = $trx->jenis === 'masuk' ? $runningSaldo + $trx->jumlah : $runningSaldo - $trx->jumlah; @endphp
                <tr>
                    <td style="text-align:center">{{ $i + 1 }}</td>
                    <td>{{ $trx->tanggal?->format('d/m/Y') }}</td>
                    <td>{{ $trx->kode_transaksi }}</td>
                    <td>{{ $trx->no_bukti ?? '-' }}</td>
                    <td>{{ $trx->uraian }}</td>
                    <td class="right">{{ $trx->jenis === 'masuk' ? number_format($trx->jumlah, 0, ',', '.') : '-' }}</td>
                    <td class="right">{{ $trx->jenis === 'keluar' ? number_format($trx->jumlah, 0, ',', '.') : '-' }}</td>
                    <td class="right">{{ number_format($runningSaldo, 0, ',', '.') }}</td>
                </tr>
                @endforeach
                <tr class="bold" style="background: #e8e8e8;">
                    <td colspan="5" style="text-align: center;">TOTAL</td>
                    <td class="right">{{ number_format($transaksi->where('jenis', 'masuk')->sum('jumlah'), 0, ',', '.') }}</td>
                    <td class="right">{{ number_format($transaksi->where('jenis', 'keluar')->sum('jumlah'), 0, ',', '.') }}</td>
                    <td class="right">{{ number_format($runningSaldo, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        <div class="footer">
            <p>{{ $kop['alamat_sekolah'] ?? '' }}, {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d F Y') }}</p>
            <p>Bendahara,</p>
            <div class="ttd">________________________</div>
            <p>NIP. ________________________</p>
        </div>
    </div>
</body>
</html>

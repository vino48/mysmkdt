<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan RKAS - {{ $tahun }}</title>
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
        th { background: #e8e8e8; font-weight: bold; text-align: center; font-size: 8px; }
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

        <div class="title">Rencana Kegiatan dan Anggaran Sekolah (RKAS)</div>
        <div class="subtitle">Tahun Anggaran {{ $tahun }}</div>

        <table>
            <thead>
                <tr>
                    <th style="width:4%">No</th>
                    <th style="width:10%">Kode</th>
                    <th style="width:22%">Nama Kegiatan</th>
                    <th style="width:12%">Program</th>
                    <th style="width:8%">Sumber</th>
                    <th style="width:12%">Anggaran (Rp)</th>
                    <th style="width:12%">Realisasi (Rp)</th>
                    <th style="width:12%">Sisa (Rp)</th>
                    <th style="width:5%">%</th>
                    <th style="width:6%">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $i => $item)
                <tr>
                    <td style="text-align:center">{{ $i + 1 }}</td>
                    <td>{{ $item->kode_rkas }}</td>
                    <td>{{ $item->nama_kegiatan }}</td>
                    <td>{{ $item->program ?? '-' }}</td>
                    <td style="text-align:center">{{ $item->sumber_dana }}</td>
                    <td class="right">{{ number_format($item->anggaran, 0, ',', '.') }}</td>
                    <td class="right">{{ number_format($item->realisasi, 0, ',', '.') }}</td>
                    <td class="right">{{ number_format($item->sisa, 0, ',', '.') }}</td>
                    <td style="text-align:center">{{ $item->persentaseRealisasi() }}%</td>
                    <td style="text-align:center">{{ ucfirst($item->status) }}</td>
                </tr>
                @endforeach
                <tr class="bold" style="background: #e8e8e8;">
                    <td colspan="5" style="text-align: center;">TOTAL</td>
                    <td class="right">{{ number_format($items->sum('anggaran'), 0, ',', '.') }}</td>
                    <td class="right">{{ number_format($items->sum('realisasi'), 0, ',', '.') }}</td>
                    <td class="right">{{ number_format($items->sum('sisa'), 0, ',', '.') }}</td>
                    <td colspan="2"></td>
                </tr>
            </tbody>
        </table>

        <div class="footer">
            <div style="display: flex; justify-content: space-between;">
                <div style="text-align: center; width: 40%;">
                    <p>Mengetahui,</p>
                    <p>Komite Sekolah</p>
                    <div class="ttd">________________________</div>
                </div>
                <div style="text-align: center; width: 40%;">
                    <p>{{ $kop['alamat_sekolah'] ?? '' }}, {{ now()->translatedFormat('d F Y') }}</p>
                    <p>Kepala Sekolah,</p>
                    <div class="ttd">________________________</div>
                    <p>NIP. ________________________</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

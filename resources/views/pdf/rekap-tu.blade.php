<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Rekap Administrasi TU - {{ $bulan }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Times New Roman', serif; font-size: 11px; color: #333; }
        .page { padding: 15mm 20mm; }
        
        /* KOP */
        .kop { text-align: center; border-bottom: 3px double #333; padding-bottom: 8px; margin-bottom: 15px; }
        .kop .yayasan { font-size: 10px; font-weight: bold; text-transform: uppercase; letter-spacing: 2px; }
        .kop .sekolah { font-size: 16px; font-weight: bold; text-transform: uppercase; margin: 2px 0; }
        .kop .alamat { font-size: 9px; color: #555; }
        .kop .npsn { font-size: 8px; color: #777; margin-top: 3px; }
        
        .title { text-align: center; font-size: 13px; font-weight: bold; text-transform: uppercase; margin: 15px 0 5px; text-decoration: underline; }
        .subtitle { text-align: center; font-size: 10px; color: #555; margin-bottom: 15px; }
        
        .section-title { font-size: 11px; font-weight: bold; background: #f0f0f0; padding: 5px 8px; margin: 12px 0 5px; border-left: 3px solid #033E8C; }
        
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        th, td { border: 1px solid #ccc; padding: 4px 6px; text-align: left; font-size: 9px; }
        th { background: #f5f5f5; font-weight: bold; text-transform: uppercase; font-size: 8px; }
        tr:nth-child(even) { background: #fafafa; }
        
        .summary { margin: 15px 0; }
        .summary-item { display: inline-block; width: 24%; text-align: center; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        .summary-item .number { font-size: 18px; font-weight: bold; color: #033E8C; }
        .summary-item .label { font-size: 8px; color: #777; text-transform: uppercase; }
        
        .footer { margin-top: 20px; text-align: right; font-size: 10px; }
        .footer .ttd { margin-top: 50px; font-weight: bold; text-decoration: underline; }
    </style>
</head>
<body>
    <div class="page">
        <!-- KOP -->
        <div class="kop">
            <div class="yayasan">{{ $kop['nama_yayasan'] ?? 'YAYASAN PENDIDIKAN' }}</div>
            <div class="sekolah">{{ $kop['nama_sekolah'] ?? 'SMK' }}</div>
            <div class="alamat">{{ $kop['alamat_sekolah'] ?? '' }}</div>
            <div class="alamat">Telp: {{ $kop['telp_sekolah'] ?? '-' }} | Email: {{ $kop['email_sekolah'] ?? '-' }} | {{ $kop['website_sekolah'] ?? '' }}</div>
            <div class="npsn">NPSN: {{ $kop['npsn'] ?? '-' }} | NSS: {{ $kop['nss'] ?? '-' }}</div>
        </div>

        <div class="title">Rekapitulasi Administrasi Tata Usaha</div>
        <div class="subtitle">Periode: {{ \Carbon\Carbon::parse($bulan)->translatedFormat('F Y') }}</div>

        <!-- Summary -->
        <table style="border: none; margin-bottom: 15px;">
            <tr style="border: none;">
                <td style="border: 1px solid #ddd; text-align: center; padding: 8px; width: 25%;">
                    <div style="font-size: 18px; font-weight: bold; color: #033E8C;">{{ $suratKeluar->count() }}</div>
                    <div style="font-size: 8px; color: #777;">SURAT KELUAR</div>
                </td>
                <td style="border: 1px solid #ddd; text-align: center; padding: 8px; width: 25%;">
                    <div style="font-size: 18px; font-weight: bold; color: #033E8C;">{{ $suratMasuk->count() }}</div>
                    <div style="font-size: 8px; color: #777;">SURAT MASUK</div>
                </td>
                <td style="border: 1px solid #ddd; text-align: center; padding: 8px; width: 25%;">
                    <div style="font-size: 18px; font-weight: bold; color: #033E8C;">{{ $suratKeluar->count() + $suratMasuk->count() }}</div>
                    <div style="font-size: 8px; color: #777;">TOTAL SURAT</div>
                </td>
                <td style="border: 1px solid #ddd; text-align: center; padding: 8px; width: 25%;">
                    <div style="font-size: 18px; font-weight: bold; color: #033E8C;">{{ \Carbon\Carbon::parse($bulan)->translatedFormat('F Y') }}</div>
                    <div style="font-size: 8px; color: #777;">PERIODE</div>
                </td>
            </tr>
        </table>

        <!-- Surat Keluar -->
        <div class="section-title">A. Surat Keluar</div>
        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 20%;">Nomor Surat</th>
                    <th style="width: 12%;">Tanggal</th>
                    <th style="width: 30%;">Perihal</th>
                    <th style="width: 20%;">Tujuan</th>
                    <th style="width: 8%;">Sifat</th>
                </tr>
            </thead>
            <tbody>
                @forelse($suratKeluar as $i => $sk)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $sk->nomor_surat }}</td>
                    <td>{{ $sk->tanggal_surat?->format('d/m/Y') }}</td>
                    <td>{{ $sk->perihal }}</td>
                    <td>{{ $sk->tujuan }}</td>
                    <td>{{ ucfirst($sk->sifat) }}</td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align: center; color: #999;">Tidak ada data</td></tr>
                @endforelse
            </tbody>
        </table>

        <!-- Surat Masuk -->
        <div class="section-title">B. Surat Masuk</div>
        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 12%;">No. Agenda</th>
                    <th style="width: 15%;">No. Surat</th>
                    <th style="width: 10%;">Tgl Diterima</th>
                    <th style="width: 18%;">Asal Surat</th>
                    <th style="width: 30%;">Perihal</th>
                    <th style="width: 10%;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($suratMasuk as $i => $sm)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $sm->nomor_agenda }}</td>
                    <td>{{ $sm->nomor_surat_masuk }}</td>
                    <td>{{ $sm->tanggal_diterima?->format('d/m/Y') }}</td>
                    <td>{{ $sm->asal_surat }}</td>
                    <td>{{ $sm->perihal }}</td>
                    <td>{{ ucfirst(str_replace('_', ' ', $sm->status ?? 'diterima')) }}</td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align: center; color: #999;">Tidak ada data</td></tr>
                @endforelse
            </tbody>
        </table>

        <!-- Footer TTD -->
        <div class="footer">
            <p>{{ $kop['alamat_sekolah'] ?? '' }}, {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d F Y') }}</p>
            <p>Kepala Tata Usaha,</p>
            <div class="ttd">________________________</div>
            <p>NIP. ________________________</p>
        </div>
    </div>
</body>
</html>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ $suratKeluar->nomor_surat }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Times New Roman', serif; font-size: 12px; color: #333; line-height: 1.6; }
        .page { padding: 20mm 25mm; }
        
        /* KOP */
        .kop { text-align: center; border-bottom: 3px double #333; padding-bottom: 10px; margin-bottom: 20px; }
        .kop .yayasan { font-size: 11px; font-weight: bold; text-transform: uppercase; letter-spacing: 3px; }
        .kop .sekolah { font-size: 18px; font-weight: bold; text-transform: uppercase; margin: 3px 0; }
        .kop .alamat { font-size: 10px; color: #555; }
        .kop .npsn { font-size: 9px; color: #777; margin-top: 3px; }
        
        /* Header Surat */
        .surat-header { margin-bottom: 20px; }
        .surat-header table { width: 100%; }
        .surat-header td { padding: 2px 0; font-size: 12px; vertical-align: top; }
        .surat-header .label { width: 120px; }
        .surat-header .separator { width: 15px; text-align: center; }
        
        .perihal { font-weight: bold; }
        .tujuan { margin: 15px 0; }
        
        .isi-surat { text-align: justify; margin: 15px 0; line-height: 1.8; }
        
        .ttd-section { margin-top: 30px; float: right; text-align: center; width: 250px; }
        .ttd-section .jabatan { font-size: 11px; }
        .ttd-section .nama { font-weight: bold; text-decoration: underline; margin-top: 60px; font-size: 12px; }
        .ttd-section .nip { font-size: 10px; }
        
        .qr-section { margin-top: 20px; clear: both; padding-top: 15px; border-top: 1px solid #eee; }
        .qr-section p { font-size: 8px; color: #999; }
    </style>
</head>
<body>
    <div class="page">
        @php
            $kop = \App\Models\TuSetting::getGroup('kop');
        @endphp
        
        <!-- KOP -->
        <div class="kop">
            <div class="yayasan">{{ $kop['nama_yayasan'] ?? 'YAYASAN PENDIDIKAN' }}</div>
            <div class="sekolah">{{ $kop['nama_sekolah'] ?? 'SMK' }}</div>
            <div class="alamat">{{ $kop['alamat_sekolah'] ?? '' }}</div>
            <div class="alamat">Telp: {{ $kop['telp_sekolah'] ?? '-' }} | Email: {{ $kop['email_sekolah'] ?? '-' }}</div>
            <div class="npsn">NPSN: {{ $kop['npsn'] ?? '-' }} | NSS: {{ $kop['nss'] ?? '-' }}</div>
        </div>

        <!-- Header Surat -->
        <div class="surat-header">
            <table>
                <tr>
                    <td class="label">Nomor</td>
                    <td class="separator">:</td>
                    <td><strong>{{ $suratKeluar->nomor_surat }}</strong></td>
                </tr>
                <tr>
                    <td class="label">Lampiran</td>
                    <td class="separator">:</td>
                    <td>{{ $suratKeluar->lampiran ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Perihal</td>
                    <td class="separator">:</td>
                    <td class="perihal">{{ $suratKeluar->perihal }}</td>
                </tr>
            </table>
        </div>

        <!-- Tujuan -->
        <div class="tujuan">
            <p>Kepada Yth.</p>
            <p><strong>{{ $suratKeluar->tujuan }}</strong></p>
            <p>di Tempat</p>
        </div>

        <!-- Salam Pembuka -->
        <p><em>Assalamu'alaikum Wr. Wb.</em></p>

        <!-- Isi Surat -->
        <div class="isi-surat">
            {!! nl2br(e($suratKeluar->isi_surat)) !!}
        </div>

        <!-- Salam Penutup -->
        <p><em>Wassalamu'alaikum Wr. Wb.</em></p>

        <!-- TTD -->
        <div class="ttd-section">
            <p>{{ $kop['alamat_sekolah'] ?? '' }}, {{ $suratKeluar->tanggal_surat?->translatedFormat('d F Y') }}</p>
            <p class="jabatan">{{ $suratKeluar->jabatan_penandatangan ?? 'Kepala Sekolah' }},</p>
            <p class="nama">{{ $suratKeluar->penandatangan?->nama_lengkap ?? '________________________' }}</p>
            <p class="nip">NIP. {{ $suratKeluar->penandatangan?->nip ?? '________________________' }}</p>
        </div>

        <!-- QR Code -->
        @if($suratKeluar->qr_code)
        <div class="qr-section">
            <p>Dokumen ini diverifikasi secara digital.</p>
            <p>Kode verifikasi: {{ $suratKeluar->qr_code }}</p>
        </div>
        @endif
    </div>
</body>
</html>

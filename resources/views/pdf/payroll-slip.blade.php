<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Slip Gaji — {{ $record->user->nama_lengkap }}</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #333; }
        .header { text-align: center; margin-bottom: 15px; border-bottom: 2px solid #033E8C; padding-bottom: 10px; }
        .header h1 { font-size: 14px; margin: 0; color: #033E8C; }
        .header p { margin: 2px 0; color: #666; font-size: 9px; }
        .slip-title { text-align: center; font-size: 12px; font-weight: bold; margin: 15px 0; text-transform: uppercase; }
        .info-table { width: 100%; border: none; margin-bottom: 15px; }
        .info-table td { border: none; padding: 2px 5px; font-size: 10px; }
        .info-table .label { font-weight: bold; width: 130px; }
        .detail-table { width: 100%; border-collapse: collapse; margin: 10px 0; }
        .detail-table th, .detail-table td { border: 1px solid #ddd; padding: 5px 8px; font-size: 10px; }
        .detail-table th { background: #f8f9fa; text-align: left; }
        .text-right { text-align: right; }
        .total-row { font-weight: bold; background: #f0f4ff; }
        .footer { margin-top: 30px; font-size: 9px; color: #666; text-align: center; border-top: 1px solid #ddd; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>SMK DARUT TAQWA PURWOSARI</h1>
        <p>Jl. Raya Purwosari, Pasuruan, Jawa Timur</p>
    </div>

    <div class="slip-title">Slip Gaji Periode {{ \Carbon\Carbon::parse($record->periode . '-01')->translatedFormat('F Y') }}</div>

    <table class="info-table">
        <tr><td class="label">Nama</td><td>: {{ $record->user->nama_lengkap }}</td></tr>
        <tr><td class="label">NIP</td><td>: {{ $record->user->nip ?? '-' }}</td></tr>
        <tr><td class="label">Jabatan</td><td>: {{ $record->user->jabatan ?? '-' }}</td></tr>
        <tr><td class="label">Status</td><td>: {{ $record->user->status_kepegawaian ?? '-' }}</td></tr>
    </table>

    <table class="info-table">
        <tr><td class="label">Beban Jam Mengajar</td><td>: {{ $record->beban_jam_mengajar ?? 0 }} JP/minggu</td></tr>
        <tr><td class="label">Tarif Per Jam</td><td>: Rp {{ number_format($record->tarif_per_jam ?? 0, 0, ',', '.') }}</td></tr>
        <tr><td class="label">Hari Hadir</td><td>: {{ $record->hari_hadir ?? 0 }} / {{ $record->hari_kerja ?? 0 }} hari</td></tr>
    </table>

    <table class="detail-table">
        <thead>
            <tr><th colspan="2">PENDAPATAN</th></tr>
        </thead>
        <tbody>
            <tr><td>Honor Mengajar ({{ $record->beban_jam_mengajar ?? 0 }} JP × Rp {{ number_format($record->tarif_per_jam ?? 0, 0, ',', '.') }})</td><td class="text-right">Rp {{ number_format($record->total_honor_mengajar ?? 0, 0, ',', '.') }}</td></tr>
            @if($record->tunjangan && is_array($record->tunjangan))
                @foreach($record->tunjangan as $nama => $nominal)
                <tr><td>{{ $nama }}</td><td class="text-right">Rp {{ number_format($nominal, 0, ',', '.') }}</td></tr>
                @endforeach
            @endif
            <tr class="total-row"><td>Total Pendapatan</td><td class="text-right">Rp {{ number_format(($record->total_honor_mengajar ?? 0) + $record->total_tunjangan, 0, ',', '.') }}</td></tr>
        </tbody>
    </table>

    <table class="detail-table">
        <thead>
            <tr><th colspan="2">POTONGAN</th></tr>
        </thead>
        <tbody>
            @if($record->potongan && is_array($record->potongan))
                @foreach($record->potongan as $nama => $nominal)
                <tr><td>{{ $nama }}</td><td class="text-right">Rp {{ number_format($nominal, 0, ',', '.') }}</td></tr>
                @endforeach
            @endif
            <tr class="total-row"><td>Total Potongan</td><td class="text-right">Rp {{ number_format($record->total_potongan, 0, ',', '.') }}</td></tr>
        </tbody>
    </table>

    <table class="detail-table">
        <tbody>
            <tr class="total-row" style="background: #d1fae5;"><td><strong>GAJI BERSIH (Take Home Pay)</strong></td><td class="text-right"><strong>Rp {{ number_format($record->gaji_bersih, 0, ',', '.') }}</strong></td></tr>
        </tbody>
    </table>

    <div style="margin-top: 30px;">
        <table style="width: 100%; border: none;">
            <tr>
                <td style="border: none; width: 50%; text-align: center;">
                    <p>Diterima oleh,</p><br><br><br>
                    <p style="font-weight: bold;">{{ $record->user->nama_lengkap }}</p>
                </td>
                <td style="border: none; width: 50%; text-align: center;">
                    <p>Purwosari, {{ $record->tanggal_bayar?->translatedFormat('d F Y') ?? now()->translatedFormat('d F Y') }}</p>
                    <p>Bendahara,</p><br><br><br>
                    <p>_________________________</p>
                </td>
            </tr>
        </table>
    </div>

    <div class="footer">
        <p>Dokumen ini dicetak secara otomatis oleh sistem SIAKAD SMK Darut Taqwa Purwosari</p>
    </div>
</body>
</html>

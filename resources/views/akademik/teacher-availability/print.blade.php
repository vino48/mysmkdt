<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Kesanggupan Mengajar - {{ $availability->teacher->nama_lengkap }}</title>
    <style>
        body { font-family: 'Times New Roman', serif; font-size: 12pt; margin: 2cm; line-height: 1.6; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 3px double #000; padding-bottom: 15px; }
        .header h2 { margin: 0; font-size: 14pt; }
        .header h3 { margin: 5px 0; font-size: 12pt; font-weight: normal; }
        .title { text-align: center; margin: 30px 0; }
        .title h2 { text-decoration: underline; margin: 0; }
        .content { margin: 20px 0; }
        .content p { margin: 8px 0; text-align: justify; }
        table { width: 100%; border-collapse: collapse; margin: 15px 0; }
        table th, table td { border: 1px solid #000; padding: 6px 10px; text-align: center; font-size: 11pt; }
        table th { background: #f0f0f0; font-weight: bold; }
        .available { color: green; font-weight: bold; }
        .not-available { color: red; }
        .signature { margin-top: 50px; display: flex; justify-content: space-between; }
        .signature-box { text-align: center; width: 45%; }
        .signature-line { margin-top: 60px; border-bottom: 1px solid #000; }
        @media print { body { margin: 1.5cm; } }
    </style>
</head>
<body>
    {{-- Header Sekolah --}}
    <div class="header">
        <h2>SMK DARUT TAQWA</h2>
        <h3>SURAT PERNYATAAN KESANGGUPAN MENGAJAR</h3>
        <p style="font-size: 10pt; margin: 0;">Tahun Ajaran {{ $availability->academicYear->tahun_ajaran }} - Semester {{ $availability->academicYear->semester }}</p>
    </div>

    {{-- Nomor Surat --}}
    <p style="text-align: right; font-size: 10pt;">No: ........./SKM/{{ date('m/Y') }}</p>

    {{-- Title --}}
    <div class="title">
        <h2>SURAT PERNYATAAN KESANGGUPAN MENGAJAR</h2>
    </div>

    {{-- Content --}}
    <div class="content">
        <p>Yang bertanda tangan di bawah ini:</p>
        <table style="border: none; width: 60%; margin-left: 30px;">
            <tr style="border: none;">
                <td style="border: none; text-align: left; padding: 3px;">Nama</td>
                <td style="border: none; text-align: left; padding: 3px;">: {{ $availability->teacher->nama_lengkap }}</td>
            </tr>
            <tr style="border: none;">
                <td style="border: none; text-align: left; padding: 3px;">ID Kepegawaian</td>
                <td style="border: none; text-align: left; padding: 3px;">: {{ $availability->teacher->id_kepegawaian }}</td>
            </tr>
            <tr style="border: none;">
                <td style="border: none; text-align: left; padding: 3px;">Kode Guru</td>
                <td style="border: none; text-align: left; padding: 3px;">: {{ $availability->teacher->kode_guru ?? '-' }}</td>
            </tr>
            <tr style="border: none;">
                <td style="border: none; text-align: left; padding: 3px;">Jabatan</td>
                <td style="border: none; text-align: left; padding: 3px;">: {{ $availability->teacher->jabatan ?? 'Guru' }}</td>
            </tr>
        </table>

        <p>Dengan ini menyatakan <strong>BERSEDIA</strong> untuk mengajar pada hari dan jam sebagai berikut:</p>

        {{-- Tabel Ketersediaan --}}
        @php
            $slots = [1 => '07:00-07:40', 2 => '07:40-08:20', 3 => '08:20-09:00', 4 => '09:00-09:40',
                      5 => '10:00-10:40', 6 => '10:40-11:20', 7 => '11:50-12:30', 8 => '12:30-13:10'];
        @endphp

        <table>
            <thead>
                <tr>
                    <th>Hari</th>
                    <th>Status</th>
                    <th>Jam Bersedia</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($availability->details->sortBy('day_of_week') as $detail)
                    <tr>
                        <td style="text-align: left; font-weight: bold;">{{ $detail->day_name }}</td>
                        <td class="{{ $detail->is_available ? 'available' : 'not-available' }}">
                            {{ $detail->is_available ? 'BERSEDIA' : 'TIDAK' }}
                        </td>
                        <td style="text-align: left; font-size: 10pt;">
                            @if($detail->is_available)
                                {{ $detail->formatted_slots }}
                            @else
                                -
                            @endif
                        </td>
                        <td style="text-align: left; font-size: 10pt;">
                            {{ $detail->alasan ?? '-' }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <p><strong>Total hari bersedia: {{ $availability->total_days_available }} hari</strong> (dari 6 hari kerja)</p>

        @if($availability->catatan_guru)
            <p><strong>Catatan:</strong> {{ $availability->catatan_guru }}</p>
        @endif

        <p>Demikian surat pernyataan ini saya buat dengan sebenar-benarnya untuk dapat dipergunakan sebagaimana mestinya.</p>
    </div>

    {{-- Signature --}}
    <div style="display: flex; justify-content: space-between; margin-top: 40px;">
        <div style="width: 45%; text-align: center;">
            <p>Mengetahui,<br>Waka Kurikulum</p>
            <div style="height: 60px;"></div>
            <p style="border-bottom: 1px solid #000; display: inline-block; padding: 0 20px;">
                {{ $availability->approver?->nama_lengkap ?? '.........................' }}
            </p>
        </div>
        <div style="width: 45%; text-align: center;">
            <p>{{ now()->locale('id')->isoFormat('D MMMM Y') }}<br>Yang Menyatakan,</p>
            <div style="height: 60px;"></div>
            <p style="border-bottom: 1px solid #000; display: inline-block; padding: 0 20px;">
                {{ $availability->teacher->nama_lengkap }}
            </p>
        </div>
    </div>

    <script>window.onload = function() { window.print(); }</script>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Jadwal Pelajaran {{ $tingkat ? 'Kelas ' . ($tingkat == 10 ? 'X' : ($tingkat == 11 ? 'XI' : 'XII')) : 'Lengkap' }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 7pt; margin: 0.5cm; }
        .header { text-align: center; margin-bottom: 10px; }
        .header h2 { margin: 0; font-size: 12pt; }
        .header h3 { margin: 3px 0; font-size: 10pt; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 2px 3px; text-align: center; font-size: 7pt; }
        th { background: #D9E1F2; font-weight: bold; font-size: 6pt; }
        .day-header { background: #4472C4; color: white; font-weight: bold; text-align: left; font-size: 8pt; }
        .break-row { background: #FFF2CC; font-style: italic; font-size: 6pt; }
        .special { background: #E2EFDA; font-weight: bold; font-size: 6pt; }
        .time-col { font-size: 6pt; white-space: nowrap; }
        @media print { body { margin: 0.3cm; } @page { size: A3 landscape; } }
    </style>
</head>
<body>
    <div class="header">
        <h2>SMK DARUT TAQWA</h2>
        <h3>JADWAL PELAJARAN {{ $tingkat ? 'KELAS ' . ($tingkat == 10 ? 'X' : ($tingkat == 11 ? 'XI' : 'XII')) : 'LENGKAP' }}</h3>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 50px;">HARI</th>
                <th style="width: 25px;">JP</th>
                <th style="width: 70px;">WAKTU</th>
                @foreach($data['classes'] as $class)
                    <th>{{ $class->nama_kelas }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @php $prevDay = ''; @endphp
            @foreach($data['matrix'] as $row)
                @if($row['hari'] !== $prevDay)
                    <tr class="day-header">
                        <td colspan="{{ 3 + count($data['classes']) }}" style="text-align: left; padding-left: 5px;">
                            {{ $row['hari'] }}
                        </td>
                    </tr>
                    @php $prevDay = $row['hari']; @endphp
                @endif
                <tr>
                    <td></td>
                    <td>{{ $row['jam_ke'] }}</td>
                    <td class="time-col">{{ $row['durasi'] }}</td>
                    @foreach($data['classes'] as $class)
                        @php $cell = $row['kelas'][$class->id] ?? null; @endphp
                        @if($row['is_special'])
                            <td class="special">{{ substr($row['special_label'], 0, 3) }}</td>
                        @elseif($cell && $cell['kode_guru'])
                            <td title="{{ $cell['nama_guru'] }} - {{ $cell['mapel'] }}">
                                {{ $cell['kode_guru'] }}
                            </td>
                        @else
                            <td style="color: #ccc;">-</td>
                        @endif
                    @endforeach
                </tr>
                {{-- Istirahat setelah JP 4 --}}
                @if($row['jam_ke'] == 4)
                    <tr class="break-row">
                        <td></td><td></td><td class="time-col">09:40-10:00</td>
                        <td colspan="{{ count($data['classes']) }}">ISTIRAHAT</td>
                    </tr>
                @endif
                {{-- Sholat setelah JP 6 (kecuali Selasa) --}}
                @if($row['jam_ke'] == 6 && $row['hari'] != 'SELASA')
                    <tr class="break-row">
                        <td></td><td></td><td class="time-col">11:20-11:50</td>
                        <td colspan="{{ count($data['classes']) }}">SHOLAT</td>
                    </tr>
                @endif
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 10px; font-size: 7pt; color: #666;">
        <p>Keterangan: Angka = Kode Guru | REL = Religi/Disiplin | KEA = Keagamaan | 1 JP = 40 menit</p>
        <p>Dicetak: {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <script>window.onload = function() { window.print(); }</script>
</body>
</html>

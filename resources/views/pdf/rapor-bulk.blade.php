<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rapor Kelas</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #333; }
        .header { text-align: center; margin-bottom: 15px; border-bottom: 3px double #033E8C; padding-bottom: 10px; }
        .header h1 { font-size: 14px; margin: 0; color: #033E8C; }
        .header h2 { font-size: 12px; margin: 5px 0 0; }
        .header p { margin: 2px 0; color: #666; font-size: 9px; }
        .student-info { margin-bottom: 15px; }
        .student-info table { border: none; width: 60%; }
        .student-info td { border: none; padding: 2px 5px; font-size: 10px; }
        .student-info .label { font-weight: bold; width: 120px; }
        .scores-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .scores-table th, .scores-table td { border: 1px solid #ddd; padding: 5px 8px; }
        .scores-table th { background: #f8f9fa; font-size: 9px; text-transform: uppercase; text-align: center; }
        .scores-table td { font-size: 9px; }
        .text-center { text-align: center; }
        .text-red { color: #dc2626; }
        .text-green { color: #16a34a; }
        .kategori-header { background: #f0f4ff; font-weight: bold; }
        .footer { margin-top: 30px; font-size: 9px; }
        .sign-box { text-align: center; width: 200px; display: inline-block; }
        .page-break { page-break-after: always; }
    </style>
</head>
<body>
    @foreach($students as $studentIndex => $student)
    @php
        $scores = $allScores->get($student->id, collect())->groupBy('subject_id');
    @endphp

    <div class="header">
        <h1>SMK DARUT TAQWA PURWOSARI</h1>
        <p>Jl. Raya Purwosari, Pasuruan, Jawa Timur</p>
        <h2>LAPORAN HASIL BELAJAR PESERTA DIDIK</h2>
        <p>Tahun Ajaran {{ $academicYear?->tahun_ajaran }} — Semester {{ $academicYear?->semester }}</p>
    </div>

    <div class="student-info">
        <table>
            <tr><td class="label">Nama Siswa</td><td>: {{ $student->nama_lengkap }}</td></tr>
            <tr><td class="label">NIS / NISN</td><td>: {{ $student->nis }} / {{ $student->nisn ?? '-' }}</td></tr>
            <tr><td class="label">Kelas</td><td>: {{ $student->classRoom->nama_kelas ?? '-' }}</td></tr>
            <tr><td class="label">Kompetensi</td><td>: {{ $student->classRoom->competencySkill->nama_kompetensi ?? '-' }}</td></tr>
        </table>
    </div>

    <table class="scores-table">
        <thead>
            <tr>
                <th style="width: 30px;">No</th>
                <th style="text-align: left;">Mata Pelajaran</th>
                <th style="width: 50px;">KKM</th>
                <th style="width: 50px;">Tugas</th>
                <th style="width: 50px;">UTS</th>
                <th style="width: 50px;">UAS</th>
                <th style="width: 50px;">Praktik</th>
                <th style="width: 50px;">Rata²</th>
                <th style="width: 40px;">Predikat</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; $prevKategori = ''; @endphp
            @foreach($subjects as $subject)
                @if($subject->kategori != $prevKategori)
                <tr>
                    <td colspan="9" class="kategori-header">{{ strtoupper($subject->kategori) }}</td>
                </tr>
                @php $prevKategori = $subject->kategori; @endphp
                @endif

                @php
                    $subjectScores = $scores->get($subject->id, collect());
                    $tugas = $subjectScores->where('jenis_penilaian', 'tugas')->first();
                    $uts = $subjectScores->where('jenis_penilaian', 'uts')->first();
                    $uas = $subjectScores->where('jenis_penilaian', 'uas')->first();
                    $praktik = $subjectScores->where('jenis_penilaian', 'praktik')->first();
                    $nilaiArr = array_filter([$tugas?->nilai, $uts?->nilai, $uas?->nilai, $praktik?->nilai]);
                    $rata = count($nilaiArr) ? round(array_sum($nilaiArr) / count($nilaiArr), 1) : null;
                    $predikat = $rata ? ($rata >= 90 ? 'A' : ($rata >= 80 ? 'B' : ($rata >= 70 ? 'C' : 'D'))) : '-';
                    $belowKkm = $rata && $rata < $subject->kkm;
                @endphp

                <tr>
                    <td class="text-center">{{ $no++ }}</td>
                    <td>{{ $subject->nama_mapel }}</td>
                    <td class="text-center">{{ $subject->kkm }}</td>
                    <td class="text-center">{{ $tugas?->nilai ?? '-' }}</td>
                    <td class="text-center">{{ $uts?->nilai ?? '-' }}</td>
                    <td class="text-center">{{ $uas?->nilai ?? '-' }}</td>
                    <td class="text-center">{{ $praktik?->nilai ?? '-' }}</td>
                    <td class="text-center {{ $belowKkm ? 'text-red' : 'text-green' }}">{{ $rata ?? '-' }}</td>
                    <td class="text-center">{{ $predikat }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <table style="width: 100%; border: none;">
            <tr>
                <td style="border: none; width: 50%; vertical-align: top;">
                    <p><strong>Catatan Wali Kelas:</strong></p>
                    <p style="border-bottom: 1px dotted #999; height: 30px;"></p>
                </td>
                <td style="border: none; width: 50%; text-align: center; vertical-align: top;">
                    <p>Purwosari, {{ now()->translatedFormat('d F Y') }}</p>
                    <p>Wali Kelas,</p>
                    <br><br><br>
                    <p style="border-bottom: 1px solid #333; display: inline-block; width: 150px;"></p>
                    <p>NIP. ........................</p>
                </td>
            </tr>
        </table>
    </div>

    @if(!$loop->last)
    <div class="page-break"></div>
    @endif
    @endforeach
</body>
</html>

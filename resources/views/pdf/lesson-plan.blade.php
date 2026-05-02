<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Modul Ajar — {{ $lessonPlan->judul_modul }}</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #333; line-height: 1.6; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 3px double #033E8C; padding-bottom: 10px; }
        .header h1 { font-size: 14px; margin: 0; color: #033E8C; }
        .header h2 { font-size: 12px; margin: 5px 0 0; }
        .header p { margin: 2px 0; color: #666; font-size: 9px; }
        .info-table { width: 100%; border: none; margin-bottom: 15px; }
        .info-table td { border: none; padding: 3px 8px; font-size: 10px; vertical-align: top; }
        .info-table .label { font-weight: bold; width: 160px; background: #f8f9fa; }
        .section { margin-bottom: 12px; }
        .section h3 { font-size: 11px; font-weight: bold; color: #033E8C; margin: 0 0 5px; padding: 4px 8px; background: #f0f4ff; border-left: 3px solid #033E8C; }
        .section .content { padding: 5px 8px; font-size: 10px; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 4px; font-size: 9px; font-weight: bold; }
        .badge-draft { background: #fef3c7; color: #92400e; }
        .badge-final { background: #d1fae5; color: #065f46; }
    </style>
</head>
<body>
    <div class="header">
        <h1>SMK DARUT TAQWA PURWOSARI</h1>
        <p>Jl. Raya Purwosari, Pasuruan, Jawa Timur</p>
        <h2>MODUL AJAR / RENCANA PELAKSANAAN PEMBELAJARAN</h2>
    </div>

    <table class="info-table">
        <tr><td class="label">Judul Modul</td><td>: {{ $lessonPlan->judul_modul }}</td></tr>
        <tr><td class="label">Guru Pengampu</td><td>: {{ $teacher->nama_lengkap ?? '-' }}</td></tr>
        <tr><td class="label">Mata Pelajaran</td><td>: {{ $lessonPlan->subject->nama_mapel ?? '-' }}</td></tr>
        <tr><td class="label">Kelas</td><td>: {{ $lessonPlan->classRoom->nama_kelas ?? '-' }}</td></tr>
        <tr><td class="label">Tahun Ajaran</td><td>: {{ $lessonPlan->academicYear->tahun_ajaran ?? '-' }} Sem {{ $lessonPlan->academicYear->semester ?? '-' }}</td></tr>
        <tr><td class="label">Fase</td><td>: {{ $lessonPlan->fase ?? '-' }}</td></tr>
        <tr><td class="label">Alokasi Waktu</td><td>: {{ $lessonPlan->alokasi_waktu }} menit</td></tr>
        <tr><td class="label">Status</td><td>: <span class="badge {{ $lessonPlan->status === 'final' ? 'badge-final' : 'badge-draft' }}">{{ strtoupper($lessonPlan->status) }}</span></td></tr>
    </table>

    <div class="section"><h3>Capaian Pembelajaran</h3><div class="content">{!! nl2br(e($lessonPlan->capaian_pembelajaran)) !!}</div></div>
    <div class="section"><h3>Tujuan Pembelajaran</h3><div class="content">{!! nl2br(e($lessonPlan->tujuan_pembelajaran)) !!}</div></div>
    @if($lessonPlan->alur_tujuan_pembelajaran)<div class="section"><h3>Alur Tujuan Pembelajaran</h3><div class="content">{!! nl2br(e($lessonPlan->alur_tujuan_pembelajaran)) !!}</div></div>@endif
    @if($lessonPlan->materi_pembelajaran)<div class="section"><h3>Materi Pembelajaran</h3><div class="content">{!! nl2br(e($lessonPlan->materi_pembelajaran)) !!}</div></div>@endif
    @if($lessonPlan->metode_pembelajaran)<div class="section"><h3>Metode Pembelajaran</h3><div class="content">{!! nl2br(e($lessonPlan->metode_pembelajaran)) !!}</div></div>@endif
    @if($lessonPlan->media_sumber_belajar)<div class="section"><h3>Media & Sumber Belajar</h3><div class="content">{!! nl2br(e($lessonPlan->media_sumber_belajar)) !!}</div></div>@endif
    @if($lessonPlan->langkah_pembelajaran)<div class="section"><h3>Langkah Pembelajaran</h3><div class="content">{!! nl2br(e($lessonPlan->langkah_pembelajaran)) !!}</div></div>@endif
    @if($lessonPlan->asesmen_formatif)<div class="section"><h3>Asesmen Formatif</h3><div class="content">{!! nl2br(e($lessonPlan->asesmen_formatif)) !!}</div></div>@endif
    @if($lessonPlan->asesmen_sumatif)<div class="section"><h3>Asesmen Sumatif</h3><div class="content">{!! nl2br(e($lessonPlan->asesmen_sumatif)) !!}</div></div>@endif
    @if($lessonPlan->profil_pelajar_pancasila)<div class="section"><h3>Profil Pelajar Pancasila</h3><div class="content">{!! nl2br(e($lessonPlan->profil_pelajar_pancasila)) !!}</div></div>@endif
    @if($lessonPlan->diferensiasi)<div class="section"><h3>Diferensiasi</h3><div class="content">{!! nl2br(e($lessonPlan->diferensiasi)) !!}</div></div>@endif

    <div style="margin-top: 40px;">
        <table style="width: 100%; border: none;">
            <tr>
                <td style="border: none; width: 50%;"></td>
                <td style="border: none; width: 50%; text-align: center;">
                    <p>Purwosari, {{ now()->translatedFormat('d F Y') }}</p>
                    <p>Guru Pengampu,</p><br><br><br>
                    <p style="font-weight: bold;">{{ $teacher->nama_lengkap ?? '...' }}</p>
                    <p>NIP. {{ $teacher->nip ?? '...' }}</p>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>

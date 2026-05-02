@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('students.index') }}" class="text-xs text-gray-400 hover:text-[#1d63ed] flex items-center gap-1"><span class="material-symbols-outlined !text-sm">arrow_back</span> Kembali</a>
    </div>

    <!-- Profile Header -->
    <div class="bg-white border border-gray-200 rounded-xl p-6 mb-6">
        <div class="flex items-start gap-4">
            <div class="w-16 h-16 bg-blue-50 text-[#1d63ed] rounded-xl flex items-center justify-center font-bold text-2xl">
                {{ substr($student->nama_lengkap, 0, 1) }}
            </div>
            <div class="flex-1">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-xl font-bold text-slate-800">{{ $student->nama_lengkap }}</h1>
                        <p class="text-xs text-gray-400 mt-0.5">NIS: {{ $student->nis }} • NISN: {{ $student->nisn ?? '-' }}</p>
                    </div>
                    <div class="flex gap-2">
                        <span class="inline-flex px-3 py-1 rounded-lg text-xs font-bold uppercase
                            {{ $student->status == 'aktif' ? 'bg-green-50 text-green-600' : 'bg-gray-100 text-gray-500' }}">
                            {{ $student->status }}
                        </span>
                        <a href="{{ route('students.edit', $student) }}" class="inline-flex items-center gap-1 px-3 py-1 border border-gray-200 rounded-lg text-xs font-semibold text-gray-600 hover:bg-gray-50">
                            <span class="material-symbols-outlined !text-sm">edit</span> Edit
                        </a>
                        <x-print-preview id="rapor-{{ $student->id }}" title="Cetak Rapor — {{ $student->nama_lengkap }}" :url="route('pdf.student-report', ['student_id' => $student->id])" class="px-3 py-1 bg-[#1d63ed] text-white rounded-lg text-xs font-semibold hover:bg-blue-700 border-0">
                            <span class="material-symbols-outlined !text-sm">picture_as_pdf</span> Cetak Rapor
                        </x-print-preview>
                    </div>
                </div>
                <div class="flex flex-wrap gap-4 mt-3">
                    <span class="text-xs text-gray-500 flex items-center gap-1"><span class="material-symbols-outlined !text-sm text-gray-400">school</span> {{ $student->classRoom->nama_kelas ?? '-' }}</span>
                    <span class="text-xs text-gray-500 flex items-center gap-1"><span class="material-symbols-outlined !text-sm text-gray-400">person</span> {{ $student->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                    <span class="text-xs text-gray-500 flex items-center gap-1"><span class="material-symbols-outlined !text-sm text-gray-400">calendar_today</span> Masuk {{ $student->tahun_masuk }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Info Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <!-- Data Pribadi -->
        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-3">Data Pribadi</h3>
            <dl class="space-y-2">
                <div class="flex justify-between"><dt class="text-xs text-gray-500">Tempat, Tgl Lahir</dt><dd class="text-xs font-medium text-slate-800">{{ $student->tempat_lahir ?? '-' }}, {{ $student->tanggal_lahir ? $student->tanggal_lahir->format('d M Y') : '-' }}</dd></div>
                <div class="flex justify-between"><dt class="text-xs text-gray-500">Agama</dt><dd class="text-xs font-medium text-slate-800">{{ $student->agama ?? '-' }}</dd></div>
                <div class="flex justify-between"><dt class="text-xs text-gray-500">No. HP</dt><dd class="text-xs font-medium text-slate-800">{{ $student->no_hp ?? '-' }}</dd></div>
                <div class="flex justify-between"><dt class="text-xs text-gray-500">Email</dt><dd class="text-xs font-medium text-slate-800">{{ $student->email ?? '-' }}</dd></div>
                <div class="flex justify-between"><dt class="text-xs text-gray-500">Alamat</dt><dd class="text-xs font-medium text-slate-800 text-right max-w-[200px]">{{ $student->alamat ?? '-' }}</dd></div>
            </dl>
        </div>

        <!-- Data Orang Tua -->
        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-3">Orang Tua / Wali</h3>
            <dl class="space-y-2">
                <div class="flex justify-between"><dt class="text-xs text-gray-500">Nama Ayah</dt><dd class="text-xs font-medium text-slate-800">{{ $student->nama_ayah ?? '-' }}</dd></div>
                <div class="flex justify-between"><dt class="text-xs text-gray-500">Nama Ibu</dt><dd class="text-xs font-medium text-slate-800">{{ $student->nama_ibu ?? '-' }}</dd></div>
                <div class="flex justify-between"><dt class="text-xs text-gray-500">No. HP Ortu</dt><dd class="text-xs font-medium text-slate-800">{{ $student->no_hp_ortu ?? '-' }}</dd></div>
            </dl>
        </div>
    </div>

    <!-- Akademik -->
    <div class="bg-white border border-gray-200 rounded-xl p-5">
        <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-3">Informasi Akademik</h3>
        <dl class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="text-center p-3 bg-gray-50 rounded-lg">
                <p class="text-lg font-bold text-slate-800">{{ $student->classRoom->nama_kelas ?? '-' }}</p>
                <p class="text-[10px] text-gray-400 uppercase">Kelas</p>
            </div>
            <div class="text-center p-3 bg-gray-50 rounded-lg">
                <p class="text-lg font-bold text-slate-800">{{ $student->classRoom->competencySkill->kode_kompetensi ?? '-' }}</p>
                <p class="text-[10px] text-gray-400 uppercase">Jurusan</p>
            </div>
            <div class="text-center p-3 bg-gray-50 rounded-lg">
                <p class="text-lg font-bold text-slate-800">{{ $student->tahun_masuk }}</p>
                <p class="text-[10px] text-gray-400 uppercase">Tahun Masuk</p>
            </div>
            <div class="text-center p-3 bg-gray-50 rounded-lg">
                <p class="text-lg font-bold text-[#1d63ed]">{{ $student->scores->count() }}</p>
                <p class="text-[10px] text-gray-400 uppercase">Nilai Tercatat</p>
            </div>
        </dl>
    </div>

    <!-- Absensi Bulan Ini -->
    <div class="bg-white border border-gray-200 rounded-xl p-5 mt-6">
        <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-3">Absensi Bulan Ini ({{ now()->translatedFormat('F Y') }})</h3>
        <div class="grid grid-cols-4 gap-3">
            <div class="text-center p-3 bg-green-50 rounded-lg">
                <p class="text-lg font-bold text-green-600">{{ $attendanceSummary['hadir'] ?? 0 }}</p>
                <p class="text-[10px] text-green-500 uppercase font-semibold">Hadir</p>
            </div>
            <div class="text-center p-3 bg-blue-50 rounded-lg">
                <p class="text-lg font-bold text-blue-600">{{ $attendanceSummary['izin'] ?? 0 }}</p>
                <p class="text-[10px] text-blue-500 uppercase font-semibold">Izin</p>
            </div>
            <div class="text-center p-3 bg-purple-50 rounded-lg">
                <p class="text-lg font-bold text-purple-600">{{ $attendanceSummary['sakit'] ?? 0 }}</p>
                <p class="text-[10px] text-purple-500 uppercase font-semibold">Sakit</p>
            </div>
            <div class="text-center p-3 bg-red-50 rounded-lg">
                <p class="text-lg font-bold text-red-600">{{ $attendanceSummary['alpha'] ?? 0 }}</p>
                <p class="text-[10px] text-red-500 uppercase font-semibold">Alpha</p>
            </div>
        </div>
    </div>

    <!-- Nilai -->
    @if($scores->count())
    <div class="bg-white border border-gray-200 rounded-xl p-5 mt-6">
        <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-3">Nilai {{ $academicYear?->tahun_ajaran }} Semester {{ $academicYear?->semester }}</h3>
        <table class="w-full text-xs">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-3 py-2 font-semibold text-gray-500">Mata Pelajaran</th>
                    <th class="text-center px-3 py-2 font-semibold text-gray-500">Tugas</th>
                    <th class="text-center px-3 py-2 font-semibold text-gray-500">UTS</th>
                    <th class="text-center px-3 py-2 font-semibold text-gray-500">UAS</th>
                    <th class="text-center px-3 py-2 font-semibold text-gray-500">Rata²</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($scores as $subjectId => $subjectScores)
                @php
                    $subject = $subjectScores->first()->subject;
                    $tugas = $subjectScores->where('jenis_penilaian', 'tugas')->first();
                    $uts = $subjectScores->where('jenis_penilaian', 'uts')->first();
                    $uas = $subjectScores->where('jenis_penilaian', 'uas')->first();
                    $nilaiArr = array_filter([$tugas?->nilai, $uts?->nilai, $uas?->nilai]);
                    $rata = count($nilaiArr) ? round(array_sum($nilaiArr) / count($nilaiArr), 1) : null;
                @endphp
                <tr>
                    <td class="px-3 py-2 font-medium text-slate-800">{{ $subject->nama_mapel }}</td>
                    <td class="px-3 py-2 text-center text-gray-600">{{ $tugas?->nilai ?? '-' }}</td>
                    <td class="px-3 py-2 text-center text-gray-600">{{ $uts?->nilai ?? '-' }}</td>
                    <td class="px-3 py-2 text-center text-gray-600">{{ $uas?->nilai ?? '-' }}</td>
                    <td class="px-3 py-2 text-center font-bold {{ $rata && $rata >= 75 ? 'text-green-600' : 'text-red-500' }}">{{ $rata ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <!-- Pelanggaran & Prestasi -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
        <!-- Pelanggaran -->
        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest">Pelanggaran</h3>
                @if($totalPoin > 0)
                <span class="px-2 py-0.5 rounded bg-red-50 text-red-600 text-[10px] font-bold">{{ $totalPoin }} poin</span>
                @endif
            </div>
            @if($violations->count())
            <div class="space-y-2">
                @foreach($violations as $v)
                <div class="flex items-start gap-2">
                    @php $catColors = ['ringan' => 'text-amber-500', 'sedang' => 'text-orange-500', 'berat' => 'text-red-500']; @endphp
                    <span class="material-symbols-outlined !text-sm {{ $catColors[$v->kategori] ?? '' }} mt-0.5">warning</span>
                    <div>
                        <p class="text-xs text-slate-800">{{ Str::limit($v->pelanggaran, 60) }}</p>
                        <p class="text-[10px] text-gray-400">{{ $v->tanggal->format('d M Y') }} • {{ $v->poin }} poin</p>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <p class="text-xs text-gray-400 text-center py-3">Tidak ada catatan pelanggaran 👍</p>
            @endif
        </div>

        <!-- Prestasi -->
        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-3">Prestasi</h3>
            @if($achievements->count())
            <div class="space-y-2">
                @foreach($achievements as $a)
                <div class="flex items-start gap-2">
                    <span class="material-symbols-outlined !text-sm text-amber-500 mt-0.5">emoji_events</span>
                    <div>
                        <p class="text-xs text-slate-800 font-medium">{{ $a->nama_prestasi }}</p>
                        <p class="text-[10px] text-gray-400">{{ ucfirst($a->tingkat) }} • {{ $a->peringkat ?? '-' }} • {{ $a->tanggal->format('d M Y') }}</p>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <p class="text-xs text-gray-400 text-center py-3">Belum ada catatan prestasi</p>
            @endif
        </div>
    </div>
</div>
@endsection

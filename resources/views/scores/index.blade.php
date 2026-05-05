@extends('layouts.app')

@section('content')
<x-data-table title="Nilai Siswa" subtitle="{{ $academicYear ? $academicYear->tahun_ajaran . ' Semester ' . $academicYear->semester : '' }}">
    <x-slot:actions>
        @if(request('class_id') && request('subject_id'))
        <a href="{{ route('export.scores', request()->only('class_id', 'subject_id')) }}" class="inline-flex items-center gap-1.5 px-4 py-2 border border-gray-200 text-gray-600 rounded-lg font-bold text-xs hover:bg-gray-50 transition-colors">
            <span class="material-symbols-outlined !text-base">download</span> Excel
        </a>
        @if(auth()->user()->hasAnyRole(['super_admin', 'waka_kurikulum']))
        <form method="POST" action="{{ route('cbt-results.sync') }}" class="inline-flex items-center gap-1.5">
            @csrf
            <input type="hidden" name="class_id" value="{{ request('class_id') }}">
            <input type="hidden" name="subject_id" value="{{ request('subject_id') }}">
            <input type="hidden" name="academic_year_id" value="{{ $academicYear?->id }}">
            <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#0f766e] text-white rounded-lg font-bold text-xs hover:bg-[#115e59] transition-colors">
                <span class="material-symbols-outlined !text-base">sync</span> Sinkronisasi CBT
            </button>
        </form>
        @endif
        @endif
        <a href="{{ route('scores.create', request()->only('class_id', 'subject_id')) }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#033E8C] text-white rounded-lg font-bold text-xs hover:bg-blue-700 transition-colors">
            <span class="material-symbols-outlined !text-base">add</span> Input Nilai
        </a>
    </x-slot:actions>

    <form method="GET" class="flex flex-wrap gap-3 mb-6">
        <select name="class_id" required class="px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]">
            <option value="">Pilih Kelas</option>
            @foreach($classes as $class)
            <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>{{ $class->nama_kelas }}</option>
            @endforeach
        </select>
        <select name="subject_id" required class="px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]">
            <option value="">Pilih Mapel</option>
            @foreach($subjects as $subject)
            <option value="{{ $subject->id }}" {{ request('subject_id') == $subject->id ? 'selected' : '' }}>{{ $subject->nama_mapel }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 bg-[#033E8C] text-white rounded-lg text-xs font-semibold hover:bg-blue-700 transition-colors">Tampilkan</button>
    </form>

    @if($selectedClass && $selectedSubject)
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
        <div class="px-4 py-3 bg-gray-50 border-b border-gray-200">
            <p class="font-bold text-sm text-slate-800">{{ $selectedClass->nama_kelas }} — {{ $selectedSubject->nama_mapel }}</p>
            <p class="text-[10px] text-gray-400">KKM: {{ $selectedSubject->kkm }} • {{ $students->count() }} siswa</p>
            <p class="text-[10px] mt-1 text-slate-500">Nilai UTS/UAS akan ditarik otomatis dari hasil CBT yang sudah disinkronkan.</p>
            @if($cbtResults->isEmpty())
            <div class="mt-3 px-4 py-3 bg-yellow-50 border border-yellow-200 text-yellow-800 text-xs rounded-lg">
                Belum ada data CBT untuk UTS/UAS di kelas dan mapel ini. Silakan klik tombol Sinkronisasi CBT di atas.
            </div>
            @endif
        </div>

        <table class="w-full text-xs">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-4 py-2.5 font-semibold text-gray-500 uppercase tracking-wider w-8">#</th>
                    <th class="text-left px-4 py-2.5 font-semibold text-gray-500 uppercase tracking-wider">Nama Siswa</th>
                    <th class="text-center px-4 py-2.5 font-semibold text-gray-500 uppercase tracking-wider">Tugas</th>
                    <th class="text-center px-4 py-2.5 font-semibold text-gray-500 uppercase tracking-wider">UTS</th>
                    <th class="text-center px-4 py-2.5 font-semibold text-gray-500 uppercase tracking-wider">UAS</th>
                    <th class="text-center px-4 py-2.5 font-semibold text-gray-500 uppercase tracking-wider">Praktik</th>
                    <th class="text-center px-4 py-2.5 font-semibold text-gray-500 uppercase tracking-wider">Rata²</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($students as $i => $student)
                @php
                    $studentScores = $scores->get($student->id, collect());
                    $tugas = $studentScores->where('jenis_penilaian', 'tugas')->first();
                    $uts = $studentScores->where('jenis_penilaian', 'uts')->first();
                    $uas = $studentScores->where('jenis_penilaian', 'uas')->first();
                    $praktik = $studentScores->where('jenis_penilaian', 'praktik')->first();
                    $utsCbt = $cbtResults->get($student->id)?->firstWhere('jenis_penilaian', 'uts');
                    $uasCbt = $cbtResults->get($student->id)?->firstWhere('jenis_penilaian', 'uas');
                    $utsValue = $uts?->nilai ?? $utsCbt?->nilai;
                    $uasValue = $uas?->nilai ?? $uasCbt?->nilai;
                    $nilaiArr = array_filter([$tugas?->nilai, $utsValue, $uasValue, $praktik?->nilai]);
                    $rata = count($nilaiArr) ? round(array_sum($nilaiArr) / count($nilaiArr), 1) : null;
                @endphp
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-4 py-2.5 text-gray-400">{{ $i + 1 }}</td>
                    <td class="px-4 py-2.5 font-medium text-slate-800">{{ $student->nama_lengkap }}</td>
                    <td class="px-4 py-2.5 text-center {{ $tugas && $tugas->nilai < $selectedSubject->kkm ? 'text-red-500 font-bold' : 'text-gray-600' }}">{{ $tugas?->nilai ?? '-' }}</td>
                    <td class="px-4 py-2.5 text-center {{ $utsValue !== null && $utsValue < $selectedSubject->kkm ? 'text-red-500 font-bold' : 'text-gray-600' }}">{{ $utsValue ?? '-' }}</td>
                    <td class="px-4 py-2.5 text-center {{ $uasValue !== null && $uasValue < $selectedSubject->kkm ? 'text-red-500 font-bold' : 'text-gray-600' }}">{{ $uasValue ?? '-' }}</td>
                    <td class="px-4 py-2.5 text-center text-gray-600">{{ $praktik?->nilai ?? '-' }}</td>
                    <td class="px-4 py-2.5 text-center font-bold {{ $rata && $rata < $selectedSubject->kkm ? 'text-red-500' : 'text-green-600' }}">{{ $rata ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div class="bg-white border border-gray-200 rounded-xl p-8 text-center text-gray-400 text-xs">
        Pilih kelas dan mata pelajaran untuk melihat nilai siswa.
    </div>
    @endif
</x-data-table>
@endsection

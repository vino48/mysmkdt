@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div>
            <h1 class="text-xl font-bold text-slate-800 tracking-tight">E-Rapor</h1>
            <p class="text-gray-400 text-xs mt-1">{{ $academicYear ? $academicYear->tahun_ajaran . ' Semester ' . $academicYear->semester : '-' }}</p>
        </div>
        @if($selectedClassId)
        <a href="{{ route('rapor.print-bulk', ['class_id' => $selectedClassId]) }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#1d63ed] text-white rounded-lg font-bold text-xs hover:bg-blue-700 transition-colors">
            <span class="material-symbols-outlined !text-base">picture_as_pdf</span> Cetak Semua Rapor
        </a>
        @endif
    </div>

    <form method="GET" class="mb-6">
        <select name="class_id" onchange="this.form.submit()" class="px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]">
            <option value="">Pilih Kelas</option>
            @foreach($classes as $class)
            <option value="{{ $class->id }}" {{ $selectedClassId == $class->id ? 'selected' : '' }}>{{ $class->nama_kelas }}</option>
            @endforeach
        </select>
    </form>

    @if($selectedClass && $students->count())
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
        <div class="px-4 py-3 bg-gray-50 border-b border-gray-200">
            <p class="font-bold text-sm text-slate-800">{{ $selectedClass->nama_kelas }} — {{ $selectedClass->competencySkill->nama_kompetensi ?? '' }}</p>
            <p class="text-[10px] text-gray-400">{{ $students->count() }} siswa</p>
        </div>
        <table class="w-full text-xs">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-4 py-2.5 font-semibold text-gray-500 uppercase w-8">#</th>
                    <th class="text-left px-4 py-2.5 font-semibold text-gray-500 uppercase">NIS</th>
                    <th class="text-left px-4 py-2.5 font-semibold text-gray-500 uppercase">Nama Siswa</th>
                    <th class="text-center px-4 py-2.5 font-semibold text-gray-500 uppercase hidden md:table-cell">JK</th>
                    <th class="text-right px-4 py-2.5 font-semibold text-gray-500 uppercase">Cetak</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($students as $i => $student)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-4 py-2.5 text-gray-400">{{ $i + 1 }}</td>
                    <td class="px-4 py-2.5 font-mono text-gray-600">{{ $student->nis }}</td>
                    <td class="px-4 py-2.5 font-medium text-slate-800">{{ $student->nama_lengkap }}</td>
                    <td class="px-4 py-2.5 text-center text-gray-500 hidden md:table-cell">{{ $student->jenis_kelamin }}</td>
                    <td class="px-4 py-2.5 text-right">
                        <a href="{{ route('rapor.print', ['student_id' => $student->id]) }}" class="inline-flex items-center gap-1 px-2 py-1 bg-blue-50 text-[#1d63ed] rounded text-[10px] font-bold hover:bg-blue-100 transition-colors">
                            <span class="material-symbols-outlined !text-xs">picture_as_pdf</span> Cetak
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @elseif($selectedClassId)
    <div class="bg-white border border-gray-200 rounded-xl p-8 text-center text-gray-400 text-xs">Tidak ada siswa aktif di kelas ini.</div>
    @else
    <div class="bg-white border border-gray-200 rounded-xl p-8 text-center text-gray-400 text-xs">Pilih kelas untuk melihat daftar siswa dan cetak rapor.</div>
    @endif
</div>
@endsection

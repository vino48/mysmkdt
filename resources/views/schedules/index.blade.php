@extends('layouts.app')

@section('content')
<x-data-table title="Jadwal Pelajaran" subtitle="{{ $academicYear ? $academicYear->tahun_ajaran . ' - Semester ' . $academicYear->semester : 'Belum ada tahun ajaran aktif' }}">
    <x-slot:actions>
        <a href="{{ route('schedules.import.form') }}" class="inline-flex items-center gap-1.5 px-4 py-2 border border-gray-200 text-gray-600 rounded-lg font-bold text-xs hover:bg-gray-50 transition-colors">
            <span class="material-symbols-outlined !text-base">upload_file</span> Import Excel
        </a>
        @if($selectedClassId)
        <a href="{{ route('pdf.schedule', ['class_id' => $selectedClassId]) }}" class="inline-flex items-center gap-1.5 px-4 py-2 border border-gray-200 text-gray-600 rounded-lg font-bold text-xs hover:bg-gray-50 transition-colors">
            <span class="material-symbols-outlined !text-base">picture_as_pdf</span> PDF
        </a>
        @endif
        <a href="{{ route('schedules.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#1d63ed] text-white rounded-lg font-bold text-xs hover:bg-blue-700 transition-colors">
            <span class="material-symbols-outlined !text-base">add</span> Tambah Jadwal
        </a>
    </x-slot:actions>

    {{-- Class Selector --}}
    <form method="GET" class="mb-6">
        <div class="flex flex-wrap gap-2">
            @foreach($classes as $class)
            <a href="{{ route('schedules.index', ['class_id' => $class->id]) }}"
                class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors
                {{ $selectedClassId == $class->id ? 'bg-[#1d63ed] text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                {{ $class->nama_kelas }}
            </a>
            @endforeach
        </div>
    </form>

    @if($selectedClass)
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
        <div class="px-4 py-3 bg-gray-50 border-b border-gray-200 flex items-center justify-between">
            <div>
                <p class="font-bold text-sm text-slate-800">{{ $selectedClass->nama_kelas }}</p>
                <p class="text-[10px] text-gray-400">{{ $selectedClass->competencySkill->nama_kompetensi ?? '' }} • Wali: {{ $selectedClass->waliKelas->nama_lengkap ?? '-' }}</p>
            </div>
            <span class="text-xs text-gray-400">{{ $schedules->count() }} jadwal</span>
        </div>

        @if($schedules->count())
        <table class="w-full text-xs">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-4 py-2.5 font-semibold text-gray-500 uppercase tracking-wider">Hari</th>
                    <th class="text-center px-4 py-2.5 font-semibold text-gray-500 uppercase tracking-wider">Jam Ke</th>
                    <th class="text-left px-4 py-2.5 font-semibold text-gray-500 uppercase tracking-wider hidden sm:table-cell">Waktu</th>
                    <th class="text-left px-4 py-2.5 font-semibold text-gray-500 uppercase tracking-wider">Mata Pelajaran</th>
                    <th class="text-left px-4 py-2.5 font-semibold text-gray-500 uppercase tracking-wider hidden md:table-cell">Guru</th>
                    <th class="text-right px-4 py-2.5 font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @php $prevDay = ''; @endphp
                @foreach($schedules as $schedule)
                <tr class="hover:bg-gray-50 transition-colors {{ $schedule->hari != $prevDay && $prevDay != '' ? 'border-t-2 border-gray-200' : '' }}">
                    <td class="px-4 py-2.5 font-medium text-slate-800">
                        @if($schedule->hari != $prevDay)
                            {{ $schedule->hari }}
                        @endif
                    </td>
                    <td class="px-4 py-2.5 text-center">
                        <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-blue-50 text-[#1d63ed] font-bold text-[10px]">{{ $schedule->jam_ke }}</span>
                    </td>
                    <td class="px-4 py-2.5 text-gray-500 hidden sm:table-cell font-mono">{{ substr($schedule->jam_mulai, 0, 5) }}-{{ substr($schedule->jam_selesai, 0, 5) }}</td>
                    <td class="px-4 py-2.5 font-medium text-slate-800">{{ $schedule->subject->nama_mapel ?? '-' }}</td>
                    <td class="px-4 py-2.5 text-gray-500 hidden md:table-cell">{{ $schedule->teacher->nama_lengkap ?? '-' }}</td>
                    <td class="px-4 py-2.5 text-right">
                        <div class="flex items-center justify-end gap-1">
                            <a href="{{ route('schedules.edit', $schedule) }}" class="p-1 hover:bg-gray-100 rounded"><span class="material-symbols-outlined !text-sm text-gray-400">edit</span></a>
                            <form method="POST" action="{{ route('schedules.destroy', $schedule) }}" onsubmit="return confirm('Hapus jadwal ini?')">
                                @csrf @method('DELETE')
                                <button class="p-1 hover:bg-red-50 rounded"><span class="material-symbols-outlined !text-sm text-gray-400">delete</span></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @php $prevDay = $schedule->hari; @endphp
                @endforeach
            </tbody>
        </table>
        @else
        <div class="px-4 py-8 text-center text-gray-400 text-xs">Belum ada jadwal untuk kelas ini.</div>
        @endif
    </div>
    @endif
</x-data-table>
@endsection

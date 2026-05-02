@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div>
            <h1 class="text-xl font-bold text-slate-800 tracking-tight">Jadwal Mengajar Saya</h1>
            <p class="text-gray-400 text-xs mt-1">{{ $academicYear ? $academicYear->tahun_ajaran . ' Semester ' . $academicYear->semester : '-' }}</p>
        </div>
        <a href="{{ route('pdf.teacher-schedule') }}" class="inline-flex items-center gap-1.5 px-4 py-2 border border-gray-200 text-gray-600 rounded-lg font-bold text-xs hover:bg-gray-50 transition-colors">
            <span class="material-symbols-outlined !text-base">picture_as_pdf</span> Cetak Jadwal
        </a>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-3 gap-4 mb-6">
        <div class="bg-white border border-gray-200 rounded-xl p-4 text-center">
            <p class="text-2xl font-bold text-[#1d63ed]">{{ $totalJam }}</p>
            <p class="text-[10px] text-gray-400 uppercase font-semibold">Total Jam/Minggu</p>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-4 text-center">
            <p class="text-2xl font-bold text-slate-800">{{ $totalKelas }}</p>
            <p class="text-[10px] text-gray-400 uppercase font-semibold">Kelas Diampu</p>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-4 text-center">
            <p class="text-2xl font-bold text-slate-800">{{ $totalMapel }}</p>
            <p class="text-[10px] text-gray-400 uppercase font-semibold">Mata Pelajaran</p>
        </div>
    </div>

    @if($schedules->count())
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
        <table class="w-full text-xs">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider">Hari</th>
                    <th class="text-center px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider">Jam</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider hidden sm:table-cell">Waktu</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider">Mata Pelajaran</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider">Kelas</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @php $prevDay = ''; @endphp
                @foreach($schedules as $schedule)
                <tr class="hover:bg-gray-50 transition-colors {{ $schedule->hari != $prevDay && $prevDay != '' ? 'border-t-2 border-gray-200' : '' }}">
                    <td class="px-4 py-2.5 font-medium text-slate-800">
                        @if($schedule->hari != $prevDay)
                        <span class="inline-flex px-2 py-0.5 rounded bg-blue-50 text-[#1d63ed] font-bold text-[10px]">{{ $schedule->hari }}</span>
                        @endif
                    </td>
                    <td class="px-4 py-2.5 text-center">
                        <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-gray-100 text-gray-600 font-bold text-[10px]">{{ $schedule->jam_ke }}</span>
                    </td>
                    <td class="px-4 py-2.5 text-gray-500 hidden sm:table-cell font-mono">{{ substr($schedule->jam_mulai, 0, 5) }}-{{ substr($schedule->jam_selesai, 0, 5) }}</td>
                    <td class="px-4 py-2.5 font-medium text-slate-800">{{ $schedule->subject->nama_mapel ?? '-' }}</td>
                    <td class="px-4 py-2.5">
                        <span class="inline-flex px-2 py-0.5 rounded bg-green-50 text-green-700 font-bold text-[10px]">{{ $schedule->classRoom->nama_kelas ?? '-' }}</span>
                    </td>
                </tr>
                @php $prevDay = $schedule->hari; @endphp
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div class="bg-white border border-gray-200 rounded-xl p-8 text-center text-gray-400 text-xs">
        Belum ada jadwal mengajar untuk Anda di semester ini.
    </div>
    @endif
</div>
@endsection

@extends('layouts.app')

@section('content')
<x-data-table title="Kenaikan Kelas" subtitle="Proses kenaikan kelas, kelulusan, dan mutasi siswa">
    <x-slot:actions></x-slot:actions>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        @php
            $totalSiswa = $classes->sum('students_count');
            $kelasX = $classes->where('tingkat', 10)->sum('students_count');
            $kelasXI = $classes->where('tingkat', 11)->sum('students_count');
            $kelasXII = $classes->where('tingkat', 12)->sum('students_count');
        @endphp
        <div class="bg-white border border-gray-200 rounded-xl p-4 text-center">
            <p class="text-2xl font-bold text-slate-800">{{ $totalSiswa }}</p>
            <p class="text-[10px] text-gray-400 uppercase font-semibold">Total Siswa Aktif</p>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-4 text-center">
            <p class="text-xs text-gray-500">X: <b class="text-slate-800">{{ $kelasX }}</b> • XI: <b class="text-slate-800">{{ $kelasXI }}</b> • XII: <b class="text-slate-800">{{ $kelasXII }}</b></p>
            <p class="text-[10px] text-gray-400 uppercase font-semibold mt-1">Per Tingkat</p>
        </div>
        <div class="bg-white border border-amber-200 rounded-xl p-4 text-center bg-amber-50">
            <p class="text-2xl font-bold text-amber-600">{{ $kelasXII }}</p>
            <p class="text-[10px] text-amber-500 uppercase font-semibold">Calon Lulus (XII)</p>
        </div>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
        <table class="w-full text-xs">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider">Kelas</th>
                    <th class="text-center px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider">Tingkat</th>
                    <th class="text-center px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider">Jumlah Siswa</th>
                    <th class="text-right px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($classes->where('students_count', '>', 0) as $class)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-4 py-3 font-medium text-slate-800">{{ $class->nama_kelas }}</td>
                    <td class="px-4 py-3 text-center">
                        <span class="inline-flex px-2 py-0.5 rounded bg-blue-50 text-[#033E8C] font-bold text-[10px]">
                            {{ ['10' => 'X', '11' => 'XI', '12' => 'XII'][$class->tingkat] ?? $class->tingkat }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-center font-bold text-slate-800">{{ $class->students_count }}</td>
                    <td class="px-4 py-3 text-right">
                        <a href="{{ route('promotion.show', ['class_id' => $class->id]) }}" class="inline-flex items-center gap-1 px-3 py-1 bg-[#033E8C] text-white rounded-lg text-[10px] font-bold hover:bg-blue-700 transition-colors">
                            {{ $class->tingkat == 12 ? 'Proses Kelulusan' : 'Proses Kenaikan' }}
                            <span class="material-symbols-outlined !text-xs">arrow_forward</span>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-data-table>
@endsection

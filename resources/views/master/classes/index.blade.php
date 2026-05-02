@extends('layouts.app')

@section('content')
<x-data-table title="Data Kelas" subtitle="Kelola kelas dan jurusan ({{ $classes->count() }} kelas)">
    <x-slot:actions>
        <a href="{{ route('classes.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#033E8C] text-white rounded-lg font-bold text-xs hover:bg-blue-700 transition-colors">
            <span class="material-symbols-outlined !text-base">add</span> Tambah Kelas
        </a>
    </x-slot:actions>

    @foreach([10 => 'Kelas X', 11 => 'Kelas XI', 12 => 'Kelas XII'] as $tingkat => $label)
    @php $filtered = $classes->where('tingkat', $tingkat); @endphp
    @if($filtered->count())
    <div class="mb-6">
        <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-3">{{ $label }} ({{ $filtered->count() }} kelas)</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3">
            @foreach($filtered as $class)
            <div class="bg-white border border-gray-200 rounded-xl p-4 hover:border-[#033E8C] transition-all group">
                <div class="flex items-center justify-between mb-2">
                    <span class="inline-flex items-center px-2 py-0.5 rounded bg-blue-50 text-[#033E8C] font-bold text-[10px]">
                        {{ $class->competencySkill->kode_kompetensi ?? '-' }}
                    </span>
                    <div class="flex gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                        <a href="{{ route('classes.edit', $class) }}" class="p-1 hover:bg-gray-100 rounded"><span class="material-symbols-outlined !text-sm text-gray-400">edit</span></a>
                    </div>
                </div>
                <p class="font-bold text-sm text-slate-800">{{ $class->nama_kelas }}</p>
                <p class="text-[10px] text-gray-400 mt-1">
                    Wali: {{ $class->waliKelas->nama_lengkap ?? 'Belum ditentukan' }}
                </p>
                <p class="text-[10px] text-gray-400">Kapasitas: {{ $class->kapasitas }} siswa</p>
            </div>
            @endforeach
        </div>
    </div>
    @endif
    @endforeach
</x-data-table>
@endsection

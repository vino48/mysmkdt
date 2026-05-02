@extends('layouts.app')

@section('content')
<x-data-table title="Tahun Ajaran" subtitle="Kelola periode akademik">
    <x-slot:actions>
        <a href="{{ route('academic-years.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#1d63ed] text-white rounded-lg font-bold text-xs hover:bg-blue-700 transition-colors">
            <span class="material-symbols-outlined !text-base">add</span> Tambah
        </a>
    </x-slot:actions>

    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
        <table class="w-full text-xs">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider">Tahun Ajaran</th>
                    <th class="text-center px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider">Semester</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider hidden md:table-cell">Periode</th>
                    <th class="text-center px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="text-right px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($years as $year)
                <tr class="hover:bg-gray-50 transition-colors {{ $year->is_active ? 'bg-blue-50/50' : '' }}">
                    <td class="px-4 py-3 font-bold text-slate-800">{{ $year->tahun_ajaran }}</td>
                    <td class="px-4 py-3 text-center">
                        <span class="inline-flex px-2 py-0.5 rounded bg-gray-100 text-gray-600 font-bold text-[10px]">Sem {{ $year->semester }}</span>
                    </td>
                    <td class="px-4 py-3 text-gray-500 hidden md:table-cell">{{ $year->tanggal_mulai->format('d M Y') }} — {{ $year->tanggal_selesai->format('d M Y') }}</td>
                    <td class="px-4 py-3 text-center">
                        @if($year->is_active)
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-green-50 text-green-600 font-bold text-[10px]">
                            <span class="w-1.5 h-1.5 bg-green-500 rounded-full animate-pulse"></span> AKTIF
                        </span>
                        @else
                        <span class="inline-flex px-2 py-0.5 rounded bg-gray-100 text-gray-400 font-bold text-[10px]">{{ $year->status }}</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-right">
                        <div class="flex items-center justify-end gap-1">
                            @if(!$year->is_active)
                            <form method="POST" action="{{ route('academic-years.activate', $year) }}" onsubmit="return confirm('Aktifkan tahun ajaran ini?')">
                                @csrf
                                <button class="p-1.5 hover:bg-green-50 rounded-md" title="Aktifkan">
                                    <span class="material-symbols-outlined !text-base text-gray-400 hover:text-green-600">check_circle</span>
                                </button>
                            </form>
                            @endif
                            <a href="{{ route('academic-years.edit', $year) }}" class="p-1.5 hover:bg-blue-50 rounded-md" title="Edit">
                                <span class="material-symbols-outlined !text-base text-gray-400 hover:text-blue-600">edit</span>
                            </a>
                            <form method="POST" action="{{ route('academic-years.destroy', $year) }}" onsubmit="return confirm('Hapus tahun ajaran ini?')">
                                @csrf @method('DELETE')
                                <button class="p-1.5 hover:bg-red-50 rounded-md"><span class="material-symbols-outlined !text-base text-gray-400">delete</span></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-data-table>
@endsection

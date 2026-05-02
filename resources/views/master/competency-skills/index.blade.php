@extends('layouts.app')

@section('content')
<x-data-table title="Kompetensi Keahlian" subtitle="Kelola data kompetensi keahlian SMK">
    <x-slot:actions>
        <a href="{{ route('competency-skills.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#033E8C] text-white rounded-lg font-bold text-xs hover:bg-blue-700 transition-colors">
            <span class="material-symbols-outlined !text-base">add</span> Tambah
        </a>
    </x-slot:actions>

    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
        <table class="w-full text-xs">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider">Kode</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider">Nama Kompetensi</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider hidden md:table-cell">Bidang</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider hidden lg:table-cell">Kaprodi</th>
                    <th class="text-right px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($skills as $skill)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-4 py-3">
                        <span class="inline-flex items-center px-2 py-0.5 rounded bg-blue-50 text-[#033E8C] font-bold text-[10px]">{{ $skill->kode_kompetensi }}</span>
                    </td>
                    <td class="px-4 py-3 font-medium text-slate-800">{{ $skill->nama_kompetensi }}</td>
                    <td class="px-4 py-3 text-gray-500 hidden md:table-cell">{{ $skill->bidang_keahlian ?? '-' }}</td>
                    <td class="px-4 py-3 text-gray-500 hidden lg:table-cell">{{ $skill->kaprodi->nama_lengkap ?? '-' }}</td>
                    <td class="px-4 py-3 text-right">
                        <div class="flex items-center justify-end gap-1">
                            <a href="{{ route('competency-skills.edit', $skill) }}" class="p-1.5 hover:bg-gray-100 rounded-md transition-colors" title="Edit">
                                <span class="material-symbols-outlined !text-base text-gray-400">edit</span>
                            </a>
                            <form method="POST" action="{{ route('competency-skills.destroy', $skill) }}" onsubmit="return confirm('Hapus kompetensi ini?')">
                                @csrf @method('DELETE')
                                <button class="p-1.5 hover:bg-red-50 rounded-md transition-colors" title="Hapus">
                                    <span class="material-symbols-outlined !text-base text-gray-400 hover:text-red-500">delete</span>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-4 py-8 text-center text-gray-400">Belum ada data kompetensi keahlian.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-data-table>
@endsection

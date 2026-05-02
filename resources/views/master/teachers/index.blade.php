@extends('layouts.app')

@section('content')
<x-data-table title="SDM & Pengajar" subtitle="Kelola data guru dan tenaga kependidikan">
    <x-slot:actions>
        <a href="{{ route('teachers.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#033E8C] text-white rounded-lg font-bold text-xs hover:bg-blue-700 transition-colors">
            <span class="material-symbols-outlined !text-base">add</span> Tambah Guru
        </a>
    </x-slot:actions>

    <form method="GET" class="flex flex-wrap gap-3 mb-4">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama/NIP/email..."
            class="px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C] w-full sm:w-auto">
        <button type="submit" class="px-4 py-2 bg-gray-100 text-gray-600 rounded-lg text-xs font-semibold hover:bg-gray-200 transition-colors">Cari</button>
    </form>

    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
        <table class="w-full text-xs">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider">Nama</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider hidden md:table-cell">Email</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider hidden lg:table-cell">Jabatan</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider hidden lg:table-cell">Status</th>
                    <th class="text-right px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($teachers as $teacher)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-blue-50 text-[#033E8C] rounded-full flex items-center justify-center font-bold text-xs">
                                {{ substr($teacher->nama_lengkap, 0, 1) }}
                            </div>
                            <div>
                                <p class="font-medium text-slate-800">{{ $teacher->nama_lengkap }}</p>
                                <p class="text-gray-400 text-[10px]">{{ $teacher->nip ?? $teacher->id_kepegawaian }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-gray-500 hidden md:table-cell">{{ $teacher->email }}</td>
                    <td class="px-4 py-3 text-gray-500 hidden lg:table-cell">{{ $teacher->jabatan ?? '-' }}</td>
                    <td class="px-4 py-3 hidden lg:table-cell">
                        <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold uppercase
                            {{ $teacher->status_kepegawaian == 'Aktif' ? 'bg-green-50 text-green-600' : 'bg-gray-100 text-gray-500' }}">
                            {{ $teacher->status_kepegawaian ?? '-' }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-right">
                        <div class="flex items-center justify-end gap-1">
                            <a href="{{ route('teachers.edit', $teacher) }}" class="p-1.5 hover:bg-gray-100 rounded-md"><span class="material-symbols-outlined !text-base text-gray-400">edit</span></a>
                            <form method="POST" action="{{ route('teachers.destroy', $teacher) }}" onsubmit="return confirm('Hapus data ini?')">
                                @csrf @method('DELETE')
                                <button class="p-1.5 hover:bg-red-50 rounded-md"><span class="material-symbols-outlined !text-base text-gray-400">delete</span></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-gray-400">Belum ada data guru/pegawai.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($teachers->hasPages())
    <div class="mt-4">{{ $teachers->withQueryString()->links() }}</div>
    @endif
</x-data-table>
@endsection

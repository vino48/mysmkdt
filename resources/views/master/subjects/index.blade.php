@extends('layouts.app')

@section('content')
<x-data-table title="Mata Pelajaran" subtitle="Kelola data mata pelajaran kurikulum">
    <x-slot:actions>
        <a href="{{ route('subjects.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#1d63ed] text-white rounded-lg font-bold text-xs hover:bg-blue-700 transition-colors">
            <span class="material-symbols-outlined !text-base">add</span> Tambah Mapel
        </a>
    </x-slot:actions>

    <form method="GET" class="flex flex-wrap gap-3 mb-4">
        <select name="kategori" class="px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]">
            <option value="">Semua Kategori</option>
            <option value="normatif" {{ request('kategori') == 'normatif' ? 'selected' : '' }}>Normatif</option>
            <option value="adaptif" {{ request('kategori') == 'adaptif' ? 'selected' : '' }}>Adaptif</option>
            <option value="produktif" {{ request('kategori') == 'produktif' ? 'selected' : '' }}>Produktif</option>
        </select>
        <button type="submit" class="px-4 py-2 bg-gray-100 text-gray-600 rounded-lg text-xs font-semibold hover:bg-gray-200 transition-colors">Filter</button>
    </form>

    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
        <table class="w-full text-xs">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider">Kode</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider">Nama Mapel</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider hidden md:table-cell">Kategori</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider hidden lg:table-cell">Jurusan</th>
                    <th class="text-center px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider hidden lg:table-cell">Jam/Minggu</th>
                    <th class="text-center px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider hidden lg:table-cell">KKM</th>
                    <th class="text-right px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($subjects as $subject)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-4 py-3"><span class="inline-flex items-center px-2 py-0.5 rounded bg-blue-50 text-[#1d63ed] font-bold text-[10px]">{{ $subject->kode_mapel }}</span></td>
                    <td class="px-4 py-3 font-medium text-slate-800">{{ $subject->nama_mapel }}</td>
                    <td class="px-4 py-3 hidden md:table-cell">
                        @php $colors = ['normatif' => 'bg-green-50 text-green-600', 'adaptif' => 'bg-amber-50 text-amber-600', 'produktif' => 'bg-purple-50 text-purple-600']; @endphp
                        <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $colors[$subject->kategori] ?? 'bg-gray-100 text-gray-500' }}">{{ $subject->kategori }}</span>
                    </td>
                    <td class="px-4 py-3 text-gray-500 hidden lg:table-cell">{{ $subject->competencySkill->kode_kompetensi ?? 'Umum' }}</td>
                    <td class="px-4 py-3 text-center text-gray-500 hidden lg:table-cell">{{ $subject->jam_per_minggu }}</td>
                    <td class="px-4 py-3 text-center text-gray-500 hidden lg:table-cell">{{ $subject->kkm }}</td>
                    <td class="px-4 py-3 text-right">
                        <div class="flex items-center justify-end gap-1">
                            <a href="{{ route('subjects.edit', $subject) }}" class="p-1.5 hover:bg-gray-100 rounded-md"><span class="material-symbols-outlined !text-base text-gray-400">edit</span></a>
                            <form method="POST" action="{{ route('subjects.destroy', $subject) }}" onsubmit="return confirm('Hapus mapel ini?')">
                                @csrf @method('DELETE')
                                <button class="p-1.5 hover:bg-red-50 rounded-md"><span class="material-symbols-outlined !text-base text-gray-400">delete</span></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-4 py-8 text-center text-gray-400">Belum ada data mata pelajaran.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-data-table>
@endsection

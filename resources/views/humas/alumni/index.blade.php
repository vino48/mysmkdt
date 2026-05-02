@extends('layouts.app')

@section('content')
<x-data-table title="Database Alumni" subtitle="Data alumni dan tracer study">
    <x-slot:actions>
        <a href="{{ route('alumni.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#033E8C] text-white rounded-lg font-bold text-xs hover:bg-blue-700">
            <span class="material-symbols-outlined !text-base">add</span> Tambah Alumni
        </a>
    </x-slot:actions>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
        <div class="bg-white border border-gray-200 rounded-xl p-3 text-center">
            <p class="text-xl font-bold text-slate-800">{{ $summary['total'] }}</p>
            <p class="text-[10px] text-gray-400 uppercase font-semibold">Total Alumni</p>
        </div>
        <div class="bg-blue-50 border border-blue-200 rounded-xl p-3 text-center">
            <p class="text-xl font-bold text-blue-600">{{ $summary['kuliah'] }}</p>
            <p class="text-[10px] text-blue-500 uppercase font-semibold">Kuliah</p>
        </div>
        <div class="bg-green-50 border border-green-200 rounded-xl p-3 text-center">
            <p class="text-xl font-bold text-green-600">{{ $summary['bekerja'] }}</p>
            <p class="text-[10px] text-green-500 uppercase font-semibold">Bekerja</p>
        </div>
        <div class="bg-amber-50 border border-amber-200 rounded-xl p-3 text-center">
            <p class="text-xl font-bold text-amber-600">{{ $summary['wirausaha'] }}</p>
            <p class="text-[10px] text-amber-500 uppercase font-semibold">Wirausaha</p>
        </div>
    </div>

    <form method="GET" class="flex flex-wrap gap-3 mb-4">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama/NIS/institusi..." class="px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:border-[#033E8C] w-full sm:w-auto">
        <input type="number" name="tahun_lulus" value="{{ request('tahun_lulus') }}" placeholder="Tahun lulus" class="px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:border-[#033E8C] w-28">
        <select name="status_setelah_lulus" class="px-3 py-2 border border-gray-200 rounded-lg text-xs">
            <option value="">Semua Status</option>
            @foreach(['kuliah'=>'Kuliah','bekerja'=>'Bekerja','wirausaha'=>'Wirausaha','belum_diketahui'=>'Belum Diketahui'] as $v => $l)
            <option value="{{ $v }}" {{ request('status_setelah_lulus') == $v ? 'selected' : '' }}>{{ $l }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 bg-gray-100 text-gray-600 rounded-lg text-xs font-semibold hover:bg-gray-200">Filter</button>
    </form>

    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
        <table class="w-full text-xs">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase">Nama</th>
                    <th class="text-center px-4 py-3 font-semibold text-gray-500 uppercase">Lulus</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase">Jurusan</th>
                    <th class="text-center px-4 py-3 font-semibold text-gray-500 uppercase">Status</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase">Institusi/Perusahaan</th>
                    <th class="text-center px-4 py-3 font-semibold text-gray-500 uppercase">Kontak</th>
                    <th class="text-center px-4 py-3 font-semibold text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($alumni as $a)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">
                        <p class="font-medium text-slate-800">{{ $a->nama_lengkap }}</p>
                        <p class="text-[10px] text-gray-400">NIS: {{ $a->nis ?? '-' }}</p>
                    </td>
                    <td class="px-4 py-3 text-center font-bold">{{ $a->tahun_lulus }}</td>
                    <td class="px-4 py-3 text-gray-500">{{ $a->jurusan ?? '-' }}</td>
                    <td class="px-4 py-3 text-center">
                        @php $stColors = ['kuliah'=>'bg-blue-50 text-blue-600','bekerja'=>'bg-green-50 text-green-600','wirausaha'=>'bg-amber-50 text-amber-600','belum_diketahui'=>'bg-gray-100 text-gray-400']; @endphp
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $stColors[$a->status_setelah_lulus] ?? '' }}">{{ ucfirst(str_replace('_',' ',$a->status_setelah_lulus)) }}</span>
                    </td>
                    <td class="px-4 py-3 text-gray-500">{{ $a->institusi ?? '-' }}</td>
                    <td class="px-4 py-3 text-center text-gray-400">{{ $a->no_hp ?? $a->email ?? '-' }}</td>
                    <td class="px-4 py-3 text-center">
                        <div class="flex items-center justify-center gap-1">
                            <a href="{{ route('alumni.edit', $a) }}" class="p-1 text-blue-500 hover:bg-blue-50 rounded"><span class="material-symbols-outlined !text-sm">edit</span></a>
                            <form method="POST" action="{{ route('alumni.destroy', $a) }}" class="inline" onsubmit="return confirm('Yakin hapus?')">
                                @csrf @method('DELETE')
                                <button class="p-1 text-red-500 hover:bg-red-50 rounded"><span class="material-symbols-outlined !text-sm">delete</span></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-4 py-8 text-center text-gray-400">Belum ada data alumni.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($alumni->hasPages())
    <div class="mt-4">{{ $alumni->withQueryString()->links() }}</div>
    @endif
</x-data-table>
@endsection

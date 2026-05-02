@extends('layouts.app')

@section('content')
<x-data-table title="Inventaris Aset" subtitle="Kelola data aset dan barang milik sekolah">
    <x-slot:actions>
        <a href="{{ route('assets.categories') }}" class="inline-flex items-center gap-1.5 px-3 py-2 border border-gray-200 text-gray-600 rounded-lg font-bold text-xs hover:bg-gray-50">
            <span class="material-symbols-outlined !text-base">category</span> Kategori
        </a>
        <a href="{{ route('assets.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#1d63ed] text-white rounded-lg font-bold text-xs hover:bg-blue-700">
            <span class="material-symbols-outlined !text-base">add</span> Tambah Aset
        </a>
    </x-slot:actions>

    <!-- Summary -->
    <div class="grid grid-cols-2 md:grid-cols-5 gap-3 mb-6">
        <div class="bg-white border border-gray-200 rounded-xl p-3 text-center">
            <p class="text-xl font-bold text-slate-800">{{ $summary['total'] }}</p>
            <p class="text-[10px] text-gray-400 uppercase font-semibold">Total Aset</p>
        </div>
        <div class="bg-green-50 border border-green-200 rounded-xl p-3 text-center">
            <p class="text-xl font-bold text-green-600">{{ $summary['baik'] }}</p>
            <p class="text-[10px] text-green-500 uppercase font-semibold">Kondisi Baik</p>
        </div>
        <div class="bg-red-50 border border-red-200 rounded-xl p-3 text-center">
            <p class="text-xl font-bold text-red-600">{{ $summary['rusak'] }}</p>
            <p class="text-[10px] text-red-500 uppercase font-semibold">Rusak</p>
        </div>
        <div class="bg-amber-50 border border-amber-200 rounded-xl p-3 text-center">
            <p class="text-xl font-bold text-amber-600">{{ $summary['dipinjam'] }}</p>
            <p class="text-[10px] text-amber-500 uppercase font-semibold">Dipinjam</p>
        </div>
        <div class="bg-blue-50 border border-blue-200 rounded-xl p-3 text-center">
            <p class="text-lg font-bold text-blue-600">Rp {{ number_format($summary['total_nilai'], 0, ',', '.') }}</p>
            <p class="text-[10px] text-blue-500 uppercase font-semibold">Total Nilai</p>
        </div>
    </div>

    <!-- Filter -->
    <form method="GET" class="flex flex-wrap gap-3 mb-4">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari aset..."
            class="px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:border-[#1d63ed] w-full sm:w-auto">
        <select name="category_id" class="px-3 py-2 border border-gray-200 rounded-lg text-xs">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->nama_kategori }}</option>
            @endforeach
        </select>
        <select name="kondisi" class="px-3 py-2 border border-gray-200 rounded-lg text-xs">
            <option value="">Semua Kondisi</option>
            <option value="baik" {{ request('kondisi') == 'baik' ? 'selected' : '' }}>Baik</option>
            <option value="rusak_ringan" {{ request('kondisi') == 'rusak_ringan' ? 'selected' : '' }}>Rusak Ringan</option>
            <option value="rusak_berat" {{ request('kondisi') == 'rusak_berat' ? 'selected' : '' }}>Rusak Berat</option>
            <option value="hilang" {{ request('kondisi') == 'hilang' ? 'selected' : '' }}>Hilang</option>
        </select>
        <button type="submit" class="px-4 py-2 bg-gray-100 text-gray-600 rounded-lg text-xs font-semibold hover:bg-gray-200">Filter</button>
    </form>

    <!-- Table -->
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
        <table class="w-full text-xs">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase">Kode</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase">Nama Aset</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase">Kategori</th>
                    <th class="text-center px-4 py-3 font-semibold text-gray-500 uppercase">Jumlah</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase">Lokasi</th>
                    <th class="text-center px-4 py-3 font-semibold text-gray-500 uppercase">Kondisi</th>
                    <th class="text-center px-4 py-3 font-semibold text-gray-500 uppercase">Status</th>
                    <th class="text-center px-4 py-3 font-semibold text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($assets as $asset)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3"><span class="px-2 py-0.5 rounded bg-blue-50 text-[#1d63ed] font-bold text-[10px]">{{ $asset->kode_aset }}</span></td>
                    <td class="px-4 py-3">
                        <p class="font-medium text-slate-800">{{ $asset->nama_aset }}</p>
                        <p class="text-[10px] text-gray-400">{{ $asset->merk }} {{ $asset->tipe }}</p>
                    </td>
                    <td class="px-4 py-3 text-gray-500">{{ $asset->category->nama_kategori ?? '-' }}</td>
                    <td class="px-4 py-3 text-center font-mono">{{ $asset->jumlah }} {{ $asset->satuan }}</td>
                    <td class="px-4 py-3 text-gray-500">{{ $asset->lokasi ?? '-' }}</td>
                    <td class="px-4 py-3 text-center">
                        @php $kondisiColors = ['baik' => 'bg-green-50 text-green-600', 'rusak_ringan' => 'bg-amber-50 text-amber-600', 'rusak_berat' => 'bg-red-50 text-red-600', 'hilang' => 'bg-gray-100 text-gray-500']; @endphp
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $kondisiColors[$asset->kondisi] ?? '' }}">{{ str_replace('_', ' ', $asset->kondisi) }}</span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        @php $statusColors = ['tersedia' => 'bg-green-50 text-green-600', 'dipinjam' => 'bg-amber-50 text-amber-600', 'maintenance' => 'bg-blue-50 text-blue-600', 'dihapuskan' => 'bg-gray-100 text-gray-400']; @endphp
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $statusColors[$asset->status] ?? '' }}">{{ $asset->status }}</span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <div class="flex items-center justify-center gap-1">
                            <a href="{{ route('assets.edit', $asset) }}" class="p-1 text-blue-500 hover:bg-blue-50 rounded"><span class="material-symbols-outlined !text-sm">edit</span></a>
                            <form method="POST" action="{{ route('assets.destroy', $asset) }}" class="inline" onsubmit="return confirm('Yakin hapus aset ini?')">
                                @csrf @method('DELETE')
                                <button class="p-1 text-red-500 hover:bg-red-50 rounded"><span class="material-symbols-outlined !text-sm">delete</span></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="px-4 py-8 text-center text-gray-400">Belum ada data aset.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($assets->hasPages())
    <div class="mt-4">{{ $assets->withQueryString()->links() }}</div>
    @endif
</x-data-table>
@endsection

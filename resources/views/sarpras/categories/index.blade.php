@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('assets.index') }}" class="text-xs text-gray-400 hover:text-[#033E8C] flex items-center gap-1"><span class="material-symbols-outlined !text-sm">arrow_back</span> Kembali ke Inventaris</a>
        <h1 class="text-xl font-bold text-slate-800 mt-2">Kategori Aset</h1>
    </div>

    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 text-xs rounded-lg p-3 mb-4 flex items-center gap-2">
        <span class="material-symbols-outlined !text-lg">check_circle</span> {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="bg-red-50 border border-red-200 text-red-700 text-xs rounded-lg p-3 mb-4 flex items-center gap-2">
        <span class="material-symbols-outlined !text-lg">error</span> {{ session('error') }}
    </div>
    @endif

    <div class="bg-white border border-gray-200 rounded-xl p-5 mb-6">
        <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-3">Tambah Kategori</h3>
        <form method="POST" action="{{ route('assets.store-category') }}" class="grid grid-cols-1 md:grid-cols-3 gap-3">
            @csrf
            <input type="text" name="kode" placeholder="ELK" required class="px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:border-[#033E8C]">
            <input type="text" name="nama_kategori" placeholder="Elektronik" required class="px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:border-[#033E8C]">
            <div class="flex gap-2">
                <input type="text" name="deskripsi" placeholder="Deskripsi (opsional)" class="px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:border-[#033E8C] flex-1">
                <button type="submit" class="px-4 py-2 bg-[#033E8C] text-white rounded-lg text-xs font-bold hover:bg-blue-700">Tambah</button>
            </div>
        </form>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
        <table class="w-full text-xs">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase">Kode</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase">Nama Kategori</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase">Deskripsi</th>
                    <th class="text-center px-4 py-3 font-semibold text-gray-500 uppercase">Jumlah Aset</th>
                    <th class="text-center px-4 py-3 font-semibold text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($categories as $cat)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3"><span class="px-2 py-0.5 rounded bg-blue-50 text-[#033E8C] font-bold text-[10px]">{{ $cat->kode }}</span></td>
                    <td class="px-4 py-3 font-medium text-slate-800">{{ $cat->nama_kategori }}</td>
                    <td class="px-4 py-3 text-gray-500">{{ $cat->deskripsi ?? '-' }}</td>
                    <td class="px-4 py-3 text-center font-bold">{{ $cat->assets_count }}</td>
                    <td class="px-4 py-3 text-center">
                        <form method="POST" action="{{ route('assets.destroy-category', $cat) }}" class="inline" onsubmit="return confirm('Yakin hapus kategori ini?')">
                            @csrf @method('DELETE')
                            <button class="p-1 text-red-500 hover:bg-red-50 rounded"><span class="material-symbols-outlined !text-sm">delete</span></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-gray-400">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

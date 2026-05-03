@extends('layouts.app')

@section('content')
<div class="space-y-6" x-data="{ showForm: false }">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                <span class="material-symbols-outlined text-purple-600">person_pin</span>
                Buku Tamu
            </h1>
            <p class="text-sm text-gray-500 mt-1">Pencatatan tamu yang berkunjung ke sekolah</p>
        </div>
        <button @click="showForm = !showForm" class="px-4 py-2 bg-purple-600 text-white rounded-lg text-xs font-semibold hover:bg-purple-700 flex items-center gap-2">
            <span class="material-symbols-outlined !text-sm" x-text="showForm ? 'close' : 'add'"></span>
            <span x-text="showForm ? 'Tutup Form' : 'Catat Tamu Baru'"></span>
        </button>
    </div>

    <!-- Quick Add Form -->
    <div x-show="showForm" x-transition.collapse class="bg-white rounded-xl shadow-sm border border-purple-100 p-6">
        <h3 class="text-sm font-bold text-gray-800 mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined !text-lg text-purple-600">person_add</span> Form Tamu Baru
        </h3>
        <form method="POST" action="{{ route('tu.buku-tamu.store') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Nama Tamu <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_tamu" value="{{ old('nama_tamu') }}" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-purple-500/20 focus:border-purple-500" required placeholder="Nama lengkap tamu">
                </div>
                <div>
                    <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Instansi</label>
                    <input type="text" name="instansi" value="{{ old('instansi') }}" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-purple-500/20 focus:border-purple-500" placeholder="Asal instansi">
                </div>
                <div>
                    <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">No. HP</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp') }}" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-purple-500/20 focus:border-purple-500" placeholder="08xxxxxxxxxx">
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Keperluan <span class="text-red-500">*</span></label>
                    <input type="text" name="keperluan" value="{{ old('keperluan') }}" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-purple-500/20 focus:border-purple-500" required placeholder="Tujuan kunjungan">
                </div>
                <div>
                    <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Menemui</label>
                    <input type="text" name="menemui_nama" value="{{ old('menemui_nama') }}" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-purple-500/20 focus:border-purple-500" placeholder="Nama yang ditemui">
                </div>
            </div>
            <button type="submit" class="px-5 py-2 bg-purple-600 text-white rounded-lg text-xs font-semibold hover:bg-purple-700 flex items-center gap-2">
                <span class="material-symbols-outlined !text-sm">save</span> Catat Tamu
            </button>
        </form>
    </div>

    <!-- Filter -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
        <form method="GET" class="flex flex-wrap items-end gap-3">
            <div class="flex-1 min-w-[200px]">
                <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Cari Nama</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama tamu..." class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-purple-500/20 focus:border-purple-500">
            </div>
            <div class="w-48">
                <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Tanggal</label>
                <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-purple-500/20 focus:border-purple-500">
            </div>
            <button type="submit" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-xs font-semibold hover:bg-gray-200 flex items-center gap-1">
                <span class="material-symbols-outlined !text-sm">search</span> Filter
            </button>
            @if(request()->hasAny(['search', 'tanggal']))
            <a href="{{ route('tu.buku-tamu.index') }}" class="px-3 py-2 text-xs text-gray-500 hover:text-red-500">Reset</a>
            @endif
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600 uppercase tracking-wider text-[10px]">Nama Tamu</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600 uppercase tracking-wider text-[10px]">Instansi</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600 uppercase tracking-wider text-[10px]">Keperluan</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600 uppercase tracking-wider text-[10px]">Menemui</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600 uppercase tracking-wider text-[10px]">Jam Masuk</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600 uppercase tracking-wider text-[10px]">Jam Keluar</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600 uppercase tracking-wider text-[10px]">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($guests as $guest)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3">
                            <p class="font-semibold text-gray-800">{{ $guest->nama_tamu }}</p>
                            @if($guest->no_hp)
                            <p class="text-[10px] text-gray-400">{{ $guest->no_hp }}</p>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-gray-600">{{ $guest->instansi ?? '-' }}</td>
                        <td class="px-4 py-3 text-gray-700">{{ Str::limit($guest->keperluan, 30) }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $guest->menemui?->nama_lengkap ?? $guest->menemui_nama ?? '-' }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $guest->jam_masuk?->format('d/m/Y H:i') }}</td>
                        <td class="px-4 py-3">
                            @if($guest->jam_keluar)
                            <span class="text-green-600 font-medium">{{ $guest->jam_keluar->format('H:i') }}</span>
                            @else
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-yellow-100 text-yellow-700 animate-pulse">Masih di lokasi</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if(!$guest->jam_keluar)
                            <form method="POST" action="{{ route('tu.buku-tamu.keluar', $guest) }}" class="inline">
                                @csrf
                                <button class="px-3 py-1.5 bg-green-50 text-green-700 rounded-lg text-[10px] font-semibold hover:bg-green-100 flex items-center gap-1 mx-auto">
                                    <span class="material-symbols-outlined !text-xs">logout</span> Keluar
                                </button>
                            </form>
                            @else
                            <span class="text-gray-400 text-[10px]">✓ Selesai</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-12 text-center">
                            <span class="material-symbols-outlined !text-4xl text-gray-300">person_pin</span>
                            <p class="text-gray-400 mt-2">Belum ada tamu tercatat</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($guests->hasPages())
        <div class="px-4 py-3 border-t border-gray-100">{{ $guests->withQueryString()->links() }}</div>
        @endif
    </div>
</div>
@endsection

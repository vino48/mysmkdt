@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                <span class="material-symbols-outlined text-green-600">inbox</span>
                Surat Masuk
            </h1>
            <p class="text-sm text-gray-500 mt-1">Pencatatan & disposisi surat masuk</p>
        </div>
        <a href="{{ route('tu.surat-masuk.create') }}" class="px-4 py-2 bg-green-600 text-white rounded-lg text-xs font-semibold hover:bg-green-700 flex items-center gap-2">
            <span class="material-symbols-outlined !text-sm">add</span> Catat Surat Masuk
        </a>
    </div>

    <!-- Filter -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
        <form method="GET" class="flex flex-wrap items-end gap-3">
            <div class="flex-1 min-w-[200px]">
                <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Cari</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Nomor, perihal, asal surat..." class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-green-500/20 focus:border-green-500">
            </div>
            <div class="w-40">
                <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Status</label>
                <select name="status" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-green-500/20 focus:border-green-500">
                    <option value="">Semua</option>
                    <option value="diterima" {{ request('status') === 'diterima' ? 'selected' : '' }}>Diterima</option>
                    <option value="didisposisi" {{ request('status') === 'didisposisi' ? 'selected' : '' }}>Didisposisi</option>
                    <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>
            <button type="submit" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-xs font-semibold hover:bg-gray-200 flex items-center gap-1">
                <span class="material-symbols-outlined !text-sm">search</span> Filter
            </button>
            @if(request()->hasAny(['search', 'status']))
            <a href="{{ route('tu.surat-masuk.index') }}" class="px-3 py-2 text-xs text-gray-500 hover:text-red-500">Reset</a>
            @endif
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600 uppercase tracking-wider text-[10px]">No. Agenda</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600 uppercase tracking-wider text-[10px]">No. Surat</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600 uppercase tracking-wider text-[10px]">Tgl Diterima</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600 uppercase tracking-wider text-[10px]">Asal Surat</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600 uppercase tracking-wider text-[10px]">Perihal</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600 uppercase tracking-wider text-[10px]">Sifat</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600 uppercase tracking-wider text-[10px]">Status</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600 uppercase tracking-wider text-[10px]">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($letters as $letter)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3 font-mono font-semibold text-green-700">{{ $letter->nomor_agenda }}</td>
                        <td class="px-4 py-3 font-mono text-gray-700">{{ $letter->nomor_surat_masuk }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $letter->tanggal_diterima?->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 text-gray-700 font-medium">{{ Str::limit($letter->asal_surat, 25) }}</td>
                        <td class="px-4 py-3">
                            <p class="font-semibold text-gray-800">{{ Str::limit($letter->perihal, 35) }}</p>
                            @if($letter->dispositions->count() > 0)
                            <p class="text-[10px] text-blue-500 mt-0.5">{{ $letter->dispositions->count() }} disposisi</p>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $letter->sifat === 'rahasia' ? 'bg-red-100 text-red-700' : ($letter->sifat === 'segera' ? 'bg-orange-100 text-orange-700' : 'bg-gray-100 text-gray-600') }}">
                                {{ ucfirst($letter->sifat) }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $letter->status === 'selesai' ? 'bg-green-100 text-green-700' : ($letter->status === 'didisposisi' ? 'bg-blue-100 text-blue-700' : 'bg-yellow-100 text-yellow-700') }}">
                                {{ ucfirst(str_replace('_', ' ', $letter->status ?? 'diterima')) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex items-center justify-center gap-1">
                                <a href="{{ route('tu.surat-masuk.show', $letter) }}" class="p-1.5 hover:bg-blue-50 rounded-lg text-gray-400 hover:text-blue-600" title="Detail & Disposisi">
                                    <span class="material-symbols-outlined !text-base">visibility</span>
                                </a>
                                @if($letter->file_scan)
                                <a href="{{ Storage::url($letter->file_scan) }}" target="_blank" class="p-1.5 hover:bg-green-50 rounded-lg text-gray-400 hover:text-green-600" title="Lihat Scan">
                                    <span class="material-symbols-outlined !text-base">picture_as_pdf</span>
                                </a>
                                @endif
                                <form method="POST" action="{{ route('tu.surat-masuk.destroy', $letter) }}" onsubmit="return confirm('Hapus surat masuk ini?')" class="inline">
                                    @csrf @method('DELETE')
                                    <button class="p-1.5 hover:bg-red-50 rounded-lg text-gray-400 hover:text-red-600" title="Hapus">
                                        <span class="material-symbols-outlined !text-base">delete</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-4 py-12 text-center">
                            <span class="material-symbols-outlined !text-4xl text-gray-300">inbox</span>
                            <p class="text-gray-400 mt-2">Belum ada surat masuk</p>
                            <a href="{{ route('tu.surat-masuk.create') }}" class="inline-flex items-center gap-1 mt-3 px-4 py-2 bg-green-600 text-white rounded-lg text-xs font-semibold hover:bg-green-700">
                                <span class="material-symbols-outlined !text-sm">add</span> Catat Surat Masuk
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($letters->hasPages())
        <div class="px-4 py-3 border-t border-gray-100">{{ $letters->withQueryString()->links() }}</div>
        @endif
    </div>
</div>
@endsection

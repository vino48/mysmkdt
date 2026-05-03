@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                <span class="material-symbols-outlined text-brand-primary">request_quote</span> RKAS / BOS
            </h1>
            <p class="text-sm text-gray-500 mt-1">Rencana Kegiatan dan Anggaran Sekolah</p>
        </div>
        <a href="{{ route('keuangan.rkas.create') }}" class="px-4 py-2 bg-brand-primary text-white rounded-lg text-xs font-semibold hover:bg-blue-700 flex items-center gap-2">
            <span class="material-symbols-outlined !text-sm">add</span> Tambah RKAS
        </a>
    </div>

    <!-- Filter -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
        <form method="GET" class="flex flex-wrap items-end gap-3">
            <div class="flex-1 min-w-[180px]">
                <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Cari</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama kegiatan, kode..." class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs">
            </div>
            <div class="w-40">
                <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Sumber Dana</label>
                <select name="sumber_dana" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs">
                    <option value="">Semua</option>
                    @foreach(['BOS','BOP','Komite','Yayasan','Lainnya'] as $sd)
                    <option value="{{ $sd }}" {{ request('sumber_dana') === $sd ? 'selected' : '' }}>{{ $sd }}</option>
                    @endforeach
                </select>
            </div>
            <div class="w-36">
                <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Status</label>
                <select name="status" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs">
                    <option value="">Semua</option>
                    @foreach(['draft','disetujui','berjalan','selesai'] as $st)
                    <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-xs font-semibold hover:bg-gray-200">Filter</button>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600 text-[10px] uppercase">Kode</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600 text-[10px] uppercase">Kegiatan</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600 text-[10px] uppercase">Sumber</th>
                        <th class="text-right px-4 py-3 font-semibold text-gray-600 text-[10px] uppercase">Anggaran</th>
                        <th class="text-right px-4 py-3 font-semibold text-gray-600 text-[10px] uppercase">Realisasi</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600 text-[10px] uppercase">%</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600 text-[10px] uppercase">Status</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600 text-[10px] uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($items as $item)
                    @php $persen = $item->persentaseRealisasi(); @endphp
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-mono font-semibold text-brand-primary">{{ $item->kode_rkas }}</td>
                        <td class="px-4 py-3">
                            <p class="font-semibold text-gray-800">{{ Str::limit($item->nama_kegiatan, 35) }}</p>
                            @if($item->program)<p class="text-[10px] text-gray-400">{{ $item->program }}</p>@endif
                        </td>
                        <td class="px-4 py-3"><span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-blue-100 text-blue-700">{{ $item->sumber_dana }}</span></td>
                        <td class="px-4 py-3 text-right font-mono text-gray-700">{{ number_format($item->anggaran, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-right font-mono text-gray-700">{{ number_format($item->realisasi, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="text-[10px] font-bold {{ $persen > 90 ? 'text-red-600' : ($persen > 70 ? 'text-yellow-600' : 'text-green-600') }}">{{ $persen }}%</span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $item->status === 'selesai' ? 'bg-green-100 text-green-700' : ($item->status === 'berjalan' ? 'bg-blue-100 text-blue-700' : ($item->status === 'disetujui' ? 'bg-purple-100 text-purple-700' : 'bg-gray-100 text-gray-600')) }}">
                                {{ ucfirst($item->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex items-center justify-center gap-1">
                                @if($item->status === 'draft')
                                <form method="POST" action="{{ route('keuangan.rkas.approve', $item) }}" class="inline">
                                    @csrf
                                    <button class="p-1 hover:bg-green-50 rounded text-gray-400 hover:text-green-600" title="Setujui">
                                        <span class="material-symbols-outlined !text-sm">check_circle</span>
                                    </button>
                                </form>
                                @endif
                                <form method="POST" action="{{ route('keuangan.rkas.destroy', $item) }}" onsubmit="return confirm('Hapus RKAS ini?')" class="inline">
                                    @csrf @method('DELETE')
                                    <button class="p-1 hover:bg-red-50 rounded text-gray-400 hover:text-red-600" title="Hapus">
                                        <span class="material-symbols-outlined !text-sm">delete</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="px-4 py-12 text-center"><span class="material-symbols-outlined !text-4xl text-gray-300">request_quote</span><p class="text-gray-400 mt-2">Belum ada data RKAS</p></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($items->hasPages())<div class="px-4 py-3 border-t border-gray-100">{{ $items->withQueryString()->links() }}</div>@endif
    </div>
</div>
@endsection

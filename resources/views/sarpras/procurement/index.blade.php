@extends('layouts.app')

@section('content')
<x-data-table title="Pengadaan Barang" subtitle="Kelola pengajuan dan tracking pengadaan">
    <x-slot:actions>
        <a href="{{ route('procurement.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#1d63ed] text-white rounded-lg font-bold text-xs hover:bg-blue-700">
            <span class="material-symbols-outlined !text-base">add</span> Ajukan Pengadaan
        </a>
    </x-slot:actions>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
        <div class="bg-amber-50 border border-amber-200 rounded-xl p-3 text-center">
            <p class="text-xl font-bold text-amber-600">{{ $summary['diajukan'] }}</p>
            <p class="text-[10px] text-amber-500 uppercase font-semibold">Diajukan</p>
        </div>
        <div class="bg-green-50 border border-green-200 rounded-xl p-3 text-center">
            <p class="text-xl font-bold text-green-600">{{ $summary['disetujui'] }}</p>
            <p class="text-[10px] text-green-500 uppercase font-semibold">Disetujui</p>
        </div>
        <div class="bg-blue-50 border border-blue-200 rounded-xl p-3 text-center">
            <p class="text-xl font-bold text-blue-600">{{ $summary['proses'] }}</p>
            <p class="text-[10px] text-blue-500 uppercase font-semibold">Proses Beli</p>
        </div>
        <div class="bg-purple-50 border border-purple-200 rounded-xl p-3 text-center">
            <p class="text-lg font-bold text-purple-600">Rp {{ number_format($summary['total_estimasi'], 0, ',', '.') }}</p>
            <p class="text-[10px] text-purple-500 uppercase font-semibold">Total Estimasi</p>
        </div>
    </div>

    <form method="GET" class="flex flex-wrap gap-3 mb-4">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari barang..."
            class="px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:border-[#1d63ed] w-full sm:w-auto">
        <select name="status" class="px-3 py-2 border border-gray-200 rounded-lg text-xs">
            <option value="">Semua Status</option>
            @foreach(['diajukan', 'disetujui', 'ditolak', 'proses_beli', 'selesai'] as $s)
            <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $s)) }}</option>
            @endforeach
        </select>
        <select name="prioritas" class="px-3 py-2 border border-gray-200 rounded-lg text-xs">
            <option value="">Semua Prioritas</option>
            @foreach(['rendah', 'sedang', 'tinggi', 'urgent'] as $p)
            <option value="{{ $p }}" {{ request('prioritas') == $p ? 'selected' : '' }}>{{ ucfirst($p) }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 bg-gray-100 text-gray-600 rounded-lg text-xs font-semibold hover:bg-gray-200">Filter</button>
    </form>

    <div class="space-y-3">
        @forelse($procurements as $p)
        <div class="bg-white border border-gray-200 rounded-xl p-4" x-data="{ showAction: false }">
            <div class="flex items-start justify-between">
                <div class="flex items-center gap-3">
                    @php
                        $prioColors = ['rendah' => 'bg-gray-100 text-gray-500', 'sedang' => 'bg-blue-50 text-blue-600', 'tinggi' => 'bg-amber-50 text-amber-600', 'urgent' => 'bg-red-50 text-red-600'];
                        $statusColors = ['diajukan' => 'bg-amber-50 text-amber-600', 'disetujui' => 'bg-green-50 text-green-600', 'ditolak' => 'bg-red-50 text-red-600', 'proses_beli' => 'bg-blue-50 text-blue-600', 'selesai' => 'bg-green-50 text-green-700'];
                    @endphp
                    <div class="w-10 h-10 {{ $prioColors[$p->prioritas] ?? '' }} rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined !text-xl">shopping_cart</span>
                    </div>
                    <div>
                        <p class="font-bold text-sm text-slate-800">{{ $p->nama_barang }}</p>
                        <p class="text-[10px] text-gray-400">{{ $p->nomor_pengajuan }} • {{ $p->jumlah }} {{ $p->satuan }} • Oleh: {{ $p->requester->nama_lengkap ?? '-' }}</p>
                        <p class="text-xs text-gray-500 mt-0.5">{{ $p->alasan }}</p>
                        @if($p->catatan_approval)<p class="text-xs text-blue-600 mt-0.5"><strong>Catatan:</strong> {{ $p->catatan_approval }}</p>@endif
                    </div>
                </div>
                <div class="flex flex-col items-end gap-1">
                    <div class="flex items-center gap-2">
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $prioColors[$p->prioritas] ?? '' }}">{{ ucfirst($p->prioritas) }}</span>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $statusColors[$p->status] ?? '' }}">{{ ucfirst(str_replace('_', ' ', $p->status)) }}</span>
                    </div>
                    <p class="text-xs font-mono text-gray-500">Rp {{ number_format($p->estimasi_harga, 0, ',', '.') }}</p>
                    <div class="flex gap-1 mt-1">
                        @if($p->status === 'diajukan' && auth()->user()->hasAnyRole(['super_admin', 'kepala_sekolah', 'waka_sarpras']))
                        <button @click="showAction = !showAction" class="px-2 py-0.5 bg-blue-50 text-blue-600 rounded text-[10px] font-bold hover:bg-blue-100">Approval</button>
                        @endif
                        @if($p->status === 'disetujui')
                        <form method="POST" action="{{ route('procurement.update-status', $p) }}" class="inline">
                            @csrf
                            <input type="hidden" name="status" value="proses_beli">
                            <button class="px-2 py-0.5 bg-blue-50 text-blue-600 rounded text-[10px] font-bold hover:bg-blue-100">Proses Beli</button>
                        </form>
                        @endif
                        @if($p->status === 'proses_beli')
                        <form method="POST" action="{{ route('procurement.update-status', $p) }}" class="inline">
                            @csrf
                            <input type="hidden" name="status" value="selesai">
                            <button class="px-2 py-0.5 bg-green-50 text-green-600 rounded text-[10px] font-bold hover:bg-green-100">✓ Selesai</button>
                        </form>
                        @endif
                        @if($p->status === 'diajukan')
                        <form method="POST" action="{{ route('procurement.destroy', $p) }}" class="inline" onsubmit="return confirm('Yakin hapus?')">
                            @csrf @method('DELETE')
                            <button class="p-1 text-red-500 hover:bg-red-50 rounded"><span class="material-symbols-outlined !text-sm">delete</span></button>
                        </form>
                        @endif
                    </div>
                </div>
            </div>
            <!-- Approval Form -->
            <div x-show="showAction" x-transition class="mt-3 pt-3 border-t border-gray-100">
                <form method="POST" action="{{ route('procurement.approve', $p) }}" class="flex flex-wrap gap-2 items-end">
                    @csrf
                    <select name="status" class="px-2 py-1.5 border border-gray-200 rounded-lg text-xs">
                        <option value="disetujui">✓ Setujui</option>
                        <option value="ditolak">✗ Tolak</option>
                    </select>
                    <input type="text" name="catatan_approval" placeholder="Catatan..." class="px-2 py-1.5 border border-gray-200 rounded-lg text-xs flex-1">
                    <button type="submit" class="px-3 py-1.5 bg-[#1d63ed] text-white rounded-lg text-xs font-bold">Simpan</button>
                </form>
            </div>
        </div>
        @empty
        <div class="bg-white border border-gray-200 rounded-xl p-8 text-center text-gray-400 text-xs">Belum ada pengajuan pengadaan.</div>
        @endforelse
    </div>

    @if($procurements->hasPages())
    <div class="mt-4">{{ $procurements->withQueryString()->links() }}</div>
    @endif
</x-data-table>
@endsection

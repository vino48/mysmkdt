@extends('layouts.app')

@section('content')
<x-data-table title="Peminjaman Aset" subtitle="Kelola peminjaman ruang, alat, dan barang">
    <x-slot:actions>
        <a href="{{ route('asset-loans.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#1d63ed] text-white rounded-lg font-bold text-xs hover:bg-blue-700">
            <span class="material-symbols-outlined !text-base">add</span> Pinjam Aset
        </a>
    </x-slot:actions>

    <div class="grid grid-cols-3 gap-3 mb-6">
        <div class="bg-amber-50 border border-amber-200 rounded-xl p-3 text-center">
            <p class="text-xl font-bold text-amber-600">{{ $summary['dipinjam'] }}</p>
            <p class="text-[10px] text-amber-500 uppercase font-semibold">Sedang Dipinjam</p>
        </div>
        <div class="bg-red-50 border border-red-200 rounded-xl p-3 text-center">
            <p class="text-xl font-bold text-red-600">{{ $summary['terlambat'] }}</p>
            <p class="text-[10px] text-red-500 uppercase font-semibold">Terlambat</p>
        </div>
        <div class="bg-green-50 border border-green-200 rounded-xl p-3 text-center">
            <p class="text-xl font-bold text-green-600">{{ $summary['dikembalikan'] }}</p>
            <p class="text-[10px] text-green-500 uppercase font-semibold">Dikembalikan</p>
        </div>
    </div>

    <form method="GET" class="flex flex-wrap gap-3 mb-4">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari aset/peminjam..."
            class="px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:border-[#1d63ed] w-full sm:w-auto">
        <select name="status" class="px-3 py-2 border border-gray-200 rounded-lg text-xs">
            <option value="">Semua Status</option>
            <option value="dipinjam" {{ request('status') == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
            <option value="dikembalikan" {{ request('status') == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
            <option value="terlambat" {{ request('status') == 'terlambat' ? 'selected' : '' }}>Terlambat</option>
        </select>
        <button type="submit" class="px-4 py-2 bg-gray-100 text-gray-600 rounded-lg text-xs font-semibold hover:bg-gray-200">Filter</button>
    </form>

    <div class="space-y-3">
        @forelse($loans as $loan)
        @php $isLate = $loan->status === 'dipinjam' && $loan->tanggal_kembali_rencana < now(); @endphp
        <div class="bg-white border {{ $isLate ? 'border-red-300' : 'border-gray-200' }} rounded-xl p-4">
            <div class="flex items-start justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 {{ $loan->status === 'dikembalikan' ? 'bg-green-50 text-green-600' : ($isLate ? 'bg-red-50 text-red-600' : 'bg-amber-50 text-amber-600') }} rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined !text-xl">{{ $loan->status === 'dikembalikan' ? 'check_circle' : 'swap_horiz' }}</span>
                    </div>
                    <div>
                        <p class="font-bold text-sm text-slate-800">{{ $loan->asset->nama_aset ?? '-' }}</p>
                        <p class="text-[10px] text-gray-400">Peminjam: {{ $loan->borrower->nama_lengkap ?? '-' }} • {{ $loan->keperluan }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-[10px] text-gray-400">{{ $loan->tanggal_pinjam->format('d/m') }} → {{ $loan->tanggal_kembali_rencana->format('d/m/Y') }}</span>
                    @if($loan->status === 'dipinjam')
                    <form method="POST" action="{{ route('asset-loans.return', $loan) }}" class="inline">
                        @csrf
                        <button class="px-2 py-0.5 bg-green-50 text-green-600 rounded text-[10px] font-bold hover:bg-green-100">✓ Kembalikan</button>
                    </form>
                    @else
                    <span class="px-2 py-0.5 rounded bg-green-50 text-green-600 text-[10px] font-bold">Kembali {{ $loan->tanggal_kembali_aktual?->format('d/m') }}</span>
                    @endif
                    <form method="POST" action="{{ route('asset-loans.destroy', $loan) }}" class="inline" onsubmit="return confirm('Yakin hapus?')">
                        @csrf @method('DELETE')
                        <button class="p-1 text-red-500 hover:bg-red-50 rounded"><span class="material-symbols-outlined !text-sm">delete</span></button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="bg-white border border-gray-200 rounded-xl p-8 text-center text-gray-400 text-xs">Belum ada data peminjaman.</div>
        @endforelse
    </div>

    @if($loans->hasPages())
    <div class="mt-4">{{ $loans->withQueryString()->links() }}</div>
    @endif
</x-data-table>
@endsection

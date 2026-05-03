@extends('layouts.app')

@section('content')
<div class="space-y-6" x-data="{ showForm: false }">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                <span class="material-symbols-outlined text-green-600">receipt_long</span> Buku Kas Umum
            </h1>
            <p class="text-sm text-gray-500 mt-1">Pencatatan pemasukan & pengeluaran kas sekolah</p>
        </div>
        <div class="flex gap-2">
            <span class="px-4 py-2 bg-gradient-to-r from-green-600 to-emerald-500 text-white rounded-lg text-xs font-bold">
                Saldo: Rp {{ number_format($saldo, 0, ',', '.') }}
            </span>
            <button @click="showForm = !showForm" class="px-4 py-2 bg-brand-primary text-white rounded-lg text-xs font-semibold hover:bg-blue-700 flex items-center gap-2">
                <span class="material-symbols-outlined !text-sm" x-text="showForm ? 'close' : 'add'"></span>
                <span x-text="showForm ? 'Tutup' : 'Catat Transaksi'"></span>
            </button>
        </div>
    </div>

    <!-- Quick Add Form -->
    <div x-show="showForm" x-transition.collapse class="bg-white rounded-xl shadow-sm border border-green-100 p-6">
        <h3 class="text-sm font-bold text-gray-800 mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined !text-lg text-green-600">add_card</span> Catat Transaksi Baru
        </h3>
        <form method="POST" action="{{ route('keuangan.kas.store') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="text-[11px] font-semibold text-gray-500 uppercase">Tanggal <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal" value="{{ old('tanggal', now()->format('Y-m-d')) }}" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs" required>
                </div>
                <div>
                    <label class="text-[11px] font-semibold text-gray-500 uppercase">Jenis <span class="text-red-500">*</span></label>
                    <select name="jenis" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs" required>
                        <option value="masuk">💰 Pemasukan</option>
                        <option value="keluar">💸 Pengeluaran</option>
                    </select>
                </div>
                <div>
                    <label class="text-[11px] font-semibold text-gray-500 uppercase">Jumlah (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" name="jumlah" value="{{ old('jumlah') }}" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs" required min="1" step="1000">
                </div>
                <div>
                    <label class="text-[11px] font-semibold text-gray-500 uppercase">No. Bukti</label>
                    <input type="text" name="no_bukti" value="{{ old('no_bukti') }}" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs" placeholder="No. kwitansi/nota">
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="md:col-span-2">
                    <label class="text-[11px] font-semibold text-gray-500 uppercase">Uraian <span class="text-red-500">*</span></label>
                    <input type="text" name="uraian" value="{{ old('uraian') }}" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs" required placeholder="Uraian transaksi">
                </div>
                <div>
                    <label class="text-[11px] font-semibold text-gray-500 uppercase">Sumber Dana</label>
                    <select name="sumber_dana" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs">
                        <option value="">—</option>
                        @foreach(['BOS','BOP','Komite','Yayasan','Lainnya'] as $sd)
                        <option value="{{ $sd }}">{{ $sd }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <button type="submit" class="px-5 py-2 bg-green-600 text-white rounded-lg text-xs font-semibold hover:bg-green-700 flex items-center gap-2">
                <span class="material-symbols-outlined !text-sm">save</span> Simpan Transaksi
            </button>
        </form>
    </div>

    <!-- Filter -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
        <form method="GET" class="flex flex-wrap items-end gap-3">
            <div class="flex-1 min-w-[180px]">
                <label class="text-[11px] font-semibold text-gray-500 uppercase">Cari</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Uraian..." class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs">
            </div>
            <div class="w-36">
                <label class="text-[11px] font-semibold text-gray-500 uppercase">Jenis</label>
                <select name="jenis" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs">
                    <option value="">Semua</option>
                    <option value="masuk" {{ request('jenis') === 'masuk' ? 'selected' : '' }}>Pemasukan</option>
                    <option value="keluar" {{ request('jenis') === 'keluar' ? 'selected' : '' }}>Pengeluaran</option>
                </select>
            </div>
            <div class="w-44">
                <label class="text-[11px] font-semibold text-gray-500 uppercase">Bulan</label>
                <input type="month" name="bulan" value="{{ request('bulan') }}" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs">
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
                        <th class="text-left px-4 py-3 font-semibold text-gray-600 text-[10px] uppercase">Tanggal</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600 text-[10px] uppercase">Uraian</th>
                        <th class="text-right px-4 py-3 font-semibold text-gray-600 text-[10px] uppercase">Debit (Masuk)</th>
                        <th class="text-right px-4 py-3 font-semibold text-gray-600 text-[10px] uppercase">Kredit (Keluar)</th>
                        <th class="text-right px-4 py-3 font-semibold text-gray-600 text-[10px] uppercase">Saldo</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600 text-[10px] uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($transaksi as $trx)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-mono text-[10px] text-brand-primary font-semibold">{{ $trx->kode_transaksi }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $trx->tanggal?->format('d/m/Y') }}</td>
                        <td class="px-4 py-3">
                            <p class="font-semibold text-gray-800">{{ Str::limit($trx->uraian, 35) }}</p>
                            @if($trx->no_bukti)<p class="text-[10px] text-gray-400">Bukti: {{ $trx->no_bukti }}</p>@endif
                        </td>
                        <td class="px-4 py-3 text-right font-mono {{ $trx->jenis === 'masuk' ? 'text-green-600 font-semibold' : 'text-gray-300' }}">
                            {{ $trx->jenis === 'masuk' ? number_format($trx->jumlah, 0, ',', '.') : '-' }}
                        </td>
                        <td class="px-4 py-3 text-right font-mono {{ $trx->jenis === 'keluar' ? 'text-red-600 font-semibold' : 'text-gray-300' }}">
                            {{ $trx->jenis === 'keluar' ? number_format($trx->jumlah, 0, ',', '.') : '-' }}
                        </td>
                        <td class="px-4 py-3 text-right font-mono font-semibold text-gray-800">{{ number_format($trx->saldo, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-center">
                            <form method="POST" action="{{ route('keuangan.kas.destroy', $trx) }}" onsubmit="return confirm('Hapus transaksi ini?')" class="inline">
                                @csrf @method('DELETE')
                                <button class="p-1 hover:bg-red-50 rounded text-gray-400 hover:text-red-600"><span class="material-symbols-outlined !text-sm">delete</span></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="px-4 py-12 text-center"><span class="material-symbols-outlined !text-4xl text-gray-300">receipt_long</span><p class="text-gray-400 mt-2">Belum ada transaksi</p></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($transaksi->hasPages())<div class="px-4 py-3 border-t border-gray-100">{{ $transaksi->withQueryString()->links() }}</div>@endif
    </div>
</div>
@endsection

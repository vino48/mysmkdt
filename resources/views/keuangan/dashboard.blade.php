@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                <span class="material-symbols-outlined text-brand-primary">account_balance</span>
                Dashboard Keuangan
            </h1>
            <p class="text-sm text-gray-500 mt-1">Ringkasan RKAS & Buku Kas Umum — TA {{ $tahun }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('keuangan.laporan.rkas', ['tahun' => $tahun]) }}" class="px-3 py-2 bg-red-600 text-white rounded-lg text-xs font-semibold hover:bg-red-700 flex items-center gap-1">
                <span class="material-symbols-outlined !text-sm">picture_as_pdf</span> Laporan RKAS
            </a>
            <a href="{{ route('keuangan.laporan.bku') }}" class="px-3 py-2 bg-green-600 text-white rounded-lg text-xs font-semibold hover:bg-green-700 flex items-center gap-1">
                <span class="material-symbols-outlined !text-sm">picture_as_pdf</span> Laporan BKU
            </a>
        </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-4">
        @php $statItems = [
            ['icon' => 'request_quote', 'color' => 'blue', 'label' => 'Total Anggaran', 'value' => 'Rp ' . number_format($stats['total_anggaran'], 0, ',', '.')],
            ['icon' => 'payments', 'color' => 'green', 'label' => 'Total Realisasi', 'value' => 'Rp ' . number_format($stats['total_realisasi'], 0, ',', '.')],
            ['icon' => 'account_balance_wallet', 'color' => 'purple', 'label' => 'Saldo Kas', 'value' => 'Rp ' . number_format($stats['saldo_kas'], 0, ',', '.')],
            ['icon' => 'receipt_long', 'color' => 'orange', 'label' => 'Transaksi Bulan Ini', 'value' => $stats['transaksi_bulan_ini']],
            ['icon' => 'trending_up', 'color' => 'cyan', 'label' => 'RKAS Berjalan', 'value' => $stats['rkas_berjalan']],
        ]; @endphp
        @foreach($statItems as $s)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 hover:shadow-md transition-shadow">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-{{ $s['color'] }}-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-{{ $s['color'] }}-600 !text-xl">{{ $s['icon'] }}</span>
                </div>
                <div>
                    <p class="text-[11px] text-gray-500">{{ $s['label'] }}</p>
                    <p class="text-sm font-bold text-gray-800">{{ $s['value'] }}</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Realisasi per Sumber Dana -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-5 py-3 border-b border-gray-100">
                <h3 class="text-sm font-bold text-gray-800 flex items-center gap-2">
                    <span class="material-symbols-outlined !text-lg text-brand-primary">pie_chart</span> Realisasi per Sumber Dana
                </h3>
            </div>
            <div class="p-5 space-y-3">
                @forelse($rkasBySumber as $item)
                @php $persen = $item->total_anggaran > 0 ? round(($item->total_realisasi / $item->total_anggaran) * 100, 1) : 0; @endphp
                <div>
                    <div class="flex items-center justify-between text-xs mb-1">
                        <span class="font-semibold text-gray-700">{{ $item->sumber_dana }}</span>
                        <span class="text-gray-500">Rp {{ number_format($item->total_realisasi, 0, ',', '.') }} / {{ number_format($item->total_anggaran, 0, ',', '.') }}</span>
                    </div>
                    <div class="w-full bg-gray-100 rounded-full h-2">
                        <div class="h-2 rounded-full {{ $persen > 90 ? 'bg-red-500' : ($persen > 70 ? 'bg-yellow-500' : 'bg-green-500') }}" style="width: {{ min($persen, 100) }}%"></div>
                    </div>
                    <p class="text-[10px] text-gray-400 mt-0.5">{{ $persen }}% terserap</p>
                </div>
                @empty
                <p class="text-xs text-gray-400 text-center py-4">Belum ada data RKAS</p>
                @endforelse
            </div>
        </div>

        <!-- Transaksi Terakhir -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-5 py-3 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-sm font-bold text-gray-800 flex items-center gap-2">
                    <span class="material-symbols-outlined !text-lg text-green-500">receipt_long</span> Transaksi Terakhir
                </h3>
                <a href="{{ route('keuangan.kas.index') }}" class="text-[11px] text-brand-primary hover:underline">Lihat Semua →</a>
            </div>
            <div class="divide-y divide-gray-50">
                @forelse($recentTransaksi as $trx)
                <div class="px-5 py-3 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-lg flex items-center justify-center {{ $trx->jenis === 'masuk' ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' }}">
                            <span class="material-symbols-outlined !text-sm">{{ $trx->jenis === 'masuk' ? 'south_west' : 'north_east' }}</span>
                        </span>
                        <div>
                            <p class="text-xs font-semibold text-gray-800">{{ Str::limit($trx->uraian, 35) }}</p>
                            <p class="text-[10px] text-gray-400">{{ $trx->tanggal?->format('d/m/Y') }} • {{ $trx->kode_transaksi }}</p>
                        </div>
                    </div>
                    <span class="text-xs font-bold {{ $trx->jenis === 'masuk' ? 'text-green-600' : 'text-red-600' }}">
                        {{ $trx->jenis === 'masuk' ? '+' : '-' }}Rp {{ number_format($trx->jumlah, 0, ',', '.') }}
                    </span>
                </div>
                @empty
                <div class="px-5 py-8 text-center text-gray-400 text-xs">Belum ada transaksi</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        <a href="{{ route('keuangan.rkas.create') }}" class="bg-white rounded-xl border border-gray-100 p-4 hover:border-brand-primary hover:shadow-md transition-all text-center group">
            <span class="material-symbols-outlined !text-3xl text-gray-400 group-hover:text-brand-primary">add_chart</span>
            <p class="text-xs font-semibold text-gray-700 mt-2">Tambah RKAS</p>
        </a>
        <a href="{{ route('keuangan.kas.index') }}" class="bg-white rounded-xl border border-gray-100 p-4 hover:border-green-500 hover:shadow-md transition-all text-center group">
            <span class="material-symbols-outlined !text-3xl text-gray-400 group-hover:text-green-600">add_card</span>
            <p class="text-xs font-semibold text-gray-700 mt-2">Catat Transaksi</p>
        </a>
        <a href="{{ route('keuangan.laporan.bku') }}" class="bg-white rounded-xl border border-gray-100 p-4 hover:border-red-500 hover:shadow-md transition-all text-center group">
            <span class="material-symbols-outlined !text-3xl text-gray-400 group-hover:text-red-600">picture_as_pdf</span>
            <p class="text-xs font-semibold text-gray-700 mt-2">Cetak BKU</p>
        </a>
        <a href="{{ route('keuangan.laporan.rkas') }}" class="bg-white rounded-xl border border-gray-100 p-4 hover:border-purple-500 hover:shadow-md transition-all text-center group">
            <span class="material-symbols-outlined !text-3xl text-gray-400 group-hover:text-purple-600">summarize</span>
            <p class="text-xs font-semibold text-gray-700 mt-2">Cetak RKAS</p>
        </a>
    </div>
</div>
@endsection

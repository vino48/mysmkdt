@extends('layouts.app')

@section('content')
<x-data-table title="Maintenance & Perbaikan" subtitle="Kelola laporan kerusakan dan perawatan aset">
    <x-slot:actions>
        <a href="{{ route('maintenance.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#033E8C] text-white rounded-lg font-bold text-xs hover:bg-blue-700">
            <span class="material-symbols-outlined !text-base">add</span> Lapor Kerusakan
        </a>
    </x-slot:actions>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
        <div class="bg-amber-50 border border-amber-200 rounded-xl p-3 text-center">
            <p class="text-xl font-bold text-amber-600">{{ $summary['pending'] }}</p>
            <p class="text-[10px] text-amber-500 uppercase font-semibold">Pending</p>
        </div>
        <div class="bg-blue-50 border border-blue-200 rounded-xl p-3 text-center">
            <p class="text-xl font-bold text-blue-600">{{ $summary['proses'] }}</p>
            <p class="text-[10px] text-blue-500 uppercase font-semibold">Dalam Proses</p>
        </div>
        <div class="bg-green-50 border border-green-200 rounded-xl p-3 text-center">
            <p class="text-xl font-bold text-green-600">{{ $summary['selesai_bulan_ini'] }}</p>
            <p class="text-[10px] text-green-500 uppercase font-semibold">Selesai (Bulan Ini)</p>
        </div>
        <div class="bg-purple-50 border border-purple-200 rounded-xl p-3 text-center">
            <p class="text-lg font-bold text-purple-600">Rp {{ number_format($summary['total_biaya_bulan'], 0, ',', '.') }}</p>
            <p class="text-[10px] text-purple-500 uppercase font-semibold">Biaya Bulan Ini</p>
        </div>
    </div>

    <form method="GET" class="flex flex-wrap gap-3 mb-4">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari aset..."
            class="px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:border-[#033E8C] w-full sm:w-auto">
        <select name="status" class="px-3 py-2 border border-gray-200 rounded-lg text-xs">
            <option value="">Semua Status</option>
            @foreach(['pending', 'proses', 'selesai', 'batal'] as $s)
            <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        <select name="jenis" class="px-3 py-2 border border-gray-200 rounded-lg text-xs">
            <option value="">Semua Jenis</option>
            @foreach(['perbaikan', 'perawatan', 'penggantian'] as $j)
            <option value="{{ $j }}" {{ request('jenis') == $j ? 'selected' : '' }}>{{ ucfirst($j) }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 bg-gray-100 text-gray-600 rounded-lg text-xs font-semibold hover:bg-gray-200">Filter</button>
    </form>

    <div class="space-y-3">
        @forelse($maintenances as $m)
        <div class="bg-white border border-gray-200 rounded-xl p-4" x-data="{ showForm: false }">
            <div class="flex items-start justify-between">
                <div class="flex items-center gap-3">
                    @php $statusColors = ['pending' => 'bg-amber-50 text-amber-600', 'proses' => 'bg-blue-50 text-blue-600', 'selesai' => 'bg-green-50 text-green-600', 'batal' => 'bg-gray-100 text-gray-400']; @endphp
                    <div class="w-10 h-10 {{ $statusColors[$m->status] ?? '' }} rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined !text-xl">build</span>
                    </div>
                    <div>
                        <p class="font-bold text-sm text-slate-800">{{ $m->asset->nama_aset ?? '-' }}</p>
                        <p class="text-[10px] text-gray-400">{{ $m->tanggal_lapor->format('d M Y') }} • {{ ucfirst($m->jenis) }} • Oleh: {{ $m->reporter->nama_lengkap ?? '-' }}</p>
                        <p class="text-xs text-gray-600 mt-1">{{ $m->deskripsi_kerusakan }}</p>
                        @if($m->tindakan)<p class="text-xs text-green-600 mt-0.5"><strong>Tindakan:</strong> {{ $m->tindakan }}</p>@endif
                        @if($m->biaya > 0)<p class="text-xs text-purple-600 mt-0.5"><strong>Biaya:</strong> Rp {{ number_format($m->biaya, 0, ',', '.') }}</p>@endif
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $statusColors[$m->status] ?? '' }}">{{ ucfirst($m->status) }}</span>
                    @if($m->status !== 'selesai' && $m->status !== 'batal')
                    <button @click="showForm = !showForm" class="px-2 py-0.5 bg-blue-50 text-blue-600 rounded text-[10px] font-bold hover:bg-blue-100">Update</button>
                    @endif
                    <form method="POST" action="{{ route('maintenance.destroy', $m) }}" class="inline" onsubmit="return confirm('Yakin hapus?')">
                        @csrf @method('DELETE')
                        <button class="p-1 text-red-500 hover:bg-red-50 rounded"><span class="material-symbols-outlined !text-sm">delete</span></button>
                    </form>
                </div>
            </div>
            <!-- Update Form -->
            <div x-show="showForm" x-transition class="mt-3 pt-3 border-t border-gray-100">
                <form method="POST" action="{{ route('maintenance.update-status', $m) }}" class="flex flex-wrap gap-2 items-end">
                    @csrf
                    <select name="status" class="px-2 py-1.5 border border-gray-200 rounded-lg text-xs">
                        <option value="proses">Proses</option>
                        <option value="selesai">Selesai</option>
                        <option value="batal">Batal</option>
                    </select>
                    <input type="text" name="tindakan" placeholder="Tindakan..." class="px-2 py-1.5 border border-gray-200 rounded-lg text-xs flex-1">
                    <input type="number" name="biaya" placeholder="Biaya" class="px-2 py-1.5 border border-gray-200 rounded-lg text-xs w-28">
                    <button type="submit" class="px-3 py-1.5 bg-[#033E8C] text-white rounded-lg text-xs font-bold">Simpan</button>
                </form>
            </div>
        </div>
        @empty
        <div class="bg-white border border-gray-200 rounded-xl p-8 text-center text-gray-400 text-xs">Belum ada data maintenance.</div>
        @endforelse
    </div>

    @if($maintenances->hasPages())
    <div class="mt-4">{{ $maintenances->withQueryString()->links() }}</div>
    @endif
</x-data-table>
@endsection

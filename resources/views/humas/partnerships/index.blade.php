@extends('layouts.app')

@section('content')
<x-data-table title="Kerjasama & MoU" subtitle="Kelola data mitra dan perjanjian kerjasama">
    <x-slot:actions>
        <a href="{{ route('partnerships.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#033E8C] text-white rounded-lg font-bold text-xs hover:bg-blue-700">
            <span class="material-symbols-outlined !text-base">add</span> Tambah Mitra
        </a>
    </x-slot:actions>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
        <div class="bg-white border border-gray-200 rounded-xl p-3 text-center">
            <p class="text-xl font-bold text-slate-800">{{ $summary['total'] }}</p>
            <p class="text-[10px] text-gray-400 uppercase font-semibold">Total Mitra</p>
        </div>
        <div class="bg-green-50 border border-green-200 rounded-xl p-3 text-center">
            <p class="text-xl font-bold text-green-600">{{ $summary['aktif'] }}</p>
            <p class="text-[10px] text-green-500 uppercase font-semibold">MoU Aktif</p>
        </div>
        <div class="bg-red-50 border border-red-200 rounded-xl p-3 text-center">
            <p class="text-xl font-bold text-red-600">{{ $summary['expired'] }}</p>
            <p class="text-[10px] text-red-500 uppercase font-semibold">Expired</p>
        </div>
        <div class="bg-blue-50 border border-blue-200 rounded-xl p-3 text-center">
            <p class="text-xl font-bold text-blue-600">{{ $summary['du_di'] }}</p>
            <p class="text-[10px] text-blue-500 uppercase font-semibold">DU/DI</p>
        </div>
    </div>

    <form method="GET" class="flex flex-wrap gap-3 mb-4">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari mitra..." class="px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:border-[#033E8C] w-full sm:w-auto">
        <select name="jenis" class="px-3 py-2 border border-gray-200 rounded-lg text-xs">
            <option value="">Semua Jenis</option>
            @foreach(['du_di'=>'DU/DI','perguruan_tinggi'=>'Perguruan Tinggi','pemerintah'=>'Pemerintah','ngo'=>'NGO','lainnya'=>'Lainnya'] as $v => $l)
            <option value="{{ $v }}" {{ request('jenis') == $v ? 'selected' : '' }}>{{ $l }}</option>
            @endforeach
        </select>
        <select name="status" class="px-3 py-2 border border-gray-200 rounded-lg text-xs">
            <option value="">Semua Status</option>
            <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
            <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>Expired</option>
            <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
        </select>
        <button type="submit" class="px-4 py-2 bg-gray-100 text-gray-600 rounded-lg text-xs font-semibold hover:bg-gray-200">Filter</button>
    </form>

    <div class="space-y-3">
        @forelse($partnerships as $p)
        <div class="bg-white border border-gray-200 rounded-xl p-4 hover:border-[#033E8C] transition-colors">
            <div class="flex items-start justify-between">
                <div class="flex items-center gap-3">
                    @php $jenisColors = ['du_di'=>'bg-blue-50 text-blue-600','perguruan_tinggi'=>'bg-purple-50 text-purple-600','pemerintah'=>'bg-green-50 text-green-600','ngo'=>'bg-amber-50 text-amber-600','lainnya'=>'bg-gray-100 text-gray-500']; @endphp
                    <div class="w-10 h-10 {{ $jenisColors[$p->jenis] ?? 'bg-gray-100 text-gray-500' }} rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined !text-xl">handshake</span>
                    </div>
                    <div>
                        <p class="font-bold text-sm text-slate-800">{{ $p->nama_mitra }}</p>
                        <p class="text-[10px] text-gray-400">{{ ucfirst(str_replace('_',' ',$p->jenis)) }} • {{ $p->bidang_kerjasama }} • MoU: {{ $p->nomor_mou ?? '-' }}</p>
                        <p class="text-[10px] text-gray-400">{{ $p->tanggal_mulai->format('d M Y') }} — {{ $p->tanggal_berakhir?->format('d M Y') ?? 'Tidak terbatas' }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    @php $stColors = ['aktif'=>'bg-green-50 text-green-600','expired'=>'bg-red-50 text-red-600','draft'=>'bg-gray-100 text-gray-400']; @endphp
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $stColors[$p->status] ?? '' }}">{{ ucfirst($p->status) }}</span>
                    <a href="{{ route('partnerships.edit', $p) }}" class="p-1 text-blue-500 hover:bg-blue-50 rounded"><span class="material-symbols-outlined !text-sm">edit</span></a>
                    <form method="POST" action="{{ route('partnerships.destroy', $p) }}" class="inline" onsubmit="return confirm('Yakin hapus?')">
                        @csrf @method('DELETE')
                        <button class="p-1 text-red-500 hover:bg-red-50 rounded"><span class="material-symbols-outlined !text-sm">delete</span></button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="bg-white border border-gray-200 rounded-xl p-8 text-center text-gray-400 text-xs">Belum ada data kerjasama.</div>
        @endforelse
    </div>

    @if($partnerships->hasPages())
    <div class="mt-4">{{ $partnerships->withQueryString()->links() }}</div>
    @endif
</x-data-table>
@endsection

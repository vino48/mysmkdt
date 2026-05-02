@extends('layouts.app')

@section('content')
<x-data-table title="Event & Kegiatan" subtitle="Kelola event, kegiatan, dan dokumentasi sekolah">
    <x-slot:actions>
        <a href="{{ route('events.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#1d63ed] text-white rounded-lg font-bold text-xs hover:bg-blue-700">
            <span class="material-symbols-outlined !text-base">add</span> Tambah Event
        </a>
    </x-slot:actions>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
        <div class="bg-white border border-gray-200 rounded-xl p-3 text-center">
            <p class="text-xl font-bold text-slate-800">{{ $summary['total'] }}</p>
            <p class="text-[10px] text-gray-400 uppercase font-semibold">Total Event</p>
        </div>
        <div class="bg-blue-50 border border-blue-200 rounded-xl p-3 text-center">
            <p class="text-xl font-bold text-blue-600">{{ $summary['berlangsung'] }}</p>
            <p class="text-[10px] text-blue-500 uppercase font-semibold">Berlangsung</p>
        </div>
        <div class="bg-green-50 border border-green-200 rounded-xl p-3 text-center">
            <p class="text-xl font-bold text-green-600">{{ $summary['selesai'] }}</p>
            <p class="text-[10px] text-green-500 uppercase font-semibold">Selesai</p>
        </div>
        <div class="bg-purple-50 border border-purple-200 rounded-xl p-3 text-center">
            <p class="text-lg font-bold text-purple-600">Rp {{ number_format($summary['total_anggaran'], 0, ',', '.') }}</p>
            <p class="text-[10px] text-purple-500 uppercase font-semibold">Total Anggaran</p>
        </div>
    </div>

    <form method="GET" class="flex flex-wrap gap-3 mb-4">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari event..." class="px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:border-[#1d63ed] w-full sm:w-auto">
        <select name="kategori" class="px-3 py-2 border border-gray-200 rounded-lg text-xs">
            <option value="">Semua Kategori</option>
            @foreach(['akademik','kesiswaan','keagamaan','olahraga','seni','lainnya'] as $k)
            <option value="{{ $k }}" {{ request('kategori') == $k ? 'selected' : '' }}>{{ ucfirst($k) }}</option>
            @endforeach
        </select>
        <select name="status" class="px-3 py-2 border border-gray-200 rounded-lg text-xs">
            <option value="">Semua Status</option>
            @foreach(['draft','disetujui','berlangsung','selesai','batal'] as $s)
            <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 bg-gray-100 text-gray-600 rounded-lg text-xs font-semibold hover:bg-gray-200">Filter</button>
    </form>

    <div class="space-y-3">
        @forelse($events as $event)
        <div class="bg-white border border-gray-200 rounded-xl p-4 hover:border-[#1d63ed] transition-colors">
            <div class="flex items-start justify-between">
                <div class="flex items-center gap-3">
                    @php $katColors = ['akademik'=>'bg-blue-50 text-blue-600','kesiswaan'=>'bg-green-50 text-green-600','keagamaan'=>'bg-purple-50 text-purple-600','olahraga'=>'bg-amber-50 text-amber-600','seni'=>'bg-pink-50 text-pink-600','lainnya'=>'bg-gray-100 text-gray-500']; @endphp
                    <div class="w-10 h-10 {{ $katColors[$event->kategori] ?? 'bg-gray-100 text-gray-500' }} rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined !text-xl">event</span>
                    </div>
                    <div>
                        <p class="font-bold text-sm text-slate-800">{{ $event->judul }}</p>
                        <p class="text-[10px] text-gray-400">{{ $event->tanggal_mulai->format('d M Y') }}{{ $event->tanggal_selesai ? ' — ' . $event->tanggal_selesai->format('d M Y') : '' }} • {{ $event->lokasi ?? '-' }}</p>
                        @if($event->deskripsi)<p class="text-xs text-gray-500 mt-1">{{ Str::limit($event->deskripsi, 100) }}</p>@endif
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    @php $statusColors = ['draft'=>'bg-gray-100 text-gray-500','disetujui'=>'bg-blue-50 text-blue-600','berlangsung'=>'bg-amber-50 text-amber-600','selesai'=>'bg-green-50 text-green-600','batal'=>'bg-red-50 text-red-600']; @endphp
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $statusColors[$event->status] ?? '' }}">{{ ucfirst($event->status) }}</span>
                    <a href="{{ route('events.edit', $event) }}" class="p-1 text-blue-500 hover:bg-blue-50 rounded"><span class="material-symbols-outlined !text-sm">edit</span></a>
                    <form method="POST" action="{{ route('events.destroy', $event) }}" class="inline" onsubmit="return confirm('Yakin hapus?')">
                        @csrf @method('DELETE')
                        <button class="p-1 text-red-500 hover:bg-red-50 rounded"><span class="material-symbols-outlined !text-sm">delete</span></button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="bg-white border border-gray-200 rounded-xl p-8 text-center text-gray-400 text-xs">Belum ada data event.</div>
        @endforelse
    </div>

    @if($events->hasPages())
    <div class="mt-4">{{ $events->withQueryString()->links() }}</div>
    @endif
</x-data-table>
@endsection

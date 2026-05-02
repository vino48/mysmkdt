@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div>
            <h1 class="text-xl font-bold text-slate-800 tracking-tight">Pelanggaran & Tata Tertib</h1>
            <p class="text-gray-400 text-xs mt-1">Catatan pelanggaran siswa dan sistem poin</p>
        </div>
        <a href="{{ route('violations.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#033E8C] text-white rounded-lg font-bold text-xs hover:bg-blue-700 transition-colors">
            <span class="material-symbols-outlined !text-base">add</span> Catat Pelanggaran
        </a>
    </div>

    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 text-xs rounded-lg p-3 mb-4 flex items-center gap-2">
        <span class="material-symbols-outlined !text-lg">check_circle</span> {{ session('success') }}
    </div>
    @endif

    {{-- Top Violators --}}
    @if($topViolators->count())
    <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">
        <h3 class="text-xs font-bold text-red-700 uppercase tracking-widest mb-3">⚠️ Siswa Perlu Perhatian (Poin Tertinggi)</h3>
        <div class="flex flex-wrap gap-3">
            @foreach($topViolators as $v)
            <div class="bg-white rounded-lg px-3 py-2 border border-red-100">
                <p class="text-xs font-bold text-slate-800">{{ $v->student->nama_lengkap }}</p>
                <p class="text-[10px] text-gray-400">{{ $v->total_kasus }} kasus • <span class="text-red-600 font-bold">{{ $v->total_poin }} poin</span></p>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <form method="GET" class="flex flex-wrap gap-3 mb-4">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama siswa..." class="px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:border-[#033E8C] w-full sm:w-auto">
        <select name="kategori" class="px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:border-[#033E8C]">
            <option value="">Semua Kategori</option>
            <option value="ringan" {{ request('kategori') == 'ringan' ? 'selected' : '' }}>Ringan</option>
            <option value="sedang" {{ request('kategori') == 'sedang' ? 'selected' : '' }}>Sedang</option>
            <option value="berat" {{ request('kategori') == 'berat' ? 'selected' : '' }}>Berat</option>
        </select>
        <button type="submit" class="px-4 py-2 bg-gray-100 text-gray-600 rounded-lg text-xs font-semibold hover:bg-gray-200">Filter</button>
    </form>

    <div class="space-y-3">
        @forelse($violations as $v)
        <div class="bg-white border {{ $v->status == 'open' ? 'border-red-200' : 'border-gray-200' }} rounded-xl p-4">
            <div class="flex items-start justify-between">
                <div class="flex items-center gap-3">
                    @php $catColors = ['ringan' => 'bg-amber-50 text-amber-600', 'sedang' => 'bg-orange-50 text-orange-600', 'berat' => 'bg-red-50 text-red-600']; @endphp
                    <div class="w-9 h-9 {{ $catColors[$v->kategori] ?? 'bg-gray-100 text-gray-500' }} rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined !text-lg">gavel</span>
                    </div>
                    <div>
                        <p class="font-bold text-sm text-slate-800">{{ $v->student->nama_lengkap }}</p>
                        <p class="text-[10px] text-gray-400">{{ $v->student->classRoom->nama_kelas ?? '-' }} • {{ $v->tanggal->format('d M Y') }} • Oleh: {{ $v->reporter->nama_lengkap }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $catColors[$v->kategori] ?? '' }}">{{ $v->kategori }}</span>
                    <span class="px-2 py-0.5 rounded bg-red-50 text-red-600 text-[10px] font-bold">{{ $v->poin }} poin</span>
                    @if($v->status == 'open')
                    <form method="POST" action="{{ route('violations.resolve', $v) }}" class="inline">
                        @csrf
                        <button class="px-2 py-0.5 bg-green-50 text-green-600 rounded text-[10px] font-bold hover:bg-green-100">✓ Selesai</button>
                    </form>
                    @else
                    <span class="px-2 py-0.5 rounded bg-green-50 text-green-600 text-[10px] font-bold">Resolved</span>
                    @endif
                    <a href="{{ route('violations.edit', $v) }}" class="px-2 py-0.5 bg-blue-50 text-blue-600 rounded text-[10px] font-bold hover:bg-blue-100" title="Edit">
                        <span class="material-symbols-outlined !text-sm">edit</span>
                    </a>
                    <form method="POST" action="{{ route('violations.destroy', $v) }}" class="inline" onsubmit="return confirm('Yakin hapus pelanggaran ini?')">
                        @csrf @method('DELETE')
                        <button class="px-2 py-0.5 bg-red-50 text-red-600 rounded text-[10px] font-bold hover:bg-red-100" title="Hapus">
                            <span class="material-symbols-outlined !text-sm">delete</span>
                        </button>
                    </form>
                </div>
            </div>
            <div class="mt-2 ml-12">
                <p class="text-xs text-gray-600">{{ $v->pelanggaran }}</p>
                @if($v->sanksi)<p class="text-xs text-gray-500 mt-1"><span class="font-semibold">Sanksi:</span> {{ $v->sanksi }}</p>@endif
            </div>
        </div>
        @empty
        <div class="bg-white border border-gray-200 rounded-xl p-8 text-center text-gray-400 text-xs">Belum ada catatan pelanggaran.</div>
        @endforelse
    </div>

    @if($violations->hasPages())
    <div class="mt-4">{{ $violations->withQueryString()->links() }}</div>
    @endif
</div>
@endsection

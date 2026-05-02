@extends('layouts.app')

@section('content')
<x-data-table title="Sesi Konseling" subtitle="Buku kasus digital — catatan setiap sesi konseling">
    <x-slot:actions>
        <a href="{{ route('bk.sessions.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#033E8C] text-white rounded-lg font-bold text-xs hover:bg-blue-700">
            <span class="material-symbols-outlined !text-base">add</span> Catat Sesi
        </a>
    </x-slot:actions>

    <form method="GET" class="flex flex-wrap gap-3 mb-4">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari siswa..." class="px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:border-[#033E8C] w-full sm:w-auto">
        <select name="jenis" class="px-3 py-2 border border-gray-200 rounded-lg text-xs">
            <option value="">Semua Jenis</option>
            @foreach(['individual','kelompok','klasikal','home_visit'] as $j)
            <option value="{{ $j }}" {{ request('jenis') == $j ? 'selected' : '' }}>{{ ucfirst(str_replace('_',' ',$j)) }}</option>
            @endforeach
        </select>
        <select name="bidang" class="px-3 py-2 border border-gray-200 rounded-lg text-xs">
            <option value="">Semua Bidang</option>
            @foreach(['pribadi','sosial','belajar','karir'] as $b)
            <option value="{{ $b }}" {{ request('bidang') == $b ? 'selected' : '' }}>{{ ucfirst($b) }}</option>
            @endforeach
        </select>
        <select name="status" class="px-3 py-2 border border-gray-200 rounded-lg text-xs">
            <option value="">Semua Status</option>
            @foreach(['selesai','lanjut','rujuk'] as $s)
            <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 bg-gray-100 text-gray-600 rounded-lg text-xs font-semibold hover:bg-gray-200">Filter</button>
    </form>

    <div class="space-y-3">
        @forelse($sessions as $s)
        <div class="bg-white border border-gray-200 rounded-xl p-4 {{ $s->is_confidential ? 'border-l-4 border-l-red-400' : '' }}">
            <div class="flex items-start justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-indigo-50 text-indigo-600 rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined !text-xl">{{ $s->jenis == 'home_visit' ? 'home' : 'psychology' }}</span>
                    </div>
                    <div>
                        <p class="font-bold text-sm text-slate-800">{{ $s->student->nama_lengkap ?? '-' }} @if($s->is_confidential)<span class="text-red-500 text-[9px]">🔒 RAHASIA</span>@endif</p>
                        <p class="text-[10px] text-gray-400">{{ $s->tanggal->format('d M Y') }} • {{ ucfirst($s->jenis) }} • {{ ucfirst($s->bidang) }} • {{ $s->student->classRoom->nama_kelas ?? '-' }}</p>
                        <p class="text-xs text-gray-600 mt-1">{{ Str::limit($s->permasalahan, 120) }}</p>
                        @if($s->tindak_lanjut)<p class="text-xs text-blue-600 mt-0.5"><strong>Tindak lanjut:</strong> {{ Str::limit($s->tindak_lanjut, 80) }}</p>@endif
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    @php $stColors = ['selesai'=>'bg-green-50 text-green-600','lanjut'=>'bg-amber-50 text-amber-600','rujuk'=>'bg-red-50 text-red-600']; @endphp
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $stColors[$s->status] ?? '' }}">{{ ucfirst($s->status) }}</span>
                    <a href="{{ route('bk.sessions.edit', $s) }}" class="p-1 text-blue-500 hover:bg-blue-50 rounded"><span class="material-symbols-outlined !text-sm">edit</span></a>
                    <form method="POST" action="{{ route('bk.sessions.destroy', $s) }}" class="inline" onsubmit="return confirm('Yakin hapus?')">
                        @csrf @method('DELETE')
                        <button class="p-1 text-red-500 hover:bg-red-50 rounded"><span class="material-symbols-outlined !text-sm">delete</span></button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="bg-white border border-gray-200 rounded-xl p-8 text-center text-gray-400 text-xs">Belum ada sesi konseling.</div>
        @endforelse
    </div>

    @if($sessions->hasPages())
    <div class="mt-4">{{ $sessions->withQueryString()->links() }}</div>
    @endif
</x-data-table>
@endsection

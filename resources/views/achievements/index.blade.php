@extends('layouts.app')

@section('content')
<x-data-table title="Prestasi Siswa" subtitle="Catatan prestasi akademik dan non-akademik">
    <x-slot:actions>
        <a href="{{ route('achievements.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#033E8C] text-white rounded-lg font-bold text-xs hover:bg-blue-700 transition-colors">
            <span class="material-symbols-outlined !text-base">add</span> Tambah Prestasi
        </a>
    </x-slot:actions>

    <form method="GET" class="flex gap-3 mb-4">
        <select name="jenis" class="px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:border-[#033E8C]">
            <option value="">Semua Jenis</option>
            <option value="akademik" {{ request('jenis') == 'akademik' ? 'selected' : '' }}>Akademik</option>
            <option value="non_akademik" {{ request('jenis') == 'non_akademik' ? 'selected' : '' }}>Non-Akademik</option>
            <option value="keagamaan" {{ request('jenis') == 'keagamaan' ? 'selected' : '' }}>Keagamaan</option>
        </select>
        <button type="submit" class="px-4 py-2 bg-gray-100 text-gray-600 rounded-lg text-xs font-semibold hover:bg-gray-200">Filter</button>
    </form>

    <div class="space-y-3">
        @forelse($achievements as $a)
        <div class="bg-white border border-gray-200 rounded-xl p-4 hover:border-[#033E8C] transition-colors">
            <div class="flex items-start justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-amber-50 text-amber-600 rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined !text-xl">emoji_events</span>
                    </div>
                    <div>
                        <p class="font-bold text-sm text-slate-800">{{ $a->nama_prestasi }}</p>
                        <p class="text-[10px] text-gray-400">{{ $a->student->nama_lengkap }} ({{ $a->student->classRoom->nama_kelas ?? '-' }}) • {{ $a->tanggal->format('d M Y') }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    @php $jenisColors = ['akademik' => 'bg-blue-50 text-blue-600', 'non_akademik' => 'bg-green-50 text-green-600', 'keagamaan' => 'bg-purple-50 text-purple-600']; @endphp
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $jenisColors[$a->jenis] ?? '' }}">{{ str_replace('_', ' ', $a->jenis) }}</span>
                    <span class="px-2 py-0.5 rounded bg-amber-50 text-amber-600 text-[10px] font-bold">{{ ucfirst($a->tingkat) }}</span>
                    @if($a->peringkat)
                    <span class="px-2 py-0.5 rounded bg-yellow-50 text-yellow-700 text-[10px] font-bold">🏆 {{ $a->peringkat }}</span>
                    @endif
                    <a href="{{ route('achievements.edit', $a) }}" class="px-2 py-0.5 bg-blue-50 text-blue-600 rounded text-[10px] font-bold hover:bg-blue-100" title="Edit">
                        <span class="material-symbols-outlined !text-sm">edit</span>
                    </a>
                    <form method="POST" action="{{ route('achievements.destroy', $a) }}" class="inline" onsubmit="return confirm('Yakin hapus prestasi ini?')">
                        @csrf @method('DELETE')
                        <button class="px-2 py-0.5 bg-red-50 text-red-600 rounded text-[10px] font-bold hover:bg-red-100" title="Hapus">
                            <span class="material-symbols-outlined !text-sm">delete</span>
                        </button>
                    </form>
                </div>
            </div>
            @if($a->keterangan)
            <p class="text-xs text-gray-500 mt-2 ml-13">{{ $a->keterangan }}</p>
            @endif
        </div>
        @empty
        <div class="bg-white border border-gray-200 rounded-xl p-8 text-center text-gray-400 text-xs">Belum ada catatan prestasi.</div>
        @endforelse
    </div>

    @if($achievements->hasPages())
    <div class="mt-4">{{ $achievements->withQueryString()->links() }}</div>
    @endif
</x-data-table>
@endsection

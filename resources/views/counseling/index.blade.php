@extends('layouts.app')

@section('content')
<x-data-table title="Bimbingan Konseling" subtitle="Catatan bimbingan dan konseling siswa">
    <x-slot:actions>
        <a href="{{ route('export.counseling', request()->query()) }}" class="inline-flex items-center gap-1.5 px-3 py-2 border border-gray-200 text-gray-600 rounded-lg font-bold text-xs hover:bg-gray-50 transition-colors">
            <span class="material-symbols-outlined !text-base">download</span> Excel
        </a>
        <a href="{{ route('counseling.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#033E8C] text-white rounded-lg font-bold text-xs hover:bg-blue-700 transition-colors">
            <span class="material-symbols-outlined !text-base">add</span> Tambah Catatan
        </a>
    </x-slot:actions>

    <form method="GET" class="flex flex-wrap gap-3 mb-4">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama siswa..."
            class="px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C] w-full sm:w-auto">
        <select name="status" class="px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]">
            <option value="">Semua Status</option>
            <option value="open" {{ request('status') == 'open' ? 'selected' : '' }}>Open</option>
            <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
            <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Closed</option>
        </select>
        <button type="submit" class="px-4 py-2 bg-gray-100 text-gray-600 rounded-lg text-xs font-semibold hover:bg-gray-200 transition-colors">Filter</button>
    </form>

    <div class="space-y-3">
        @forelse($records as $record)
        <div class="bg-white border border-gray-200 rounded-xl p-4 hover:border-[#033E8C] transition-colors">
            <div class="flex items-start justify-between mb-3">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-amber-50 text-amber-600 rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined !text-lg">psychology</span>
                    </div>
                    <div>
                        <p class="font-bold text-sm text-slate-800">{{ $record->student->nama_lengkap }}</p>
                        <p class="text-[10px] text-gray-400">{{ $record->student->classRoom->nama_kelas ?? '-' }} • {{ \Carbon\Carbon::parse($record->tanggal)->format('d M Y') }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    @php $statusColors = ['open' => 'bg-red-50 text-red-600', 'in_progress' => 'bg-amber-50 text-amber-600', 'closed' => 'bg-green-50 text-green-600']; @endphp
                    <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $statusColors[$record->status] ?? 'bg-gray-100 text-gray-500' }}">{{ str_replace('_', ' ', $record->status) }}</span>
                    @php $jenisColors = ['pribadi' => 'bg-blue-50 text-blue-600', 'sosial' => 'bg-cyan-50 text-cyan-600', 'belajar' => 'bg-green-50 text-green-600', 'karir' => 'bg-purple-50 text-purple-600']; @endphp
                    <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $jenisColors[$record->jenis_bimbingan] ?? 'bg-gray-100 text-gray-500' }}">{{ $record->jenis_bimbingan }}</span>
                    <a href="{{ route('counseling.edit', $record) }}" class="p-1 hover:bg-gray-100 rounded"><span class="material-symbols-outlined !text-sm text-gray-400">edit</span></a>
                </div>
            </div>
            <div class="ml-12 space-y-1">
                <p class="text-xs text-slate-700"><span class="font-semibold text-gray-500">Permasalahan:</span> {{ Str::limit($record->permasalahan, 150) }}</p>
                @if($record->solusi)
                <p class="text-xs text-gray-500"><span class="font-semibold">Solusi:</span> {{ Str::limit($record->solusi, 150) }}</p>
                @endif
                @if($record->is_confidential)
                <span class="inline-flex items-center gap-1 text-[10px] text-red-400"><span class="material-symbols-outlined !text-xs">lock</span> Rahasia</span>
                @endif
            </div>
        </div>
        @empty
        <div class="bg-white border border-gray-200 rounded-xl p-8 text-center text-gray-400 text-xs">
            Belum ada catatan bimbingan konseling.
        </div>
        @endforelse
    </div>

    @if($records->hasPages())
    <div class="mt-4">{{ $records->withQueryString()->links() }}</div>
    @endif
</x-data-table>
@endsection

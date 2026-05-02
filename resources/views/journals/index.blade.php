@extends('layouts.app')

@section('content')
<x-data-table title="Jurnal Mengajar" subtitle="Catatan kegiatan pembelajaran harian">
    <x-slot:actions>
        <a href="{{ route('export.journals', request()->query()) }}" class="inline-flex items-center gap-1.5 px-3 py-2 border border-gray-200 text-gray-600 rounded-lg font-bold text-xs hover:bg-gray-50 transition-colors">
            <span class="material-symbols-outlined !text-base">download</span> Excel
        </a>
        <a href="{{ route('journals.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#033E8C] text-white rounded-lg font-bold text-xs hover:bg-blue-700 transition-colors">
            <span class="material-symbols-outlined !text-base">add</span> Tulis Jurnal
        </a>
    </x-slot:actions>

    <form method="GET" class="flex gap-3 mb-4">
        <input type="date" name="tanggal" value="{{ $tanggal }}" class="px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]">
        <button type="submit" class="px-4 py-2 bg-gray-100 text-gray-600 rounded-lg text-xs font-semibold hover:bg-gray-200 transition-colors">Filter</button>
    </form>

    <div class="space-y-3">
        @forelse($journals as $journal)
        <div class="bg-white border border-gray-200 rounded-xl p-4 hover:border-[#033E8C] transition-colors">
            <div class="flex items-start justify-between mb-2">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-green-50 text-green-600 rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined !text-lg">edit_note</span>
                    </div>
                    <div>
                        <p class="font-bold text-sm text-slate-800">{{ $journal->schedule->subject->nama_mapel ?? '-' }}</p>
                        <p class="text-[10px] text-gray-400">{{ $journal->schedule->classRoom->nama_kelas ?? '-' }} • {{ $journal->teacher->nama_lengkap ?? '-' }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-[10px] text-gray-400">{{ \Carbon\Carbon::parse($journal->tanggal)->format('d M Y') }}</span>
                    <a href="{{ route('journals.edit', $journal) }}" class="p-1 hover:bg-gray-100 rounded"><span class="material-symbols-outlined !text-sm text-gray-400">edit</span></a>
                </div>
            </div>
            <div class="ml-12">
                <p class="text-xs text-slate-700 mb-1"><span class="font-semibold text-gray-500">Materi:</span> {{ $journal->materi_ajar }}</p>
                @if($journal->kegiatan_pembelajaran)
                <p class="text-xs text-gray-500"><span class="font-semibold">Kegiatan:</span> {{ $journal->kegiatan_pembelajaran }}</p>
                @endif
                @if($journal->catatan)
                <p class="text-xs text-gray-400 italic mt-1">{{ $journal->catatan }}</p>
                @endif
            </div>
        </div>
        @empty
        <div class="bg-white border border-gray-200 rounded-xl p-8 text-center text-gray-400 text-xs">
            Belum ada jurnal mengajar. Klik "Tulis Jurnal" untuk memulai.
        </div>
        @endforelse
    </div>

    @if($journals->hasPages())
    <div class="mt-4">{{ $journals->withQueryString()->links() }}</div>
    @endif
</x-data-table>
@endsection

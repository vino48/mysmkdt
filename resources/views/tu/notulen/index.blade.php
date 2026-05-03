@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                <span class="material-symbols-outlined text-orange-600">edit_document</span>
                Notulen Rapat
            </h1>
            <p class="text-sm text-gray-500 mt-1">Dokumentasi hasil rapat & pertemuan</p>
        </div>
        <a href="{{ route('tu.notulen.create') }}" class="px-4 py-2 bg-orange-600 text-white rounded-lg text-xs font-semibold hover:bg-orange-700 flex items-center gap-2">
            <span class="material-symbols-outlined !text-sm">add</span> Buat Notulen
        </a>
    </div>

    <!-- Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @forelse($notes as $note)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md hover:border-orange-200 transition-all">
            <div class="px-5 py-4">
                <div class="flex items-start justify-between">
                    <div>
                        <h3 class="text-sm font-bold text-gray-800">{{ $note->judul_rapat }}</h3>
                        <p class="text-[11px] text-gray-500 mt-1 flex items-center gap-2">
                            <span class="flex items-center gap-1"><span class="material-symbols-outlined !text-xs">calendar_today</span> {{ $note->tanggal?->translatedFormat('d M Y') }}</span>
                            @if($note->jam_mulai)
                            <span class="flex items-center gap-1"><span class="material-symbols-outlined !text-xs">schedule</span> {{ $note->jam_mulai }} - {{ $note->jam_selesai ?? '...' }}</span>
                            @endif
                        </p>
                    </div>
                    <form method="POST" action="{{ route('tu.notulen.destroy', $note) }}" onsubmit="return confirm('Hapus notulen ini?')" class="inline">
                        @csrf @method('DELETE')
                        <button class="p-1.5 hover:bg-red-50 rounded-lg text-gray-400 hover:text-red-600">
                            <span class="material-symbols-outlined !text-base">delete</span>
                        </button>
                    </form>
                </div>

                @if($note->tempat)
                <p class="text-[11px] text-gray-500 mt-2 flex items-center gap-1">
                    <span class="material-symbols-outlined !text-xs">location_on</span> {{ $note->tempat }}
                </p>
                @endif
                @if($note->pimpinan_rapat)
                <p class="text-[11px] text-gray-500 flex items-center gap-1">
                    <span class="material-symbols-outlined !text-xs">person</span> Pimpinan: {{ $note->pimpinan_rapat }}
                </p>
                @endif

                <div class="mt-3 space-y-2">
                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase">Agenda</p>
                        <p class="text-xs text-gray-700 mt-0.5">{{ Str::limit($note->agenda, 100) }}</p>
                    </div>
                    @if($note->keputusan)
                    <div>
                        <p class="text-[10px] font-bold text-green-600 uppercase">Keputusan</p>
                        <p class="text-xs text-gray-700 mt-0.5">{{ Str::limit($note->keputusan, 100) }}</p>
                    </div>
                    @endif
                </div>
            </div>
            <div class="px-5 py-2 bg-gray-50 border-t border-gray-100 flex items-center justify-between">
                <span class="text-[10px] text-gray-400">Notulis: {{ $note->notulis?->nama_lengkap ?? '-' }}</span>
            </div>
        </div>
        @empty
        <div class="col-span-full text-center py-12">
            <span class="material-symbols-outlined !text-4xl text-gray-300">edit_document</span>
            <p class="text-gray-400 mt-2">Belum ada notulen rapat</p>
            <a href="{{ route('tu.notulen.create') }}" class="inline-flex items-center gap-1 mt-3 px-4 py-2 bg-orange-600 text-white rounded-lg text-xs font-semibold hover:bg-orange-700">
                <span class="material-symbols-outlined !text-sm">add</span> Buat Notulen Pertama
            </a>
        </div>
        @endforelse
    </div>

    @if($notes->hasPages())
    <div>{{ $notes->links() }}</div>
    @endif
</div>
@endsection

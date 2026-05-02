@extends('layouts.app')

@section('content')
<x-data-table title="Pengumuman" subtitle="Informasi dan pengumuman sekolah">
    <x-slot:actions>
        @if(auth()->user()->hasAnyRole(['super_admin', 'kepala_sekolah', 'waka_kurikulum']))
        <a href="{{ route('announcements.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#033E8C] text-white rounded-lg font-bold text-xs hover:bg-blue-700 transition-colors">
            <span class="material-symbols-outlined !text-base">add</span> Buat Pengumuman
        </a>
        @endif
    </x-slot:actions>

    <div class="space-y-3">
        @forelse($announcements as $ann)
        <div class="bg-white border border-gray-200 rounded-xl p-5 hover:border-[#033E8C] transition-colors">
            <div class="flex items-start justify-between mb-2">
                <div class="flex items-center gap-3">
                    @php
                        $iconMap = ['umum' => ['campaign', 'blue'], 'akademik' => ['school', 'green'], 'keuangan' => ['payments', 'amber'], 'kegiatan' => ['event', 'purple']];
                        [$icon, $color] = $iconMap[$ann->kategori] ?? ['info', 'gray'];
                    @endphp
                    <div class="w-10 h-10 bg-{{ $color }}-50 text-{{ $color }}-600 rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined !text-xl">{{ $icon }}</span>
                    </div>
                    <div>
                        <h3 class="font-bold text-sm text-slate-800">{{ $ann->judul }}</h3>
                        <p class="text-[10px] text-gray-400">{{ $ann->author->nama_lengkap ?? '-' }} • {{ $ann->tanggal_publish->format('d M Y') }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    @if($ann->prioritas == 'urgent')
                    <span class="px-2 py-0.5 rounded bg-red-50 text-red-600 text-[10px] font-bold uppercase">Urgent</span>
                    @elseif($ann->prioritas == 'penting')
                    <span class="px-2 py-0.5 rounded bg-amber-50 text-amber-600 text-[10px] font-bold uppercase">Penting</span>
                    @endif
                    <span class="px-2 py-0.5 rounded bg-{{ $color }}-50 text-{{ $color }}-600 text-[10px] font-bold uppercase">{{ $ann->kategori }}</span>
                    @if(auth()->user()->hasAnyRole(['super_admin', 'waka_kurikulum']))
                    <a href="{{ route('announcements.edit', $ann) }}" class="p-1 hover:bg-gray-100 rounded"><span class="material-symbols-outlined !text-sm text-gray-400">edit</span></a>
                    @endif
                </div>
            </div>
            <div class="ml-13 pl-13">
                <p class="text-xs text-gray-600 leading-relaxed">{{ Str::limit($ann->konten, 300) }}</p>
            </div>
        </div>
        @empty
        <div class="bg-white border border-gray-200 rounded-xl p-8 text-center text-gray-400 text-xs">
            Belum ada pengumuman.
        </div>
        @endforelse
    </div>

    @if($announcements->hasPages())
    <div class="mt-4">{{ $announcements->withQueryString()->links() }}</div>
    @endif
</x-data-table>
@endsection

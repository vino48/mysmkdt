@extends('layouts.app')

@section('content')
<x-data-table title="Modul Ajar" subtitle="Kurikulum Merdeka — Kelola modul ajar per mata pelajaran">
    <x-slot:actions>
        <a href="{{ route('lesson-plans.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#033E8C] text-white rounded-lg font-bold text-xs hover:bg-blue-700 transition-colors">
            <span class="material-symbols-outlined !text-base">add</span> Buat Modul Ajar
        </a>
    </x-slot:actions>

    <div class="space-y-3">
        @forelse($plans as $plan)
        <div class="bg-white border border-gray-200 rounded-xl p-4 hover:border-[#033E8C] transition-colors">
            <div class="flex items-start justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-indigo-50 text-indigo-600 rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined !text-xl">auto_stories</span>
                    </div>
                    <div>
                        <p class="font-bold text-sm text-slate-800">{{ $plan->judul_modul }}</p>
                        <p class="text-[10px] text-gray-400 mt-0.5">
                            {{ $plan->subject->nama_mapel ?? '-' }} • {{ $plan->classRoom->nama_kelas ?? '-' }} • {{ $plan->alokasi_waktu }} JP
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $plan->status == 'final' ? 'bg-green-50 text-green-600' : 'bg-amber-50 text-amber-600' }}">{{ $plan->status }}</span>
                    <a href="{{ route('lesson-plans.pdf', $plan) }}" class="p-1 hover:bg-blue-50 rounded" title="Download PDF">
                        <span class="material-symbols-outlined !text-sm text-blue-500">picture_as_pdf</span>
                    </a>
                    @if($plan->status === 'draft' && auth()->user()->hasAnyRole(['super_admin','waka_kurikulum']))
                    <form method="POST" action="{{ route('lesson-plans.approve', $plan) }}" class="inline" onsubmit="return confirm('Setujui modul ajar ini?')">
                        @csrf
                        <button class="p-1 hover:bg-green-50 rounded" title="Approve">
                            <span class="material-symbols-outlined !text-sm text-green-500">check_circle</span>
                        </button>
                    </form>
                    <form method="POST" action="{{ route('lesson-plans.reject', $plan) }}" class="inline" onsubmit="return confirm('Tolak modul ajar ini?')">
                        @csrf
                        <input type="hidden" name="rejection_note" value="Tidak memenuhi standar Waka Kurikulum" />
                        <button class="p-1 hover:bg-red-50 rounded" title="Reject">
                            <span class="material-symbols-outlined !text-sm text-red-500">cancel</span>
                        </button>
                    </form>
                    @endif
                    <a href="{{ route('lesson-plans.edit', $plan) }}" class="p-1 hover:bg-gray-100 rounded"><span class="material-symbols-outlined !text-sm text-gray-400">edit</span></a>
                    <form method="POST" action="{{ route('lesson-plans.destroy', $plan) }}" onsubmit="return confirm('Hapus RPP ini?')">
                        @csrf @method('DELETE')
                        <button class="p-1 hover:bg-red-50 rounded"><span class="material-symbols-outlined !text-sm text-gray-400">delete</span></button>
                    </form>
                </div>
            </div>
            <div class="mt-3 ml-13 grid grid-cols-1 md:grid-cols-2 gap-2 text-xs">
                <div>
                    <span class="font-semibold text-gray-500">CP:</span>
                    <span class="text-gray-600">{{ Str::limit($plan->capaian_pembelajaran, 80) }}</span>
                </div>
                <div>
                    <span class="font-semibold text-gray-500">Tujuan:</span>
                    <span class="text-gray-600">{{ Str::limit($plan->tujuan_pembelajaran, 80) }}</span>
                </div>
            </div>
            @if($plan->status === 'rejected')
            <div class="mt-3 ml-13 text-xs text-red-600">
                <span class="font-semibold">Alasan ditolak:</span> {{ Str::limit($plan->rejection_note ?: 'Tidak ada keterangan', 100) }}
            </div>
            @endif
            @if($plan->approved_by)
            <div class="mt-3 ml-13 text-xs text-green-600">
                <span class="font-semibold">Disetujui oleh:</span> {{ $plan->approvedBy?->nama_lengkap ?? 'Waka Kurikulum' }} pada {{ optional($plan->approved_at)->translatedFormat('d M Y') }}
            </div>
            @endif
        </div>
        @empty
        <div class="bg-white border border-gray-200 rounded-xl p-8 text-center text-gray-400 text-xs">
            Belum ada modul ajar. Klik "Buat Modul Ajar" untuk memulai.
        </div>
        @endforelse
    </div>

    @if($plans->hasPages())
    <div class="mt-4">{{ $plans->withQueryString()->links() }}</div>
    @endif
</x-data-table>
@endsection

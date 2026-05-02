@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('monitoring.index') }}" class="text-xs text-gray-400 hover:text-[#033E8C] flex items-center gap-1"><span class="material-symbols-outlined !text-sm">arrow_back</span> Kembali</a>
        <h1 class="text-xl font-bold text-slate-800 mt-2">Detail Monitoring: {{ $teacher->nama_lengkap }}</h1>
        <p class="text-xs text-gray-400 mt-1">{{ $teacher->jabatan ?? 'Guru' }} • NIP: {{ $teacher->nip ?? '-' }}</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white border border-gray-200 rounded-xl p-4 text-center">
            <span class="material-symbols-outlined text-blue-500 !text-2xl">edit_note</span>
            <p class="text-2xl font-bold text-slate-800 mt-1">{{ $journals->count() }}</p>
            <p class="text-[10px] text-gray-400 uppercase font-semibold">Jurnal Bulan Ini</p>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-4 text-center">
            <span class="material-symbols-outlined text-green-500 !text-2xl">auto_stories</span>
            <p class="text-2xl font-bold text-slate-800 mt-1">{{ $lessonPlans->count() }}</p>
            <p class="text-[10px] text-gray-400 uppercase font-semibold">Total Modul Ajar</p>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-4 text-center">
            <span class="material-symbols-outlined text-amber-500 !text-2xl">check_circle</span>
            <p class="text-2xl font-bold text-slate-800 mt-1">{{ $lessonPlans->where('status', 'final')->count() }}</p>
            <p class="text-[10px] text-gray-400 uppercase font-semibold">RPP Final</p>
        </div>
    </div>

    <!-- Jurnal Mengajar -->
    <div class="bg-white border border-gray-200 rounded-xl p-5 mb-6">
        <h3 class="text-sm font-bold text-slate-800 mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined !text-lg text-blue-500">edit_note</span> Jurnal Mengajar ({{ \Carbon\Carbon::parse($bulan)->translatedFormat('F Y') }})
        </h3>
        <div class="space-y-2 max-h-64 overflow-y-auto custom-scrollbar">
            @forelse($journals as $j)
            <div class="flex items-start justify-between p-2 bg-gray-50 rounded-lg">
                <div>
                    <p class="text-xs font-semibold text-slate-800">{{ $j->schedule->subject->nama_mapel ?? '-' }} — {{ $j->schedule->classRoom->nama_kelas ?? '-' }}</p>
                    <p class="text-[10px] text-gray-400">{{ $j->tanggal->format('d M Y') }}</p>
                    <p class="text-xs text-gray-600 mt-0.5">{{ $j->materi_ajar }}</p>
                </div>
                <span class="px-2 py-0.5 rounded bg-green-50 text-green-600 text-[10px] font-bold">✓</span>
            </div>
            @empty
            <p class="text-xs text-gray-400 text-center py-4">Belum ada jurnal mengajar bulan ini.</p>
            @endforelse
        </div>
    </div>

    <!-- Modul Ajar / RPP -->
    <div class="bg-white border border-gray-200 rounded-xl p-5">
        <h3 class="text-sm font-bold text-slate-800 mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined !text-lg text-green-500">auto_stories</span> Modul Ajar / RPP
        </h3>
        <div class="space-y-2 max-h-64 overflow-y-auto custom-scrollbar">
            @forelse($lessonPlans as $lp)
            <div class="flex items-start justify-between p-2 bg-gray-50 rounded-lg">
                <div>
                    <p class="text-xs font-semibold text-slate-800">{{ $lp->judul_modul }}</p>
                    <p class="text-[10px] text-gray-400">{{ $lp->subject->nama_mapel ?? '-' }} • {{ $lp->classRoom->nama_kelas ?? '-' }}</p>
                </div>
                <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $lp->status === 'final' ? 'bg-green-50 text-green-600' : 'bg-amber-50 text-amber-600' }}">{{ ucfirst($lp->status) }}</span>
            </div>
            @empty
            <p class="text-xs text-gray-400 text-center py-4">Belum ada modul ajar.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection

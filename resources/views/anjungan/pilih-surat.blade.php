@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center gap-3">
        <a href="{{ route('anjungan.index') }}" class="p-2 hover:bg-gray-100 rounded-lg">
            <span class="material-symbols-outlined !text-lg text-gray-500">arrow_back</span>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Pilih Jenis Surat</h1>
            <p class="text-sm text-gray-500 mt-0.5">Pilih surat yang ingin dicetak untuk siswa di bawah</p>
        </div>
    </div>

    <!-- Student Info Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 bg-gradient-to-br from-brand-primary to-brand-secondary rounded-xl flex items-center justify-center text-white font-bold text-xl">
                {{ substr($siswa->nama_lengkap, 0, 1) }}
            </div>
            <div>
                <h2 class="text-lg font-bold text-gray-800">{{ $siswa->nama_lengkap }}</h2>
                <div class="flex items-center gap-3 mt-1 text-xs text-gray-500">
                    <span class="flex items-center gap-1"><span class="material-symbols-outlined !text-xs">badge</span> NIS: {{ $siswa->nis }}</span>
                    <span class="flex items-center gap-1"><span class="material-symbols-outlined !text-xs">tag</span> NISN: {{ $siswa->nisn ?? '-' }}</span>
                    <span class="flex items-center gap-1"><span class="material-symbols-outlined !text-xs">school</span> {{ $siswa->classRoom?->nama_kelas ?? '-' }}</span>
                    <span class="flex items-center gap-1"><span class="material-symbols-outlined !text-xs">engineering</span> {{ $siswa->classRoom?->competencySkill?->nama ?? '-' }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Template Selection -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @forelse($templates as $tpl)
        <form method="POST" action="{{ route('anjungan.preview') }}" class="block">
            @csrf
            <input type="hidden" name="student_id" value="{{ $siswa->id }}">
            <input type="hidden" name="template_id" value="{{ $tpl->id }}">
            <button type="submit" class="w-full bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:shadow-md hover:border-brand-primary/30 transition-all text-left group">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center shrink-0 group-hover:bg-brand-primary/10 transition-colors">
                        <span class="material-symbols-outlined text-blue-600 group-hover:text-brand-primary !text-xl">description</span>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-gray-800 group-hover:text-brand-primary transition-colors">{{ $tpl->nama_template }}</h3>
                        <p class="text-[11px] text-gray-500 mt-0.5">{{ ucwords(str_replace('_', ' ', $tpl->kategori)) }}</p>
                        @if($tpl->placeholders && count($tpl->placeholders) > 0)
                        <p class="text-[10px] text-gray-400 mt-1">{{ count($tpl->placeholders) }} data otomatis terisi</p>
                        @endif
                    </div>
                </div>
            </button>
        </form>
        @empty
        <div class="col-span-full text-center py-12">
            <span class="material-symbols-outlined !text-4xl text-gray-300">draft</span>
            <p class="text-gray-400 mt-2">Belum ada template surat untuk siswa</p>
            <p class="text-[11px] text-gray-400 mt-1">Hubungi TU untuk menambahkan template</p>
        </div>
        @endforelse
    </div>
</div>
@endsection

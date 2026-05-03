@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
            <a href="{{ route('anjungan.index') }}" class="p-2 hover:bg-gray-100 rounded-lg">
                <span class="material-symbols-outlined !text-lg text-gray-500">arrow_back</span>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Preview Surat</h1>
                <p class="text-sm text-gray-500 mt-0.5">{{ $template->nama_template }} — {{ $siswa->nama_lengkap }}</p>
            </div>
        </div>
        <form method="POST" action="{{ route('anjungan.cetak') }}">
            @csrf
            <input type="hidden" name="student_id" value="{{ $siswa->id }}">
            <input type="hidden" name="template_id" value="{{ $template->id }}">
            <button type="submit" class="px-6 py-2.5 bg-green-600 text-white rounded-lg text-xs font-bold hover:bg-green-700 flex items-center gap-2 shadow-lg">
                <span class="material-symbols-outlined !text-sm">print</span> Cetak PDF & Download
            </button>
        </form>
    </div>

    <!-- Preview -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
        <!-- KOP Preview -->
        <div class="p-8 border-b-4 border-double border-gray-800">
            <div class="text-center">
                <p class="text-[10px] font-bold uppercase tracking-[3px]">{{ $kop['nama_yayasan'] ?? 'YAYASAN' }}</p>
                <h2 class="text-xl font-black uppercase tracking-wide mt-1">{{ $kop['nama_sekolah'] ?? 'SMK' }}</h2>
                <p class="text-[11px] text-gray-600 mt-1">{{ $kop['alamat_sekolah'] ?? '' }}</p>
                <p class="text-[11px] text-gray-600">Telp: {{ $kop['telp_sekolah'] ?? '-' }} | Email: {{ $kop['email_sekolah'] ?? '-' }}</p>
                <p class="text-[10px] text-gray-500 mt-1">NPSN: {{ $kop['npsn'] ?? '-' }} | NSS: {{ $kop['nss'] ?? '-' }}</p>
            </div>
        </div>

        <!-- Surat Content -->
        <div class="p-8">
            <div class="text-center mb-6">
                <h3 class="text-base font-bold uppercase underline">{{ $template->nama_template }}</h3>
                <p class="text-xs text-gray-500 mt-1">Nomor: <span class="text-brand-primary font-mono">[Auto-generate saat cetak]</span></p>
            </div>

            <div class="prose prose-sm max-w-none text-gray-700 whitespace-pre-wrap text-sm leading-relaxed">{{ $isiSurat }}</div>

            <div class="mt-8 text-right">
                <p class="text-sm">{{ $kop['alamat_sekolah'] ?? '' }}, {{ now()->translatedFormat('d F Y') }}</p>
                <p class="text-sm mt-1">Kepala Sekolah,</p>
                <div class="mt-16">
                    <p class="text-sm font-bold underline">________________________</p>
                    <p class="text-xs">NIP. ________________________</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Info -->
    <div class="bg-yellow-50 rounded-xl p-4 border border-yellow-200 flex items-start gap-3">
        <span class="material-symbols-outlined !text-lg text-yellow-600 mt-0.5">info</span>
        <div class="text-xs text-yellow-800">
            <p class="font-bold">Informasi Penting:</p>
            <ul class="mt-1 space-y-0.5 list-disc list-inside">
                <li>Nomor surat akan otomatis digenerate saat Anda klik "Cetak PDF"</li>
                <li>Surat akan otomatis tercatat di Buku Agenda dan arsip TU</li>
                <li>Setiap surat memiliki kode QR verifikasi digital</li>
            </ul>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto space-y-8">
    <!-- Header -->
    <div class="text-center">
        <div class="w-16 h-16 bg-gradient-to-br from-brand-primary to-brand-secondary rounded-2xl flex items-center justify-center mx-auto shadow-lg">
            <span class="material-symbols-outlined !text-3xl text-white">print_connect</span>
        </div>
        <h1 class="text-2xl font-bold text-gray-800 mt-4">Anjungan Cetak Mandiri</h1>
        <p class="text-sm text-gray-500 mt-1">Cetak surat keterangan secara mandiri dengan nomor surat otomatis</p>
    </div>

    <!-- Search Form -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        <h2 class="text-sm font-bold text-gray-800 mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined !text-lg text-brand-primary">search</span> Cari Data Siswa
        </h2>
        <form method="POST" action="{{ route('anjungan.cari') }}" class="space-y-4">
            @csrf
            <div>
                <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Masukkan NIS / NISN / Nama Siswa</label>
                <div class="relative mt-2">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 !text-lg">person_search</span>
                    <input type="text" name="keyword" value="{{ old('keyword') }}" class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-brand-primary/20 focus:border-brand-primary" required autofocus placeholder="Contoh: 12345 atau Ahmad Fauzi">
                </div>
                @error('keyword') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
            </div>
            <button type="submit" class="w-full py-3 bg-gradient-to-r from-brand-primary to-brand-secondary text-white rounded-xl text-sm font-bold hover:shadow-lg transition-all flex items-center justify-center gap-2">
                <span class="material-symbols-outlined !text-lg">search</span> Cari Siswa
            </button>
        </form>
    </div>

    <!-- Panduan -->
    <div class="bg-blue-50 rounded-2xl p-6 border border-blue-100">
        <h3 class="text-sm font-bold text-blue-800 mb-3 flex items-center gap-2">
            <span class="material-symbols-outlined !text-lg">help</span> Cara Penggunaan
        </h3>
        <ol class="space-y-2 text-xs text-blue-700">
            <li class="flex items-start gap-2">
                <span class="w-5 h-5 bg-blue-200 rounded-full flex items-center justify-center text-[10px] font-bold shrink-0 mt-0.5">1</span>
                Masukkan NIS, NISN, atau nama lengkap siswa
            </li>
            <li class="flex items-start gap-2">
                <span class="w-5 h-5 bg-blue-200 rounded-full flex items-center justify-center text-[10px] font-bold shrink-0 mt-0.5">2</span>
                Pilih jenis surat yang ingin dicetak
            </li>
            <li class="flex items-start gap-2">
                <span class="w-5 h-5 bg-blue-200 rounded-full flex items-center justify-center text-[10px] font-bold shrink-0 mt-0.5">3</span>
                Preview surat, lalu klik "Cetak" untuk download PDF
            </li>
            <li class="flex items-start gap-2">
                <span class="w-5 h-5 bg-blue-200 rounded-full flex items-center justify-center text-[10px] font-bold shrink-0 mt-0.5">4</span>
                Nomor surat otomatis tergenerate dan tercatat di arsip TU
            </li>
        </ol>
    </div>
</div>
@endsection

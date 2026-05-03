@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto text-center py-20">
    <span class="material-symbols-outlined !text-8xl text-gray-300 mb-4">school</span>
    <h1 class="text-2xl font-bold text-slate-800 mb-2">Belum Menjadi Wali Kelas</h1>
    <p class="text-sm text-gray-500 mb-6">Anda belum ditugaskan sebagai wali kelas. Hubungi admin untuk penugasan.</p>
    <a href="{{ route('dashboard') }}" class="inline-block px-6 py-3 bg-brand-primary text-white rounded-lg text-sm font-semibold hover:bg-blue-700 transition-colors">
        <span class="material-symbols-outlined !text-sm align-middle">arrow_back</span> Kembali ke Dashboard
    </a>
</div>
@endsection

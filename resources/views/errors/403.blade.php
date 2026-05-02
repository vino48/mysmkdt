@extends('layouts.app')

@section('content')
<div class="flex flex-col items-center justify-center py-20">
    <span class="material-symbols-outlined text-gray-200 !text-[80px] mb-4">lock</span>
    <h1 class="text-2xl font-bold text-slate-800 mb-2">Akses Ditolak</h1>
    <p class="text-gray-400 text-sm mb-6 text-center max-w-md">Anda tidak memiliki izin untuk mengakses halaman ini. Hubungi administrator jika Anda merasa ini adalah kesalahan.</p>
    <a href="{{ route('dashboard') }}" class="px-6 py-2 bg-[#1d63ed] text-white rounded-lg font-bold text-xs hover:bg-blue-700 transition-colors">
        Kembali ke Dashboard
    </a>
</div>
@endsection

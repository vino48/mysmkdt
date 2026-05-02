@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto">
    <h1 class="text-xl font-bold text-slate-800 mb-6">Profil Saya</h1>

    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 text-xs rounded-lg p-3 mb-4 flex items-center gap-2">
        <span class="material-symbols-outlined !text-lg">check_circle</span> {{ session('success') }}
    </div>
    @endif

    <!-- Profile Card -->
    <div class="bg-white border border-gray-200 rounded-xl p-6 mb-6">
        <div class="flex items-start gap-4">
            <div class="w-16 h-16 bg-[#1d63ed] text-white rounded-xl flex items-center justify-center font-bold text-2xl">
                {{ substr($user->nama_lengkap, 0, 1) }}
            </div>
            <div class="flex-1">
                <h2 class="text-lg font-bold text-slate-800">{{ $user->nama_lengkap }}</h2>
                <p class="text-xs text-gray-400">{{ $user->email }}</p>
                <div class="flex flex-wrap gap-2 mt-2">
                    @foreach($user->getRoleNames() as $role)
                    <span class="inline-flex px-2 py-0.5 rounded bg-blue-50 text-[#1d63ed] text-[10px] font-bold uppercase">{{ str_replace('_', ' ', $role) }}</span>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6">
            <div class="bg-gray-50 rounded-lg p-3">
                <p class="text-[10px] text-gray-400 uppercase font-semibold">ID Kepegawaian</p>
                <p class="text-sm font-bold text-slate-800 mt-0.5">{{ $user->id_kepegawaian }}</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-3">
                <p class="text-[10px] text-gray-400 uppercase font-semibold">NIP</p>
                <p class="text-sm font-bold text-slate-800 mt-0.5">{{ $user->nip ?? '-' }}</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-3">
                <p class="text-[10px] text-gray-400 uppercase font-semibold">Jabatan</p>
                <p class="text-sm font-bold text-slate-800 mt-0.5">{{ $user->jabatan ?? '-' }}</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-3">
                <p class="text-[10px] text-gray-400 uppercase font-semibold">Status</p>
                <p class="text-sm font-bold text-green-600 mt-0.5">{{ $user->status_kepegawaian ?? '-' }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
            <div>
                <p class="text-[10px] text-gray-400 uppercase font-semibold">No. HP</p>
                <p class="text-xs text-slate-800">{{ $user->no_hp ?? '-' }}</p>
            </div>
            <div>
                <p class="text-[10px] text-gray-400 uppercase font-semibold">Kompetensi Keahlian</p>
                <p class="text-xs text-slate-800">{{ $user->competencySkill->nama_kompetensi ?? '-' }}</p>
            </div>
        </div>
    </div>

    <!-- Change Password -->
    <div class="bg-white border border-gray-200 rounded-xl p-6">
        <h3 class="text-sm font-bold text-slate-800 mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined !text-lg text-gray-400">lock</span> Ganti Password
        </h3>

        @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-600 text-xs rounded-lg p-3 mb-4">
            @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
        @endif

        <form method="POST" action="{{ route('profile.password') }}">
            @csrf @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Password Lama</label>
                    <input type="password" name="current_password" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Password Baru</label>
                    <input type="password" name="password" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]">
                </div>
            </div>
            <button type="submit" class="px-6 py-2 bg-[#1d63ed] text-white rounded-lg font-bold text-xs hover:bg-blue-700 transition-colors">Ubah Password</button>
        </form>
    </div>
</div>
@endsection

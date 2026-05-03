@extends('layouts.app')

@section('title', 'Ecosystem')

@section('content')
<div class="max-w-7xl mx-auto space-y-8">

    <!-- Hero Header -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#033E8C] via-[#033E8C] to-[#033E8C] p-8 md:p-10">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-0 right-0 w-96 h-96 bg-white rounded-full -translate-y-1/2 translate-x-1/3 blur-3xl"></div>
            <div class="absolute bottom-0 left-0 w-64 h-64 bg-[#F2B90C] rounded-full translate-y-1/2 -translate-x-1/4 blur-3xl"></div>
        </div>
        <div class="relative z-10">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm">
                    <span class="material-symbols-outlined text-white !text-2xl">hub</span>
                </div>
                <div>
                    <h1 class="text-2xl md:text-3xl font-bold text-white">SMK DATA Ecosystem</h1>
                    <p class="text-white/70 text-sm">Integrated Digital Platform — SMK Darut Taqwa Purwosari</p>
                </div>
            </div>
            <p class="text-white/60 text-xs mt-4">Selamat datang, <strong class="text-white">{{ auth()->user()->nama_lengkap }}</strong> · {{ now()->translatedFormat('l, d F Y') }}</p>
        </div>
    </div>

    <!-- Module Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">

        <!-- AKADEMIK -->
        <a href="{{ route('schedules.index') }}" class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white p-6 hover:shadow-xl hover:border-blue-300 transition-all duration-300 hover:-translate-y-1">
            <div class="absolute inset-0 bg-gradient-to-br from-blue-500/5 to-cyan-500/5 opacity-0 group-hover:opacity-100 transition-opacity"></div>
            <div class="relative z-10">
                <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-xl flex items-center justify-center mb-4 shadow-lg shadow-blue-500/20">
                    <span class="material-symbols-outlined text-white !text-2xl">menu_book</span>
                </div>
                <h3 class="text-base font-bold text-gray-800 mb-1">Akademik</h3>
                <p class="text-xs text-gray-500 leading-relaxed">Jadwal, Jurnal, Modul Ajar, Nilai, E-Rapor, Monitoring Guru</p>
                <div class="flex flex-wrap gap-1 mt-3">
                    <span class="px-2 py-0.5 bg-blue-50 text-blue-600 text-[9px] font-semibold rounded-full">Jadwal</span>
                    <span class="px-2 py-0.5 bg-blue-50 text-blue-600 text-[9px] font-semibold rounded-full">Nilai</span>
                    <span class="px-2 py-0.5 bg-blue-50 text-blue-600 text-[9px] font-semibold rounded-full">Rapor</span>
                </div>
            </div>
        </a>

        <!-- KESISWAAN -->
        <a href="{{ route('students.index') }}" class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white p-6 hover:shadow-xl hover:border-green-300 transition-all duration-300 hover:-translate-y-1">
            <div class="absolute inset-0 bg-gradient-to-br from-green-500/5 to-emerald-500/5 opacity-0 group-hover:opacity-100 transition-opacity"></div>
            <div class="relative z-10">
                <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-emerald-500 rounded-xl flex items-center justify-center mb-4 shadow-lg shadow-green-500/20">
                    <span class="material-symbols-outlined text-white !text-2xl">groups</span>
                </div>
                <h3 class="text-base font-bold text-gray-800 mb-1">Kesiswaan</h3>
                <p class="text-xs text-gray-500 leading-relaxed">Data Siswa, Absensi, Pelanggaran, Prestasi, Pembayaran SPP</p>
                <div class="flex flex-wrap gap-1 mt-3">
                    <span class="px-2 py-0.5 bg-green-50 text-green-600 text-[9px] font-semibold rounded-full">Siswa</span>
                    <span class="px-2 py-0.5 bg-green-50 text-green-600 text-[9px] font-semibold rounded-full">Absensi</span>
                    <span class="px-2 py-0.5 bg-green-50 text-green-600 text-[9px] font-semibold rounded-full">SPP</span>
                </div>
            </div>
        </a>

        <!-- KEPEGAWAIAN -->
        <a href="{{ route('teachers.index') }}" class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white p-6 hover:shadow-xl hover:border-indigo-300 transition-all duration-300 hover:-translate-y-1">
            <div class="absolute inset-0 bg-gradient-to-br from-indigo-500/5 to-violet-500/5 opacity-0 group-hover:opacity-100 transition-opacity"></div>
            <div class="relative z-10">
                <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-violet-500 rounded-xl flex items-center justify-center mb-4 shadow-lg shadow-indigo-500/20">
                    <span class="material-symbols-outlined text-white !text-2xl">badge</span>
                </div>
                <h3 class="text-base font-bold text-gray-800 mb-1">Kepegawaian</h3>
                <p class="text-xs text-gray-500 leading-relaxed">GTK Dapodik, Absensi Selfie GPS, Penggajian Beban Jam</p>
                <div class="flex flex-wrap gap-1 mt-3">
                    <span class="px-2 py-0.5 bg-indigo-50 text-indigo-600 text-[9px] font-semibold rounded-full">GTK</span>
                    <span class="px-2 py-0.5 bg-indigo-50 text-indigo-600 text-[9px] font-semibold rounded-full">Geofence</span>
                    <span class="px-2 py-0.5 bg-indigo-50 text-indigo-600 text-[9px] font-semibold rounded-full">Payroll</span>
                </div>
            </div>
        </a>

        <!-- SARPRAS -->
        <a href="{{ route('assets.index') }}" class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white p-6 hover:shadow-xl hover:border-amber-300 transition-all duration-300 hover:-translate-y-1">
            <div class="absolute inset-0 bg-gradient-to-br from-amber-500/5 to-orange-500/5 opacity-0 group-hover:opacity-100 transition-opacity"></div>
            <div class="relative z-10">
                <div class="w-12 h-12 bg-gradient-to-br from-amber-500 to-orange-500 rounded-xl flex items-center justify-center mb-4 shadow-lg shadow-amber-500/20">
                    <span class="material-symbols-outlined text-white !text-2xl">domain</span>
                </div>
                <h3 class="text-base font-bold text-gray-800 mb-1">Sarpras</h3>
                <p class="text-xs text-gray-500 leading-relaxed">Inventaris Aset, Peminjaman, Maintenance, Pengadaan</p>
                <div class="flex flex-wrap gap-1 mt-3">
                    <span class="px-2 py-0.5 bg-amber-50 text-amber-600 text-[9px] font-semibold rounded-full">Aset</span>
                    <span class="px-2 py-0.5 bg-amber-50 text-amber-600 text-[9px] font-semibold rounded-full">Pinjam</span>
                    <span class="px-2 py-0.5 bg-amber-50 text-amber-600 text-[9px] font-semibold rounded-full">Pengadaan</span>
                </div>
            </div>
        </a>

        <!-- HUMAS -->
        <a href="{{ route('events.index') }}" class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white p-6 hover:shadow-xl hover:border-rose-300 transition-all duration-300 hover:-translate-y-1">
            <div class="absolute inset-0 bg-gradient-to-br from-rose-500/5 to-pink-500/5 opacity-0 group-hover:opacity-100 transition-opacity"></div>
            <div class="relative z-10">
                <div class="w-12 h-12 bg-gradient-to-br from-rose-500 to-pink-500 rounded-xl flex items-center justify-center mb-4 shadow-lg shadow-rose-500/20">
                    <span class="material-symbols-outlined text-white !text-2xl">campaign</span>
                </div>
                <h3 class="text-base font-bold text-gray-800 mb-1">Humas</h3>
                <p class="text-xs text-gray-500 leading-relaxed">Event & Kegiatan, Database Alumni, Kerjasama & MoU</p>
                <div class="flex flex-wrap gap-1 mt-3">
                    <span class="px-2 py-0.5 bg-rose-50 text-rose-600 text-[9px] font-semibold rounded-full">Event</span>
                    <span class="px-2 py-0.5 bg-rose-50 text-rose-600 text-[9px] font-semibold rounded-full">Alumni</span>
                    <span class="px-2 py-0.5 bg-rose-50 text-rose-600 text-[9px] font-semibold rounded-full">MoU</span>
                </div>
            </div>
        </a>

        <!-- BK & DMS -->
        @if(auth()->user()->hasAnyRole(['super_admin','guru_bk','kepala_sekolah']))
        <a href="{{ route('bk.dashboard') }}" class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white p-6 hover:shadow-xl hover:border-purple-300 transition-all duration-300 hover:-translate-y-1">
            <div class="absolute inset-0 bg-gradient-to-br from-purple-500/5 to-fuchsia-500/5 opacity-0 group-hover:opacity-100 transition-opacity"></div>
            <div class="relative z-10">
                <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-fuchsia-500 rounded-xl flex items-center justify-center mb-4 shadow-lg shadow-purple-500/20">
                    <span class="material-symbols-outlined text-white !text-2xl">psychology</span>
                </div>
                <h3 class="text-base font-bold text-gray-800 mb-1">BK & DMS</h3>
                <p class="text-xs text-gray-500 leading-relaxed">Konseling, RPL, Rujukan, Janji Temu, Arsip Dokumen Digital</p>
                <div class="flex flex-wrap gap-1 mt-3">
                    <span class="px-2 py-0.5 bg-purple-50 text-purple-600 text-[9px] font-semibold rounded-full">Konseling</span>
                    <span class="px-2 py-0.5 bg-purple-50 text-purple-600 text-[9px] font-semibold rounded-full">RPL</span>
                    <span class="px-2 py-0.5 bg-purple-50 text-purple-600 text-[9px] font-semibold rounded-full">DMS</span>
                </div>
            </div>
        </a>
        @endif

        <!-- PENGATURAN -->
        @if(auth()->user()->hasAnyRole(['super_admin','waka_kurikulum','tata_usaha','kepala_sekolah']))
        <a href="{{ route('reports.index') }}" class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white p-6 hover:shadow-xl hover:border-gray-400 transition-all duration-300 hover:-translate-y-1">
            <div class="absolute inset-0 bg-gradient-to-br from-gray-500/5 to-slate-500/5 opacity-0 group-hover:opacity-100 transition-opacity"></div>
            <div class="relative z-10">
                <div class="w-12 h-12 bg-gradient-to-br from-gray-600 to-slate-700 rounded-xl flex items-center justify-center mb-4 shadow-lg shadow-gray-500/20">
                    <span class="material-symbols-outlined text-white !text-2xl">settings</span>
                </div>
                <h3 class="text-base font-bold text-gray-800 mb-1">Pengaturan</h3>
                <p class="text-xs text-gray-500 leading-relaxed">Master Data, Pengumuman, Laporan Executive Summary</p>
                <div class="flex flex-wrap gap-1 mt-3">
                    <span class="px-2 py-0.5 bg-gray-100 text-gray-600 text-[9px] font-semibold rounded-full">Master</span>
                    <span class="px-2 py-0.5 bg-gray-100 text-gray-600 text-[9px] font-semibold rounded-full">Laporan</span>
                    <span class="px-2 py-0.5 bg-gray-100 text-gray-600 text-[9px] font-semibold rounded-full">Config</span>
                </div>
            </div>
        </a>
        @endif

        <!-- SYNC API -->
        <a href="{{ route('students.index') }}" class="group relative overflow-hidden rounded-2xl border border-dashed border-gray-300 bg-gradient-to-br from-white to-gray-50 p-6 hover:shadow-xl hover:border-purple-400 transition-all duration-300 hover:-translate-y-1">
            <div class="absolute inset-0 bg-gradient-to-br from-purple-500/3 to-blue-500/3 opacity-0 group-hover:opacity-100 transition-opacity"></div>
            <div class="relative z-10">
                <div class="w-12 h-12 bg-gradient-to-br from-purple-600 to-blue-600 rounded-xl flex items-center justify-center mb-4 shadow-lg shadow-purple-500/20">
                    <span class="material-symbols-outlined text-white !text-2xl">cloud_sync</span>
                </div>
                <h3 class="text-base font-bold text-gray-800 mb-1">Sync API Yayasan</h3>
                <p class="text-xs text-gray-500 leading-relaxed">Sinkronisasi data peserta didik dari server pusat yayasan</p>
                <div class="flex flex-wrap gap-1 mt-3">
                    <span class="px-2 py-0.5 bg-purple-50 text-purple-600 text-[9px] font-semibold rounded-full">API</span>
                    <span class="px-2 py-0.5 bg-purple-50 text-purple-600 text-[9px] font-semibold rounded-full">Real-time</span>
                    <span class="px-2 py-0.5 bg-purple-50 text-purple-600 text-[9px] font-semibold rounded-full">Yayasan</span>
                </div>
            </div>
        </a>

    </div>

    <!-- Footer Info -->
    <div class="text-center py-6">
        <p class="text-xs text-gray-400">SMK Darut Taqwa Purwosari — Integrated Digital Ecosystem © {{ date('Y') }}</p>
        <p class="text-[10px] text-gray-300 mt-1">Powered by Laravel {{ app()->version() }} · {{ config('app.env') }}</p>
    </div>

</div>
@endsection

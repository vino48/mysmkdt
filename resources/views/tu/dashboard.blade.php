@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                <span class="material-symbols-outlined text-brand-primary">admin_panel_settings</span>
                Dashboard Tata Usaha
            </h1>
            <p class="text-sm text-gray-500 mt-1">Ringkasan administrasi & persuratan bulan {{ now()->translatedFormat('F Y') }}</p>
        </div>
        <a href="{{ route('tu.rekap.index') }}" class="px-4 py-2 bg-brand-primary text-white rounded-lg text-xs font-semibold hover:bg-blue-700 flex items-center gap-2">
            <span class="material-symbols-outlined !text-sm">summarize</span> Rekap Arsip
        </a>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-4">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 hover:shadow-md transition-shadow">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-blue-600 !text-xl">outgoing_mail</span>
                </div>
                <div>
                    <p class="text-[11px] text-gray-500">Surat Keluar</p>
                    <p class="text-xl font-bold text-gray-800">{{ $stats['surat_keluar_bulan_ini'] }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 hover:shadow-md transition-shadow">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-green-600 !text-xl">inbox</span>
                </div>
                <div>
                    <p class="text-[11px] text-gray-500">Surat Masuk</p>
                    <p class="text-xl font-bold text-gray-800">{{ $stats['surat_masuk_bulan_ini'] }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 hover:shadow-md transition-shadow">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-yellow-600 !text-xl">pending_actions</span>
                </div>
                <div>
                    <p class="text-[11px] text-gray-500">Disposisi Pending</p>
                    <p class="text-xl font-bold text-gray-800">{{ $stats['disposisi_pending'] }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 hover:shadow-md transition-shadow">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-purple-600 !text-xl">person_pin</span>
                </div>
                <div>
                    <p class="text-[11px] text-gray-500">Tamu Hari Ini</p>
                    <p class="text-xl font-bold text-gray-800">{{ $stats['tamu_hari_ini'] }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 hover:shadow-md transition-shadow">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-orange-600 !text-xl">groups</span>
                </div>
                <div>
                    <p class="text-[11px] text-gray-500">Rapat Bulan Ini</p>
                    <p class="text-xl font-bold text-gray-800">{{ $stats['rapat_bulan_ini'] }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Surat Keluar -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-5 py-3 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-sm font-bold text-gray-800 flex items-center gap-2">
                    <span class="material-symbols-outlined !text-lg text-blue-500">outgoing_mail</span> Surat Keluar Terbaru
                </h3>
                <a href="{{ route('tu.surat-keluar.index') }}" class="text-[11px] text-brand-primary hover:underline">Lihat Semua →</a>
            </div>
            <div class="divide-y divide-gray-50">
                @forelse($recentOutgoing as $surat)
                <a href="{{ route('tu.surat-keluar.show', $surat) }}" class="block px-5 py-3 hover:bg-gray-50 transition-colors">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold text-gray-800">{{ $surat->perihal }}</p>
                            <p class="text-[11px] text-gray-500 mt-0.5">{{ $surat->nomor_surat }} • {{ $surat->tujuan }}</p>
                        </div>
                        <span class="text-[10px] px-2 py-0.5 rounded-full {{ $surat->status === 'terkirim' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                            {{ ucfirst($surat->status ?? 'draft') }}
                        </span>
                    </div>
                </a>
                @empty
                <div class="px-5 py-8 text-center text-gray-400 text-xs">Belum ada surat keluar bulan ini</div>
                @endforelse
            </div>
        </div>

        <!-- Recent Surat Masuk -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-5 py-3 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-sm font-bold text-gray-800 flex items-center gap-2">
                    <span class="material-symbols-outlined !text-lg text-green-500">inbox</span> Surat Masuk Terbaru
                </h3>
                <a href="{{ route('tu.surat-masuk.index') }}" class="text-[11px] text-brand-primary hover:underline">Lihat Semua →</a>
            </div>
            <div class="divide-y divide-gray-50">
                @forelse($recentIncoming as $surat)
                <a href="{{ route('tu.surat-masuk.show', $surat) }}" class="block px-5 py-3 hover:bg-gray-50 transition-colors">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold text-gray-800">{{ $surat->perihal }}</p>
                            <p class="text-[11px] text-gray-500 mt-0.5">{{ $surat->nomor_surat_masuk }} • dari {{ $surat->asal_surat }}</p>
                        </div>
                        <span class="text-[10px] px-2 py-0.5 rounded-full {{ $surat->status === 'didisposisi' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-600' }}">
                            {{ ucfirst(str_replace('_', ' ', $surat->status ?? 'diterima')) }}
                        </span>
                    </div>
                </a>
                @empty
                <div class="px-5 py-8 text-center text-gray-400 text-xs">Belum ada surat masuk bulan ini</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Pending Disposisi -->
    @if($pendingDisposisi->count() > 0)
    <div class="bg-white rounded-xl shadow-sm border border-yellow-200 overflow-hidden">
        <div class="px-5 py-3 border-b border-yellow-100 bg-yellow-50">
            <h3 class="text-sm font-bold text-yellow-800 flex items-center gap-2">
                <span class="material-symbols-outlined !text-lg">pending_actions</span> Disposisi Menunggu Tindak Lanjut
            </h3>
        </div>
        <div class="divide-y divide-gray-50">
            @foreach($pendingDisposisi as $disp)
            <div class="px-5 py-3 flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-800">{{ $disp->incomingLetter?->perihal ?? '-' }}</p>
                    <p class="text-[11px] text-gray-500">Kepada: {{ $disp->kepadaUser?->nama_lengkap ?? '-' }} • {{ $disp->instruksi }}</p>
                </div>
                <span class="text-[10px] px-2 py-0.5 rounded-full {{ $disp->prioritas === 'segera' ? 'bg-red-100 text-red-700' : ($disp->prioritas === 'penting' ? 'bg-orange-100 text-orange-700' : 'bg-gray-100 text-gray-600') }}">
                    {{ ucfirst($disp->prioritas) }}
                </span>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Quick Actions -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        <a href="{{ route('tu.surat-keluar.create') }}" class="bg-white rounded-xl border border-gray-100 p-4 hover:border-brand-primary hover:shadow-md transition-all text-center group">
            <span class="material-symbols-outlined !text-3xl text-gray-400 group-hover:text-brand-primary transition-colors">edit_square</span>
            <p class="text-xs font-semibold text-gray-700 mt-2">Buat Surat Keluar</p>
        </a>
        <a href="{{ route('tu.surat-masuk.create') }}" class="bg-white rounded-xl border border-gray-100 p-4 hover:border-brand-primary hover:shadow-md transition-all text-center group">
            <span class="material-symbols-outlined !text-3xl text-gray-400 group-hover:text-green-600 transition-colors">mark_email_read</span>
            <p class="text-xs font-semibold text-gray-700 mt-2">Catat Surat Masuk</p>
        </a>
        <a href="{{ route('tu.buku-tamu.index') }}" class="bg-white rounded-xl border border-gray-100 p-4 hover:border-brand-primary hover:shadow-md transition-all text-center group">
            <span class="material-symbols-outlined !text-3xl text-gray-400 group-hover:text-purple-600 transition-colors">person_add</span>
            <p class="text-xs font-semibold text-gray-700 mt-2">Catat Tamu</p>
        </a>
        <a href="{{ route('tu.notulen.create') }}" class="bg-white rounded-xl border border-gray-100 p-4 hover:border-brand-primary hover:shadow-md transition-all text-center group">
            <span class="material-symbols-outlined !text-3xl text-gray-400 group-hover:text-orange-600 transition-colors">edit_document</span>
            <p class="text-xs font-semibold text-gray-700 mt-2">Buat Notulen</p>
        </a>
    </div>
</div>
@endsection

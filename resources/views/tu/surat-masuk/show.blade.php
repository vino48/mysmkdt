@extends('layouts.app')

@section('content')
<div class="space-y-6 max-w-4xl">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
            <a href="{{ route('tu.surat-masuk.index') }}" class="p-2 hover:bg-gray-100 rounded-lg">
                <span class="material-symbols-outlined !text-lg text-gray-500">arrow_back</span>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Detail Surat Masuk</h1>
                <p class="text-sm text-gray-500 mt-0.5">Agenda: <span class="font-mono font-semibold text-green-700">{{ $suratMasuk->nomor_agenda }}</span></p>
            </div>
        </div>
        @if($suratMasuk->file_scan)
        <a href="{{ Storage::url($suratMasuk->file_scan) }}" target="_blank" class="px-4 py-2 bg-green-600 text-white rounded-lg text-xs font-semibold hover:bg-green-700 flex items-center gap-2">
            <span class="material-symbols-outlined !text-sm">picture_as_pdf</span> Lihat Scan
        </a>
        @endif
    </div>

    <!-- Info Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 bg-gradient-to-r from-green-600 to-emerald-500">
            <div class="flex items-center justify-between">
                <div class="text-white">
                    <p class="text-lg font-bold">{{ $suratMasuk->perihal }}</p>
                    <p class="text-sm opacity-80 mt-1">Dari: {{ $suratMasuk->asal_surat }}</p>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-bold {{ $suratMasuk->status === 'selesai' ? 'bg-white/20 text-white' : ($suratMasuk->status === 'didisposisi' ? 'bg-blue-400/20 text-blue-100' : 'bg-yellow-400/20 text-yellow-100') }}">
                    {{ ucfirst(str_replace('_', ' ', $suratMasuk->status ?? 'diterima')) }}
                </span>
            </div>
        </div>

        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="space-y-3">
                <div>
                    <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider">Nomor Surat</p>
                    <p class="text-sm text-gray-800 font-mono font-medium">{{ $suratMasuk->nomor_surat_masuk }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider">Tanggal Surat</p>
                    <p class="text-sm text-gray-800">{{ $suratMasuk->tanggal_surat?->translatedFormat('d F Y') }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider">Tanggal Diterima</p>
                    <p class="text-sm text-gray-800">{{ $suratMasuk->tanggal_diterima?->translatedFormat('d F Y') }}</p>
                </div>
            </div>
            <div class="space-y-3">
                <div>
                    <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider">Sifat</p>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $suratMasuk->sifat === 'rahasia' ? 'bg-red-100 text-red-700' : ($suratMasuk->sifat === 'segera' ? 'bg-orange-100 text-orange-700' : 'bg-gray-100 text-gray-600') }}">
                        {{ ucfirst($suratMasuk->sifat) }}
                    </span>
                </div>
                @if($suratMasuk->lampiran)
                <div>
                    <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider">Lampiran</p>
                    <p class="text-sm text-gray-800">{{ $suratMasuk->lampiran }}</p>
                </div>
                @endif
                <div>
                    <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider">Diterima Oleh</p>
                    <p class="text-sm text-gray-800">{{ $suratMasuk->penerima?->nama_lengkap ?? '-' }}</p>
                </div>
            </div>
        </div>

        @if($suratMasuk->catatan)
        <div class="px-6 py-3 bg-gray-50 border-t border-gray-100">
            <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider mb-1">Catatan</p>
            <p class="text-xs text-gray-700">{{ $suratMasuk->catatan }}</p>
        </div>
        @endif
    </div>

    <!-- Disposisi Section -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-gray-800 flex items-center gap-2">
                <span class="material-symbols-outlined !text-lg text-blue-500">forward_to_inbox</span> Disposisi Surat
            </h3>
            <span class="text-[10px] bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full font-semibold">{{ $suratMasuk->dispositions->count() }} disposisi</span>
        </div>

        <!-- Existing Dispositions -->
        @if($suratMasuk->dispositions->count() > 0)
        <div class="divide-y divide-gray-50">
            @foreach($suratMasuk->dispositions as $disp)
            <div class="px-6 py-4">
                <div class="flex items-start justify-between">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="w-7 h-7 bg-blue-100 rounded-full flex items-center justify-center text-[10px] font-bold text-blue-700">{{ substr($disp->kepadaUser?->nama_lengkap ?? '?', 0, 1) }}</span>
                            <div>
                                <p class="text-xs font-semibold text-gray-800">Kepada: {{ $disp->kepadaUser?->nama_lengkap ?? '-' }}</p>
                                <p class="text-[10px] text-gray-400">Dari: {{ $disp->dariUser?->nama_lengkap ?? '-' }} • {{ $disp->created_at?->translatedFormat('d M Y H:i') }}</p>
                            </div>
                        </div>
                        <p class="text-xs text-gray-700 mt-2 ml-9">{{ $disp->instruksi }}</p>
                        @if($disp->catatan_tindak_lanjut)
                        <div class="ml-9 mt-2 bg-green-50 rounded-lg p-2">
                            <p class="text-[10px] font-semibold text-green-700">Tindak Lanjut:</p>
                            <p class="text-xs text-green-800">{{ $disp->catatan_tindak_lanjut }}</p>
                        </div>
                        @endif
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $disp->prioritas === 'segera' ? 'bg-red-100 text-red-700' : ($disp->prioritas === 'penting' ? 'bg-orange-100 text-orange-700' : 'bg-gray-100 text-gray-600') }}">
                            {{ ucfirst($disp->prioritas) }}
                        </span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $disp->status === 'selesai' ? 'bg-green-100 text-green-700' : ($disp->status === 'dibaca' ? 'bg-blue-100 text-blue-700' : 'bg-yellow-100 text-yellow-700') }}">
                            {{ ucfirst(str_replace('_', ' ', $disp->status)) }}
                        </span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif

        <!-- Add Disposisi Form -->
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
            <h4 class="text-xs font-bold text-gray-700 mb-3">Tambah Disposisi Baru</h4>
            <form method="POST" action="{{ route('tu.surat-masuk.disposisi', $suratMasuk) }}" class="space-y-3">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div>
                        <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Disposisi Kepada <span class="text-red-500">*</span></label>
                        <select name="kepada_user_id" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 bg-white" required>
                            <option value="">— Pilih Pejabat —</option>
                            @foreach($pejabat as $p)
                            <option value="{{ $p->id }}">{{ $p->nama_lengkap }} {{ $p->jabatan ? '('.$p->jabatan.')' : '' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Prioritas <span class="text-red-500">*</span></label>
                        <select name="prioritas" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 bg-white" required>
                            <option value="biasa">Biasa</option>
                            <option value="penting">Penting</option>
                            <option value="segera">Segera</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Instruksi <span class="text-red-500">*</span></label>
                    <textarea name="instruksi" rows="2" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 bg-white" required placeholder="Instruksi disposisi..."></textarea>
                </div>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-xs font-semibold hover:bg-blue-700 flex items-center gap-2">
                    <span class="material-symbols-outlined !text-sm">send</span> Kirim Disposisi
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('content')
<div class="space-y-6 max-w-4xl">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
            <a href="{{ route('tu.surat-keluar.index') }}" class="p-2 hover:bg-gray-100 rounded-lg">
                <span class="material-symbols-outlined !text-lg text-gray-500">arrow_back</span>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Detail Surat Keluar</h1>
                <p class="text-sm text-gray-500 mt-0.5 font-mono">{{ $suratKeluar->nomor_surat }}</p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('tu.surat-keluar.print', $suratKeluar) }}" class="px-4 py-2 bg-green-600 text-white rounded-lg text-xs font-semibold hover:bg-green-700 flex items-center gap-2">
                <span class="material-symbols-outlined !text-sm">print</span> Cetak PDF
            </a>
            <form method="POST" action="{{ route('tu.surat-keluar.destroy', $suratKeluar) }}" onsubmit="return confirm('Hapus surat ini?')">
                @csrf @method('DELETE')
                <button class="px-4 py-2 bg-red-50 text-red-600 rounded-lg text-xs font-semibold hover:bg-red-100 flex items-center gap-2">
                    <span class="material-symbols-outlined !text-sm">delete</span> Hapus
                </button>
            </form>
        </div>
    </div>

    <!-- Info Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 bg-gradient-to-r from-brand-primary to-brand-secondary">
            <div class="flex items-center justify-between">
                <div class="text-white">
                    <p class="text-lg font-bold">{{ $suratKeluar->perihal }}</p>
                    <p class="text-sm opacity-80 mt-1">{{ $suratKeluar->nomor_surat }}</p>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-bold {{ $suratKeluar->status === 'terkirim' ? 'bg-green-400/20 text-green-100' : 'bg-yellow-400/20 text-yellow-100' }}">
                    {{ ucfirst($suratKeluar->status ?? 'draft') }}
                </span>
            </div>
        </div>

        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="space-y-3">
                <div>
                    <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider">Tanggal Surat</p>
                    <p class="text-sm text-gray-800 font-medium">{{ $suratKeluar->tanggal_surat?->translatedFormat('d F Y') }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider">Tujuan</p>
                    <p class="text-sm text-gray-800 font-medium">{{ $suratKeluar->tujuan }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider">Sifat</p>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $suratKeluar->sifat === 'rahasia' ? 'bg-red-100 text-red-700' : ($suratKeluar->sifat === 'segera' ? 'bg-orange-100 text-orange-700' : 'bg-gray-100 text-gray-600') }}">
                        {{ ucfirst($suratKeluar->sifat) }}
                    </span>
                </div>
                @if($suratKeluar->lampiran)
                <div>
                    <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider">Lampiran</p>
                    <p class="text-sm text-gray-800">{{ $suratKeluar->lampiran }}</p>
                </div>
                @endif
            </div>
            <div class="space-y-3">
                @if($suratKeluar->template)
                <div>
                    <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider">Template</p>
                    <p class="text-sm text-gray-800">{{ $suratKeluar->template->nama_template }}</p>
                </div>
                @endif
                <div>
                    <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider">Kode Klasifikasi</p>
                    <p class="text-sm text-gray-800 font-mono">{{ $suratKeluar->kode_klasifikasi ?? '-' }}</p>
                </div>
                @if($suratKeluar->penandatangan)
                <div>
                    <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider">Penandatangan</p>
                    <p class="text-sm text-gray-800">{{ $suratKeluar->penandatangan->nama_lengkap }}</p>
                    <p class="text-[11px] text-gray-500">{{ $suratKeluar->jabatan_penandatangan }}</p>
                </div>
                @endif
                @if($suratKeluar->student)
                <div>
                    <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider">Siswa Terkait</p>
                    <p class="text-sm text-gray-800">{{ $suratKeluar->student->nama_lengkap }} ({{ $suratKeluar->student->nis }})</p>
                </div>
                @endif
                <div>
                    <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider">Dibuat Oleh</p>
                    <p class="text-sm text-gray-800">{{ $suratKeluar->creator?->nama_lengkap ?? '-' }}</p>
                    <p class="text-[11px] text-gray-500">{{ $suratKeluar->created_at?->translatedFormat('d M Y H:i') }}</p>
                </div>
            </div>
        </div>

        @if($suratKeluar->print_count > 0)
        <div class="px-6 py-3 bg-blue-50 border-t border-blue-100 flex items-center gap-2 text-xs text-blue-700">
            <span class="material-symbols-outlined !text-sm">print</span>
            Sudah dicetak {{ $suratKeluar->print_count }}x — terakhir {{ $suratKeluar->printed_at?->translatedFormat('d M Y H:i') }}
        </div>
        @endif
    </div>

    <!-- Isi Surat -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-sm font-bold text-gray-800 mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined !text-lg text-brand-primary">article</span> Isi Surat
        </h3>
        <div class="prose prose-sm max-w-none text-gray-700 bg-gray-50 rounded-lg p-6 border border-gray-200 whitespace-pre-wrap text-xs leading-relaxed font-mono">{{ $suratKeluar->isi_surat }}</div>
    </div>

    @if($suratKeluar->qr_code)
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-sm font-bold text-gray-800 mb-2 flex items-center gap-2">
            <span class="material-symbols-outlined !text-lg text-brand-primary">qr_code_2</span> QR Verifikasi
        </h3>
        <p class="text-[11px] text-gray-500 break-all">{{ $suratKeluar->qr_code }}</p>
    </div>
    @endif
</div>
@endsection

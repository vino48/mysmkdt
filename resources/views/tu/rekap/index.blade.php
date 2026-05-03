@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                <span class="material-symbols-outlined text-brand-primary">summarize</span>
                Rekap & Arsip Administrasi
            </h1>
            <p class="text-sm text-gray-500 mt-1">Rekapitulasi persuratan untuk akreditasi (SISPENA/KAN)</p>
        </div>
        <a href="{{ route('tu.rekap.pdf', ['bulan' => $bulan]) }}" class="px-4 py-2 bg-red-600 text-white rounded-lg text-xs font-semibold hover:bg-red-700 flex items-center gap-2">
            <span class="material-symbols-outlined !text-sm">picture_as_pdf</span> Download PDF Rekap
        </a>
    </div>

    <!-- Filter Bulan -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
        <form method="GET" class="flex items-end gap-3">
            <div class="w-56">
                <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Periode Bulan</label>
                <input type="month" name="bulan" value="{{ $bulan }}" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-brand-primary/20 focus:border-brand-primary">
            </div>
            <button type="submit" class="px-4 py-2 bg-brand-primary text-white rounded-lg text-xs font-semibold hover:bg-blue-700 flex items-center gap-1">
                <span class="material-symbols-outlined !text-sm">filter_list</span> Tampilkan
            </button>
        </form>
    </div>

    <!-- Summary Stats -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 text-center">
            <span class="material-symbols-outlined !text-3xl text-blue-500">outgoing_mail</span>
            <p class="text-2xl font-bold text-gray-800 mt-1">{{ $suratKeluar->count() }}</p>
            <p class="text-[11px] text-gray-500">Surat Keluar</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 text-center">
            <span class="material-symbols-outlined !text-3xl text-green-500">inbox</span>
            <p class="text-2xl font-bold text-gray-800 mt-1">{{ $suratMasuk->count() }}</p>
            <p class="text-[11px] text-gray-500">Surat Masuk</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 text-center">
            <span class="material-symbols-outlined !text-3xl text-purple-500">person_pin</span>
            <p class="text-2xl font-bold text-gray-800 mt-1">{{ $tamu }}</p>
            <p class="text-[11px] text-gray-500">Tamu</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 text-center">
            <span class="material-symbols-outlined !text-3xl text-orange-500">groups</span>
            <p class="text-2xl font-bold text-gray-800 mt-1">{{ $rapat }}</p>
            <p class="text-[11px] text-gray-500">Rapat</p>
        </div>
    </div>

    <!-- Rekap Surat Keluar -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-5 py-3 border-b border-gray-100 bg-blue-50">
            <h3 class="text-sm font-bold text-blue-800 flex items-center gap-2">
                <span class="material-symbols-outlined !text-lg">outgoing_mail</span> Rekap Surat Keluar — {{ \Carbon\Carbon::parse($bulan)->translatedFormat('F Y') }}
            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-4 py-2 font-semibold text-gray-600 text-[10px]">No</th>
                        <th class="text-left px-4 py-2 font-semibold text-gray-600 text-[10px]">Nomor Surat</th>
                        <th class="text-left px-4 py-2 font-semibold text-gray-600 text-[10px]">Tanggal</th>
                        <th class="text-left px-4 py-2 font-semibold text-gray-600 text-[10px]">Perihal</th>
                        <th class="text-left px-4 py-2 font-semibold text-gray-600 text-[10px]">Tujuan</th>
                        <th class="text-left px-4 py-2 font-semibold text-gray-600 text-[10px]">Sifat</th>
                        <th class="text-left px-4 py-2 font-semibold text-gray-600 text-[10px]">Pembuat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($suratKeluar as $i => $sk)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2 text-gray-500">{{ $i + 1 }}</td>
                        <td class="px-4 py-2 font-mono font-semibold text-brand-primary">{{ $sk->nomor_surat }}</td>
                        <td class="px-4 py-2 text-gray-600">{{ $sk->tanggal_surat?->format('d/m/Y') }}</td>
                        <td class="px-4 py-2 text-gray-800">{{ Str::limit($sk->perihal, 40) }}</td>
                        <td class="px-4 py-2 text-gray-600">{{ Str::limit($sk->tujuan, 25) }}</td>
                        <td class="px-4 py-2">
                            <span class="px-1.5 py-0.5 rounded text-[9px] font-semibold {{ $sk->sifat === 'rahasia' ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-600' }}">{{ ucfirst($sk->sifat) }}</span>
                        </td>
                        <td class="px-4 py-2 text-gray-500">{{ $sk->creator?->nama_lengkap ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="px-4 py-6 text-center text-gray-400">Tidak ada surat keluar pada periode ini</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Rekap Surat Masuk -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-5 py-3 border-b border-gray-100 bg-green-50">
            <h3 class="text-sm font-bold text-green-800 flex items-center gap-2">
                <span class="material-symbols-outlined !text-lg">inbox</span> Rekap Surat Masuk — {{ \Carbon\Carbon::parse($bulan)->translatedFormat('F Y') }}
            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-4 py-2 font-semibold text-gray-600 text-[10px]">No</th>
                        <th class="text-left px-4 py-2 font-semibold text-gray-600 text-[10px]">No. Agenda</th>
                        <th class="text-left px-4 py-2 font-semibold text-gray-600 text-[10px]">No. Surat</th>
                        <th class="text-left px-4 py-2 font-semibold text-gray-600 text-[10px]">Tgl Diterima</th>
                        <th class="text-left px-4 py-2 font-semibold text-gray-600 text-[10px]">Asal Surat</th>
                        <th class="text-left px-4 py-2 font-semibold text-gray-600 text-[10px]">Perihal</th>
                        <th class="text-left px-4 py-2 font-semibold text-gray-600 text-[10px]">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($suratMasuk as $i => $sm)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2 text-gray-500">{{ $i + 1 }}</td>
                        <td class="px-4 py-2 font-mono font-semibold text-green-700">{{ $sm->nomor_agenda }}</td>
                        <td class="px-4 py-2 font-mono text-gray-700">{{ $sm->nomor_surat_masuk }}</td>
                        <td class="px-4 py-2 text-gray-600">{{ $sm->tanggal_diterima?->format('d/m/Y') }}</td>
                        <td class="px-4 py-2 text-gray-700">{{ Str::limit($sm->asal_surat, 25) }}</td>
                        <td class="px-4 py-2 text-gray-800">{{ Str::limit($sm->perihal, 40) }}</td>
                        <td class="px-4 py-2">
                            <span class="px-1.5 py-0.5 rounded text-[9px] font-semibold {{ $sm->status === 'selesai' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">{{ ucfirst(str_replace('_', ' ', $sm->status ?? 'diterima')) }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="px-4 py-6 text-center text-gray-400">Tidak ada surat masuk pada periode ini</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

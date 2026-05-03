@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Laporan Bulanan Auto-Generate</h1>
            <p class="text-sm text-gray-500 mt-1">Generate laporan bulanan dalam format PDF</p>
        </div>
        <a href="{{ route('kepsek.dashboard') }}" class="px-4 py-2 bg-white border border-gray-200 text-gray-700 rounded-lg text-xs font-semibold hover:bg-gray-50 transition-colors">
            <span class="material-symbols-outlined !text-sm align-middle">arrow_back</span> Kembali
        </a>
    </div>

    {{-- Info Banner --}}
    <div class="bg-green-50 border border-green-200 rounded-xl p-5 mb-6">
        <div class="flex items-start gap-3">
            <span class="material-symbols-outlined !text-2xl text-green-600">auto_awesome</span>
            <div class="flex-1">
                <p class="text-sm font-bold text-green-800 mb-2">Laporan Otomatis</p>
                <ul class="text-xs text-green-700 space-y-1 ml-4 list-disc">
                    <li>Laporan di-generate otomatis dari data real-time sistem SIAKAD</li>
                    <li>Format PDF siap cetak dengan header dan footer resmi</li>
                    <li>Pilih bulan dan tahun untuk generate laporan periode tertentu</li>
                    <li>3 jenis laporan: Akademik, Keuangan, Kepegawaian</li>
                </ul>
            </div>
        </div>
    </div>

    {{-- Period Selector --}}
    <div class="bg-white rounded-xl border border-gray-200 p-6 mb-6">
        <h2 class="text-sm font-bold text-slate-800 mb-4">Pilih Periode Laporan</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4" x-data="{ month: {{ date('n') }}, year: {{ date('Y') }} }">
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-2">Bulan</label>
                <select x-model="month" class="w-full px-4 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                    <option value="1">Januari</option>
                    <option value="2">Februari</option>
                    <option value="3">Maret</option>
                    <option value="4">April</option>
                    <option value="5">Mei</option>
                    <option value="6">Juni</option>
                    <option value="7">Juli</option>
                    <option value="8">Agustus</option>
                    <option value="9">September</option>
                    <option value="10">Oktober</option>
                    <option value="11">November</option>
                    <option value="12">Desember</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-2">Tahun</label>
                <select x-model="year" class="w-full px-4 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                    @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                        <option value="{{ $y }}">{{ $y }}</option>
                    @endfor
                </select>
            </div>
        </div>
    </div>

    {{-- Report Types --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6" x-data="{ month: {{ date('n') }}, year: {{ date('Y') }} }">
        {{-- Laporan Akademik --}}
        <div class="bg-white rounded-xl border border-gray-200 p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-start gap-4 mb-4">
                <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white flex-shrink-0">
                    <span class="material-symbols-outlined !text-3xl">school</span>
                </div>
                <div class="flex-1">
                    <h3 class="text-sm font-bold text-slate-800 mb-1">Laporan Akademik</h3>
                    <p class="text-xs text-gray-600 mb-3">Kehadiran siswa, prestasi, catatan wali kelas, jurnal mengajar</p>
                </div>
            </div>
            
            <div class="space-y-2 mb-4 text-xs text-gray-600">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined !text-sm text-green-600">check_circle</span>
                    <span>Rekap kehadiran siswa</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined !text-sm text-green-600">check_circle</span>
                    <span>Daftar prestasi bulan ini</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined !text-sm text-green-600">check_circle</span>
                    <span>Catatan prioritas tinggi</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined !text-sm text-green-600">check_circle</span>
                    <span>Total jurnal mengajar</span>
                </div>
            </div>
            
            <a :href="`/monthly-reports/akademik?month=${month}&year=${year}`" class="block w-full px-4 py-2 bg-blue-500 text-white rounded-lg text-xs font-semibold hover:bg-blue-600 transition-colors text-center">
                <span class="material-symbols-outlined !text-sm align-middle">picture_as_pdf</span> Generate PDF
            </a>
        </div>

        {{-- Laporan Keuangan --}}
        <div class="bg-white rounded-xl border border-gray-200 p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-start gap-4 mb-4">
                <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-green-500 to-green-600 flex items-center justify-center text-white flex-shrink-0">
                    <span class="material-symbols-outlined !text-3xl">payments</span>
                </div>
                <div class="flex-1">
                    <h3 class="text-sm font-bold text-slate-800 mb-1">Laporan Keuangan</h3>
                    <p class="text-xs text-gray-600 mb-3">SPP, BOS, pengeluaran, gaji, saldo</p>
                </div>
            </div>
            
            <div class="space-y-2 mb-4 text-xs text-gray-600">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined !text-sm text-green-600">check_circle</span>
                    <span>Rekap tagihan SPP</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined !text-sm text-green-600">check_circle</span>
                    <span>Pemasukan BOS</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined !text-sm text-green-600">check_circle</span>
                    <span>Pengeluaran per kategori</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined !text-sm text-green-600">check_circle</span>
                    <span>Total gaji & saldo</span>
                </div>
            </div>
            
            <a :href="`/monthly-reports/keuangan?month=${month}&year=${year}`" class="block w-full px-4 py-2 bg-green-500 text-white rounded-lg text-xs font-semibold hover:bg-green-600 transition-colors text-center">
                <span class="material-symbols-outlined !text-sm align-middle">picture_as_pdf</span> Generate PDF
            </a>
        </div>

        {{-- Laporan Kepegawaian --}}
        <div class="bg-white rounded-xl border border-gray-200 p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-start gap-4 mb-4">
                <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-purple-500 to-purple-600 flex items-center justify-center text-white flex-shrink-0">
                    <span class="material-symbols-outlined !text-3xl">groups</span>
                </div>
                <div class="flex-1">
                    <h3 class="text-sm font-bold text-slate-800 mb-1">Laporan Kepegawaian</h3>
                    <p class="text-xs text-gray-600 mb-3">Data PTK, kehadiran guru, gaji, kualifikasi</p>
                </div>
            </div>
            
            <div class="space-y-2 mb-4 text-xs text-gray-600">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined !text-sm text-green-600">check_circle</span>
                    <span>Total guru & tendik</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined !text-sm text-green-600">check_circle</span>
                    <span>Status kepegawaian</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined !text-sm text-green-600">check_circle</span>
                    <span>Kehadiran guru</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined !text-sm text-green-600">check_circle</span>
                    <span>Daftar guru aktif</span>
                </div>
            </div>
            
            <a :href="`/monthly-reports/kepegawaian?month=${month}&year=${year}`" class="block w-full px-4 py-2 bg-purple-500 text-white rounded-lg text-xs font-semibold hover:bg-purple-600 transition-colors text-center">
                <span class="material-symbols-outlined !text-sm align-middle">picture_as_pdf</span> Generate PDF
            </a>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="mt-6 bg-gradient-to-r from-brand-primary to-brand-secondary rounded-xl p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-bold mb-2">Generate Semua Laporan Sekaligus</h3>
                <p class="text-sm opacity-90">Download 3 laporan (Akademik + Keuangan + Kepegawaian) untuk bulan ini</p>
            </div>
            <div class="flex gap-2" x-data="{ month: {{ date('n') }}, year: {{ date('Y') }} }">
                <a :href="`/monthly-reports/akademik?month=${month}&year=${year}`" target="_blank" class="px-4 py-2 bg-white text-brand-primary rounded-lg text-xs font-semibold hover:bg-gray-100 transition-colors">
                    Akademik
                </a>
                <a :href="`/monthly-reports/keuangan?month=${month}&year=${year}`" target="_blank" class="px-4 py-2 bg-white text-brand-primary rounded-lg text-xs font-semibold hover:bg-gray-100 transition-colors">
                    Keuangan
                </a>
                <a :href="`/monthly-reports/kepegawaian?month=${month}&year=${year}`" target="_blank" class="px-4 py-2 bg-white text-brand-primary rounded-lg text-xs font-semibold hover:bg-gray-100 transition-colors">
                    Kepegawaian
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

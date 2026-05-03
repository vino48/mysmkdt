@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Export Data Akreditasi</h1>
            <p class="text-sm text-gray-500 mt-1">8 Standar Nasional Pendidikan (SNP) untuk SISPENA/KAN</p>
        </div>
        <a href="{{ route('kepsek.dashboard') }}" class="px-4 py-2 bg-white border border-gray-200 text-gray-700 rounded-lg text-xs font-semibold hover:bg-gray-50 transition-colors">
            <span class="material-symbols-outlined !text-sm align-middle">arrow_back</span> Kembali
        </a>
    </div>

    {{-- Info Banner --}}
    <div class="bg-blue-50 border border-blue-200 rounded-xl p-5 mb-6">
        <div class="flex items-start gap-3">
            <span class="material-symbols-outlined !text-2xl text-blue-600">info</span>
            <div class="flex-1">
                <p class="text-sm font-bold text-blue-800 mb-2">Tentang Export Akreditasi</p>
                <ul class="text-xs text-blue-700 space-y-1 ml-4 list-disc">
                    <li>Data diekspor dalam format JSON sesuai standar SISPENA (Sistem Penilaian Akreditasi)</li>
                    <li>Mencakup 8 Standar Nasional Pendidikan (SNP) yang ditetapkan oleh BAN-S/M</li>
                    <li>Data diambil dari database real-time sistem SIAKAD</li>
                    <li>Dapat digunakan untuk pengisian instrumen akreditasi sekolah</li>
                </ul>
            </div>
        </div>
    </div>

    {{-- Export Options --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        {{-- Standar 1: SKL --}}
        <div class="bg-white rounded-xl border border-gray-200 p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-start gap-4 mb-4">
                <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white flex-shrink-0">
                    <span class="material-symbols-outlined !text-2xl">school</span>
                </div>
                <div class="flex-1">
                    <h3 class="text-sm font-bold text-slate-800 mb-1">Standar 1: Kompetensi Lulusan</h3>
                    <p class="text-xs text-gray-600">Data lulusan, prestasi akademik & non-akademik, tingkat kelulusan</p>
                </div>
            </div>
            <button onclick="exportStandar('skl')" class="w-full px-4 py-2 bg-blue-500 text-white rounded-lg text-xs font-semibold hover:bg-blue-600 transition-colors">
                <span class="material-symbols-outlined !text-sm align-middle">download</span> Export JSON
            </button>
        </div>

        {{-- Standar 2: Isi --}}
        <div class="bg-white rounded-xl border border-gray-200 p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-start gap-4 mb-4">
                <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-green-500 to-green-600 flex items-center justify-center text-white flex-shrink-0">
                    <span class="material-symbols-outlined !text-2xl">menu_book</span>
                </div>
                <div class="flex-1">
                    <h3 class="text-sm font-bold text-slate-800 mb-1">Standar 2: Isi</h3>
                    <p class="text-xs text-gray-600">Kurikulum, mata pelajaran, beban belajar, kalender pendidikan</p>
                </div>
            </div>
            <button onclick="exportStandar('isi')" class="w-full px-4 py-2 bg-green-500 text-white rounded-lg text-xs font-semibold hover:bg-green-600 transition-colors">
                <span class="material-symbols-outlined !text-sm align-middle">download</span> Export JSON
            </button>
        </div>

        {{-- Standar 3: Proses --}}
        <div class="bg-white rounded-xl border border-gray-200 p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-start gap-4 mb-4">
                <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-purple-500 to-purple-600 flex items-center justify-center text-white flex-shrink-0">
                    <span class="material-symbols-outlined !text-2xl">psychology</span>
                </div>
                <div class="flex-1">
                    <h3 class="text-sm font-bold text-slate-800 mb-1">Standar 3: Proses</h3>
                    <p class="text-xs text-gray-600">RPP, jurnal mengajar, penilaian, pengawasan pembelajaran</p>
                </div>
            </div>
            <button onclick="exportStandar('proses')" class="w-full px-4 py-2 bg-purple-500 text-white rounded-lg text-xs font-semibold hover:bg-purple-600 transition-colors">
                <span class="material-symbols-outlined !text-sm align-middle">download</span> Export JSON
            </button>
        </div>

        {{-- Standar 4: PTK --}}
        <div class="bg-white rounded-xl border border-gray-200 p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-start gap-4 mb-4">
                <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-yellow-500 to-yellow-600 flex items-center justify-center text-white flex-shrink-0">
                    <span class="material-symbols-outlined !text-2xl">groups</span>
                </div>
                <div class="flex-1">
                    <h3 class="text-sm font-bold text-slate-800 mb-1">Standar 4: Pendidik & Tenaga Kependidikan</h3>
                    <p class="text-xs text-gray-600">Kualifikasi guru, sertifikasi, status kepegawaian, rasio guru-siswa</p>
                </div>
            </div>
            <button onclick="exportStandar('ptk')" class="w-full px-4 py-2 bg-yellow-500 text-white rounded-lg text-xs font-semibold hover:bg-yellow-600 transition-colors">
                <span class="material-symbols-outlined !text-sm align-middle">download</span> Export JSON
            </button>
        </div>

        {{-- Standar 5: Sarpras --}}
        <div class="bg-white rounded-xl border border-gray-200 p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-start gap-4 mb-4">
                <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-red-500 to-red-600 flex items-center justify-center text-white flex-shrink-0">
                    <span class="material-symbols-outlined !text-2xl">domain</span>
                </div>
                <div class="flex-1">
                    <h3 class="text-sm font-bold text-slate-800 mb-1">Standar 5: Sarana & Prasarana</h3>
                    <p class="text-xs text-gray-600">Ruang kelas, laboratorium, perpustakaan, aset sekolah</p>
                </div>
            </div>
            <button onclick="exportStandar('sarpras')" class="w-full px-4 py-2 bg-red-500 text-white rounded-lg text-xs font-semibold hover:bg-red-600 transition-colors">
                <span class="material-symbols-outlined !text-sm align-middle">download</span> Export JSON
            </button>
        </div>

        {{-- Standar 6: Pengelolaan --}}
        <div class="bg-white rounded-xl border border-gray-200 p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-start gap-4 mb-4">
                <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-indigo-500 to-indigo-600 flex items-center justify-center text-white flex-shrink-0">
                    <span class="material-symbols-outlined !text-2xl">account_tree</span>
                </div>
                <div class="flex-1">
                    <h3 class="text-sm font-bold text-slate-800 mb-1">Standar 6: Pengelolaan</h3>
                    <p class="text-xs text-gray-600">Visi misi, struktur organisasi, program kerja, kemitraan</p>
                </div>
            </div>
            <button onclick="exportStandar('pengelolaan')" class="w-full px-4 py-2 bg-indigo-500 text-white rounded-lg text-xs font-semibold hover:bg-indigo-600 transition-colors">
                <span class="material-symbols-outlined !text-sm align-middle">download</span> Export JSON
            </button>
        </div>

        {{-- Standar 7: Pembiayaan --}}
        <div class="bg-white rounded-xl border border-gray-200 p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-start gap-4 mb-4">
                <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-pink-500 to-pink-600 flex items-center justify-center text-white flex-shrink-0">
                    <span class="material-symbols-outlined !text-2xl">payments</span>
                </div>
                <div class="flex-1">
                    <h3 class="text-sm font-bold text-slate-800 mb-1">Standar 7: Pembiayaan</h3>
                    <p class="text-xs text-gray-600">SPP, BOS, pengeluaran, pengadaan, gaji</p>
                </div>
            </div>
            <button onclick="exportStandar('pembiayaan')" class="w-full px-4 py-2 bg-pink-500 text-white rounded-lg text-xs font-semibold hover:bg-pink-600 transition-colors">
                <span class="material-symbols-outlined !text-sm align-middle">download</span> Export JSON
            </button>
        </div>

        {{-- Standar 8: Penilaian --}}
        <div class="bg-white rounded-xl border border-gray-200 p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-start gap-4 mb-4">
                <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-teal-500 to-teal-600 flex items-center justify-center text-white flex-shrink-0">
                    <span class="material-symbols-outlined !text-2xl">grading</span>
                </div>
                <div class="flex-1">
                    <h3 class="text-sm font-bold text-slate-800 mb-1">Standar 8: Penilaian Pendidikan</h3>
                    <p class="text-xs text-gray-600">Penilaian harian, PTS, PAS, rata-rata nilai, kelulusan</p>
                </div>
            </div>
            <button onclick="exportStandar('penilaian')" class="w-full px-4 py-2 bg-teal-500 text-white rounded-lg text-xs font-semibold hover:bg-teal-600 transition-colors">
                <span class="material-symbols-outlined !text-sm align-middle">download</span> Export JSON
            </button>
        </div>
    </div>

    {{-- Export All --}}
    <div class="mt-6 bg-gradient-to-r from-brand-primary to-brand-secondary rounded-xl p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-bold mb-2">Export Semua Standar (Comprehensive)</h3>
                <p class="text-sm opacity-90">Download semua 8 standar dalam 1 file JSON lengkap untuk SISPENA/KAN</p>
            </div>
            <button onclick="exportAll()" class="px-6 py-3 bg-white text-brand-primary rounded-lg text-sm font-bold hover:bg-gray-100 transition-colors shadow-lg">
                <span class="material-symbols-outlined !text-lg align-middle">cloud_download</span> Export All
            </button>
        </div>
    </div>
</div>

@push('scripts')
<script>
function exportStandar(standar) {
    const url = `/accreditation/export/${standar}`;
    
    fetch(url)
        .then(response => response.json())
        .then(data => {
            downloadJSON(data, `standar_${standar}_${new Date().toISOString().split('T')[0]}.json`);
        })
        .catch(error => {
            alert('Gagal export data: ' + error.message);
        });
}

function exportAll() {
    const url = '/accreditation/export/all';
    
    fetch(url)
        .then(response => response.json())
        .then(data => {
            downloadJSON(data, `akreditasi_8_standar_${new Date().toISOString().split('T')[0]}.json`);
        })
        .catch(error => {
            alert('Gagal export data: ' + error.message);
        });
}

function downloadJSON(data, filename) {
    const blob = new Blob([JSON.stringify(data, null, 2)], { type: 'application/json' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = filename;
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    URL.revokeObjectURL(url);
}
</script>
@endpush
@endsection

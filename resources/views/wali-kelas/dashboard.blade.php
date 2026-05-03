@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Dashboard Wali Kelas</h1>
            <p class="text-sm text-gray-500 mt-1">{{ $homeroomClass->nama_kelas }} - {{ $homeroomClass->competencySkill->nama_jurusan }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('wali-kelas.catatan.index') }}" class="px-4 py-2 bg-white border border-gray-200 text-gray-700 rounded-lg text-xs font-semibold hover:bg-gray-50 transition-colors">
                <span class="material-symbols-outlined !text-sm align-middle">note_alt</span> Catatan
            </a>
            <a href="{{ route('wali-kelas.tagihan.index') }}" class="px-4 py-2 bg-white border border-gray-200 text-gray-700 rounded-lg text-xs font-semibold hover:bg-gray-50 transition-colors">
                <span class="material-symbols-outlined !text-sm align-middle">payments</span> Tagihan
            </a>
            <a href="{{ route('wali-kelas.komunikasi.index') }}" class="px-4 py-2 bg-brand-primary text-white rounded-lg text-xs font-semibold hover:bg-blue-700 transition-colors">
                <span class="material-symbols-outlined !text-sm align-middle">forum</span> Komunikasi
            </a>
        </div>
    </div>

    {{-- Statistics Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl p-5 text-white">
            <div class="flex items-center justify-between mb-3">
                <span class="material-symbols-outlined !text-3xl opacity-80">groups</span>
                <span class="text-3xl font-bold">{{ $totalSiswa }}</span>
            </div>
            <p class="text-sm font-semibold opacity-90">Total Siswa</p>
        </div>

        <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-xl p-5 text-white">
            <div class="flex items-center justify-between mb-3">
                <span class="material-symbols-outlined !text-3xl opacity-80">payments</span>
                <span class="text-3xl font-bold">{{ $totalTagihan }}</span>
            </div>
            <p class="text-sm font-semibold opacity-90">Tagihan Belum Bayar</p>
        </div>

        <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl p-5 text-white">
            <div class="flex items-center justify-between mb-3">
                <span class="material-symbols-outlined !text-3xl opacity-80">edit_note</span>
                <span class="text-3xl font-bold">{{ $totalCatatan }}</span>
            </div>
            <p class="text-sm font-semibold opacity-90">Catatan Bulan Ini</p>
        </div>

        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl p-5 text-white">
            <div class="flex items-center justify-between mb-3">
                <span class="material-symbols-outlined !text-3xl opacity-80">forum</span>
                <span class="text-3xl font-bold">{{ $totalKomunikasi }}</span>
            </div>
            <p class="text-sm font-semibold opacity-90">Pesan Belum Dibaca</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Recent Notes --}}
        <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-bold text-slate-800">Catatan Terbaru</h3>
                <a href="{{ route('wali-kelas.catatan.index') }}" class="text-xs text-brand-primary hover:underline">Lihat Semua →</a>
            </div>

            @if($recentNotes->count() > 0)
                <div class="space-y-3">
                    @foreach($recentNotes as $note)
                        <div class="p-4 bg-gray-50 rounded-lg border border-gray-200">
                            <div class="flex items-start justify-between mb-2">
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-0.5 bg-{{ $note->kategori === 'prestasi' ? 'green' : ($note->kategori === 'pelanggaran' ? 'red' : 'blue') }}-100 text-{{ $note->kategori === 'prestasi' ? 'green' : ($note->kategori === 'pelanggaran' ? 'red' : 'blue') }}-700 rounded-full text-[10px] font-semibold uppercase">
                                        {{ $note->kategori }}
                                    </span>
                                    <span class="px-2 py-0.5 bg-gray-200 text-gray-700 rounded-full text-[10px] font-semibold">
                                        {{ $note->prioritas }}
                                    </span>
                                </div>
                                <span class="text-xs text-gray-500">{{ $note->tanggal->format('d M Y') }}</span>
                            </div>
                            <p class="text-xs font-semibold text-slate-800 mb-1">{{ $note->student->nama_lengkap }}</p>
                            <p class="text-xs text-gray-600">{{ Str::limit($note->catatan, 100) }}</p>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8 text-gray-400">
                    <span class="material-symbols-outlined !text-5xl mb-2">note_alt</span>
                    <p class="text-xs">Belum ada catatan</p>
                </div>
            @endif
        </div>

        {{-- Bills Summary --}}
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="text-sm font-bold text-slate-800 mb-4">Ringkasan Tagihan SPP</h3>

            <div class="space-y-3">
                <div class="p-4 bg-red-50 border border-red-200 rounded-lg">
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-xs font-semibold text-red-800">Belum Bayar</span>
                        <span class="text-lg font-bold text-red-600">{{ $billsSummary->get('belum_bayar')->total ?? 0 }}</span>
                    </div>
                    <p class="text-xs text-red-600">Rp {{ number_format($billsSummary->get('belum_bayar')->total_nominal ?? 0, 0, ',', '.') }}</p>
                </div>

                <div class="p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-xs font-semibold text-yellow-800">Terlambat</span>
                        <span class="text-lg font-bold text-yellow-600">{{ $billsSummary->get('terlambat')->total ?? 0 }}</span>
                    </div>
                    <p class="text-xs text-yellow-600">Rp {{ number_format($billsSummary->get('terlambat')->total_nominal ?? 0, 0, ',', '.') }}</p>
                </div>

                <div class="p-4 bg-green-50 border border-green-200 rounded-lg">
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-xs font-semibold text-green-800">Lunas</span>
                        <span class="text-lg font-bold text-green-600">{{ $billsSummary->get('lunas')->total ?? 0 }}</span>
                    </div>
                    <p class="text-xs text-green-600">Rp {{ number_format($billsSummary->get('lunas')->total_nominal ?? 0, 0, ',', '.') }}</p>
                </div>
            </div>

            <a href="{{ route('wali-kelas.tagihan.index') }}" class="block mt-4 px-4 py-2 bg-brand-primary text-white text-xs font-semibold rounded-lg text-center hover:bg-blue-700 transition-colors">
                Lihat Detail Tagihan
            </a>
        </div>
    </div>

    {{-- Student List --}}
    <div class="mt-6 bg-white rounded-xl border border-gray-200 p-6">
        <h3 class="text-sm font-bold text-slate-800 mb-4">Daftar Siswa</h3>

        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold text-gray-700">No</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-700">NIS</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-700">Nama Lengkap</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-700">JK</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-700">Status</th>
                        <th class="px-4 py-3 text-center font-semibold text-gray-700">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($students as $index => $student)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $index + 1 }}</td>
                            <td class="px-4 py-3 font-mono">{{ $student->nis }}</td>
                            <td class="px-4 py-3 font-semibold">{{ $student->nama_lengkap }}</td>
                            <td class="px-4 py-3">{{ $student->jenis_kelamin }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-0.5 bg-green-100 text-green-700 rounded-full text-[10px] font-semibold">
                                    {{ $student->status }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <a href="{{ route('students.show', $student) }}" class="text-brand-primary hover:underline">Detail</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

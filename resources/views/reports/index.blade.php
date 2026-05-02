@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="mb-6">
        <h1 class="text-xl font-bold text-slate-800 tracking-tight">Laporan Ringkasan</h1>
        <p class="text-gray-400 text-xs mt-1">{{ $academicYear?->tahun_ajaran }} Semester {{ $academicYear?->semester }} — {{ $bulanIni->translatedFormat('F Y') }}</p>
    </div>

    <!-- Stats Overview -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-white border border-gray-200 rounded-xl p-4 text-center">
            <span class="material-symbols-outlined text-blue-500 !text-2xl">group</span>
            <p class="text-2xl font-bold text-slate-800 mt-1">{{ $stats['total_siswa'] }}</p>
            <p class="text-[10px] text-gray-400 uppercase font-semibold">Siswa Aktif</p>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-4 text-center">
            <span class="material-symbols-outlined text-cyan-500 !text-2xl">school</span>
            <p class="text-2xl font-bold text-slate-800 mt-1">{{ $stats['total_guru'] }}</p>
            <p class="text-[10px] text-gray-400 uppercase font-semibold">Guru/Pegawai</p>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-4 text-center">
            <span class="material-symbols-outlined text-green-500 !text-2xl">meeting_room</span>
            <p class="text-2xl font-bold text-slate-800 mt-1">{{ $stats['total_kelas'] }}</p>
            <p class="text-[10px] text-gray-400 uppercase font-semibold">Kelas Aktif</p>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-4 text-center">
            <span class="material-symbols-outlined text-amber-500 !text-2xl">menu_book</span>
            <p class="text-2xl font-bold text-slate-800 mt-1">{{ $stats['total_mapel'] }}</p>
            <p class="text-[10px] text-gray-400 uppercase font-semibold">Mata Pelajaran</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <!-- Absensi Pegawai -->
        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined !text-sm text-[#1d63ed]">fingerprint</span> Absensi Pegawai ({{ $bulanIni->translatedFormat('F') }})
            </h3>
            <div class="grid grid-cols-4 gap-3">
                @foreach(['hadir' => ['Hadir', 'green'], 'terlambat' => ['Terlambat', 'amber'], 'izin' => ['Izin', 'blue'], 'alpha' => ['Alpha', 'red']] as $key => [$label, $color])
                <div class="text-center p-2 bg-{{ $color }}-50 rounded-lg">
                    <p class="text-lg font-bold text-{{ $color }}-600">{{ $staffAttendance[$key] ?? 0 }}</p>
                    <p class="text-[9px] text-{{ $color }}-500 uppercase font-semibold">{{ $label }}</p>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Absensi Siswa -->
        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined !text-sm text-[#1d63ed]">fact_check</span> Absensi Siswa ({{ $bulanIni->translatedFormat('F') }})
            </h3>
            <div class="grid grid-cols-4 gap-3">
                @foreach(['hadir' => ['Hadir', 'green'], 'izin' => ['Izin', 'blue'], 'sakit' => ['Sakit', 'purple'], 'alpha' => ['Alpha', 'red']] as $key => [$label, $color])
                <div class="text-center p-2 bg-{{ $color }}-50 rounded-lg">
                    <p class="text-lg font-bold text-{{ $color }}-600">{{ $studentAttendance[$key] ?? 0 }}</p>
                    <p class="text-[9px] text-{{ $color }}-500 uppercase font-semibold">{{ $label }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Jurnal -->
        <div class="bg-white border border-gray-200 rounded-xl p-5 text-center">
            <span class="material-symbols-outlined text-green-500 !text-3xl">edit_note</span>
            <p class="text-3xl font-bold text-slate-800 mt-2">{{ $journalCount }}</p>
            <p class="text-[10px] text-gray-400 uppercase font-semibold">Jurnal Mengajar Bulan Ini</p>
        </div>

        <!-- BK -->
        <div class="bg-white border border-gray-200 rounded-xl p-5 text-center">
            <span class="material-symbols-outlined text-amber-500 !text-3xl">psychology</span>
            <p class="text-3xl font-bold text-slate-800 mt-2">{{ $bkStats->sum() }}</p>
            <p class="text-[10px] text-gray-400 uppercase font-semibold">Kasus BK Bulan Ini</p>
            <div class="flex justify-center gap-3 mt-2 text-[10px]">
                <span class="text-red-500 font-bold">Open: {{ $bkStats['open'] ?? 0 }}</span>
                <span class="text-amber-500 font-bold">Progress: {{ $bkStats['in_progress'] ?? 0 }}</span>
                <span class="text-green-500 font-bold">Closed: {{ $bkStats['closed'] ?? 0 }}</span>
            </div>
        </div>

        <!-- Siswa per Jurusan -->
        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-3">Siswa per Jurusan</h3>
            <div class="space-y-2">
                @foreach($siswaPerJurusan->sortDesc() as $jurusan => $count)
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-slate-800">{{ $jurusan }}</span>
                    <div class="flex items-center gap-2">
                        <div class="w-24 h-1.5 bg-gray-100 rounded-full overflow-hidden">
                            <div class="h-full bg-[#1d63ed] rounded-full" style="width: {{ $stats['total_siswa'] > 0 ? ($count / $stats['total_siswa'] * 100) : 0 }}%"></div>
                        </div>
                        <span class="text-xs font-bold text-slate-800 w-6 text-right">{{ $count }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Pelanggaran & Prestasi -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <!-- Pelanggaran -->
        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined !text-sm text-red-500">gavel</span> Pelanggaran ({{ $bulanIni->translatedFormat('F') }})
            </h3>
            <div class="grid grid-cols-2 gap-3 mb-3">
                <div class="text-center p-3 bg-red-50 rounded-lg">
                    <p class="text-2xl font-bold text-red-600">{{ $violationStats['total'] }}</p>
                    <p class="text-[9px] text-red-500 uppercase font-semibold">Total Kasus</p>
                </div>
                <div class="text-center p-3 bg-orange-50 rounded-lg">
                    <p class="text-2xl font-bold text-orange-600">{{ $violationStats['total_poin'] }}</p>
                    <p class="text-[9px] text-orange-500 uppercase font-semibold">Total Poin</p>
                </div>
            </div>
            <div class="flex justify-center gap-3 text-[10px]">
                @foreach(['ringan' => 'amber', 'sedang' => 'orange', 'berat' => 'red'] as $kat => $color)
                <span class="text-{{ $color }}-500 font-bold">{{ ucfirst($kat) }}: {{ $violationStats['per_kategori'][$kat] ?? 0 }}</span>
                @endforeach
            </div>
        </div>

        <!-- Prestasi -->
        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined !text-sm text-amber-500">emoji_events</span> Prestasi ({{ $bulanIni->translatedFormat('F') }})
            </h3>
            <div class="text-center p-3 bg-amber-50 rounded-lg mb-3">
                <p class="text-2xl font-bold text-amber-600">{{ $achievementStats['total'] }}</p>
                <p class="text-[9px] text-amber-500 uppercase font-semibold">Total Prestasi</p>
            </div>
            <div class="flex justify-center gap-3 text-[10px] flex-wrap">
                @foreach(['sekolah' => 'gray', 'kecamatan' => 'blue', 'kabupaten' => 'cyan', 'provinsi' => 'green', 'nasional' => 'amber', 'internasional' => 'purple'] as $tingkat => $color)
                @if(($achievementStats['per_tingkat'][$tingkat] ?? 0) > 0)
                <span class="text-{{ $color }}-500 font-bold">{{ ucfirst($tingkat) }}: {{ $achievementStats['per_tingkat'][$tingkat] }}</span>
                @endif
                @endforeach
                @if($achievementStats['total'] == 0)
                <span class="text-gray-400">Belum ada data</span>
                @endif
            </div>
        </div>
    </div>

    <!-- Pembayaran SPP -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined !text-sm text-green-500">payments</span> Pembayaran SPP ({{ $bulanIni->translatedFormat('F Y') }})
            </h3>
            <div class="grid grid-cols-2 gap-3 mb-3">
                <div class="text-center p-3 bg-green-50 rounded-lg">
                    <p class="text-lg font-bold text-green-600">Rp {{ number_format($paymentStats['total_terbayar'], 0, ',', '.') }}</p>
                    <p class="text-[9px] text-green-500 uppercase font-semibold">Terbayar</p>
                </div>
                <div class="text-center p-3 bg-red-50 rounded-lg">
                    <p class="text-lg font-bold text-red-600">Rp {{ number_format($paymentStats['total_tagihan'] - $paymentStats['total_terbayar'], 0, ',', '.') }}</p>
                    <p class="text-[9px] text-red-500 uppercase font-semibold">Belum Bayar</p>
                </div>
            </div>
            <div class="flex justify-center gap-4 text-[10px]">
                <span class="text-green-600 font-bold">✓ Lunas: {{ $paymentStats['lunas'] }}</span>
                <span class="text-red-500 font-bold">✗ Belum: {{ $paymentStats['belum'] }}</span>
            </div>
            @if($paymentStats['total_tagihan'] > 0)
            <div class="mt-3">
                <div class="w-full h-2 bg-gray-100 rounded-full overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-green-400 to-emerald-500 rounded-full" style="width: {{ round(($paymentStats['total_terbayar'] / $paymentStats['total_tagihan']) * 100) }}%"></div>
                </div>
                <p class="text-[9px] text-gray-400 text-center mt-1">{{ round(($paymentStats['total_terbayar'] / $paymentStats['total_tagihan']) * 100) }}% terkumpul</p>
            </div>
            @endif
        </div>

        <!-- RPP/Modul Ajar Status -->
        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined !text-sm text-purple-500">auto_stories</span> Modul Ajar / RPP
            </h3>
            <div class="grid grid-cols-3 gap-3">
                <div class="text-center p-3 bg-blue-50 rounded-lg">
                    <p class="text-2xl font-bold text-blue-600">{{ $lessonPlanStats['total'] }}</p>
                    <p class="text-[9px] text-blue-500 uppercase font-semibold">Total</p>
                </div>
                <div class="text-center p-3 bg-amber-50 rounded-lg">
                    <p class="text-2xl font-bold text-amber-600">{{ $lessonPlanStats['draft'] }}</p>
                    <p class="text-[9px] text-amber-500 uppercase font-semibold">Draft</p>
                </div>
                <div class="text-center p-3 bg-green-50 rounded-lg">
                    <p class="text-2xl font-bold text-green-600">{{ $lessonPlanStats['final'] }}</p>
                    <p class="text-[9px] text-green-500 uppercase font-semibold">Final</p>
                </div>
            </div>
            @if($lessonPlanStats['total'] > 0)
            <div class="mt-3">
                <div class="w-full h-2 bg-gray-100 rounded-full overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-green-400 to-emerald-500 rounded-full" style="width: {{ round(($lessonPlanStats['final'] / $lessonPlanStats['total']) * 100) }}%"></div>
                </div>
                <p class="text-[9px] text-gray-400 text-center mt-1">{{ round(($lessonPlanStats['final'] / $lessonPlanStats['total']) * 100) }}% finalisasi</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Nilai per Kelas & Pembayaran per Kelas -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <!-- Nilai Rata-rata per Kelas -->
        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined !text-sm text-blue-500">grade</span> Rata-rata Nilai per Kelas
            </h3>
            <div class="space-y-2 max-h-48 overflow-y-auto custom-scrollbar">
                @foreach($nilaiPerKelas as $kelas)
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-slate-800">{{ $kelas->nama_kelas }}</span>
                    <div class="flex items-center gap-2">
                        <div class="w-20 h-1.5 bg-gray-100 rounded-full overflow-hidden">
                            <div class="h-full rounded-full {{ $kelas->rata_rata >= 75 ? 'bg-green-500' : ($kelas->rata_rata >= 60 ? 'bg-amber-500' : 'bg-red-500') }}" style="width: {{ $kelas->rata_rata }}%"></div>
                        </div>
                        <span class="text-xs font-bold {{ $kelas->rata_rata >= 75 ? 'text-green-600' : ($kelas->rata_rata >= 60 ? 'text-amber-600' : 'text-red-600') }} w-8 text-right">{{ $kelas->rata_rata }}</span>
                    </div>
                </div>
                @endforeach
                @if($nilaiPerKelas->isEmpty())
                <p class="text-xs text-gray-400 text-center py-4">Belum ada data nilai</p>
                @endif
            </div>
        </div>

        <!-- Pembayaran per Kelas -->
        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined !text-sm text-green-500">account_balance</span> Pembayaran per Kelas ({{ $bulanIni->translatedFormat('F') }})
            </h3>
            <div class="space-y-2 max-h-48 overflow-y-auto custom-scrollbar">
                @foreach($paymentPerKelas as $kelas)
                @if($kelas->total_tagihan > 0)
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-slate-800">{{ $kelas->nama_kelas }}</span>
                    <div class="flex items-center gap-2">
                        <div class="w-20 h-1.5 bg-gray-100 rounded-full overflow-hidden">
                            <div class="h-full rounded-full {{ $kelas->persen >= 80 ? 'bg-green-500' : ($kelas->persen >= 50 ? 'bg-amber-500' : 'bg-red-500') }}" style="width: {{ $kelas->persen }}%"></div>
                        </div>
                        <span class="text-xs font-bold {{ $kelas->persen >= 80 ? 'text-green-600' : ($kelas->persen >= 50 ? 'text-amber-600' : 'text-red-600') }} w-8 text-right">{{ $kelas->persen }}%</span>
                    </div>
                </div>
                @endif
                @endforeach
                @if($paymentPerKelas->where('total_tagihan', '>', 0)->isEmpty())
                <p class="text-xs text-gray-400 text-center py-4">Belum ada data pembayaran</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Top Siswa Bermasalah & Berprestasi -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <!-- Top Siswa Bermasalah -->
        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined !text-sm text-red-500">warning</span> Top 10 Siswa Bermasalah
            </h3>
            <div class="space-y-2 max-h-56 overflow-y-auto custom-scrollbar">
                @forelse($topViolators as $i => $v)
                <div class="flex items-center justify-between py-1 {{ $i < 3 ? 'bg-red-50 -mx-2 px-2 rounded-lg' : '' }}">
                    <div class="flex items-center gap-2">
                        <span class="w-5 h-5 rounded-full {{ $i < 3 ? 'bg-red-500 text-white' : 'bg-gray-100 text-gray-500' }} flex items-center justify-center text-[9px] font-bold">{{ $i + 1 }}</span>
                        <div>
                            <p class="text-xs font-semibold text-slate-800">{{ $v->student->nama_lengkap ?? '-' }}</p>
                            <p class="text-[9px] text-gray-400">{{ $v->student->classRoom->nama_kelas ?? '-' }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="text-xs font-bold text-red-600">{{ $v->total_poin }} poin</span>
                        <p class="text-[9px] text-gray-400">{{ $v->total_kasus }} kasus</p>
                    </div>
                </div>
                @empty
                <p class="text-xs text-gray-400 text-center py-4">Tidak ada data</p>
                @endforelse
            </div>
        </div>

        <!-- Top Siswa Berprestasi -->
        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined !text-sm text-amber-500">star</span> Top 10 Siswa Berprestasi
            </h3>
            <div class="space-y-2 max-h-56 overflow-y-auto custom-scrollbar">
                @forelse($topAchievers as $i => $a)
                <div class="flex items-center justify-between py-1 {{ $i < 3 ? 'bg-amber-50 -mx-2 px-2 rounded-lg' : '' }}">
                    <div class="flex items-center gap-2">
                        <span class="w-5 h-5 rounded-full {{ $i < 3 ? 'bg-amber-500 text-white' : 'bg-gray-100 text-gray-500' }} flex items-center justify-center text-[9px] font-bold">{{ $i + 1 }}</span>
                        <div>
                            <p class="text-xs font-semibold text-slate-800">{{ $a->student->nama_lengkap ?? '-' }}</p>
                            <p class="text-[9px] text-gray-400">{{ $a->student->classRoom->nama_kelas ?? '-' }}</p>
                        </div>
                    </div>
                    <span class="text-xs font-bold text-amber-600">🏆 {{ $a->total_prestasi }} prestasi</span>
                </div>
                @empty
                <p class="text-xs text-gray-400 text-center py-4">Tidak ada data</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Efektivitas Mengajar -->
    <div class="bg-white border border-gray-200 rounded-xl p-5 mb-8">
        <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined !text-sm text-cyan-500">trending_up</span> Efektivitas Mengajar — Jurnal Bulan {{ $bulanIni->translatedFormat('F Y') }}
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 max-h-56 overflow-y-auto custom-scrollbar">
            @forelse($teachingEffectiveness as $teacher)
            <div class="flex items-center justify-between p-2 bg-gray-50 rounded-lg">
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 bg-cyan-100 text-cyan-600 rounded-full flex items-center justify-center text-[10px] font-bold">
                        {{ substr($teacher->nama_lengkap, 0, 1) }}
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-slate-800">{{ $teacher->nama_lengkap }}</p>
                        <p class="text-[9px] text-gray-400">{{ $teacher->jabatan ?? 'Guru' }}</p>
                    </div>
                </div>
                <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $teacher->teaching_journals_count >= 15 ? 'bg-green-50 text-green-600' : ($teacher->teaching_journals_count >= 8 ? 'bg-amber-50 text-amber-600' : 'bg-red-50 text-red-600') }}">
                    {{ $teacher->teaching_journals_count }} jurnal
                </span>
            </div>
            @empty
            <p class="text-xs text-gray-400 text-center py-4 col-span-2">Belum ada data jurnal mengajar</p>
            @endforelse
        </div>
    </div>
</div>
@endsection

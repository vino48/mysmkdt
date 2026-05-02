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
</div>
@endsection

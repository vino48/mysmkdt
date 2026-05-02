@extends('layouts.app')

@section('content')
<!-- Welcome Header -->
<div class="text-center mb-10">
    <h1 class="text-2xl md:text-3xl font-medium text-slate-800 mb-2">Welcome back, {{ auth()->user()->nama_lengkap }}!</h1>
    <p class="text-gray-500 text-sm">Akses seluruh modul ekosistem data SMK Darut Taqwa dalam satu dasbor terpadu.</p>
    
    <!-- Quick Actions -->
    <div class="flex flex-wrap justify-center gap-2 mt-4">
        <a href="{{ route('attendance.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-green-50 text-green-700 rounded-lg text-xs font-semibold hover:bg-green-100 transition-colors">
            <span class="material-symbols-outlined !text-sm">fingerprint</span> Check-in Absensi
        </a>
        @if(auth()->user()->hasAnyRole(['guru_mapel', 'super_admin', 'waka_kurikulum']))
        <a href="{{ route('journals.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-blue-50 text-blue-700 rounded-lg text-xs font-semibold hover:bg-blue-100 transition-colors">
            <span class="material-symbols-outlined !text-sm">edit_note</span> Tulis Jurnal
        </a>
        <a href="{{ route('scores.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-purple-50 text-purple-700 rounded-lg text-xs font-semibold hover:bg-purple-100 transition-colors">
            <span class="material-symbols-outlined !text-sm">grade</span> Input Nilai
        </a>
        @endif
        @if(auth()->user()->hasRole('guru_bk'))
        <a href="{{ route('counseling.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-amber-50 text-amber-700 rounded-lg text-xs font-semibold hover:bg-amber-100 transition-colors">
            <span class="material-symbols-outlined !text-sm">psychology</span> Catat BK
        </a>
        @endif
    </div>
</div>

<!-- Stats Cards -->
<div class="max-w-6xl mx-auto mb-10">
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
        <div class="bg-white border border-gray-200 rounded-xl p-4 text-center hover:border-[#1d63ed] transition-colors">
            <span class="material-symbols-outlined text-blue-500 !text-2xl">group</span>
            <p class="text-2xl font-bold text-slate-800 mt-1">{{ $stats['total_siswa'] }}</p>
            <p class="text-[10px] text-gray-400 uppercase font-semibold tracking-wider">Siswa Aktif</p>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-4 text-center hover:border-[#1d63ed] transition-colors">
            <span class="material-symbols-outlined text-cyan-500 !text-2xl">school</span>
            <p class="text-2xl font-bold text-slate-800 mt-1">{{ $stats['total_guru'] }}</p>
            <p class="text-[10px] text-gray-400 uppercase font-semibold tracking-wider">Guru/Pegawai</p>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-4 text-center hover:border-[#1d63ed] transition-colors">
            <span class="material-symbols-outlined text-green-500 !text-2xl">meeting_room</span>
            <p class="text-2xl font-bold text-slate-800 mt-1">{{ $stats['total_kelas'] }}</p>
            <p class="text-[10px] text-gray-400 uppercase font-semibold tracking-wider">Kelas</p>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-4 text-center hover:border-[#1d63ed] transition-colors">
            <span class="material-symbols-outlined text-amber-500 !text-2xl">menu_book</span>
            <p class="text-2xl font-bold text-slate-800 mt-1">{{ $stats['total_mapel'] }}</p>
            <p class="text-[10px] text-gray-400 uppercase font-semibold tracking-wider">Mata Pelajaran</p>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-4 text-center hover:border-[#1d63ed] transition-colors">
            <span class="material-symbols-outlined text-purple-500 !text-2xl">calendar_month</span>
            <p class="text-2xl font-bold text-slate-800 mt-1">{{ $stats['total_jadwal'] }}</p>
            <p class="text-[10px] text-gray-400 uppercase font-semibold tracking-wider">Jadwal</p>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-4 text-center hover:border-[#1d63ed] transition-colors">
            <span class="material-symbols-outlined text-green-600 !text-2xl">fingerprint</span>
            <p class="text-2xl font-bold text-slate-800 mt-1">{{ $stats['hadir_hari_ini'] }}</p>
            <p class="text-[10px] text-gray-400 uppercase font-semibold tracking-wider">Hadir Hari Ini</p>
        </div>
    </div>
</div>

<!-- Additional Stats for Admin/Kepsek/Waka -->
@if(!empty($additionalStats))
<div class="max-w-6xl mx-auto mb-8">
    <h2 class="font-bold text-slate-700 uppercase tracking-wider text-xs mb-3">Statistik Hari Ini</h2>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white border border-gray-200 rounded-xl p-4 text-center hover:border-green-500 transition-colors">
            <span class="material-symbols-outlined text-green-500 !text-2xl">check_circle</span>
            <p class="text-2xl font-bold text-slate-800 mt-1">{{ $additionalStats['siswa_hadir_hari_ini'] }}</p>
            <p class="text-[10px] text-gray-400 uppercase font-semibold tracking-wider">Siswa Hadir</p>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-4 text-center hover:border-red-500 transition-colors">
            <span class="material-symbols-outlined text-red-500 !text-2xl">cancel</span>
            <p class="text-2xl font-bold text-slate-800 mt-1">{{ $additionalStats['siswa_alpha_hari_ini'] }}</p>
            <p class="text-[10px] text-gray-400 uppercase font-semibold tracking-wider">Siswa Alpha</p>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-4 text-center hover:border-amber-500 transition-colors">
            <span class="material-symbols-outlined text-amber-500 !text-2xl">payments</span>
            <p class="text-2xl font-bold text-slate-800 mt-1">{{ $additionalStats['pembayaran_pending'] }}</p>
            <p class="text-[10px] text-gray-400 uppercase font-semibold tracking-wider">Pembayaran Pending</p>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-4 text-center hover:border-purple-500 transition-colors">
            <span class="material-symbols-outlined text-purple-500 !text-2xl">psychology</span>
            <p class="text-2xl font-bold text-slate-800 mt-1">{{ $additionalStats['bk_open_cases'] }}</p>
            <p class="text-[10px] text-gray-400 uppercase font-semibold tracking-wider">Kasus BK Open</p>
        </div>
    </div>
</div>
@endif

<!-- Chart Absensi 7 Hari Terakhir -->
@if(!empty($chartData))
<div class="max-w-6xl mx-auto mb-8">
    <h2 class="font-bold text-slate-700 uppercase tracking-wider text-xs mb-3">Tren Absensi Siswa (7 Hari Terakhir)</h2>
    <div class="bg-white border border-gray-200 rounded-xl p-5">
        <canvas id="attendanceChart" height="80"></canvas>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('attendanceChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode(collect($chartData)->pluck('tanggal')) !!},
            datasets: [
                {
                    label: 'Hadir',
                    data: {!! json_encode(collect($chartData)->pluck('hadir')) !!},
                    backgroundColor: 'rgba(34, 197, 94, 0.7)',
                    borderRadius: 4,
                },
                {
                    label: 'Alpha',
                    data: {!! json_encode(collect($chartData)->pluck('alpha')) !!},
                    backgroundColor: 'rgba(239, 68, 68, 0.7)',
                    borderRadius: 4,
                }
            ]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom', labels: { font: { family: 'Inter', size: 11 } } } },
            scales: {
                y: { beginAtZero: true, ticks: { font: { family: 'Inter', size: 10 } } },
                x: { ticks: { font: { family: 'Inter', size: 10 } } }
            }
        }
    });
});
</script>
@endif

<!-- Pengumuman Aktif -->
@if($announcements->count())
<div class="max-w-6xl mx-auto mb-8">
    <div class="flex justify-between items-center mb-3">
        <h2 class="font-bold text-slate-700 uppercase tracking-wider text-xs">Pengumuman Terbaru</h2>
        <a href="{{ route('announcements.index') }}" class="text-[#1d63ed] text-xs hover:underline">Lihat Semua →</a>
    </div>
    <div class="space-y-2">
        @foreach($announcements as $ann)
        <div class="bg-white border border-gray-200 rounded-xl p-4 flex items-start gap-3 hover:border-[#1d63ed] transition-colors">
            @php $colors = ['umum' => 'blue', 'akademik' => 'green', 'keuangan' => 'amber', 'kegiatan' => 'purple']; $c = $colors[$ann->kategori] ?? 'gray'; @endphp
            <div class="w-8 h-8 bg-{{ $c }}-50 text-{{ $c }}-600 rounded-lg flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined !text-base">{{ $ann->prioritas == 'urgent' ? 'priority_high' : 'campaign' }}</span>
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2">
                    <p class="font-semibold text-xs text-slate-800 truncate">{{ $ann->judul }}</p>
                    @if($ann->prioritas != 'normal')
                    <span class="px-1.5 py-0.5 rounded text-[9px] font-bold uppercase {{ $ann->prioritas == 'urgent' ? 'bg-red-50 text-red-600' : 'bg-amber-50 text-amber-600' }}">{{ $ann->prioritas }}</span>
                    @endif
                </div>
                <p class="text-[10px] text-gray-400 mt-0.5">{{ Str::limit($ann->konten, 100) }}</p>
            </div>
            <span class="text-[10px] text-gray-300 shrink-0">{{ $ann->tanggal_publish->format('d M') }}</span>
        </div>
        @endforeach
    </div>
</div>
@endif

<!-- Jadwal Hari Ini (untuk guru) -->
@if($todaySchedules->count())
<div class="max-w-6xl mx-auto mb-8">
    <div class="flex justify-between items-center mb-3">
        <h2 class="font-bold text-slate-700 uppercase tracking-wider text-xs">Jadwal Hari Ini — {{ now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</h2>
        <a href="{{ route('my-schedule.index') }}" class="text-[#1d63ed] text-xs hover:underline">Lihat Semua →</a>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
        @foreach($todaySchedules as $sch)
        <div class="bg-white border border-gray-200 rounded-xl p-4 hover:border-[#1d63ed] transition-all group">
            <div class="flex items-center justify-between mb-2">
                <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-blue-50 text-[#1d63ed] font-bold text-xs">{{ $sch->jam_ke }}</span>
                <span class="text-[10px] text-gray-400 font-mono">{{ substr($sch->jam_mulai, 0, 5) }}-{{ substr($sch->jam_selesai, 0, 5) }}</span>
            </div>
            <p class="font-bold text-sm text-slate-800">{{ $sch->subject->nama_mapel ?? '-' }}</p>
            <p class="text-[10px] text-gray-400 mt-0.5">{{ $sch->classRoom->nama_kelas ?? '-' }}</p>
            <div class="flex gap-1 mt-3 opacity-0 group-hover:opacity-100 transition-opacity">
                <a href="{{ route('journals.create') }}" class="px-2 py-0.5 bg-green-50 text-green-600 rounded text-[9px] font-bold hover:bg-green-100">Jurnal</a>
                <a href="{{ route('student-attendance.index', ['class_id' => $sch->class_id, 'tanggal' => now()->format('Y-m-d')]) }}" class="px-2 py-0.5 bg-blue-50 text-blue-600 rounded text-[9px] font-bold hover:bg-blue-100">Absensi</a>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif

<!-- Product Grid -->
<div class="max-w-6xl mx-auto" id="productGridContainer">
    <div class="flex justify-between items-center mb-6">
        <h2 class="font-bold text-slate-700 uppercase tracking-wider text-xs">Modul Sistem</h2>
        <a href="{{ route('reports.index') }}" class="text-[#1d63ed] text-xs hover:underline flex items-center gap-1">
            Laporan <span class="material-symbols-outlined text-xs">open_in_new</span>
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        
        <!-- Card 1: Kesiswaan -->
        <div class="product-card bg-white p-6 rounded-xl flex flex-col h-full">
            <div class="flex items-center gap-3 mb-4">
                <span class="material-symbols-outlined text-blue-600 !text-3xl">group</span>
                <h3 class="font-bold text-lg text-slate-800 tracking-tight">Data Kesiswaan</h3>
            </div>
            <p class="text-gray-500 text-xs leading-relaxed mb-6 flex-grow">
                Pusat data siswa terintegrasi. Kelola biodata, mutasi, hingga rekam jejak kedisiplinan secara real-time.
            </p>
            <div class="mt-auto">
                <a href="{{ route('students.index') }}" class="block w-full py-2 bg-[#1d63ed] text-white rounded font-bold text-xs hover:bg-blue-700 transition-colors text-center">Launch Module</a>
            </div>
        </div>

        <!-- Card 2: Jadwal & Absensi -->
        <div class="product-card bg-white p-6 rounded-xl flex flex-col h-full">
            <div class="flex items-center gap-3 mb-4">
                <span class="material-symbols-outlined text-purple-600 !text-3xl">schedule</span>
                <h3 class="font-bold text-lg text-slate-800 tracking-tight">Jadwal & Absensi</h3>
            </div>
            <p class="text-gray-500 text-xs leading-relaxed mb-6 flex-grow">
                Jadwal pelajaran & absensi kepegawaian. Check-in/out dengan GPS tracking terintegrasi payroll.
            </p>
            <div class="mt-auto flex items-center gap-3">
                <a href="{{ route('schedules.index') }}" class="text-[#1d63ed] font-bold text-xs flex items-center gap-1 hover:gap-2 transition-all">Jadwal <span class="material-symbols-outlined text-xs">arrow_forward</span></a>
                <a href="{{ route('attendance.index') }}" class="text-[#1d63ed] font-bold text-xs flex items-center gap-1 hover:gap-2 transition-all">Absensi <span class="material-symbols-outlined text-xs">arrow_forward</span></a>
            </div>
        </div>

        <!-- Card 3: E-Rapor -->
        <div class="product-card bg-white p-6 rounded-xl flex flex-col h-full">
            <div class="flex items-center gap-3 mb-4">
                <span class="material-symbols-outlined text-cyan-600 !text-3xl">description</span>
                <h3 class="font-bold text-lg text-slate-800 tracking-tight">E-Rapor & Nilai</h3>
            </div>
            <p class="text-gray-500 text-xs leading-relaxed mb-6 flex-grow">
                Sistem penilaian digital. Input nilai harian, UTS, UAS dan generate rapor otomatis.
            </p>
            <div class="mt-auto">
                <a href="{{ route('scores.index') }}" class="text-[#1d63ed] font-bold text-xs flex items-center gap-1 hover:gap-2 transition-all">Kelola Nilai <span class="material-symbols-outlined text-xs">arrow_forward</span></a>
            </div>
        </div>

        <!-- Card 4: Jurnal Mengajar -->
        <div class="product-card bg-white p-6 rounded-xl flex flex-col h-full">
            <div class="flex items-center gap-3 mb-4">
                <span class="material-symbols-outlined text-green-600 !text-3xl">edit_note</span>
                <h3 class="font-bold text-lg text-slate-800 tracking-tight">Jurnal Mengajar</h3>
            </div>
            <p class="text-gray-500 text-xs leading-relaxed mb-6 flex-grow">
                Jurnal mengajar harian. Catat materi, kegiatan pembelajaran, dan siswa tidak hadir.
            </p>
            <div class="mt-auto">
                <a href="{{ route('journals.index') }}" class="text-[#1d63ed] font-bold text-xs flex items-center gap-1 hover:gap-2 transition-all">Buka Jurnal <span class="material-symbols-outlined text-xs">arrow_forward</span></a>
            </div>
        </div>

        <!-- Card 5: BK -->
        <div class="product-card bg-white p-6 rounded-xl flex flex-col h-full">
            <div class="flex items-center gap-3 mb-4">
                <span class="material-symbols-outlined text-amber-600 !text-3xl">psychology</span>
                <h3 class="font-bold text-lg text-slate-800 tracking-tight">Bimbingan BK</h3>
            </div>
            <p class="text-gray-500 text-xs leading-relaxed mb-6 flex-grow">
                Bimbingan konseling digital. Rekam permasalahan, solusi, dan tindak lanjut siswa.
            </p>
            <div class="mt-auto">
                <a href="{{ route('counseling.index') }}" class="text-[#1d63ed] font-bold text-xs flex items-center gap-1 hover:gap-2 transition-all">Buka BK <span class="material-symbols-outlined text-xs">arrow_forward</span></a>
            </div>
        </div>

        <!-- Card 6: Master Data -->
        <div class="product-card bg-white p-6 rounded-xl flex flex-col h-full">
            <div class="flex items-center gap-3 mb-4">
                <span class="material-symbols-outlined text-slate-600 !text-3xl">database</span>
                <h3 class="font-bold text-lg text-slate-800 tracking-tight">Master Data</h3>
            </div>
            <p class="text-gray-500 text-xs leading-relaxed mb-6 flex-grow">
                Kelola data inti: guru, kelas, kompetensi keahlian, dan mata pelajaran.
            </p>
            <div class="mt-auto flex items-center gap-3 flex-wrap">
                <a href="{{ route('teachers.index') }}" class="text-[#1d63ed] font-bold text-xs hover:underline">Guru</a>
                <a href="{{ route('classes.index') }}" class="text-[#1d63ed] font-bold text-xs hover:underline">Kelas</a>
                <a href="{{ route('subjects.index') }}" class="text-[#1d63ed] font-bold text-xs hover:underline">Mapel</a>
            </div>
        </div>

    </div>
</div>

<!-- Recent Violations & Achievements -->
@if($recentViolations->count() || $recentAchievements->count())
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8">
    @if($recentViolations->count())
    <div class="bg-white border border-gray-200 rounded-xl p-5">
        <div class="flex items-center gap-2 mb-4">
            <span class="material-symbols-outlined text-red-500 !text-lg">gavel</span>
            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest">Pelanggaran Terbaru</h3>
        </div>
        <div class="space-y-3">
            @foreach($recentViolations as $v)
            <div class="flex items-start gap-3">
                <div class="w-8 h-8 rounded-full bg-red-50 flex items-center justify-center flex-shrink-0">
                    <span class="material-symbols-outlined !text-sm text-red-500">warning</span>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-xs text-slate-800 truncate">{{ $v->pelanggaran }}</p>
                    <p class="text-[10px] text-gray-400">{{ $v->student->nama_lengkap ?? '-' }} • {{ $v->tanggal->format('d M Y') }} • {{ $v->poin }} poin</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    @if($recentAchievements->count())
    <div class="bg-white border border-gray-200 rounded-xl p-5">
        <div class="flex items-center gap-2 mb-4">
            <span class="material-symbols-outlined text-amber-500 !text-lg">emoji_events</span>
            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest">Prestasi Terbaru</h3>
        </div>
        <div class="space-y-3">
            @foreach($recentAchievements as $a)
            <div class="flex items-start gap-3">
                <div class="w-8 h-8 rounded-full bg-amber-50 flex items-center justify-center flex-shrink-0">
                    <span class="material-symbols-outlined !text-sm text-amber-500">emoji_events</span>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-xs text-slate-800 font-medium truncate">{{ $a->nama_prestasi }}</p>
                    <p class="text-[10px] text-gray-400">{{ $a->student->nama_lengkap ?? '-' }} • {{ ucfirst($a->tingkat) }} • {{ $a->tanggal->format('d M Y') }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endif
@endsection

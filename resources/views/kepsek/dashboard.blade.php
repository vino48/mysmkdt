@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Dashboard Kepala Sekolah</h1>
            <p class="text-sm text-gray-500 mt-1">Tahun Ajaran {{ $activeYear->nama_tahun_ajaran }} - {{ $activeYear->semester }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('kepsek.reports.attendance') }}" class="px-4 py-2 bg-white border border-gray-200 text-gray-700 rounded-lg text-xs font-semibold hover:bg-gray-50 transition-colors">
                <span class="material-symbols-outlined !text-sm align-middle">description</span> Laporan
            </a>
            <button onclick="window.print()" class="px-4 py-2 bg-brand-primary text-white rounded-lg text-xs font-semibold hover:bg-blue-700 transition-colors">
                <span class="material-symbols-outlined !text-sm align-middle">print</span> Cetak
            </button>
        </div>
    </div>

    {{-- Overview Stats --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl p-5 text-white shadow-lg">
            <div class="flex items-center justify-between mb-3">
                <span class="material-symbols-outlined !text-4xl opacity-80">school</span>
                <div class="text-right">
                    <p class="text-3xl font-bold">{{ $stats['total_siswa'] }}</p>
                    <p class="text-xs opacity-90">Siswa Aktif</p>
                </div>
            </div>
            <div class="flex items-center gap-4 text-xs pt-3 border-t border-white/20">
                <div>
                    <span class="material-symbols-outlined !text-sm align-middle">male</span>
                    {{ $stats['siswa_laki'] }} Laki-laki
                </div>
                <div>
                    <span class="material-symbols-outlined !text-sm align-middle">female</span>
                    {{ $stats['siswa_perempuan'] }} Perempuan
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl p-5 text-white shadow-lg">
            <div class="flex items-center justify-between mb-3">
                <span class="material-symbols-outlined !text-4xl opacity-80">person</span>
                <div class="text-right">
                    <p class="text-3xl font-bold">{{ $stats['total_guru'] }}</p>
                    <p class="text-xs opacity-90">Guru Aktif</p>
                </div>
            </div>
            <div class="text-xs pt-3 border-t border-white/20">
                <span class="material-symbols-outlined !text-sm align-middle">groups</span>
                {{ $stats['total_kelas'] }} Rombongan Belajar
            </div>
        </div>

        <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl p-5 text-white shadow-lg">
            <div class="flex items-center justify-between mb-3">
                <span class="material-symbols-outlined !text-4xl opacity-80">event_available</span>
                <div class="text-right">
                    <p class="text-3xl font-bold">{{ $stats['persentase_kehadiran'] }}%</p>
                    <p class="text-xs opacity-90">Kehadiran (30 Hari)</p>
                </div>
            </div>
            <div class="text-xs pt-3 border-t border-white/20">
                <span class="material-symbols-outlined !text-sm align-middle">today</span>
                {{ $stats['hadir_hari_ini'] }} Hadir Hari Ini
            </div>
        </div>

        <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-xl p-5 text-white shadow-lg">
            <div class="flex items-center justify-between mb-3">
                <span class="material-symbols-outlined !text-4xl opacity-80">payments</span>
                <div class="text-right">
                    <p class="text-2xl font-bold">Rp {{ number_format($stats['total_pemasukan_bulan_ini'], 0, ',', '.') }}</p>
                    <p class="text-xs opacity-90">Pemasukan Bulan Ini</p>
                </div>
            </div>
            <div class="flex items-center gap-3 text-xs pt-3 border-t border-white/20">
                <div>✓ {{ $stats['tagihan_lunas'] }} Lunas</div>
                <div>⏳ {{ $stats['tagihan_belum_bayar'] }} Belum</div>
            </div>
        </div>
    </div>

    {{-- Attendance Chart --}}
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-sm font-bold text-slate-800">Grafik Kehadiran (7 Hari Terakhir)</h2>
            <div class="flex gap-4 text-xs">
                <div class="flex items-center gap-1">
                    <div class="w-3 h-3 bg-green-500 rounded"></div>
                    <span>Hadir</span>
                </div>
                <div class="flex items-center gap-1">
                    <div class="w-3 h-3 bg-blue-500 rounded"></div>
                    <span>Izin</span>
                </div>
                <div class="flex items-center gap-1">
                    <div class="w-3 h-3 bg-yellow-500 rounded"></div>
                    <span>Sakit</span>
                </div>
                <div class="flex items-center gap-1">
                    <div class="w-3 h-3 bg-red-500 rounded"></div>
                    <span>Alpha</span>
                </div>
            </div>
        </div>

        <div class="relative h-64">
            <canvas id="attendanceChart"></canvas>
        </div>
    </div>

    {{-- Class Distribution & Recent Data --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        {{-- Class Distribution --}}
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h2 class="text-sm font-bold text-slate-800 mb-4">Distribusi Kelas per Jurusan</h2>
            <div class="space-y-3">
                @foreach($classDistribution as $dist)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div>
                            <p class="text-xs font-bold text-slate-800">{{ $dist['jurusan'] }}</p>
                            <p class="text-xs text-gray-500">{{ $dist['total_kelas'] }} Kelas</p>
                        </div>
                        <div class="text-right">
                            <p class="text-lg font-bold text-brand-primary">{{ $dist['total_siswa'] }}</p>
                            <p class="text-xs text-gray-500">Siswa</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Recent Achievements --}}
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-sm font-bold text-slate-800">Prestasi Terbaru (30 Hari)</h2>
                <a href="{{ route('kepsek.reports.achievement') }}" class="text-xs text-brand-primary hover:underline">Lihat Semua</a>
            </div>
            <div class="space-y-3">
                @forelse($recentAchievements as $achievement)
                    <div class="flex items-start gap-3 p-3 bg-gray-50 rounded-lg">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-yellow-400 to-yellow-500 flex items-center justify-center text-white flex-shrink-0">
                            <span class="material-symbols-outlined !text-lg">emoji_events</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-bold text-slate-800 truncate">{{ $achievement->nama_prestasi }}</p>
                            <p class="text-xs text-gray-600">{{ $achievement->student->nama_lengkap }}</p>
                            <div class="flex items-center gap-2 mt-1">
                                <span class="px-2 py-0.5 bg-purple-100 text-purple-700 rounded-full text-[10px] font-semibold">{{ strtoupper($achievement->tingkat) }}</span>
                                <span class="text-xs text-gray-500">{{ $achievement->tanggal->format('d M Y') }}</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-gray-400">
                        <span class="material-symbols-outlined !text-4xl mb-2">emoji_events</span>
                        <p class="text-xs">Belum ada prestasi bulan ini</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Recent High Priority Notes --}}
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-sm font-bold text-slate-800">Catatan Prioritas Tinggi (7 Hari Terakhir)</h2>
            <span class="px-2 py-1 bg-red-100 text-red-700 rounded-full text-[10px] font-semibold">PERLU PERHATIAN</span>
        </div>
        
        @if($recentNotes->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-xs">
                    <thead>
                        <tr class="border-b border-gray-200">
                            <th class="text-left py-3 px-4 font-semibold text-gray-700">Tanggal</th>
                            <th class="text-left py-3 px-4 font-semibold text-gray-700">Siswa</th>
                            <th class="text-left py-3 px-4 font-semibold text-gray-700">Kelas</th>
                            <th class="text-left py-3 px-4 font-semibold text-gray-700">Kategori</th>
                            <th class="text-left py-3 px-4 font-semibold text-gray-700">Catatan</th>
                            <th class="text-left py-3 px-4 font-semibold text-gray-700">Wali Kelas</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($recentNotes as $note)
                            <tr class="hover:bg-gray-50">
                                <td class="py-3 px-4">{{ $note->tanggal->format('d M Y') }}</td>
                                <td class="py-3 px-4 font-semibold">{{ $note->student->nama_lengkap }}</td>
                                <td class="py-3 px-4">{{ $note->classRoom->nama_kelas }}</td>
                                <td class="py-3 px-4">
                                    <span class="px-2 py-1 bg-{{ $note->kategori === 'pelanggaran' ? 'red' : 'blue' }}-100 text-{{ $note->kategori === 'pelanggaran' ? 'red' : 'blue' }}-700 rounded-full text-[10px] font-semibold">
                                        {{ strtoupper($note->kategori) }}
                                    </span>
                                </td>
                                <td class="py-3 px-4">{{ Str::limit($note->catatan, 50) }}</td>
                                <td class="py-3 px-4">{{ $note->teacher->nama_lengkap }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-8 text-gray-400">
                <span class="material-symbols-outlined !text-4xl mb-2">check_circle</span>
                <p class="text-xs">Tidak ada catatan prioritas tinggi</p>
            </div>
        @endif
    </div>

    {{-- Today's Attendance Detail --}}
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <h2 class="text-sm font-bold text-slate-800 mb-4">Rekap Kehadiran Hari Ini</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="p-4 bg-green-50 border border-green-200 rounded-lg">
                <div class="flex items-center gap-3">
                    <span class="material-symbols-outlined !text-3xl text-green-600">check_circle</span>
                    <div>
                        <p class="text-2xl font-bold text-green-700">{{ $stats['hadir_hari_ini'] }}</p>
                        <p class="text-xs text-green-600">Hadir</p>
                    </div>
                </div>
            </div>
            <div class="p-4 bg-blue-50 border border-blue-200 rounded-lg">
                <div class="flex items-center gap-3">
                    <span class="material-symbols-outlined !text-3xl text-blue-600">event_note</span>
                    <div>
                        <p class="text-2xl font-bold text-blue-700">{{ $stats['izin_hari_ini'] }}</p>
                        <p class="text-xs text-blue-600">Izin</p>
                    </div>
                </div>
            </div>
            <div class="p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                <div class="flex items-center gap-3">
                    <span class="material-symbols-outlined !text-3xl text-yellow-600">medical_services</span>
                    <div>
                        <p class="text-2xl font-bold text-yellow-700">{{ $stats['sakit_hari_ini'] }}</p>
                        <p class="text-xs text-yellow-600">Sakit</p>
                    </div>
                </div>
            </div>
            <div class="p-4 bg-red-50 border border-red-200 rounded-lg">
                <div class="flex items-center gap-3">
                    <span class="material-symbols-outlined !text-3xl text-red-600">cancel</span>
                    <div>
                        <p class="text-2xl font-bold text-red-700">{{ $stats['alpha_hari_ini'] }}</p>
                        <p class="text-xs text-red-600">Alpha</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const ctx = document.getElementById('attendanceChart');
const attendanceData = @json($attendanceChart);

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: attendanceData.map(d => d.tanggal),
        datasets: [
            {
                label: 'Hadir',
                data: attendanceData.map(d => d.hadir),
                backgroundColor: 'rgba(34, 197, 94, 0.8)',
                borderColor: 'rgb(34, 197, 94)',
                borderWidth: 1
            },
            {
                label: 'Izin',
                data: attendanceData.map(d => d.izin),
                backgroundColor: 'rgba(59, 130, 246, 0.8)',
                borderColor: 'rgb(59, 130, 246)',
                borderWidth: 1
            },
            {
                label: 'Sakit',
                data: attendanceData.map(d => d.sakit),
                backgroundColor: 'rgba(234, 179, 8, 0.8)',
                borderColor: 'rgb(234, 179, 8)',
                borderWidth: 1
            },
            {
                label: 'Alpha',
                data: attendanceData.map(d => d.alpha),
                backgroundColor: 'rgba(239, 68, 68, 0.8)',
                borderColor: 'rgb(239, 68, 68)',
                borderWidth: 1
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 10
                }
            }
        },
        plugins: {
            legend: {
                display: false
            }
        }
    }
});
</script>
@endpush
@endsection

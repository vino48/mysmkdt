@extends('layouts.app')

@section('title', 'Dashboard Alokasi Jam Mengajar')

@section('content')
<div class="p-6 space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-start">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Dashboard Alokasi Jam Mengajar</h2>
            <p class="text-sm text-gray-500 mt-1">Ringkasan dan statistik alokasi jam mengajar</p>
        </div>
        <div class="flex gap-2">
            <select id="academicYearFilter" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                @foreach($academicYears as $year)
                    <option value="{{ $year->id }}" {{ $selectedAcademicYear->id == $year->id ? 'selected' : '' }}>
                        {{ $year->tahun_ajaran }} - Semester {{ $year->semester }}
                    </option>
                @endforeach
            </select>
            <a href="{{ route('akademik.workload.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                <span class="material-symbols-outlined text-lg">list</span>
                Lihat Daftar
            </a>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-2xl">groups</span>
                </div>
                <span class="text-xs font-medium bg-white/20 px-2 py-1 rounded-full">Total</span>
            </div>
            <p class="text-3xl font-bold">{{ $stats['total_teachers'] }}</p>
            <p class="text-sm text-blue-100 mt-1">Total Guru</p>
        </div>

        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-2xl">schedule</span>
                </div>
                <span class="text-xs font-medium bg-white/20 px-2 py-1 rounded-full">Jam</span>
            </div>
            <p class="text-3xl font-bold">{{ number_format($stats['total_hours'], 0) }}</p>
            <p class="text-sm text-green-100 mt-1">Total Jam Mengajar</p>
        </div>

        <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-2xl">trending_up</span>
                </div>
                <span class="text-xs font-medium bg-white/20 px-2 py-1 rounded-full">Rata-rata</span>
            </div>
            <p class="text-3xl font-bold">{{ number_format($stats['avg_hours'], 1) }}</p>
            <p class="text-sm text-purple-100 mt-1">Jam per Guru</p>
        </div>

        <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl p-6 text-white">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-2xl">check_circle</span>
                </div>
                <span class="text-xs font-medium bg-white/20 px-2 py-1 rounded-full">Aktif</span>
            </div>
            <p class="text-3xl font-bold">{{ $stats['active_allocations'] }}</p>
            <p class="text-sm text-orange-100 mt-1">Alokasi Aktif</p>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Workload Distribution Chart -->
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Distribusi Beban Kerja</h3>
                    <p class="text-xs text-gray-500 mt-1">Jumlah guru berdasarkan kategori beban</p>
                </div>
                <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-brand-primary">pie_chart</span>
                </div>
            </div>
            <div class="h-64">
                <canvas id="workloadDistributionChart"></canvas>
            </div>
            <div class="grid grid-cols-3 gap-3 mt-6">
                <div class="text-center p-3 bg-red-50 rounded-lg">
                    <p class="text-2xl font-bold text-red-600">{{ $stats['underload_count'] }}</p>
                    <p class="text-xs text-red-700 mt-1">Under Load</p>
                </div>
                <div class="text-center p-3 bg-green-50 rounded-lg">
                    <p class="text-2xl font-bold text-green-600">{{ $stats['normal_count'] }}</p>
                    <p class="text-xs text-green-700 mt-1">Normal</p>
                </div>
                <div class="text-center p-3 bg-orange-50 rounded-lg">
                    <p class="text-2xl font-bold text-orange-600">{{ $stats['overload_count'] }}</p>
                    <p class="text-xs text-orange-700 mt-1">Over Load</p>
                </div>
            </div>
        </div>

        <!-- Status Distribution Chart -->
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Status Alokasi</h3>
                    <p class="text-xs text-gray-500 mt-1">Distribusi status alokasi jam mengajar</p>
                </div>
                <div class="w-10 h-10 bg-purple-50 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-purple-600">donut_small</span>
                </div>
            </div>
            <div class="h-64">
                <canvas id="statusDistributionChart"></canvas>
            </div>
            <div class="grid grid-cols-4 gap-2 mt-6">
                <div class="text-center p-2 bg-gray-50 rounded-lg">
                    <p class="text-xl font-bold text-gray-600">{{ $stats['draft_count'] }}</p>
                    <p class="text-xs text-gray-600 mt-1">Draft</p>
                </div>
                <div class="text-center p-2 bg-yellow-50 rounded-lg">
                    <p class="text-xl font-bold text-yellow-600">{{ $stats['submitted_count'] }}</p>
                    <p class="text-xs text-yellow-700 mt-1">Diajukan</p>
                </div>
                <div class="text-center p-2 bg-blue-50 rounded-lg">
                    <p class="text-xl font-bold text-blue-600">{{ $stats['approved_count'] }}</p>
                    <p class="text-xs text-blue-700 mt-1">Disetujui</p>
                </div>
                <div class="text-center p-2 bg-green-50 rounded-lg">
                    <p class="text-xl font-bold text-green-600">{{ $stats['active_count'] }}</p>
                    <p class="text-xs text-green-700 mt-1">Aktif</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Teachers Table -->
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Guru dengan Jam Mengajar Tertinggi</h3>
                    <p class="text-xs text-gray-500 mt-1">10 guru dengan total jam mengajar terbanyak</p>
                </div>
                <span class="material-symbols-outlined text-gray-400">leaderboard</span>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Rank</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Guru</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Total Jam</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Jumlah Kelas</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">Progress</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($topTeachers as $index => $summary)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center w-8 h-8 rounded-full {{ $index === 0 ? 'bg-yellow-100 text-yellow-700' : ($index === 1 ? 'bg-gray-100 text-gray-700' : ($index === 2 ? 'bg-orange-100 text-orange-700' : 'bg-gray-50 text-gray-600')) }} font-bold text-sm">
                                {{ $index + 1 }}
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-brand-primary rounded-full flex items-center justify-center text-white font-semibold text-sm">
                                    {{ substr($summary->teacher->name, 0, 2) }}
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ $summary->teacher->name }}</p>
                                    <p class="text-xs text-gray-500">NIP: {{ $summary->teacher->nip ?? $summary->teacher->nuptk ?? $summary->teacher->nrg ?? '-' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="inline-flex items-center justify-center w-14 h-14 bg-blue-50 text-brand-primary font-bold text-xl rounded-lg">
                                {{ $summary->grand_total_hours }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="text-sm font-medium text-gray-900">{{ $summary->total_classes }}</span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($summary->grand_total_hours < 18)
                                <span class="inline-flex items-center gap-1 px-3 py-1 bg-red-100 text-red-700 text-xs font-medium rounded-full">
                                    <span class="w-1.5 h-1.5 bg-red-500 rounded-full"></span>
                                    Under Load
                                </span>
                            @elseif($summary->grand_total_hours <= 24)
                                <span class="inline-flex items-center gap-1 px-3 py-1 bg-green-100 text-green-700 text-xs font-medium rounded-full">
                                    <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>
                                    Normal
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-3 py-1 bg-orange-100 text-orange-700 text-xs font-medium rounded-full">
                                    <span class="w-1.5 h-1.5 bg-orange-500 rounded-full"></span>
                                    Over Load
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-end gap-3">
                                <div class="flex-1 max-w-[120px]">
                                    <div class="h-2 bg-gray-200 rounded-full overflow-hidden">
                                        <div class="h-full {{ $summary->grand_total_hours < 18 ? 'bg-red-500' : ($summary->grand_total_hours <= 24 ? 'bg-green-500' : 'bg-orange-500') }}" 
                                             style="width: {{ min(($summary->grand_total_hours / 24) * 100, 100) }}%"></div>
                                    </div>
                                </div>
                                <span class="text-xs font-medium text-gray-600 w-12 text-right">{{ number_format(($summary->grand_total_hours / 24) * 100, 0) }}%</span>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center gap-3">
                                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center">
                                    <span class="material-symbols-outlined text-gray-400 text-3xl">inbox</span>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">Belum ada data guru</p>
                                    <p class="text-xs text-gray-500 mt-1">Tambahkan alokasi jam mengajar terlebih dahulu</p>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Workload Distribution Chart
const workloadCtx = document.getElementById('workloadDistributionChart').getContext('2d');
new Chart(workloadCtx, {
    type: 'doughnut',
    data: {
        labels: ['Under Load', 'Normal', 'Over Load'],
        datasets: [{
            data: [{{ $stats['underload_count'] }}, {{ $stats['normal_count'] }}, {{ $stats['overload_count'] }}],
            backgroundColor: ['#ef4444', '#10b981', '#f97316'],
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    padding: 15,
                    font: { size: 12 }
                }
            }
        }
    }
});

// Status Distribution Chart
const statusCtx = document.getElementById('statusDistributionChart').getContext('2d');
new Chart(statusCtx, {
    type: 'doughnut',
    data: {
        labels: ['Draft', 'Diajukan', 'Disetujui', 'Aktif'],
        datasets: [{
            data: [{{ $stats['draft_count'] }}, {{ $stats['submitted_count'] }}, {{ $stats['approved_count'] }}, {{ $stats['active_count'] }}],
            backgroundColor: ['#6b7280', '#eab308', '#3b82f6', '#10b981'],
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    padding: 15,
                    font: { size: 12 }
                }
            }
        }
    }
});

// Academic Year Filter
document.getElementById('academicYearFilter')?.addEventListener('change', function() {
    window.location.href = `{{ route('akademik.workload.dashboard') }}?academic_year_id=${this.value}`;
});
</script>
@endpush
@endsection

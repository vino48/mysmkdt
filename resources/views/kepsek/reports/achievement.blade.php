@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Laporan Prestasi</h1>
            <p class="text-sm text-gray-500 mt-1">Rekap prestasi siswa - Tahun {{ $year }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('kepsek.dashboard') }}" class="px-4 py-2 bg-white border border-gray-200 text-gray-700 rounded-lg text-xs font-semibold hover:bg-gray-50 transition-colors">
                <span class="material-symbols-outlined !text-sm align-middle">arrow_back</span> Kembali
            </a>
            <button onclick="window.print()" class="px-4 py-2 bg-brand-primary text-white rounded-lg text-xs font-semibold hover:bg-blue-700 transition-colors">
                <span class="material-symbols-outlined !text-sm align-middle">print</span> Cetak
            </button>
        </div>
    </div>

    {{-- Year Filter --}}
    <div class="bg-white rounded-xl border border-gray-200 p-4 mb-6">
        <form method="GET" class="flex items-end gap-4">
            <div class="flex-1">
                <label class="block text-xs font-semibold text-gray-700 mb-2">Tahun</label>
                <select name="year" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                    @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <button type="submit" class="px-4 py-2 bg-brand-primary text-white rounded-lg text-xs font-semibold hover:bg-blue-700 transition-colors">
                <span class="material-symbols-outlined !text-sm align-middle">search</span> Filter
            </button>
        </form>
    </div>

    {{-- Achievement Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
        <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl p-5 text-white shadow-lg">
            <div class="text-center">
                <span class="material-symbols-outlined !text-4xl mb-2">emoji_events</span>
                <p class="text-3xl font-bold">{{ $achievements->total() }}</p>
                <p class="text-xs opacity-90">Total Prestasi</p>
            </div>
        </div>

        <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-xl p-5 text-white shadow-lg">
            <div class="text-center">
                <span class="material-symbols-outlined !text-4xl mb-2">public</span>
                <p class="text-3xl font-bold">{{ $achievementStats['internasional'] ?? 0 }}</p>
                <p class="text-xs opacity-90">Internasional</p>
            </div>
        </div>

        <div class="bg-gradient-to-br from-red-500 to-red-600 rounded-xl p-5 text-white shadow-lg">
            <div class="text-center">
                <span class="material-symbols-outlined !text-4xl mb-2">flag</span>
                <p class="text-3xl font-bold">{{ $achievementStats['nasional'] ?? 0 }}</p>
                <p class="text-xs opacity-90">Nasional</p>
            </div>
        </div>

        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl p-5 text-white shadow-lg">
            <div class="text-center">
                <span class="material-symbols-outlined !text-4xl mb-2">location_city</span>
                <p class="text-3xl font-bold">{{ $achievementStats['provinsi'] ?? 0 }}</p>
                <p class="text-xs opacity-90">Provinsi</p>
            </div>
        </div>

        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl p-5 text-white shadow-lg">
            <div class="text-center">
                <span class="material-symbols-outlined !text-4xl mb-2">home</span>
                <p class="text-3xl font-bold">{{ ($achievementStats['kabupaten'] ?? 0) + ($achievementStats['kecamatan'] ?? 0) + ($achievementStats['sekolah'] ?? 0) }}</p>
                <p class="text-xs opacity-90">Lokal</p>
            </div>
        </div>
    </div>

    {{-- Achievement Chart --}}
    <div class="bg-white rounded-xl border border-gray-200 p-6 mb-6">
        <h2 class="text-sm font-bold text-slate-800 mb-6">Distribusi Prestasi per Tingkat</h2>
        <div class="relative h-64">
            <canvas id="achievementChart"></canvas>
        </div>
    </div>

    {{-- Achievement List --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        @if($achievements->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-xs">
                    <thead class="bg-gray-50">
                        <tr class="border-b border-gray-200">
                            <th class="text-left py-3 px-4 font-semibold text-gray-700">Tanggal</th>
                            <th class="text-left py-3 px-4 font-semibold text-gray-700">Nama Siswa</th>
                            <th class="text-left py-3 px-4 font-semibold text-gray-700">Prestasi</th>
                            <th class="text-left py-3 px-4 font-semibold text-gray-700">Tingkat</th>
                            <th class="text-left py-3 px-4 font-semibold text-gray-700">Peringkat</th>
                            <th class="text-left py-3 px-4 font-semibold text-gray-700">Penyelenggara</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($achievements as $achievement)
                            <tr class="hover:bg-gray-50">
                                <td class="py-3 px-4">{{ $achievement->tanggal->format('d M Y') }}</td>
                                <td class="py-3 px-4">
                                    <div>
                                        <p class="font-semibold">{{ $achievement->student->nama_lengkap }}</p>
                                        <p class="text-gray-500">{{ $achievement->student->nis }}</p>
                                    </div>
                                </td>
                                <td class="py-3 px-4">
                                    <div>
                                        <p class="font-semibold">{{ $achievement->nama_prestasi }}</p>
                                        <p class="text-gray-500">{{ $achievement->jenis_prestasi }}</p>
                                    </div>
                                </td>
                                <td class="py-3 px-4">
                                    <span class="px-2 py-1 bg-{{ $achievement->tingkat === 'internasional' ? 'yellow' : ($achievement->tingkat === 'nasional' ? 'red' : ($achievement->tingkat === 'provinsi' ? 'blue' : 'green')) }}-100 text-{{ $achievement->tingkat === 'internasional' ? 'yellow' : ($achievement->tingkat === 'nasional' ? 'red' : ($achievement->tingkat === 'provinsi' ? 'blue' : 'green')) }}-700 rounded-full text-[10px] font-semibold uppercase">
                                        {{ $achievement->tingkat }}
                                    </span>
                                </td>
                                <td class="py-3 px-4">
                                    @if($achievement->peringkat)
                                        <div class="flex items-center gap-1">
                                            <span class="material-symbols-outlined !text-sm text-yellow-500">{{ $achievement->peringkat == 1 ? 'trophy' : 'military_tech' }}</span>
                                            <span class="font-semibold">Juara {{ $achievement->peringkat }}</span>
                                        </div>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-gray-600">{{ $achievement->penyelenggara }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-gray-200">
                {{ $achievements->links() }}
            </div>
        @else
            <div class="text-center py-12 text-gray-400">
                <span class="material-symbols-outlined !text-6xl mb-3">emoji_events</span>
                <p class="text-sm">Belum ada prestasi untuk tahun ini</p>
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const ctx = document.getElementById('achievementChart');
const achievementStats = @json($achievementStats);

new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: Object.keys(achievementStats).map(key => key.charAt(0).toUpperCase() + key.slice(1)),
        datasets: [{
            data: Object.values(achievementStats),
            backgroundColor: [
                'rgba(234, 179, 8, 0.8)',   // Internasional - Yellow
                'rgba(239, 68, 68, 0.8)',   // Nasional - Red
                'rgba(59, 130, 246, 0.8)',  // Provinsi - Blue
                'rgba(34, 197, 94, 0.8)',   // Kabupaten - Green
                'rgba(168, 85, 247, 0.8)',  // Kecamatan - Purple
                'rgba(249, 115, 22, 0.8)'   // Sekolah - Orange
            ],
            borderWidth: 2,
            borderColor: '#fff'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'right',
                labels: {
                    padding: 15,
                    font: {
                        size: 12
                    }
                }
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                        const percentage = ((context.parsed / total) * 100).toFixed(1);
                        return context.label + ': ' + context.parsed + ' (' + percentage + '%)';
                    }
                }
            }
        }
    }
});
</script>
@endpush
@endsection

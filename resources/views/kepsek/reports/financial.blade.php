@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Laporan Keuangan</h1>
            <p class="text-sm text-gray-500 mt-1">Rekap pemasukan SPP per bulan - Tahun {{ $year }}</p>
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

    {{-- Annual Summary --}}
    @php
        $totalLunas = collect($monthlyData)->sum('lunas');
        $totalBelumBayar = collect($monthlyData)->sum('belum_bayar');
        $totalTerlambat = collect($monthlyData)->sum('terlambat');
        $grandTotal = $totalLunas + $totalBelumBayar + $totalTerlambat;
        $persentaseLunas = $grandTotal > 0 ? round($totalLunas / $grandTotal * 100, 1) : 0;
    @endphp

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl p-5 text-white shadow-lg">
            <div class="flex items-center justify-between">
                <span class="material-symbols-outlined !text-4xl opacity-80">check_circle</span>
                <div class="text-right">
                    <p class="text-2xl font-bold">Rp {{ number_format($totalLunas, 0, ',', '.') }}</p>
                    <p class="text-xs opacity-90">Lunas ({{ $persentaseLunas }}%)</p>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-red-500 to-red-600 rounded-xl p-5 text-white shadow-lg">
            <div class="flex items-center justify-between">
                <span class="material-symbols-outlined !text-4xl opacity-80">pending</span>
                <div class="text-right">
                    <p class="text-2xl font-bold">Rp {{ number_format($totalBelumBayar, 0, ',', '.') }}</p>
                    <p class="text-xs opacity-90">Belum Bayar</p>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-xl p-5 text-white shadow-lg">
            <div class="flex items-center justify-between">
                <span class="material-symbols-outlined !text-4xl opacity-80">schedule</span>
                <div class="text-right">
                    <p class="text-2xl font-bold">Rp {{ number_format($totalTerlambat, 0, ',', '.') }}</p>
                    <p class="text-xs opacity-90">Terlambat</p>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl p-5 text-white shadow-lg">
            <div class="flex items-center justify-between">
                <span class="material-symbols-outlined !text-4xl opacity-80">payments</span>
                <div class="text-right">
                    <p class="text-2xl font-bold">Rp {{ number_format($grandTotal, 0, ',', '.') }}</p>
                    <p class="text-xs opacity-90">Total Tagihan</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Monthly Chart --}}
    <div class="bg-white rounded-xl border border-gray-200 p-6 mb-6">
        <h2 class="text-sm font-bold text-slate-800 mb-6">Grafik Pemasukan Bulanan</h2>
        <div class="relative h-80">
            <canvas id="financialChart"></canvas>
        </div>
    </div>

    {{-- Monthly Table --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead class="bg-gray-50">
                    <tr class="border-b border-gray-200">
                        <th class="text-left py-3 px-4 font-semibold text-gray-700">Bulan</th>
                        <th class="text-right py-3 px-4 font-semibold text-gray-700">Lunas</th>
                        <th class="text-right py-3 px-4 font-semibold text-gray-700">Belum Bayar</th>
                        <th class="text-right py-3 px-4 font-semibold text-gray-700">Terlambat</th>
                        <th class="text-right py-3 px-4 font-semibold text-gray-700">Total</th>
                        <th class="text-center py-3 px-4 font-semibold text-gray-700">Persentase Lunas</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($monthlyData as $data)
                        @php
                            $monthTotal = $data['lunas'] + $data['belum_bayar'] + $data['terlambat'];
                            $monthPercentage = $monthTotal > 0 ? round($data['lunas'] / $monthTotal * 100, 1) : 0;
                        @endphp
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 px-4 font-semibold">{{ $data['bulan'] }}</td>
                            <td class="py-3 px-4 text-right text-green-600 font-semibold">Rp {{ number_format($data['lunas'], 0, ',', '.') }}</td>
                            <td class="py-3 px-4 text-right text-red-600">Rp {{ number_format($data['belum_bayar'], 0, ',', '.') }}</td>
                            <td class="py-3 px-4 text-right text-yellow-600">Rp {{ number_format($data['terlambat'], 0, ',', '.') }}</td>
                            <td class="py-3 px-4 text-right font-bold">Rp {{ number_format($monthTotal, 0, ',', '.') }}</td>
                            <td class="py-3 px-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <div class="w-24 bg-gray-200 rounded-full h-2">
                                        <div class="bg-green-500 h-2 rounded-full" style="width: {{ $monthPercentage }}%"></div>
                                    </div>
                                    <span class="text-xs font-semibold">{{ $monthPercentage }}%</span>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-gray-50 border-t-2 border-gray-300">
                    <tr>
                        <td class="py-3 px-4 font-bold text-slate-800">TOTAL TAHUNAN</td>
                        <td class="py-3 px-4 text-right text-green-600 font-bold">Rp {{ number_format($totalLunas, 0, ',', '.') }}</td>
                        <td class="py-3 px-4 text-right text-red-600 font-bold">Rp {{ number_format($totalBelumBayar, 0, ',', '.') }}</td>
                        <td class="py-3 px-4 text-right text-yellow-600 font-bold">Rp {{ number_format($totalTerlambat, 0, ',', '.') }}</td>
                        <td class="py-3 px-4 text-right font-bold text-lg">Rp {{ number_format($grandTotal, 0, ',', '.') }}</td>
                        <td class="py-3 px-4 text-center font-bold">{{ $persentaseLunas }}%</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const ctx = document.getElementById('financialChart');
const monthlyData = @json($monthlyData);

new Chart(ctx, {
    type: 'line',
    data: {
        labels: monthlyData.map(d => d.bulan),
        datasets: [
            {
                label: 'Lunas',
                data: monthlyData.map(d => d.lunas),
                borderColor: 'rgb(34, 197, 94)',
                backgroundColor: 'rgba(34, 197, 94, 0.1)',
                tension: 0.4,
                fill: true
            },
            {
                label: 'Belum Bayar',
                data: monthlyData.map(d => d.belum_bayar),
                borderColor: 'rgb(239, 68, 68)',
                backgroundColor: 'rgba(239, 68, 68, 0.1)',
                tension: 0.4,
                fill: true
            },
            {
                label: 'Terlambat',
                data: monthlyData.map(d => d.terlambat),
                borderColor: 'rgb(234, 179, 8)',
                backgroundColor: 'rgba(234, 179, 8, 0.1)',
                tension: 0.4,
                fill: true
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
                    callback: function(value) {
                        return 'Rp ' + value.toLocaleString('id-ID');
                    }
                }
            }
        },
        plugins: {
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return context.dataset.label + ': Rp ' + context.parsed.y.toLocaleString('id-ID');
                    }
                }
            }
        }
    }
});
</script>
@endpush
@endsection

@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div>
            <h1 class="text-xl font-bold text-slate-800 tracking-tight">Monitoring Guru</h1>
            <p class="text-gray-400 text-xs mt-1">Pantau kelengkapan jurnal mengajar dan RPP</p>
        </div>
        <form method="GET" class="flex gap-2">
            <input type="month" name="bulan" value="{{ $bulan }}" class="px-3 py-2 border border-gray-200 rounded-lg text-xs">
            <button type="submit" class="px-4 py-2 bg-[#1d63ed] text-white rounded-lg text-xs font-semibold hover:bg-blue-700">Filter</button>
        </form>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
        <table class="w-full text-xs">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider">Guru</th>
                    <th class="text-center px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider">Jadwal/Minggu</th>
                    <th class="text-center px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider">Jurnal ({{ \Carbon\Carbon::parse($bulan)->format('M') }})</th>
                    <th class="text-center px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider">RPP</th>
                    <th class="text-center px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="text-center px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($teachers as $teacher)
                @php
                    $jadwal = $scheduleCounts[$teacher->id] ?? 0;
                    $jurnal = $journalCounts[$teacher->id] ?? 0;
                    $rpp = $rppCounts[$teacher->id] ?? 0;
                    // Expected: jadwal * 4 minggu per bulan (approx)
                    $expectedJurnal = $jadwal * 4;
                    $jurnalPct = $expectedJurnal > 0 ? round(($jurnal / $expectedJurnal) * 100) : 0;
                @endphp
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2">
                            <div class="w-7 h-7 bg-blue-50 text-[#1d63ed] rounded-full flex items-center justify-center font-bold text-[10px]">{{ substr($teacher->nama_lengkap, 0, 1) }}</div>
                            <div>
                                <p class="font-medium text-slate-800">{{ $teacher->nama_lengkap }}</p>
                                <p class="text-[10px] text-gray-400">{{ $teacher->jabatan ?? 'Guru Mapel' }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-center font-bold text-slate-800">{{ $jadwal }}</td>
                    <td class="px-4 py-3 text-center">
                        <span class="font-bold {{ $jurnalPct >= 80 ? 'text-green-600' : ($jurnalPct >= 50 ? 'text-amber-600' : 'text-red-600') }}">{{ $jurnal }}</span>
                        <span class="text-gray-400">/{{ $expectedJurnal }}</span>
                    </td>
                    <td class="px-4 py-3 text-center font-bold {{ $rpp > 0 ? 'text-green-600' : 'text-red-600' }}">{{ $rpp }}</td>
                    <td class="px-4 py-3 text-center">
                        @if($jurnalPct >= 80 && $rpp > 0)
                        <span class="px-2 py-0.5 rounded bg-green-50 text-green-600 text-[10px] font-bold">Lengkap</span>
                        @elseif($jurnalPct >= 50)
                        <span class="px-2 py-0.5 rounded bg-amber-50 text-amber-600 text-[10px] font-bold">Sebagian</span>
                        @else
                        <span class="px-2 py-0.5 rounded bg-red-50 text-red-600 text-[10px] font-bold">Kurang</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-center">
                        <a href="{{ route('monitoring.show', ['teacher' => $teacher, 'bulan' => $bulan]) }}" class="p-1 text-blue-500 hover:bg-blue-50 rounded" title="Detail">
                            <span class="material-symbols-outlined !text-sm">visibility</span>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Laporan Kehadiran</h1>
            <p class="text-sm text-gray-500 mt-1">Rekap kehadiran siswa per periode</p>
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

    {{-- Filter --}}
    <div class="bg-white rounded-xl border border-gray-200 p-4 mb-6">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-2">Tanggal Mulai</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-brand-primary focus:border-transparent">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-2">Tanggal Akhir</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-brand-primary focus:border-transparent">
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full px-4 py-2 bg-brand-primary text-white rounded-lg text-xs font-semibold hover:bg-blue-700 transition-colors">
                    <span class="material-symbols-outlined !text-sm align-middle">search</span> Filter
                </button>
            </div>
        </form>
    </div>

    {{-- Summary Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        @php
            $totalHadir = $attendanceData->where('status', 'hadir')->count();
            $totalIzin = $attendanceData->where('status', 'izin')->count();
            $totalSakit = $attendanceData->where('status', 'sakit')->count();
            $totalAlpha = $attendanceData->where('status', 'alpha')->count();
            $totalAll = $attendanceData->count();
            $persentaseHadir = $totalAll > 0 ? round($totalHadir / $totalAll * 100, 1) : 0;
        @endphp

        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined !text-3xl text-green-600">check_circle</span>
                <div>
                    <p class="text-2xl font-bold text-green-700">{{ $totalHadir }}</p>
                    <p class="text-xs text-green-600">Hadir ({{ $persentaseHadir }}%)</p>
                </div>
            </div>
        </div>

        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined !text-3xl text-blue-600">event_note</span>
                <div>
                    <p class="text-2xl font-bold text-blue-700">{{ $totalIzin }}</p>
                    <p class="text-xs text-blue-600">Izin</p>
                </div>
            </div>
        </div>

        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined !text-3xl text-yellow-600">medical_services</span>
                <div>
                    <p class="text-2xl font-bold text-yellow-700">{{ $totalSakit }}</p>
                    <p class="text-xs text-yellow-600">Sakit</p>
                </div>
            </div>
        </div>

        <div class="bg-red-50 border border-red-200 rounded-lg p-4">
            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined !text-3xl text-red-600">cancel</span>
                <div>
                    <p class="text-2xl font-bold text-red-700">{{ $totalAlpha }}</p>
                    <p class="text-xs text-red-600">Alpha</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Attendance Table --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        @if($attendanceData->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-xs">
                    <thead class="bg-gray-50">
                        <tr class="border-b border-gray-200">
                            <th class="text-left py-3 px-4 font-semibold text-gray-700">Tanggal</th>
                            <th class="text-left py-3 px-4 font-semibold text-gray-700">NIS</th>
                            <th class="text-left py-3 px-4 font-semibold text-gray-700">Nama Siswa</th>
                            <th class="text-left py-3 px-4 font-semibold text-gray-700">Kelas</th>
                            <th class="text-left py-3 px-4 font-semibold text-gray-700">Status</th>
                            <th class="text-left py-3 px-4 font-semibold text-gray-700">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($attendanceData as $attendance)
                            <tr class="hover:bg-gray-50">
                                <td class="py-3 px-4">{{ $attendance->tanggal->format('d M Y') }}</td>
                                <td class="py-3 px-4">{{ $attendance->student->nis }}</td>
                                <td class="py-3 px-4 font-semibold">{{ $attendance->student->nama_lengkap }}</td>
                                <td class="py-3 px-4">{{ $attendance->classRoom->nama_kelas }}</td>
                                <td class="py-3 px-4">
                                    <span class="px-2 py-1 bg-{{ $attendance->status === 'hadir' ? 'green' : ($attendance->status === 'izin' ? 'blue' : ($attendance->status === 'sakit' ? 'yellow' : 'red')) }}-100 text-{{ $attendance->status === 'hadir' ? 'green' : ($attendance->status === 'izin' ? 'blue' : ($attendance->status === 'sakit' ? 'yellow' : 'red')) }}-700 rounded-full text-[10px] font-semibold uppercase">
                                        {{ $attendance->status }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-gray-600">{{ $attendance->keterangan ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-gray-200">
                {{ $attendanceData->links() }}
            </div>
        @else
            <div class="text-center py-12 text-gray-400">
                <span class="material-symbols-outlined !text-6xl mb-3">event_busy</span>
                <p class="text-sm">Tidak ada data kehadiran untuk periode ini</p>
            </div>
        @endif
    </div>
</div>
@endsection

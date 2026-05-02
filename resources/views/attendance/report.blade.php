@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div>
            <h1 class="text-xl font-bold text-slate-800 tracking-tight">Rekap Absensi Bulanan</h1>
            <p class="text-gray-400 text-xs mt-1">Periode: {{ \Carbon\Carbon::parse($bulan)->translatedFormat('F Y') }}</p>
        </div>
        <form method="GET" class="flex gap-2">
            <input type="month" name="bulan" value="{{ $bulan }}" class="px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]">
            <button type="submit" class="px-4 py-2 bg-[#1d63ed] text-white rounded-lg text-xs font-semibold hover:bg-blue-700 transition-colors">Tampilkan</button>
            <a href="{{ route('pdf.attendance', ['bulan' => $bulan]) }}" class="px-4 py-2 border border-gray-200 text-gray-600 rounded-lg text-xs font-semibold hover:bg-gray-50 transition-colors flex items-center gap-1">
                <span class="material-symbols-outlined !text-sm">picture_as_pdf</span> PDF
            </a>
            <a href="{{ route('attendance.index') }}" class="px-4 py-2 border border-gray-200 text-gray-600 rounded-lg text-xs font-semibold hover:bg-gray-50 transition-colors">Harian</a>
        </form>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
        <table class="w-full text-xs">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider">Pegawai</th>
                    <th class="text-center px-3 py-3 font-semibold text-green-600 uppercase tracking-wider">Hadir</th>
                    <th class="text-center px-3 py-3 font-semibold text-amber-600 uppercase tracking-wider">Terlambat</th>
                    <th class="text-center px-3 py-3 font-semibold text-blue-600 uppercase tracking-wider">Izin</th>
                    <th class="text-center px-3 py-3 font-semibold text-purple-600 uppercase tracking-wider">Sakit</th>
                    <th class="text-center px-3 py-3 font-semibold text-red-600 uppercase tracking-wider">Alpha</th>
                    <th class="text-center px-3 py-3 font-semibold text-gray-500 uppercase tracking-wider">Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($attendances as $userId => $records)
                @php
                    $user = $records->first()->user;
                    $hadir = $records->where('status', 'hadir')->count();
                    $terlambat = $records->where('status', 'terlambat')->count();
                    $izin = $records->where('status', 'izin')->count();
                    $sakit = $records->where('status', 'sakit')->count();
                    $alpha = $records->where('status', 'alpha')->count();
                @endphp
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2">
                            <div class="w-7 h-7 bg-blue-50 text-[#1d63ed] rounded-full flex items-center justify-center font-bold text-[10px]">{{ substr($user->nama_lengkap, 0, 1) }}</div>
                            <div>
                                <p class="font-medium text-slate-800">{{ $user->nama_lengkap }}</p>
                                <p class="text-[10px] text-gray-400">{{ $user->jabatan ?? '-' }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-3 py-3 text-center font-bold text-green-600">{{ $hadir }}</td>
                    <td class="px-3 py-3 text-center font-bold text-amber-600">{{ $terlambat }}</td>
                    <td class="px-3 py-3 text-center font-bold text-blue-600">{{ $izin }}</td>
                    <td class="px-3 py-3 text-center font-bold text-purple-600">{{ $sakit }}</td>
                    <td class="px-3 py-3 text-center font-bold text-red-600">{{ $alpha }}</td>
                    <td class="px-3 py-3 text-center font-bold text-slate-800">{{ $records->count() }}</td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-4 py-8 text-center text-gray-400">Belum ada data absensi untuk bulan ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div>
            <h1 class="text-xl font-bold text-slate-800 tracking-tight">Absensi Kepegawaian</h1>
            <p class="text-gray-400 text-xs mt-1">Check-in & check-out harian pegawai</p>
        </div>
        <div class="flex gap-2">
            <form method="GET" class="flex gap-2">
                <input type="date" name="tanggal" value="{{ $tanggal }}" class="px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]">
                <button type="submit" class="px-4 py-2 bg-gray-100 text-gray-600 rounded-lg text-xs font-semibold hover:bg-gray-200 transition-colors">Lihat</button>
            </form>
            <a href="{{ route('attendance.report') }}" class="px-4 py-2 bg-[#1d63ed] text-white rounded-lg text-xs font-semibold hover:bg-blue-700 transition-colors flex items-center gap-1">
                <span class="material-symbols-outlined !text-sm">assessment</span> Rekap Bulanan
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 text-xs rounded-lg p-3 mb-4 flex items-center gap-2">
        <span class="material-symbols-outlined !text-lg">check_circle</span> {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="bg-red-50 border border-red-200 text-red-600 text-xs rounded-lg p-3 mb-4 flex items-center gap-2">
        <span class="material-symbols-outlined !text-lg">error</span> {{ session('error') }}
    </div>
    @endif

    {{-- Quick Actions --}}
    @if($tanggal == now()->format('Y-m-d'))
    <div class="grid grid-cols-2 gap-4 mb-6">
        <form method="POST" action="{{ route('attendance.checkin') }}">
            @csrf
            <button type="submit" class="w-full p-4 bg-green-50 border-2 border-green-200 rounded-xl hover:bg-green-100 transition-colors text-center group">
                <span class="material-symbols-outlined text-green-600 !text-3xl mb-1">login</span>
                <p class="font-bold text-sm text-green-700">Check-In</p>
                <p class="text-[10px] text-green-500">Catat kehadiran masuk</p>
            </button>
        </form>
        <form method="POST" action="{{ route('attendance.checkout') }}">
            @csrf
            <button type="submit" class="w-full p-4 bg-red-50 border-2 border-red-200 rounded-xl hover:bg-red-100 transition-colors text-center group">
                <span class="material-symbols-outlined text-red-600 !text-3xl mb-1">logout</span>
                <p class="font-bold text-sm text-red-700">Check-Out</p>
                <p class="text-[10px] text-red-500">Catat kehadiran pulang</p>
            </button>
        </form>
    </div>
    @endif

    {{-- Stats --}}
    <div class="grid grid-cols-5 gap-3 mb-6">
        @php
        $statConfig = [
            'hadir' => ['icon' => 'check_circle', 'color' => 'green', 'label' => 'Hadir'],
            'terlambat' => ['icon' => 'schedule', 'color' => 'amber', 'label' => 'Terlambat'],
            'izin' => ['icon' => 'event_busy', 'color' => 'blue', 'label' => 'Izin'],
            'sakit' => ['icon' => 'local_hospital', 'color' => 'purple', 'label' => 'Sakit'],
            'alpha' => ['icon' => 'cancel', 'color' => 'red', 'label' => 'Alpha'],
        ];
        @endphp
        @foreach($statConfig as $key => $cfg)
        <div class="bg-white border border-gray-200 rounded-xl p-3 text-center">
            <span class="material-symbols-outlined text-{{ $cfg['color'] }}-500 !text-xl">{{ $cfg['icon'] }}</span>
            <p class="text-lg font-bold text-slate-800 mt-1">{{ $stats[$key] }}</p>
            <p class="text-[10px] text-gray-400 uppercase font-semibold">{{ $cfg['label'] }}</p>
        </div>
        @endforeach
    </div>

    {{-- Table --}}
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
        <table class="w-full text-xs">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider">Pegawai</th>
                    <th class="text-center px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider">Masuk</th>
                    <th class="text-center px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider">Keluar</th>
                    <th class="text-center px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider hidden md:table-cell">Keterangan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($attendances as $att)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2">
                            <div class="w-7 h-7 bg-blue-50 text-[#1d63ed] rounded-full flex items-center justify-center font-bold text-[10px]">{{ substr($att->user->nama_lengkap, 0, 1) }}</div>
                            <span class="font-medium text-slate-800">{{ $att->user->nama_lengkap }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-center font-mono text-gray-600">{{ $att->jam_masuk ? substr($att->jam_masuk, 0, 5) : '-' }}</td>
                    <td class="px-4 py-3 text-center font-mono text-gray-600">{{ $att->jam_keluar ? substr($att->jam_keluar, 0, 5) : '-' }}</td>
                    <td class="px-4 py-3 text-center">
                        @php $statusColors = ['hadir' => 'bg-green-50 text-green-600', 'terlambat' => 'bg-amber-50 text-amber-600', 'izin' => 'bg-blue-50 text-blue-600', 'sakit' => 'bg-purple-50 text-purple-600', 'alpha' => 'bg-red-50 text-red-600']; @endphp
                        <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $statusColors[$att->status] ?? 'bg-gray-100 text-gray-500' }}">{{ $att->status }}</span>
                    </td>
                    <td class="px-4 py-3 text-gray-500 hidden md:table-cell">{{ $att->keterangan ?? '-' }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-gray-400">Belum ada data absensi untuk tanggal ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

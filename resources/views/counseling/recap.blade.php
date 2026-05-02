@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div>
            <h1 class="text-xl font-bold text-slate-800 tracking-tight">Rekap Bimbingan Konseling</h1>
            <p class="text-gray-400 text-xs mt-1">Periode: {{ \Carbon\Carbon::parse($bulan)->translatedFormat('F Y') }}</p>
        </div>
        <form method="GET" class="flex gap-2">
            <input type="month" name="bulan" value="{{ $bulan }}" class="px-3 py-2 border border-gray-200 rounded-lg text-xs">
            <button type="submit" class="px-4 py-2 bg-[#033E8C] text-white rounded-lg text-xs font-semibold hover:bg-blue-700">Tampilkan</button>
            <a href="{{ route('counseling.follow-up') }}" class="px-4 py-2 border border-amber-200 text-amber-600 rounded-lg text-xs font-semibold hover:bg-amber-50">Follow-Up</a>
        </form>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-4 gap-4 mb-6">
        <div class="bg-white border border-gray-200 rounded-xl p-4 text-center">
            <p class="text-2xl font-bold text-slate-800">{{ $stats['total'] }}</p>
            <p class="text-[10px] text-gray-400 uppercase font-semibold">Total Kasus</p>
        </div>
        <div class="bg-red-50 border border-red-200 rounded-xl p-4 text-center">
            <p class="text-2xl font-bold text-red-600">{{ $stats['open'] }}</p>
            <p class="text-[10px] text-red-500 uppercase font-semibold">Open</p>
        </div>
        <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 text-center">
            <p class="text-2xl font-bold text-amber-600">{{ $stats['in_progress'] }}</p>
            <p class="text-[10px] text-amber-500 uppercase font-semibold">In Progress</p>
        </div>
        <div class="bg-green-50 border border-green-200 rounded-xl p-4 text-center">
            <p class="text-2xl font-bold text-green-600">{{ $stats['closed'] }}</p>
            <p class="text-[10px] text-green-500 uppercase font-semibold">Closed</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Per Jenis -->
        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-3">Per Jenis Bimbingan</h3>
            <div class="space-y-2">
                @foreach(['pribadi' => 'Pribadi', 'sosial' => 'Sosial', 'belajar' => 'Belajar', 'karir' => 'Karir'] as $key => $label)
                <div class="flex items-center justify-between">
                    <span class="text-xs text-slate-800">{{ $label }}</span>
                    <span class="text-xs font-bold text-[#033E8C]">{{ $byJenis[$key] ?? 0 }}</span>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Per Kelas -->
        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-3">Per Kelas (Top 5)</h3>
            <div class="space-y-2">
                @foreach($byKelas->take(5) as $kelas => $count)
                <div class="flex items-center justify-between">
                    <span class="text-xs text-slate-800">{{ $kelas }}</span>
                    <span class="text-xs font-bold text-slate-800">{{ $count }}</span>
                </div>
                @endforeach
                @if($byKelas->isEmpty())
                <p class="text-xs text-gray-400">Belum ada data</p>
                @endif
            </div>
        </div>

        <!-- Siswa Terbanyak -->
        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-3">Siswa Perlu Perhatian</h3>
            <div class="space-y-2">
                @foreach($topStudents as $item)
                <div class="flex items-center justify-between">
                    <span class="text-xs text-slate-800">{{ $item['student']->nama_lengkap }}</span>
                    <span class="px-2 py-0.5 rounded bg-red-50 text-red-600 text-[10px] font-bold">{{ $item['count'] }}x</span>
                </div>
                @endforeach
                @if($topStudents->isEmpty())
                <p class="text-xs text-gray-400">Belum ada data</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

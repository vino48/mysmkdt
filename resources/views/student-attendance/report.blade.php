@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div>
            <h1 class="text-xl font-bold text-slate-800 tracking-tight">Rekap Absensi Siswa</h1>
            <p class="text-gray-400 text-xs mt-1">Periode: {{ \Carbon\Carbon::parse($bulan)->translatedFormat('F Y') }}</p>
        </div>
        <div class="flex gap-2">
            @if($selectedClassId)
            <a href="{{ route('student-attendance.report.pdf', ['class_id' => $selectedClassId, 'bulan' => $bulan]) }}" class="inline-flex items-center gap-1.5 px-4 py-2 border border-gray-200 text-gray-600 rounded-lg font-bold text-xs hover:bg-gray-50 transition-colors">
                <span class="material-symbols-outlined !text-base">picture_as_pdf</span> PDF
            </a>
            @endif
            <a href="{{ route('student-attendance.index') }}" class="px-4 py-2 border border-gray-200 text-gray-600 rounded-lg text-xs font-semibold hover:bg-gray-50">← Input Harian</a>
        </div>
    </div>

    <form method="GET" class="flex flex-wrap gap-3 mb-6">
        <select name="class_id" class="px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:border-[#1d63ed]">
            <option value="">Pilih Kelas</option>
            @foreach($classes as $class)
            <option value="{{ $class->id }}" {{ $selectedClassId == $class->id ? 'selected' : '' }}>{{ $class->nama_kelas }}</option>
            @endforeach
        </select>
        <input type="month" name="bulan" value="{{ $bulan }}" class="px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:border-[#1d63ed]">
        <button type="submit" class="px-4 py-2 bg-[#1d63ed] text-white rounded-lg text-xs font-semibold hover:bg-blue-700">Tampilkan</button>
    </form>

    @if($selectedClass && $students->count())
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
        <div class="px-4 py-3 bg-gray-50 border-b border-gray-200">
            <p class="font-bold text-sm text-slate-800">{{ $selectedClass->nama_kelas }}</p>
            <p class="text-[10px] text-gray-400">{{ $students->count() }} siswa • {{ \Carbon\Carbon::parse($bulan)->translatedFormat('F Y') }}</p>
        </div>
        <table class="w-full text-xs">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-4 py-2.5 font-semibold text-gray-500 uppercase w-8">#</th>
                    <th class="text-left px-4 py-2.5 font-semibold text-gray-500 uppercase">Nama Siswa</th>
                    <th class="text-center px-3 py-2.5 font-semibold text-green-600 uppercase">H</th>
                    <th class="text-center px-3 py-2.5 font-semibold text-blue-600 uppercase">I</th>
                    <th class="text-center px-3 py-2.5 font-semibold text-purple-600 uppercase">S</th>
                    <th class="text-center px-3 py-2.5 font-semibold text-red-600 uppercase">A</th>
                    <th class="text-center px-3 py-2.5 font-semibold text-gray-500 uppercase">Total</th>
                    <th class="text-center px-3 py-2.5 font-semibold text-gray-500 uppercase">%</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($students as $i => $student)
                @php
                    $att = $attendanceData->get($student->id, ['hadir' => 0, 'izin' => 0, 'sakit' => 0, 'alpha' => 0, 'total' => 0]);
                    $pct = $att['total'] > 0 ? round(($att['hadir'] / $att['total']) * 100) : 0;
                @endphp
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-2 text-gray-400">{{ $i + 1 }}</td>
                    <td class="px-4 py-2 font-medium text-slate-800">{{ $student->nama_lengkap }}</td>
                    <td class="px-3 py-2 text-center font-bold text-green-600">{{ $att['hadir'] }}</td>
                    <td class="px-3 py-2 text-center font-bold text-blue-600">{{ $att['izin'] }}</td>
                    <td class="px-3 py-2 text-center font-bold text-purple-600">{{ $att['sakit'] }}</td>
                    <td class="px-3 py-2 text-center font-bold text-red-600">{{ $att['alpha'] }}</td>
                    <td class="px-3 py-2 text-center font-bold text-slate-800">{{ $att['total'] }}</td>
                    <td class="px-3 py-2 text-center">
                        <span class="font-bold {{ $pct >= 80 ? 'text-green-600' : ($pct >= 60 ? 'text-amber-600' : 'text-red-600') }}">{{ $pct }}%</span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div class="bg-white border border-gray-200 rounded-xl p-8 text-center text-gray-400 text-xs">
        Pilih kelas dan bulan untuk melihat rekap absensi siswa.
    </div>
    @endif
</div>
@endsection

@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div>
            <h1 class="text-xl font-bold text-slate-800 tracking-tight">Absensi Siswa</h1>
            <p class="text-gray-400 text-xs mt-1">Input kehadiran siswa per kelas per hari</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('export.student-attendance', request()->query()) }}" class="inline-flex items-center gap-1.5 px-3 py-2 border border-gray-200 text-gray-600 rounded-lg font-bold text-xs hover:bg-gray-50 transition-colors">
                <span class="material-symbols-outlined !text-base">download</span> Excel
            </a>
            <a href="{{ route('student-attendance.report') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#033E8C] text-white rounded-lg font-bold text-xs hover:bg-blue-700 transition-colors">
                <span class="material-symbols-outlined !text-base">assessment</span> Rekap Bulanan
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 text-xs rounded-lg p-3 mb-4 flex items-center gap-2">
        <span class="material-symbols-outlined !text-lg">check_circle</span> {{ session('success') }}
    </div>
    @endif

    {{-- Filter --}}
    <form method="GET" class="flex flex-wrap gap-3 mb-6">
        <select name="class_id" onchange="this.form.submit()" class="px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]">
            <option value="">Pilih Kelas</option>
            @foreach($classes as $class)
            <option value="{{ $class->id }}" {{ $selectedClassId == $class->id ? 'selected' : '' }}>{{ $class->nama_kelas }}</option>
            @endforeach
        </select>
        <input type="date" name="tanggal" value="{{ $tanggal }}" class="px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]">
        <button type="submit" class="px-4 py-2 bg-[#033E8C] text-white rounded-lg text-xs font-semibold hover:bg-blue-700 transition-colors">Tampilkan</button>
    </form>

    @if($selectedClass && $students->count())
    <form method="POST" action="{{ route('student-attendance.store') }}">
        @csrf
        <input type="hidden" name="class_id" value="{{ $selectedClassId }}">
        <input type="hidden" name="tanggal" value="{{ $tanggal }}">

        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
            <div class="px-4 py-3 bg-gray-50 border-b border-gray-200 flex items-center justify-between">
                <div>
                    <p class="font-bold text-sm text-slate-800">{{ $selectedClass->nama_kelas }}</p>
                    <p class="text-[10px] text-gray-400">{{ \Carbon\Carbon::parse($tanggal)->translatedFormat('l, d F Y') }} • {{ $students->count() }} siswa</p>
                </div>
                @php
                    $totalHadir = $attendances->where('status', 'hadir')->count();
                    $totalIzin = $attendances->where('status', 'izin')->count();
                    $totalSakit = $attendances->where('status', 'sakit')->count();
                    $totalAlpha = $attendances->where('status', 'alpha')->count();
                @endphp
                <div class="flex gap-3 text-[10px]">
                    <span class="text-green-600 font-bold">H:{{ $totalHadir }}</span>
                    <span class="text-blue-600 font-bold">I:{{ $totalIzin }}</span>
                    <span class="text-purple-600 font-bold">S:{{ $totalSakit }}</span>
                    <span class="text-red-600 font-bold">A:{{ $totalAlpha }}</span>
                </div>
            </div>

            <table class="w-full text-xs">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="text-left px-4 py-2.5 font-semibold text-gray-500 uppercase tracking-wider w-8">#</th>
                        <th class="text-left px-4 py-2.5 font-semibold text-gray-500 uppercase tracking-wider">Nama Siswa</th>
                        <th class="text-center px-2 py-2.5 font-semibold text-green-600 uppercase tracking-wider w-16">H</th>
                        <th class="text-center px-2 py-2.5 font-semibold text-blue-600 uppercase tracking-wider w-16">I</th>
                        <th class="text-center px-2 py-2.5 font-semibold text-purple-600 uppercase tracking-wider w-16">S</th>
                        <th class="text-center px-2 py-2.5 font-semibold text-red-600 uppercase tracking-wider w-16">A</th>
                        <th class="text-left px-4 py-2.5 font-semibold text-gray-500 uppercase tracking-wider hidden md:table-cell">Ket</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($students as $i => $student)
                    @php $att = $attendances->get($student->id); $currentStatus = $att?->status ?? 'hadir'; @endphp
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-2 text-gray-400">{{ $i + 1 }}</td>
                        <td class="px-4 py-2 font-medium text-slate-800">
                            {{ $student->nama_lengkap }}
                            <input type="hidden" name="attendance[{{ $i }}][student_id]" value="{{ $student->id }}">
                        </td>
                        @foreach(['hadir', 'izin', 'sakit', 'alpha'] as $status)
                        <td class="px-2 py-2 text-center">
                            <input type="radio" name="attendance[{{ $i }}][status]" value="{{ $status }}" {{ $currentStatus == $status ? 'checked' : '' }}
                                class="w-3.5 h-3.5 text-{{ $status == 'hadir' ? 'green' : ($status == 'izin' ? 'blue' : ($status == 'sakit' ? 'purple' : 'red')) }}-600 focus:ring-{{ $status == 'hadir' ? 'green' : ($status == 'izin' ? 'blue' : ($status == 'sakit' ? 'purple' : 'red')) }}-500">
                        </td>
                        @endforeach
                        <td class="px-4 py-2 hidden md:table-cell">
                            <input type="text" name="attendance[{{ $i }}][keterangan]" value="{{ $att?->keterangan }}" placeholder="-"
                                class="w-full px-2 py-1 border border-gray-100 rounded text-[10px] focus:outline-none focus:border-[#033E8C]">
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="px-4 py-3 bg-gray-50 border-t border-gray-200">
                <button type="submit" class="px-6 py-2 bg-[#033E8C] text-white rounded-lg font-bold text-xs hover:bg-blue-700 transition-colors">
                    Simpan Absensi
                </button>
            </div>
        </div>
    </form>
    @elseif($selectedClassId)
    <div class="bg-white border border-gray-200 rounded-xl p-8 text-center text-gray-400 text-xs">
        Tidak ada siswa aktif di kelas ini.
    </div>
    @else
    <div class="bg-white border border-gray-200 rounded-xl p-8 text-center text-gray-400 text-xs">
        Pilih kelas untuk mulai input absensi siswa.
    </div>
    @endif
</div>
@endsection

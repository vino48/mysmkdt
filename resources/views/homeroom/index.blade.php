@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div>
            <h1 class="text-xl font-bold text-slate-800 tracking-tight">Catatan Wali Kelas</h1>
            <p class="text-gray-400 text-xs mt-1">{{ $selectedClass->nama_kelas ?? 'Pilih kelas' }} • {{ $academicYear?->tahun_ajaran }} Sem {{ $academicYear?->semester }}</p>
        </div>
    </div>

    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 text-xs rounded-lg p-3 mb-4 flex items-center gap-2">
        <span class="material-symbols-outlined !text-lg">check_circle</span> {{ session('success') }}
    </div>
    @endif

    @if(isset($classes) && $classes->count() > 1)
    <form method="GET" class="mb-6">
        <select name="class_id" onchange="this.form.submit()" class="px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:border-[#1d63ed]">
            <option value="">Pilih Kelas</option>
            @foreach($classes as $class)
            <option value="{{ $class->id }}" {{ ($classId ?? '') == $class->id ? 'selected' : '' }}>{{ $class->nama_kelas }}</option>
            @endforeach
        </select>
    </form>
    @endif

    @if($students->count())
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
        <table class="w-full text-xs">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase w-8">#</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase">Nama Siswa</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase hidden md:table-cell">Catatan</th>
                    <th class="text-center px-4 py-3 font-semibold text-gray-500 uppercase">Status</th>
                    <th class="text-right px-4 py-3 font-semibold text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($students as $i => $student)
                @php $note = $notes->get($student->id); @endphp
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-2.5 text-gray-400">{{ $i + 1 }}</td>
                    <td class="px-4 py-2.5 font-medium text-slate-800">{{ $student->nama_lengkap }}</td>
                    <td class="px-4 py-2.5 text-gray-500 hidden md:table-cell">{{ $note ? Str::limit($note->catatan_akademik, 50) : '-' }}</td>
                    <td class="px-4 py-2.5 text-center">
                        @if($note)
                        <span class="px-2 py-0.5 rounded bg-green-50 text-green-600 text-[10px] font-bold">Sudah</span>
                        @else
                        <span class="px-2 py-0.5 rounded bg-gray-100 text-gray-400 text-[10px] font-bold">Belum</span>
                        @endif
                    </td>
                    <td class="px-4 py-2.5 text-right">
                        <a href="{{ route('homeroom.edit', $student) }}" class="px-2 py-1 bg-[#1d63ed] text-white rounded text-[10px] font-bold hover:bg-blue-700">
                            {{ $note ? 'Edit' : 'Tulis' }}
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @elseif(!isset($myClass) || !$myClass)
    <div class="bg-white border border-gray-200 rounded-xl p-8 text-center text-gray-400 text-xs">
        Anda belum ditugaskan sebagai wali kelas. Hubungi admin untuk pengaturan.
    </div>
    @endif
</div>
@endsection

@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('scores.index') }}" class="text-xs text-gray-400 hover:text-[#033E8C] flex items-center gap-1"><span class="material-symbols-outlined !text-sm">arrow_back</span> Kembali</a>
        <h1 class="text-xl font-bold text-slate-800 mt-2">Input Nilai Siswa</h1>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl p-6">
        @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-600 text-xs rounded-lg p-3 mb-4">
            @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
        @endif

        {{-- Step 1: Pilih Kelas --}}
        <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6 pb-6 border-b border-gray-200">
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Kelas</label>
                <select name="class_id" onchange="this.form.submit()" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]">
                    <option value="">-- Pilih Kelas --</option>
                    @foreach($classes as $class)
                    <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>{{ $class->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>
        </form>

        @if($students->count())
        {{-- Step 2: Input Nilai --}}
        <form method="POST" action="{{ route('scores.store') }}">
            @csrf
            <input type="hidden" name="academic_year_id" value="{{ $academicYear?->id }}">
            <input type="hidden" name="class_id" value="{{ request('class_id') }}">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Mata Pelajaran *</label>
                    <select name="subject_id" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]">
                        @foreach($subjects as $subject)
                        <option value="{{ $subject->id }}" {{ request('subject_id') == $subject->id ? 'selected' : '' }}>{{ $subject->nama_mapel }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Jenis Penilaian *</label>
                    <select id="jenis-penilaian" name="jenis_penilaian" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]">
                        <option value="tugas">Tugas Harian</option>
                        <option value="uts">UTS (Ujian Tengah Semester)</option>
                        <option value="uas">UAS (Ujian Akhir Semester)</option>
                        <option value="praktik">Praktik</option>
                    </select>
                    <p id="cbt-note" class="mt-2 text-xs text-slate-600 hidden">Nilai UTS/UAS akan diambil dari hasil CBT yang sudah disinkronkan. Input manual tidak boleh digunakan untuk UTS/UAS.</p>
                </div>
            </div>

            <div class="bg-gray-50 rounded-xl p-4">
                <table class="w-full text-xs">
                    <thead>
                        <tr class="border-b border-gray-200">
                            <th class="text-left py-2 font-semibold text-gray-500">#</th>
                            <th class="text-left py-2 font-semibold text-gray-500">Nama Siswa</th>
                            <th class="text-center py-2 font-semibold text-gray-500 w-24">Nilai (0-100)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $i => $student)
                        <tr class="border-b border-gray-100">
                            <td class="py-2 text-gray-400">{{ $i + 1 }}</td>
                            <td class="py-2 font-medium text-slate-800">
                                {{ $student->nama_lengkap }}
                                <input type="hidden" name="scores[{{ $i }}][student_id]" value="{{ $student->id }}">
                            </td>
                            <td class="py-2 text-center">
                                <input type="number" name="scores[{{ $i }}][nilai]" min="0" max="100" class="w-20 px-2 py-1 border border-gray-200 rounded text-center text-sm focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]">
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="flex gap-3 mt-6">
                <button type="submit" class="px-6 py-2 bg-[#033E8C] text-white rounded-lg font-bold text-xs hover:bg-blue-700 transition-colors">Simpan Nilai</button>
                <a href="{{ route('scores.index') }}" class="px-6 py-2 border border-gray-200 text-gray-600 rounded-lg font-bold text-xs hover:bg-gray-50 transition-colors">Batal</a>
            </div>
        </form>
        <script>
            const jenisPenilaianSelect = document.getElementById('jenis-penilaian');
            const scoreInputs = document.querySelectorAll('input[name$="[nilai]"]');
            const cbtNote = document.getElementById('cbt-note');

            function updateScoreInputs() {
                const jenis = jenisPenilaianSelect.value;
                const isCbt = jenis === 'uts' || jenis === 'uas';

                scoreInputs.forEach(input => {
                    input.readOnly = isCbt;
                    input.value = isCbt ? '' : input.value;
                    input.classList.toggle('bg-slate-100', isCbt);
                });

                cbtNote.classList.toggle('hidden', !isCbt);
            }

            if (jenisPenilaianSelect) {
                jenisPenilaianSelect.addEventListener('change', updateScoreInputs);
                document.addEventListener('DOMContentLoaded', updateScoreInputs);
            }
        </script>
        @else
        <p class="text-center text-gray-400 text-xs py-4">Pilih kelas terlebih dahulu untuk menampilkan daftar siswa.</p>
        @endif
    </div>
</div>
@endsection

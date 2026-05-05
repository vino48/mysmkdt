@extends('layouts.app')

@section('title', 'Export Jadwal')
@section('page-title', 'Export Jadwal Pelajaran')

@section('content')
<div class="space-y-6">
    <div>
        <h2 class="text-xl font-bold text-gray-800">Export Jadwal Pelajaran</h2>
        <p class="text-sm text-gray-500">Export jadwal dalam berbagai format (Excel, PDF per kelas, PDF per guru, PDF besar)</p>
    </div>

    {{-- Filter --}}
    <div class="bg-white rounded-lg shadow p-4">
        <div class="flex items-center gap-4">
            <label class="text-sm font-medium text-gray-700">Tahun Ajaran:</label>
            <select id="academicYearSelect" class="rounded-lg border-gray-300 text-sm">
                @foreach($academicYears as $ay)
                    <option value="{{ $ay->id }}" {{ $academicYearId == $ay->id ? 'selected' : '' }}>
                        {{ $ay->tahun_ajaran }} - Semester {{ $ay->semester }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    {{-- Export Options --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        {{-- Excel Export --}}
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-800">Export Excel (Matrix)</h3>
                    <p class="text-xs text-gray-500">Format: HARI × JAM × KELAS (isi = kode guru)</p>
                </div>
            </div>
            <div class="space-y-3">
                <div>
                    <label class="text-sm text-gray-600">Tingkat:</label>
                    <select id="excelTingkat" class="ml-2 rounded-lg border-gray-300 text-sm">
                        <option value="">Semua Tingkat</option>
                        <option value="10">Kelas X</option>
                        <option value="11">Kelas XI</option>
                        <option value="12">Kelas XII</option>
                    </select>
                </div>
                <button onclick="exportExcel()" class="w-full px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 transition">
                    📊 Download Excel
                </button>
            </div>
        </div>

        {{-- PDF per Kelas --}}
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-800">PDF per Kelas</h3>
                    <p class="text-xs text-gray-500">Jadwal 1 kelas (untuk ditempel di ruang kelas)</p>
                </div>
            </div>
            <div class="space-y-3">
                <div>
                    <label class="text-sm text-gray-600">Pilih Kelas:</label>
                    <select id="pdfKelas" class="ml-2 rounded-lg border-gray-300 text-sm w-full mt-1">
                        <option value="">-- Pilih Kelas --</option>
                        @php
                            $classes = \App\Models\ClassRoom::where('is_active', true)->orderBy('tingkat')->orderBy('nama_kelas')->get();
                        @endphp
                        @foreach($classes->groupBy('tingkat') as $tingkat => $kelasGroup)
                            <optgroup label="Kelas {{ $tingkat == 10 ? 'X' : ($tingkat == 11 ? 'XI' : 'XII') }}">
                                @foreach($kelasGroup as $kelas)
                                    <option value="{{ $kelas->id }}">{{ $kelas->nama_kelas }}</option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                </div>
                <button onclick="exportPdfKelas()" class="w-full px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition">
                    📄 Cetak PDF Kelas
                </button>
            </div>
        </div>

        {{-- PDF per Guru --}}
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-800">PDF per Guru</h3>
                    <p class="text-xs text-gray-500">Jadwal mengajar 1 guru</p>
                </div>
            </div>
            <div class="space-y-3">
                <div>
                    <label class="text-sm text-gray-600">Pilih Guru:</label>
                    <select id="pdfGuru" class="ml-2 rounded-lg border-gray-300 text-sm w-full mt-1">
                        <option value="">-- Pilih Guru --</option>
                        @php
                            $teachers = \App\Models\User::whereNotNull('kode_guru')->orderBy('nama_lengkap')->get();
                        @endphp
                        @foreach($teachers as $teacher)
                            <option value="{{ $teacher->id }}">{{ $teacher->kode_guru }} - {{ $teacher->nama_lengkap }}</option>
                        @endforeach
                    </select>
                </div>
                <button onclick="exportPdfGuru()" class="w-full px-4 py-2 bg-purple-600 text-white text-sm font-medium rounded-lg hover:bg-purple-700 transition">
                    📄 Cetak PDF Guru
                </button>
            </div>
        </div>

        {{-- PDF Full (Besar) --}}
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-800">PDF Jadwal Besar</h3>
                    <p class="text-xs text-gray-500">Jadwal lengkap semua kelas (untuk ditempel di papan)</p>
                </div>
            </div>
            <div class="space-y-3">
                <div>
                    <label class="text-sm text-gray-600">Tingkat:</label>
                    <select id="pdfFullTingkat" class="ml-2 rounded-lg border-gray-300 text-sm">
                        <option value="">Semua Tingkat</option>
                        <option value="10">Kelas X</option>
                        <option value="11">Kelas XI</option>
                        <option value="12">Kelas XII</option>
                    </select>
                </div>
                <button onclick="exportPdfFull()" class="w-full px-4 py-2 bg-orange-600 text-white text-sm font-medium rounded-lg hover:bg-orange-700 transition">
                    📄 Cetak PDF Besar
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function getAcademicYearId() { return document.getElementById('academicYearSelect').value; }

function exportExcel() {
    const tingkat = document.getElementById('excelTingkat').value;
    const url = `{{ route('akademik.schedule-export.excel') }}?academic_year_id=${getAcademicYearId()}&tingkat=${tingkat}`;
    window.location.href = url;
}

function exportPdfKelas() {
    const classId = document.getElementById('pdfKelas').value;
    if (!classId) { alert('Pilih kelas terlebih dahulu'); return; }
    const url = `{{ route('akademik.schedule-export.pdf-kelas') }}?academic_year_id=${getAcademicYearId()}&class_id=${classId}`;
    window.open(url, '_blank');
}

function exportPdfGuru() {
    const teacherId = document.getElementById('pdfGuru').value;
    if (!teacherId) { alert('Pilih guru terlebih dahulu'); return; }
    const url = `{{ route('akademik.schedule-export.pdf-guru') }}?academic_year_id=${getAcademicYearId()}&teacher_id=${teacherId}`;
    window.open(url, '_blank');
}

function exportPdfFull() {
    const tingkat = document.getElementById('pdfFullTingkat').value;
    const url = `{{ route('akademik.schedule-export.pdf-full') }}?academic_year_id=${getAcademicYearId()}&tingkat=${tingkat}`;
    window.open(url, '_blank');
}
</script>
@endpush
@endsection

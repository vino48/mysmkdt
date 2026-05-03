@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
            <span class="material-symbols-outlined text-brand-primary">assignment_ind</span>
            Kartu Ujian Siswa
        </h1>
        <p class="text-sm text-gray-500 mt-1">Generate kartu ujian per kelas untuk PTS, PAS, PAT, USBN</p>
    </div>

    <!-- Config Form -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-sm font-bold text-gray-800 mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined !text-lg text-brand-primary">settings</span> Konfigurasi Cetak
        </h3>
        <form method="GET" action="{{ route('kartu-ujian.cetak') }}" id="cetakForm" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Kelas <span class="text-red-500">*</span></label>
                    <select name="class_id" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs" required onchange="document.getElementById('previewForm').submit()">
                        <option value="">— Pilih Kelas —</option>
                        @foreach($classes as $kelas)
                        <option value="{{ $kelas->id }}" {{ $selectedClass == $kelas->id ? 'selected' : '' }}>
                            {{ $kelas->nama_kelas }} — {{ $kelas->competencySkill?->nama ?? '' }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Jenis Ujian <span class="text-red-500">*</span></label>
                    <select name="jenis_ujian" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs" required>
                        @foreach(['PTS' => 'Penilaian Tengah Semester', 'PAS' => 'Penilaian Akhir Semester', 'PAT' => 'Penilaian Akhir Tahun', 'USBN' => 'Ujian Sekolah Berstandar Nasional', 'US' => 'Ujian Sekolah'] as $kode => $nama)
                        <option value="{{ $kode }}" {{ $jenisUjian === $kode ? 'selected' : '' }}>{{ $kode }} — {{ $nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Tahun Ajaran <span class="text-red-500">*</span></label>
                    <input type="text" name="tahun_ajaran" value="{{ date('Y') . '/' . (date('Y')+1) }}" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs" required>
                </div>
                <div>
                    <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs">
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs">
                </div>
            </div>
            @if($selectedClass && $students->count() > 0)
            <button type="submit" class="px-6 py-2.5 bg-red-600 text-white rounded-lg text-xs font-bold hover:bg-red-700 flex items-center gap-2">
                <span class="material-symbols-outlined !text-sm">print</span> Cetak {{ $students->count() }} Kartu Ujian (PDF)
            </button>
            @endif
        </form>

        <!-- Hidden form for preview -->
        <form method="GET" id="previewForm" class="hidden">
            <input type="hidden" name="class_id" id="previewClassId">
            <input type="hidden" name="jenis_ujian" value="{{ $jenisUjian }}">
        </form>
    </div>

    <!-- Preview Students -->
    @if($students->count() > 0)
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-5 py-3 border-b border-gray-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-gray-800">Daftar Siswa ({{ $students->count() }} peserta)</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-4 py-2 font-semibold text-gray-600 text-[10px]">No</th>
                        <th class="text-left px-4 py-2 font-semibold text-gray-600 text-[10px]">NIS</th>
                        <th class="text-left px-4 py-2 font-semibold text-gray-600 text-[10px]">NISN</th>
                        <th class="text-left px-4 py-2 font-semibold text-gray-600 text-[10px]">Nama Lengkap</th>
                        <th class="text-center px-4 py-2 font-semibold text-gray-600 text-[10px]">L/P</th>
                        <th class="text-left px-4 py-2 font-semibold text-gray-600 text-[10px]">Kelas</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($students as $i => $siswa)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2 text-gray-500">{{ $i + 1 }}</td>
                        <td class="px-4 py-2 font-mono font-semibold text-brand-primary">{{ $siswa->nis }}</td>
                        <td class="px-4 py-2 font-mono text-gray-600">{{ $siswa->nisn ?? '-' }}</td>
                        <td class="px-4 py-2 font-semibold text-gray-800">{{ $siswa->nama_lengkap }}</td>
                        <td class="px-4 py-2 text-center">{{ $siswa->jenis_kelamin }}</td>
                        <td class="px-4 py-2 text-gray-600">{{ $siswa->classRoom?->nama_kelas ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>

@push('scripts')
<script>
document.querySelector('select[name="class_id"]')?.addEventListener('change', function() {
    document.getElementById('previewClassId').value = this.value;
    if (this.value) document.getElementById('previewForm').submit();
});
</script>
@endpush
@endsection

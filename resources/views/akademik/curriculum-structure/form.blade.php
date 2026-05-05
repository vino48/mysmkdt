@extends('layouts.app')

@section('title', isset($curriculumStructure) ? 'Edit Struktur Kurikulum' : 'Tambah Struktur Kurikulum')
@section('page-title', isset($curriculumStructure) ? 'Edit Struktur Kurikulum' : 'Tambah Struktur Kurikulum')

@section('content')
<div class="space-y-6">
    {{-- Breadcrumb --}}
    <nav class="text-sm text-gray-500">
        <a href="{{ route('akademik.curriculum-structure.index') }}" class="hover:text-blue-600">Struktur Kurikulum</a>
        <span class="mx-2">/</span>
        <span class="text-gray-800">{{ isset($curriculumStructure) ? 'Edit' : 'Tambah' }}</span>
    </nav>

    {{-- Form Struktur --}}
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Data Struktur Kurikulum</h3>
        
        <form method="POST" 
              action="{{ isset($curriculumStructure) ? route('akademik.curriculum-structure.update', $curriculumStructure) : route('akademik.curriculum-structure.store') }}">
            @csrf
            @if(isset($curriculumStructure)) @method('PUT') @endif

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                {{-- Tahun Ajaran --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tahun Ajaran *</label>
                    <select name="academic_year_id" required class="w-full rounded-lg border-gray-300 text-sm" {{ isset($curriculumStructure) ? 'disabled' : '' }}>
                        @foreach($academicYears as $ay)
                            <option value="{{ $ay->id }}" {{ old('academic_year_id', $curriculumStructure->academic_year_id ?? '') == $ay->id ? 'selected' : '' }}>
                                {{ $ay->tahun_ajaran }} - Semester {{ $ay->semester }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Nama Struktur --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Struktur *</label>
                    <input type="text" name="nama_struktur" required
                           value="{{ old('nama_struktur', $curriculumStructure->nama_struktur ?? '') }}"
                           placeholder="Contoh: Struktur Kurikulum Kelas X 2025/2026"
                           class="w-full rounded-lg border-gray-300 text-sm">
                </div>

                {{-- Tingkat --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tingkat Kelas *</label>
                    <select name="tingkat" required class="w-full rounded-lg border-gray-300 text-sm">
                        <option value="10" {{ old('tingkat', $curriculumStructure->tingkat ?? '') == 10 ? 'selected' : '' }}>Kelas X</option>
                        <option value="11" {{ old('tingkat', $curriculumStructure->tingkat ?? '') == 11 ? 'selected' : '' }}>Kelas XI</option>
                        <option value="12" {{ old('tingkat', $curriculumStructure->tingkat ?? '') == 12 ? 'selected' : '' }}>Kelas XII</option>
                    </select>
                </div>

                {{-- Konsentrasi (opsional) --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Konsentrasi Keahlian</label>
                    <select name="competency_skill_id" class="w-full rounded-lg border-gray-300 text-sm">
                        <option value="">-- Semua Konsentrasi --</option>
                        @foreach($competencySkills as $cs)
                            <option value="{{ $cs->id }}" {{ old('competency_skill_id', $curriculumStructure->competency_skill_id ?? '') == $cs->id ? 'selected' : '' }}>
                                {{ $cs->nama_kompetensi }}
                            </option>
                        @endforeach
                    </select>
                    <p class="text-xs text-gray-500 mt-1">Kosongkan jika berlaku untuk semua konsentrasi</p>
                </div>

                {{-- Minggu Efektif --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Minggu Efektif/Tahun *</label>
                    <input type="number" name="minggu_efektif_per_tahun" required min="1" max="52"
                           value="{{ old('minggu_efektif_per_tahun', $curriculumStructure->minggu_efektif_per_tahun ?? 36) }}"
                           class="w-full rounded-lg border-gray-300 text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Minggu Efektif/Semester *</label>
                    <input type="number" name="minggu_efektif_per_semester" required min="1" max="26"
                           value="{{ old('minggu_efektif_per_semester', $curriculumStructure->minggu_efektif_per_semester ?? 18) }}"
                           class="w-full rounded-lg border-gray-300 text-sm">
                </div>

                {{-- JP & Durasi --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">JP per Hari *</label>
                    <input type="number" name="jp_per_hari" required min="1" max="12"
                           value="{{ old('jp_per_hari', $curriculumStructure->jp_per_hari ?? 8) }}"
                           class="w-full rounded-lg border-gray-300 text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Durasi JP (menit) *</label>
                    <input type="number" name="durasi_jp_menit" required min="30" max="60"
                           value="{{ old('durasi_jp_menit', $curriculumStructure->durasi_jp_menit ?? 40) }}"
                           class="w-full rounded-lg border-gray-300 text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Hari Belajar/Minggu *</label>
                    <input type="number" name="hari_belajar_per_minggu" required min="5" max="7"
                           value="{{ old('hari_belajar_per_minggu', $curriculumStructure->hari_belajar_per_minggu ?? 6) }}"
                           class="w-full rounded-lg border-gray-300 text-sm">
                </div>

                {{-- P5 --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">JP P5/Tahun</label>
                    <input type="number" name="total_jp_p5_per_tahun" min="0"
                           value="{{ old('total_jp_p5_per_tahun', $curriculumStructure->total_jp_p5_per_tahun ?? 0) }}"
                           class="w-full rounded-lg border-gray-300 text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">JP P5/Minggu</label>
                    <input type="number" name="total_jp_p5_per_minggu" min="0"
                           value="{{ old('total_jp_p5_per_minggu', $curriculumStructure->total_jp_p5_per_minggu ?? 0) }}"
                           class="w-full rounded-lg border-gray-300 text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tipe Jadwal P5</label>
                    <select name="p5_schedule_type" class="w-full rounded-lg border-gray-300 text-sm">
                        <option value="separate" {{ old('p5_schedule_type', $curriculumStructure->p5_schedule_type ?? '') == 'separate' ? 'selected' : '' }}>Jadwal Terpisah</option>
                        <option value="integrated" {{ old('p5_schedule_type', $curriculumStructure->p5_schedule_type ?? '') == 'integrated' ? 'selected' : '' }}>Terintegrasi</option>
                        <option value="block" {{ old('p5_schedule_type', $curriculumStructure->p5_schedule_type ?? '') == 'block' ? 'selected' : '' }}>Blok</option>
                    </select>
                </div>
            </div>

            {{-- PKL Section --}}
            <div class="mt-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                <div class="flex items-center gap-3 mb-3">
                    <input type="checkbox" name="has_pkl" id="has_pkl" value="1"
                           {{ old('has_pkl', $curriculumStructure->has_pkl ?? false) ? 'checked' : '' }}
                           class="rounded border-gray-300 text-yellow-600 focus:ring-yellow-500"
                           onchange="togglePkl()">
                    <label for="has_pkl" class="text-sm font-medium text-yellow-800">Tingkat ini memiliki PKL</label>
                </div>
                <div id="pklFields" class="{{ old('has_pkl', $curriculumStructure->has_pkl ?? false) ? '' : 'hidden' }} grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">PKL di Semester</label>
                        <select name="pkl_semester" class="w-full rounded-lg border-gray-300 text-sm">
                            <option value="1" {{ old('pkl_semester', $curriculumStructure->pkl_semester ?? '') == 1 ? 'selected' : '' }}>Semester 1</option>
                            <option value="2" {{ old('pkl_semester', $curriculumStructure->pkl_semester ?? 2) == 2 ? 'selected' : '' }}>Semester 2</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Durasi PKL (minggu)</label>
                        <input type="number" name="pkl_minggu" min="1" max="36"
                               value="{{ old('pkl_minggu', $curriculumStructure->pkl_minggu ?? 18) }}"
                               class="w-full rounded-lg border-gray-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">JP PKL/Minggu</label>
                        <input type="number" name="pkl_jp_per_minggu" min="1" max="60"
                               value="{{ old('pkl_jp_per_minggu', $curriculumStructure->pkl_jp_per_minggu ?? 46) }}"
                               class="w-full rounded-lg border-gray-300 text-sm">
                    </div>
                </div>
            </div>

            {{-- Catatan --}}
            <div class="mt-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Catatan</label>
                <textarea name="catatan" rows="2" class="w-full rounded-lg border-gray-300 text-sm"
                          placeholder="Catatan tambahan...">{{ old('catatan', $curriculumStructure->catatan ?? '') }}</textarea>
            </div>

            {{-- Submit --}}
            <div class="flex justify-end gap-3 mt-6">
                <a href="{{ route('akademik.curriculum-structure.index') }}" class="px-4 py-2 text-sm text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">Batal</a>
                <button type="submit" class="px-6 py-2 text-sm text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                    {{ isset($curriculumStructure) ? 'Simpan Perubahan' : 'Buat Struktur' }}
                </button>
            </div>
        </form>
    </div>

    {{-- Daftar Mata Pelajaran (hanya saat edit) --}}
    @if(isset($curriculumStructure))
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Mata Pelajaran dalam Struktur</h3>
                <button onclick="openAddSubjectModal()" 
                        class="inline-flex items-center px-3 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah Mapel
                </button>
            </div>

            @if(isset($subjectsByKelompok) && $subjectsByKelompok->count() > 0)
                @foreach($subjectsByKelompok as $kelompok => $subjects)
                    <div class="mb-4">
                        <h4 class="font-medium text-gray-700 mb-2 px-3 py-1 bg-gray-100 rounded">
                            {{ $kelompok == 'A' ? 'Kelompok A (Umum)' : ($kelompok == 'B' ? 'Kelompok B (Kejuruan)' : 'Muatan Lokal / Lainnya') }}
                        </h4>
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="text-gray-500">
                                    <th class="px-3 py-2 text-left">Mata Pelajaran</th>
                                    <th class="px-3 py-2 text-center">Kategori</th>
                                    <th class="px-3 py-2 text-center">JP/Minggu</th>
                                    <th class="px-3 py-2 text-center">JP/Tahun</th>
                                    <th class="px-3 py-2 text-center">Max Berturut</th>
                                    <th class="px-3 py-2 text-center">Semester</th>
                                    <th class="px-3 py-2 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @foreach($subjects->sortBy('urutan') as $cs)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-3 py-2 font-medium">{{ $cs->subject->nama_mapel ?? '-' }}</td>
                                        <td class="px-3 py-2 text-center text-xs">{{ $cs->kategori_label }}</td>
                                        <td class="px-3 py-2 text-center font-semibold">{{ $cs->jp_per_minggu }}</td>
                                        <td class="px-3 py-2 text-center">{{ $cs->jp_per_tahun }}</td>
                                        <td class="px-3 py-2 text-center">{{ $cs->max_consecutive_slots }}</td>
                                        <td class="px-3 py-2 text-center text-xs">{{ $cs->semester_berlaku == 'both' ? '1 & 2' : $cs->semester_berlaku }}</td>
                                        <td class="px-3 py-2 text-center">
                                            <form method="POST" action="{{ route('akademik.curriculum-structure.remove-subject', [$curriculumStructure, $cs]) }}"
                                                  onsubmit="return confirm('Hapus mapel ini dari struktur?')" class="inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="text-red-500 hover:text-red-700">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endforeach

                <div class="mt-4 p-3 bg-blue-50 rounded-lg">
                    <p class="text-sm font-medium text-blue-800">
                        Total: {{ $curriculumStructure->subjects->sum('jp_per_minggu') }} JP/Minggu | 
                        {{ $curriculumStructure->subjects->sum('jp_per_tahun') }} JP/Tahun
                    </p>
                </div>
            @else
                <p class="text-sm text-gray-500 italic">Belum ada mata pelajaran. Klik "Tambah Mapel" untuk menambahkan.</p>
            @endif
        </div>

        {{-- Modal Tambah Mapel --}}
        <div id="addSubjectModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
            <div class="bg-white rounded-lg shadow-xl p-6 w-full max-w-lg max-h-[90vh] overflow-y-auto">
                <h3 class="text-lg font-semibold mb-4">Tambah Mata Pelajaran</h3>
                <form method="POST" action="{{ route('akademik.curriculum-structure.add-subject', $curriculumStructure) }}">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Mata Pelajaran *</label>
                            <select name="subject_id" required class="w-full rounded-lg border-gray-300 text-sm">
                                <option value="">-- Pilih Mapel --</option>
                                @foreach($subjects as $s)
                                    <option value="{{ $s->id }}">{{ $s->kode_mapel }} - {{ $s->nama_mapel }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Kelompok *</label>
                                <select name="kelompok" required class="w-full rounded-lg border-gray-300 text-sm" onchange="updateMaxConsecutive(this.value)">
                                    <option value="A">A (Umum)</option>
                                    <option value="B">B (Kejuruan)</option>
                                    <option value="C">C (Muatan Lokal)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Kategori *</label>
                                <select name="kategori" required class="w-full rounded-lg border-gray-300 text-sm" id="kategoriSelect">
                                    <optgroup label="Kelompok A (Umum)">
                                        <option value="agama">Pendidikan Agama</option>
                                        <option value="pancasila">Pendidikan Pancasila</option>
                                        <option value="bahasa_indonesia">Bahasa Indonesia</option>
                                        <option value="matematika">Matematika</option>
                                        <option value="bahasa_inggris">Bahasa Inggris</option>
                                        <option value="informatika">Informatika</option>
                                        <option value="seni">Seni Budaya</option>
                                        <option value="pjok">PJOK</option>
                                        <option value="ipas">Projek IPAS</option>
                                    </optgroup>
                                    <optgroup label="Kelompok B (Kejuruan)">
                                        <option value="dasar_program">Dasar-Dasar Program Keahlian</option>
                                        <option value="konsentrasi">Konsentrasi Keahlian</option>
                                        <option value="projek_kreatif">Projek Kreatif & Kewirausahaan</option>
                                        <option value="pkl">Praktik Kerja Lapangan</option>
                                        <option value="pilihan">Mata Pelajaran Pilihan</option>
                                    </optgroup>
                                    <optgroup label="Lainnya">
                                        <option value="muatan_lokal">Muatan Lokal</option>
                                    </optgroup>
                                </select>
                            </div>
                        </div>
                        <div class="grid grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">JP/Minggu *</label>
                                <input type="number" name="jp_per_minggu" required min="1" max="20" value="2"
                                       class="w-full rounded-lg border-gray-300 text-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Min Berturut</label>
                                <input type="number" name="min_consecutive_slots" required min="1" max="8" value="1"
                                       class="w-full rounded-lg border-gray-300 text-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Max Berturut</label>
                                <input type="number" name="max_consecutive_slots" required min="1" max="8" value="2" id="maxConsecutive"
                                       class="w-full rounded-lg border-gray-300 text-sm">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Semester Berlaku</label>
                            <select name="semester_berlaku" class="w-full rounded-lg border-gray-300 text-sm">
                                <option value="both">Semester 1 & 2</option>
                                <option value="1">Semester 1 saja</option>
                                <option value="2">Semester 2 saja</option>
                            </select>
                        </div>
                        <div class="flex gap-4">
                            <label class="flex items-center gap-2">
                                <input type="checkbox" name="is_muatan_lokal" value="1" class="rounded border-gray-300">
                                <span class="text-sm">Muatan Lokal</span>
                            </label>
                            <label class="flex items-center gap-2">
                                <input type="checkbox" name="is_pilihan" value="1" class="rounded border-gray-300">
                                <span class="text-sm">Mata Pelajaran Pilihan</span>
                            </label>
                        </div>
                    </div>
                    <div class="flex justify-end gap-3 mt-6">
                        <button type="button" onclick="closeAddSubjectModal()" class="px-4 py-2 text-sm text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">Batal</button>
                        <button type="submit" class="px-4 py-2 text-sm text-white bg-blue-600 rounded-lg hover:bg-blue-700">Tambahkan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>

@push('scripts')
<script>
function togglePkl() {
    document.getElementById('pklFields').classList.toggle('hidden');
}
function openAddSubjectModal() { document.getElementById('addSubjectModal').classList.remove('hidden'); }
function closeAddSubjectModal() { document.getElementById('addSubjectModal').classList.add('hidden'); }
function updateMaxConsecutive(kelompok) {
    const maxInput = document.getElementById('maxConsecutive');
    maxInput.value = kelompok === 'B' ? 4 : 2;
}
</script>
@endpush
@endsection

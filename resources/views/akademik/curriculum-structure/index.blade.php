@extends('layouts.app')

@section('title', 'Struktur Kurikulum')
@section('page-title', 'Struktur Kurikulum')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Struktur Kurikulum</h2>
            <p class="text-sm text-gray-500">Master data acuan alokasi JP per tahun berdasarkan struktur kurikulum resmi</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('akademik.curriculum-structure.create') }}" 
               class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Struktur
            </a>
            <button onclick="openCopyModal()" 
                    class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 transition">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                </svg>
                Salin dari TA Lain
            </button>
        </div>
    </div>

    {{-- Filter Tahun Ajaran --}}
    <div class="bg-white rounded-lg shadow p-4">
        <form method="GET" class="flex items-center gap-4">
            <label class="text-sm font-medium text-gray-700">Tahun Ajaran:</label>
            <select name="academic_year_id" onchange="this.form.submit()" 
                    class="rounded-lg border-gray-300 text-sm focus:ring-blue-500 focus:border-blue-500">
                @foreach($academicYears as $ay)
                    <option value="{{ $ay->id }}" {{ $academicYearId == $ay->id ? 'selected' : '' }}>
                        {{ $ay->tahun_ajaran }} - Semester {{ $ay->semester }}
                    </option>
                @endforeach
            </select>
        </form>
    </div>

    {{-- Daftar Struktur per Tingkat --}}
    @forelse($structures->groupBy('tingkat') as $tingkat => $structureGroup)
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-3">
                <h3 class="text-lg font-semibold text-white">
                    Kelas {{ $tingkat == 10 ? 'X' : ($tingkat == 11 ? 'XI' : ($tingkat == 12 ? 'XII' : 'XIII')) }}
                </h3>
            </div>
            
            <div class="p-6">
                @foreach($structureGroup as $structure)
                    <div class="mb-6 last:mb-0 border rounded-lg p-4 {{ $structure->is_active ? 'border-green-200 bg-green-50' : 'border-gray-200' }}">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h4 class="font-semibold text-gray-800">{{ $structure->nama_struktur }}</h4>
                                <p class="text-sm text-gray-500">
                                    {{ $structure->konsentrasi_label }} | 
                                    {{ $structure->minggu_efektif_per_tahun }} minggu/tahun |
                                    {{ $structure->durasi_jp_menit }} menit/JP |
                                    {{ $structure->hari_belajar_per_minggu }} hari/minggu
                                </p>
                            </div>
                            <div class="flex gap-2">
                                <a href="{{ route('akademik.curriculum-structure.edit', $structure) }}" 
                                   class="text-blue-600 hover:text-blue-800 text-sm font-medium">Edit</a>
                                <form method="POST" action="{{ route('akademik.curriculum-structure.destroy', $structure) }}" 
                                      onsubmit="return confirm('Yakin hapus?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-medium">Hapus</button>
                                </form>
                            </div>
                        </div>

                        {{-- Summary --}}
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
                            <div class="bg-blue-50 rounded-lg p-3 text-center">
                                <p class="text-xs text-blue-600 font-medium">Intrakurikuler/Minggu</p>
                                <p class="text-xl font-bold text-blue-800">{{ $structure->total_jp_intrakurikuler_per_minggu }} JP</p>
                            </div>
                            <div class="bg-purple-50 rounded-lg p-3 text-center">
                                <p class="text-xs text-purple-600 font-medium">P5/Minggu</p>
                                <p class="text-xl font-bold text-purple-800">{{ $structure->total_jp_p5_per_minggu }} JP</p>
                            </div>
                            <div class="bg-green-50 rounded-lg p-3 text-center">
                                <p class="text-xs text-green-600 font-medium">Total/Minggu</p>
                                <p class="text-xl font-bold text-green-800">{{ $structure->total_jp_per_minggu }} JP</p>
                            </div>
                            <div class="bg-orange-50 rounded-lg p-3 text-center">
                                <p class="text-xs text-orange-600 font-medium">Total/Tahun</p>
                                <p class="text-xl font-bold text-orange-800">{{ $structure->total_jp_per_tahun }} JP</p>
                            </div>
                        </div>

                        {{-- Subjects Table --}}
                        @if($structure->subjects->count() > 0)
                            <div class="overflow-x-auto">
                                <table class="min-w-full text-sm">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-3 py-2 text-left font-medium text-gray-600">No</th>
                                            <th class="px-3 py-2 text-left font-medium text-gray-600">Mata Pelajaran</th>
                                            <th class="px-3 py-2 text-center font-medium text-gray-600">Kelompok</th>
                                            <th class="px-3 py-2 text-center font-medium text-gray-600">JP/Minggu</th>
                                            <th class="px-3 py-2 text-center font-medium text-gray-600">JP/Tahun</th>
                                            <th class="px-3 py-2 text-center font-medium text-gray-600">Max Berturut</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100">
                                        @foreach($structure->subjects->sortBy('urutan')->groupBy('kelompok') as $kelompok => $subjects)
                                            <tr class="bg-gray-100">
                                                <td colspan="6" class="px-3 py-2 font-semibold text-gray-700">
                                                    {{ $kelompok == 'A' ? 'Kelompok A (Umum)' : ($kelompok == 'B' ? 'Kelompok B (Kejuruan)' : 'Muatan Lokal') }}
                                                </td>
                                            </tr>
                                            @foreach($subjects as $idx => $cs)
                                                <tr class="hover:bg-gray-50">
                                                    <td class="px-3 py-2 text-gray-500">{{ $idx + 1 }}</td>
                                                    <td class="px-3 py-2">
                                                        {{ $cs->subject->nama_mapel ?? '-' }}
                                                        @if($cs->is_pilihan)
                                                            <span class="ml-1 px-1.5 py-0.5 text-xs bg-yellow-100 text-yellow-700 rounded">Pilihan</span>
                                                        @endif
                                                        @if($cs->is_muatan_lokal)
                                                            <span class="ml-1 px-1.5 py-0.5 text-xs bg-purple-100 text-purple-700 rounded">Mulok</span>
                                                        @endif
                                                    </td>
                                                    <td class="px-3 py-2 text-center">
                                                        <span class="px-2 py-0.5 text-xs rounded-full {{ $kelompok == 'A' ? 'bg-blue-100 text-blue-700' : 'bg-orange-100 text-orange-700' }}">
                                                            {{ $kelompok }}
                                                        </span>
                                                    </td>
                                                    <td class="px-3 py-2 text-center font-medium">{{ $cs->jp_per_minggu }}</td>
                                                    <td class="px-3 py-2 text-center">{{ $cs->jp_per_tahun }}</td>
                                                    <td class="px-3 py-2 text-center">{{ $cs->max_consecutive_slots }} JP</td>
                                                </tr>
                                            @endforeach
                                        @endforeach
                                    </tbody>
                                    <tfoot class="bg-gray-50 font-semibold">
                                        <tr>
                                            <td colspan="3" class="px-3 py-2 text-right">Total:</td>
                                            <td class="px-3 py-2 text-center">{{ $structure->subjects->sum('jp_per_minggu') }}</td>
                                            <td class="px-3 py-2 text-center">{{ $structure->subjects->sum('jp_per_tahun') }}</td>
                                            <td></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        @else
                            <p class="text-sm text-gray-500 italic">Belum ada mata pelajaran. <a href="{{ route('akademik.curriculum-structure.edit', $structure) }}" class="text-blue-600 hover:underline">Tambahkan sekarang →</a></p>
                        @endif

                        {{-- PKL Info --}}
                        @if($structure->has_pkl)
                            <div class="mt-4 p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                                <p class="text-sm font-medium text-yellow-800">
                                    📋 PKL: Semester {{ $structure->pkl_semester }} | {{ $structure->pkl_minggu }} minggu | {{ $structure->pkl_jp_per_minggu }} JP/minggu
                                </p>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @empty
        <div class="bg-white rounded-lg shadow p-12 text-center">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada struktur kurikulum</h3>
            <p class="mt-1 text-sm text-gray-500">Mulai dengan membuat struktur kurikulum untuk tahun ajaran ini.</p>
            <div class="mt-6">
                <a href="{{ route('akademik.curriculum-structure.create') }}" 
                   class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700">
                    Tambah Struktur Kurikulum
                </a>
            </div>
        </div>
    @endforelse
</div>

{{-- Modal Copy --}}
<div id="copyModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
    <div class="bg-white rounded-lg shadow-xl p-6 w-full max-w-md">
        <h3 class="text-lg font-semibold mb-4">Salin Struktur dari Tahun Ajaran Lain</h3>
        <form method="POST" action="{{ route('akademik.curriculum-structure.copy') }}">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Dari Tahun Ajaran:</label>
                    <select name="source_academic_year_id" required class="w-full rounded-lg border-gray-300 text-sm">
                        @foreach($academicYears as $ay)
                            @if($ay->id != $academicYearId)
                                <option value="{{ $ay->id }}">{{ $ay->tahun_ajaran }} - Semester {{ $ay->semester }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Ke Tahun Ajaran:</label>
                    <select name="target_academic_year_id" required class="w-full rounded-lg border-gray-300 text-sm">
                        <option value="{{ $academicYearId }}">
                            {{ $academicYears->firstWhere('id', $academicYearId)?->tahun_ajaran }} - Semester {{ $academicYears->firstWhere('id', $academicYearId)?->semester }}
                        </option>
                    </select>
                </div>
            </div>
            <div class="flex justify-end gap-3 mt-6">
                <button type="button" onclick="closeCopyModal()" class="px-4 py-2 text-sm text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">Batal</button>
                <button type="submit" class="px-4 py-2 text-sm text-white bg-green-600 rounded-lg hover:bg-green-700">Salin</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function openCopyModal() { document.getElementById('copyModal').classList.remove('hidden'); }
function closeCopyModal() { document.getElementById('copyModal').classList.add('hidden'); }
</script>
@endpush
@endsection

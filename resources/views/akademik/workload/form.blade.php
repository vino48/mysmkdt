@extends('layouts.app')

@section('title', isset($allocation) ? 'Edit Alokasi Jam Mengajar' : 'Tambah Alokasi Jam Mengajar')

@section('content')
<div class="p-6 max-w-4xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center gap-4">
        <a href="{{ route('akademik.workload.index') }}" class="p-2 hover:bg-gray-100 rounded-lg transition-colors">
            <span class="material-symbols-outlined text-gray-600">arrow_back</span>
        </a>
        <div>
            <h2 class="text-2xl font-bold text-gray-900">{{ isset($allocation) ? 'Edit' : 'Tambah' }} Alokasi Jam Mengajar</h2>
            <p class="text-sm text-gray-500 mt-1">Isi form di bawah untuk {{ isset($allocation) ? 'mengubah' : 'menambahkan' }} alokasi jam mengajar</p>
        </div>
    </div>

    <!-- Form -->
    <form action="{{ isset($allocation) ? route('akademik.workload.update', $allocation->id) : route('akademik.workload.store') }}" method="POST" class="space-y-6">
        @csrf
        @if(isset($allocation))
            @method('PUT')
        @endif

        <!-- Basic Info Card -->
        <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-5">
            <div class="flex items-center gap-3 pb-4 border-b border-gray-200">
                <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-brand-primary">info</span>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Informasi Dasar</h3>
                    <p class="text-xs text-gray-500">Data tahun akademik dan periode</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Tahun Akademik <span class="text-red-500">*</span>
                    </label>
                    <select name="academic_year_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent @error('academic_year_id') border-red-500 @enderror">
                        <option value="">Pilih Tahun Akademik</option>
                        @foreach($academicYears as $year)
                            <option value="{{ $year->id }}" {{ (old('academic_year_id', $allocation->academic_year_id ?? '') == $year->id) ? 'selected' : '' }}>
                                {{ $year->tahun_ajaran }} - Semester {{ $year->semester }}
                            </option>
                        @endforeach
                    </select>
                    @error('academic_year_id')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Semester <span class="text-red-500">*</span>
                    </label>
                    <select name="semester" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent @error('semester') border-red-500 @enderror">
                        <option value="">Pilih Semester</option>
                        <option value="1" {{ old('semester', $allocation->semester ?? '') == '1' ? 'selected' : '' }}>Semester 1</option>
                        <option value="2" {{ old('semester', $allocation->semester ?? '') == '2' ? 'selected' : '' }}>Semester 2</option>
                    </select>
                    @error('semester')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Teaching Assignment Card -->
        <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-5">
            <div class="flex items-center gap-3 pb-4 border-b border-gray-200">
                <div class="w-10 h-10 bg-purple-50 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-purple-600">school</span>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Penugasan Mengajar</h3>
                    <p class="text-xs text-gray-500">Guru, mata pelajaran, dan kelas</p>
                </div>
            </div>

            <div class="space-y-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Guru <span class="text-red-500">*</span>
                    </label>
                    <select name="teacher_id" id="teacherSelect" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent @error('teacher_id') border-red-500 @enderror">
                        <option value="">Pilih Guru</option>
                        @foreach($teachers as $teacher)
                            <option value="{{ $teacher->id }}" {{ (old('teacher_id', $allocation->teacher_id ?? '') == $teacher->id) ? 'selected' : '' }}>
                                {{ $teacher->name }} - {{ $teacher->nip ?? 'Tanpa NIP' }}
                            </option>
                        @endforeach
                    </select>
                    @error('teacher_id')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Mata Pelajaran <span class="text-red-500">*</span>
                        </label>
                        <select name="subject_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent @error('subject_id') border-red-500 @enderror">
                            <option value="">Pilih Mata Pelajaran</option>
                            @foreach($subjects as $subject)
                                <option value="{{ $subject->id }}" {{ (old('subject_id', $allocation->subject_id ?? '') == $subject->id) ? 'selected' : '' }}>
                                    {{ $subject->name }} ({{ $subject->code }})
                                </option>
                            @endforeach
                        </select>
                        @error('subject_id')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Kelas <span class="text-red-500">*</span>
                        </label>
                        <select name="class_room_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent @error('class_room_id') border-red-500 @enderror">
                            <option value="">Pilih Kelas</option>
                            @foreach($classRooms as $class)
                                <option value="{{ $class->id }}" {{ (old('class_room_id', $allocation->class_room_id ?? '') == $class->id) ? 'selected' : '' }}>
                                    {{ $class->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('class_room_id')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Jam Per Minggu <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="number" name="hours_per_week" min="1" max="48" required 
                            value="{{ old('hours_per_week', $allocation->hours_per_week ?? '') }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent @error('hours_per_week') border-red-500 @enderror"
                            placeholder="Contoh: 4">
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                            <span class="text-gray-400 text-sm">jam/minggu</span>
                        </div>
                    </div>
                    @error('hours_per_week')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-gray-500 mt-1">Jumlah jam pelajaran per minggu untuk mata pelajaran ini</p>
                </div>
            </div>
        </div>

        <!-- Additional Info Card -->
        <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-5">
            <div class="flex items-center gap-3 pb-4 border-b border-gray-200">
                <div class="w-10 h-10 bg-green-50 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-green-600">description</span>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Informasi Tambahan</h3>
                    <p class="text-xs text-gray-500">Catatan dan keterangan lainnya</p>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Catatan</label>
                <textarea name="notes" rows="4" 
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent @error('notes') border-red-500 @enderror"
                    placeholder="Tambahkan catatan jika diperlukan...">{{ old('notes', $allocation->notes ?? '') }}</textarea>
                @error('notes')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Conflict Warning (if any) -->
        <div id="conflictWarning" class="hidden bg-yellow-50 border border-yellow-200 rounded-xl p-4">
            <div class="flex gap-3">
                <span class="material-symbols-outlined text-yellow-600 text-xl">warning</span>
                <div class="flex-1">
                    <h4 class="text-sm font-semibold text-yellow-800">Potensi Konflik Terdeteksi</h4>
                    <p class="text-xs text-yellow-700 mt-1" id="conflictMessage"></p>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex items-center justify-between pt-4 border-t border-gray-200">
            <a href="{{ route('akademik.workload.index') }}" class="px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg text-sm font-medium transition-colors">
                Batal
            </a>
            <div class="flex gap-2">
                <button type="submit" name="action" value="draft" class="px-6 py-2 bg-gray-600 text-white rounded-lg text-sm font-medium hover:bg-gray-700 transition-colors">
                    Simpan sebagai Draft
                </button>
                <button type="submit" name="action" value="submit" class="px-6 py-2 bg-brand-primary text-white rounded-lg text-sm font-medium hover:bg-blue-800 transition-colors">
                    Simpan & Ajukan
                </button>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
// Real-time conflict detection
const teacherSelect = document.getElementById('teacherSelect');
const subjectSelect = document.querySelector('[name="subject_id"]');
const classSelect = document.querySelector('[name="class_room_id"]');
const conflictWarning = document.getElementById('conflictWarning');
const conflictMessage = document.getElementById('conflictMessage');

function checkConflicts() {
    const teacherId = teacherSelect.value;
    const subjectId = subjectSelect.value;
    const classId = classSelect.value;

    if (!teacherId || !subjectId || !classId) {
        conflictWarning.classList.add('hidden');
        return;
    }

    // Simulate conflict check (replace with actual AJAX call)
    fetch(`/akademik/workload/check-conflict?teacher_id=${teacherId}&subject_id=${subjectId}&class_room_id=${classId}`)
        .then(response => response.json())
        .then(data => {
            if (data.has_conflict) {
                conflictMessage.textContent = data.message;
                conflictWarning.classList.remove('hidden');
            } else {
                conflictWarning.classList.add('hidden');
            }
        })
        .catch(() => {
            conflictWarning.classList.add('hidden');
        });
}

teacherSelect?.addEventListener('change', checkConflicts);
subjectSelect?.addEventListener('change', checkConflicts);
classSelect?.addEventListener('change', checkConflicts);
</script>
@endpush
@endsection

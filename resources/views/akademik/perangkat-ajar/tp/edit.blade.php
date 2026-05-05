@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Edit Tujuan Pembelajaran</h1>
        <p class="text-gray-600 mt-1">Perbarui informasi Tujuan Pembelajaran</p>
    </div>

    <!-- Status Info -->
    @if($objective->status === 'rejected')
    <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
        <div class="flex items-start space-x-3">
            <span class="material-symbols-outlined text-red-600 mt-0.5">error</span>
            <div>
                <h3 class="font-semibold text-red-800">Tujuan Pembelajaran Ditolak</h3>
                <p class="text-red-700 text-sm mt-1">{{ $objective->rejection_note }}</p>
            </div>
        </div>
    </div>
    @endif

    <!-- Form -->
    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('akademik.perangkat-ajar.tp.update', $objective->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Mata Pelajaran -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Mata Pelajaran <span class="text-red-500">*</span>
                    </label>
                    <select name="subject_id" id="subject_id" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-gray-900 bg-white focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('subject_id') border-red-500 @enderror">
                        <option value="" class="text-gray-500">Pilih Mata Pelajaran</option>
                        @foreach($subjects as $subject)
                            <option value="{{ $subject->id }}" class="text-gray-900" {{ (old('subject_id') ?? $objective->subject_id) == $subject->id ? 'selected' : '' }}>
                                {{ $subject->nama_mapel }}
                            </option>
                        @endforeach
                    </select>
                    @error('subject_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tahun Ajaran -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Tahun Ajaran <span class="text-red-500">*</span>
                    </label>
                    <select name="academic_year_id" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-gray-900 bg-white focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('academic_year_id') border-red-500 @enderror">
                        <option value="" class="text-gray-500">Pilih Tahun Ajaran</option>
                        @foreach($academicYears as $year)
                            <option value="{{ $year->id }}" class="text-gray-900" {{ (old('academic_year_id') ?? $objective->academic_year_id) == $year->id ? 'selected' : '' }}>
                                {{ $year->year }} - {{ $year->semester }}
                            </option>
                        @endforeach
                    </select>
                    @error('academic_year_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Capaian Pembelajaran -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Capaian Pembelajaran (CP) <span class="text-red-500">*</span>
                    </label>
                    <select name="learning_achievement_id" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-gray-900 bg-white focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('learning_achievement_id') border-red-500 @enderror">
                        <option value="" class="text-gray-500">Pilih Capaian Pembelajaran</option>
                        @foreach($achievements as $achievement)
                            <option value="{{ $achievement->id }}" class="text-gray-900" {{ (old('learning_achievement_id') ?? $objective->learning_achievement_id) == $achievement->id ? 'selected' : '' }}>
                                {{ $achievement->element }} ({{ $achievement->subject->nama_mapel }} - Fase {{ $achievement->phase }})
                            </option>
                        @endforeach
                    </select>
                    @error('learning_achievement_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Kode TP -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Kode TP <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="code" value="{{ old('code') ?? $objective->code }}" required maxlength="50" placeholder="Contoh: TP.1.1" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('code') border-red-500 @enderror">
                    @error('code')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Deskripsi -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Deskripsi Tujuan Pembelajaran <span class="text-red-500">*</span>
                    </label>
                    <textarea name="description" rows="5" required placeholder="Jelaskan tujuan pembelajaran secara detail..." class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('description') border-red-500 @enderror">{{ old('description') ?? $objective->description }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end space-x-3 mt-6 pt-6 border-t border-gray-200">
                <a href="{{ route('akademik.perangkat-ajar.tp.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-lg hover:from-blue-700 hover:to-blue-800 transition">
                    Update
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

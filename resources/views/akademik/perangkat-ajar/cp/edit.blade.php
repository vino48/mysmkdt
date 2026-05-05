@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    {{-- Header --}}
    <div class="flex items-center gap-4">
        <a href="{{ route('akademik.perangkat-ajar.cp.index') }}" class="text-gray-600 hover:text-brand-primary">
            <span class="material-symbols-outlined !text-2xl">arrow_back</span>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Edit Capaian Pembelajaran</h1>
            <p class="text-sm text-gray-500 mt-1">Update data Capaian Pembelajaran</p>
        </div>
    </div>

    {{-- Form --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <form action="{{ route('akademik.perangkat-ajar.cp.update', $achievement->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="space-y-4">
                {{-- Mata Pelajaran --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Mata Pelajaran <span class="text-red-500">*</span></label>
                    <select name="subject_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg text-gray-900 bg-white focus:ring-2 focus:ring-brand-primary focus:border-transparent @error('subject_id') border-red-500 @enderror">
                        <option value="" class="text-gray-500">Pilih Mata Pelajaran</option>
                        @foreach($subjects as $subject)
                            <option value="{{ $subject->id }}" class="text-gray-900" {{ (old('subject_id') ?? $achievement->subject_id) == $subject->id ? 'selected' : '' }}>
                                {{ $subject->nama_mapel }}
                            </option>
                        @endforeach
                    </select>
                    @error('subject_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tahun Ajaran --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Tahun Ajaran <span class="text-red-500">*</span></label>
                    <select name="academic_year_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg text-gray-900 bg-white focus:ring-2 focus:ring-brand-primary focus:border-transparent @error('academic_year_id') border-red-500 @enderror">
                        <option value="" class="text-gray-500">Pilih Tahun Ajaran</option>
                        @foreach($academicYears as $year)
                            <option value="{{ $year->id }}" class="text-gray-900" {{ (old('academic_year_id') ?? $achievement->academic_year_id) == $year->id ? 'selected' : '' }}>
                                {{ $year->year }} - {{ $year->semester }}
                            </option>
                        @endforeach
                    </select>
                    @error('academic_year_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Fase --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Fase <span class="text-red-500">*</span></label>
                    <select name="phase" required class="w-full px-4 py-2 border border-gray-300 rounded-lg text-gray-900 bg-white focus:ring-2 focus:ring-brand-primary focus:border-transparent @error('phase') border-red-500 @enderror">
                        <option value="" class="text-gray-500">Pilih Fase</option>
                        <option value="E" class="text-gray-900" {{ (old('phase') ?? $achievement->phase) == 'E' ? 'selected' : '' }}>Fase E (Kelas X)</option>
                        <option value="F" class="text-gray-900" {{ (old('phase') ?? $achievement->phase) == 'F' ? 'selected' : '' }}>Fase F (Kelas XI-XII)</option>
                    </select>
                    @error('phase')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Elemen --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Elemen <span class="text-red-500">*</span></label>
                    <input type="text" name="element" value="{{ old('element') ?? $achievement->element }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent @error('element') border-red-500 @enderror" placeholder="Contoh: Pemahaman Konsep">
                    @error('element')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi Capaian Pembelajaran <span class="text-red-500">*</span></label>
                    <textarea name="description" rows="6" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent @error('description') border-red-500 @enderror" placeholder="Tuliskan deskripsi capaian pembelajaran...">{{ old('description') ?? $achievement->description }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Status Info --}}
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-blue-600 !text-xl">info</span>
                        <div class="text-sm text-blue-800">
                            <p class="font-semibold">Status: {{ ucfirst($achievement->status) }}</p>
                            @if($achievement->status == 'rejected' && $achievement->rejection_note)
                                <p class="mt-1 text-xs">Catatan: {{ $achievement->rejection_note }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Actions --}}
            <div class="flex items-center gap-3 mt-6 pt-6 border-t border-gray-200">
                <button type="submit" class="px-6 py-2 bg-gradient-to-r from-brand-primary to-brand-secondary text-white rounded-lg hover:shadow-lg transition-all font-semibold">
                    Update
                </button>
                <a href="{{ route('akademik.perangkat-ajar.cp.index') }}" class="px-6 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors font-semibold">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

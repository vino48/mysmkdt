@extends('layouts.app')

@section('title', isset($session) ? 'Edit Sesi Konseling' : 'Tambah Sesi Konseling')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-brand-primary to-brand-secondary">
            <h2 class="text-lg font-bold text-white flex items-center gap-2">
                <span class="material-symbols-outlined">chat</span>
                {{ isset($session) ? 'Edit Sesi Konseling' : 'Tambah Sesi Konseling' }}
            </h2>
        </div>

        <form action="{{ isset($session) ? route('bk.sessions.update', $session) : route('bk.sessions.store') }}" method="POST" class="p-6 space-y-6">
            @csrf
            @if(isset($session))
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Siswa -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Siswa <span class="text-red-500">*</span></label>
                    <select name="student_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent transition-all">
                        <option value="">Pilih Siswa</option>
                        @foreach($students as $student)
                            <option value="{{ $student->id }}" {{ (isset($session) && $session->student_id == $student->id) ? 'selected' : '' }}>
                                {{ $student->name }} - {{ $student->classRoom->name ?? '-' }}
                            </option>
                        @endforeach
                    </select>
                    @error('student_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tanggal -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal <span class="text-red-500">*</span></label>
                    <input type="date" name="session_date" value="{{ old('session_date', isset($session) ? $session->session_date : date('Y-m-d')) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent transition-all">
                    @error('session_date')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tipe Konseling -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Tipe Konseling <span class="text-red-500">*</span></label>
                    <select name="session_type" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent transition-all">
                        <option value="">Pilih Tipe</option>
                        <option value="individual" {{ (isset($session) && $session->session_type == 'individual') ? 'selected' : '' }}>Individual</option>
                        <option value="group" {{ (isset($session) && $session->session_type == 'group') ? 'selected' : '' }}>Kelompok</option>
                        <option value="class" {{ (isset($session) && $session->session_type == 'class') ? 'selected' : '' }}>Klasikal</option>
                    </select>
                    @error('session_type')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Status <span class="text-red-500">*</span></label>
                    <select name="status" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent transition-all">
                        <option value="scheduled" {{ (isset($session) && $session->status == 'scheduled') ? 'selected' : '' }}>Terjadwal</option>
                        <option value="completed" {{ (isset($session) && $session->status == 'completed') ? 'selected' : '' }}>Selesai</option>
                        <option value="cancelled" {{ (isset($session) && $session->status == 'cancelled') ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                    @error('status')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Topik -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Topik Konseling <span class="text-red-500">*</span></label>
                <input type="text" name="topic" value="{{ old('topic', $session->topic ?? '') }}" required placeholder="Contoh: Masalah Akademik, Motivasi Belajar, dll" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent transition-all">
                @error('topic')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Catatan -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Catatan Konseling</label>
                <textarea name="notes" rows="5" placeholder="Tulis catatan detail tentang sesi konseling..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent transition-all">{{ old('notes', $session->notes ?? '') }}</textarea>
                @error('notes')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Follow Up -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Rencana Tindak Lanjut</label>
                <textarea name="follow_up" rows="3" placeholder="Rencana tindak lanjut atau rekomendasi..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent transition-all">{{ old('follow_up', $session->follow_up ?? '') }}</textarea>
                @error('follow_up')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Confidential -->
            <div class="flex items-center gap-3 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                <input type="checkbox" name="is_confidential" id="is_confidential" value="1" {{ (isset($session) && $session->is_confidential) ? 'checked' : '' }} class="w-5 h-5 text-brand-primary border-gray-300 rounded focus:ring-brand-primary">
                <label for="is_confidential" class="text-sm text-gray-700 flex items-center gap-2">
                    <span class="material-symbols-outlined text-yellow-600">lock</span>
                    <span><strong>Rahasia:</strong> Tandai jika sesi ini bersifat rahasia dan hanya dapat diakses oleh konselor</span>
                </label>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-200">
                <a href="{{ route('bk.sessions.index') }}" class="px-5 py-2 text-sm font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2 text-sm font-semibold text-white bg-gradient-to-r from-brand-primary to-brand-secondary hover:shadow-lg rounded-lg transition-all flex items-center gap-2">
                    <span class="material-symbols-outlined !text-base">save</span>
                    {{ isset($session) ? 'Update' : 'Simpan' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', isset($appointment) ? 'Edit Janji Temu' : 'Buat Janji Temu')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-brand-primary to-brand-secondary">
            <h2 class="text-lg font-bold text-white flex items-center gap-2">
                <span class="material-symbols-outlined">calendar_month</span>
                {{ isset($appointment) ? 'Edit Janji Temu' : 'Buat Janji Temu' }}
            </h2>
        </div>

        <form action="{{ isset($appointment) ? route('bk.appointments.update', $appointment) : route('bk.appointments.store') }}" method="POST" class="p-6 space-y-6">
            @csrf
            @if(isset($appointment))
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Siswa -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Siswa <span class="text-red-500">*</span></label>
                    <select name="student_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent transition-all">
                        <option value="">Pilih Siswa</option>
                        @foreach($students as $student)
                            <option value="{{ $student->id }}" {{ (isset($appointment) && $appointment->student_id == $student->id) ? 'selected' : '' }}>
                                {{ $student->name }} - {{ $student->classRoom->name ?? '-' }}
                            </option>
                        @endforeach
                    </select>
                    @error('student_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Status <span class="text-red-500">*</span></label>
                    <select name="status" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent transition-all">
                        <option value="pending" {{ (isset($appointment) && $appointment->status == 'pending') ? 'selected' : '' }}>Pending</option>
                        <option value="approved" {{ (isset($appointment) && $appointment->status == 'approved') ? 'selected' : '' }}>Disetujui</option>
                        <option value="declined" {{ (isset($appointment) && $appointment->status == 'declined') ? 'selected' : '' }}>Ditolak</option>
                        <option value="completed" {{ (isset($appointment) && $appointment->status == 'completed') ? 'selected' : '' }}>Selesai</option>
                    </select>
                    @error('status')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tanggal -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal <span class="text-red-500">*</span></label>
                    <input type="date" name="appointment_date" value="{{ old('appointment_date', isset($appointment) ? $appointment->appointment_date : date('Y-m-d')) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent transition-all">
                    @error('appointment_date')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Waktu -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Waktu <span class="text-red-500">*</span></label>
                    <input type="time" name="appointment_time" value="{{ old('appointment_time', isset($appointment) ? $appointment->appointment_time : '') }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent transition-all">
                    @error('appointment_time')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Topik -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Topik Konseling <span class="text-red-500">*</span></label>
                <input type="text" name="topic" value="{{ old('topic', $appointment->topic ?? '') }}" required placeholder="Contoh: Konsultasi Akademik, Masalah Pribadi, dll" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent transition-all">
                @error('topic')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Catatan -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Catatan</label>
                <textarea name="notes" rows="4" placeholder="Catatan atau informasi tambahan..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent transition-all">{{ old('notes', $appointment->notes ?? '') }}</textarea>
                @error('notes')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-200">
                <a href="{{ route('bk.appointments.index') }}" class="px-5 py-2 text-sm font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2 text-sm font-semibold text-white bg-gradient-to-r from-brand-primary to-brand-secondary hover:shadow-lg rounded-lg transition-all flex items-center gap-2">
                    <span class="material-symbols-outlined !text-base">save</span>
                    {{ isset($appointment) ? 'Update' : 'Simpan' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

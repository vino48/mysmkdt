@extends('layouts.app')

@section('title', isset($referral) ? 'Edit Rujukan' : 'Tambah Rujukan')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-brand-primary to-brand-secondary">
            <h2 class="text-lg font-bold text-white flex items-center gap-2">
                <span class="material-symbols-outlined">forward_to_inbox</span>
                {{ isset($referral) ? 'Edit Rujukan' : 'Tambah Rujukan' }}
            </h2>
        </div>

        <form action="{{ isset($referral) ? route('bk.referrals.update', $referral) : route('bk.referrals.store') }}" method="POST" class="p-6 space-y-6">
            @csrf
            @if(isset($referral))
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Siswa -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Siswa <span class="text-red-500">*</span></label>
                    <select name="student_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent transition-all">
                        <option value="">Pilih Siswa</option>
                        @foreach($students as $student)
                            <option value="{{ $student->id }}" {{ (isset($referral) && $referral->student_id == $student->id) ? 'selected' : '' }}>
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
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Rujukan <span class="text-red-500">*</span></label>
                    <input type="date" name="referral_date" value="{{ old('referral_date', isset($referral) ? $referral->referral_date : date('Y-m-d')) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent transition-all">
                    @error('referral_date')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Jenis Rujukan -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Jenis Rujukan <span class="text-red-500">*</span></label>
                    <select name="referral_type" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent transition-all">
                        <option value="">Pilih Jenis</option>
                        <option value="psychologist" {{ (isset($referral) && $referral->referral_type == 'psychologist') ? 'selected' : '' }}>Psikolog</option>
                        <option value="psychiatrist" {{ (isset($referral) && $referral->referral_type == 'psychiatrist') ? 'selected' : '' }}>Psikiater</option>
                        <option value="medical" {{ (isset($referral) && $referral->referral_type == 'medical') ? 'selected' : '' }}>Medis</option>
                        <option value="social_worker" {{ (isset($referral) && $referral->referral_type == 'social_worker') ? 'selected' : '' }}>Pekerja Sosial</option>
                        <option value="other" {{ (isset($referral) && $referral->referral_type == 'other') ? 'selected' : '' }}>Lainnya</option>
                    </select>
                    @error('referral_type')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Status <span class="text-red-500">*</span></label>
                    <select name="status" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent transition-all">
                        <option value="pending" {{ (isset($referral) && $referral->status == 'pending') ? 'selected' : '' }}>Pending</option>
                        <option value="in_progress" {{ (isset($referral) && $referral->status == 'in_progress') ? 'selected' : '' }}>Dalam Proses</option>
                        <option value="completed" {{ (isset($referral) && $referral->status == 'completed') ? 'selected' : '' }}>Selesai</option>
                    </select>
                    @error('status')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Nama Profesional -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Dirujuk Kepada <span class="text-red-500">*</span></label>
                    <input type="text" name="referred_to" value="{{ old('referred_to', $referral->referred_to ?? '') }}" required placeholder="Nama profesional/ahli" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent transition-all">
                    @error('referred_to')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Institusi -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Institusi/Klinik</label>
                    <input type="text" name="institution" value="{{ old('institution', $referral->institution ?? '') }}" placeholder="Nama institusi/klinik" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent transition-all">
                    @error('institution')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Alasan Rujukan -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Alasan Rujukan <span class="text-red-500">*</span></label>
                <textarea name="reason" rows="4" required placeholder="Jelaskan alasan mengapa siswa perlu dirujuk..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent transition-all">{{ old('reason', $referral->reason ?? '') }}</textarea>
                @error('reason')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Catatan -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Catatan Tambahan</label>
                <textarea name="notes" rows="3" placeholder="Catatan atau informasi tambahan..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent transition-all">{{ old('notes', $referral->notes ?? '') }}</textarea>
                @error('notes')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Follow Up -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Hasil/Tindak Lanjut</label>
                <textarea name="follow_up" rows="3" placeholder="Hasil rujukan atau rencana tindak lanjut..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent transition-all">{{ old('follow_up', $referral->follow_up ?? '') }}</textarea>
                @error('follow_up')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-200">
                <a href="{{ route('bk.referrals.index') }}" class="px-5 py-2 text-sm font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2 text-sm font-semibold text-white bg-gradient-to-r from-brand-primary to-brand-secondary hover:shadow-lg rounded-lg transition-all flex items-center gap-2">
                    <span class="material-symbols-outlined !text-base">save</span>
                    {{ isset($referral) ? 'Update' : 'Simpan' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

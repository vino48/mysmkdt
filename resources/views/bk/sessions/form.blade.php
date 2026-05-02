@extends('layouts.app')

@section('title', isset($session) ? 'Edit Sesi Konseling' : 'Catat Sesi Konseling')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-brand-primary to-brand-secondary">
            <h2 class="text-lg font-bold text-white flex items-center gap-2">
                <span class="material-symbols-outlined">chat</span>
                {{ isset($session) ? 'Edit Sesi Konseling' : 'Catat Sesi Konseling Baru' }}
            </h2>
        </div>

        <form action="{{ isset($session) ? route('bk.sessions.update', $session) : route('bk.sessions.store') }}" method="POST" class="p-6 space-y-6">
            @csrf
            @if(isset($session)) @method('PUT') @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Siswa -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Siswa <span class="text-red-500">*</span></label>
                    <select name="student_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                        <option value="">Pilih Siswa</option>
                        @foreach($students as $student)
                            <option value="{{ $student->id }}" {{ old('student_id', $session->student_id ?? '') == $student->id ? 'selected' : '' }}>
                                {{ $student->nama_lengkap }} - {{ $student->classRoom->nama_kelas ?? '-' }}
                            </option>
                        @endforeach
                    </select>
                    @error('student_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Tanggal -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal" value="{{ old('tanggal', isset($session) ? $session->tanggal->format('Y-m-d') : date('Y-m-d')) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                    @error('tanggal') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Jam Mulai -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Jam Mulai</label>
                    <input type="time" name="jam_mulai" value="{{ old('jam_mulai', $session->jam_mulai ?? '') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                </div>

                <!-- Jam Selesai -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Jam Selesai</label>
                    <input type="time" name="jam_selesai" value="{{ old('jam_selesai', $session->jam_selesai ?? '') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                </div>

                <!-- Jenis -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Jenis Layanan <span class="text-red-500">*</span></label>
                    <select name="jenis" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                        <option value="">Pilih Jenis</option>
                        <option value="individual" {{ old('jenis', $session->jenis ?? '') == 'individual' ? 'selected' : '' }}>Individual</option>
                        <option value="kelompok" {{ old('jenis', $session->jenis ?? '') == 'kelompok' ? 'selected' : '' }}>Kelompok</option>
                        <option value="klasikal" {{ old('jenis', $session->jenis ?? '') == 'klasikal' ? 'selected' : '' }}>Klasikal</option>
                        <option value="home_visit" {{ old('jenis', $session->jenis ?? '') == 'home_visit' ? 'selected' : '' }}>Home Visit</option>
                    </select>
                    @error('jenis') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Bidang -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Bidang Layanan <span class="text-red-500">*</span></label>
                    <select name="bidang" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                        <option value="">Pilih Bidang</option>
                        <option value="pribadi" {{ old('bidang', $session->bidang ?? '') == 'pribadi' ? 'selected' : '' }}>Pribadi</option>
                        <option value="sosial" {{ old('bidang', $session->bidang ?? '') == 'sosial' ? 'selected' : '' }}>Sosial</option>
                        <option value="belajar" {{ old('bidang', $session->bidang ?? '') == 'belajar' ? 'selected' : '' }}>Belajar</option>
                        <option value="karir" {{ old('bidang', $session->bidang ?? '') == 'karir' ? 'selected' : '' }}>Karir</option>
                    </select>
                    @error('bidang') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Status -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Status <span class="text-red-500">*</span></label>
                    <select name="status" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                        <option value="selesai" {{ old('status', $session->status ?? 'selesai') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="lanjut" {{ old('status', $session->status ?? '') == 'lanjut' ? 'selected' : '' }}>Perlu Tindak Lanjut</option>
                        <option value="rujuk" {{ old('status', $session->status ?? '') == 'rujuk' ? 'selected' : '' }}>Perlu Dirujuk</option>
                    </select>
                    @error('status') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Permasalahan -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Permasalahan <span class="text-red-500">*</span></label>
                <textarea name="permasalahan" rows="4" required placeholder="Deskripsikan permasalahan yang dihadapi siswa..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent">{{ old('permasalahan', $session->permasalahan ?? '') }}</textarea>
                @error('permasalahan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Penanganan -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Penanganan</label>
                <textarea name="penanganan" rows="3" placeholder="Langkah penanganan yang dilakukan..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent">{{ old('penanganan', $session->penanganan ?? '') }}</textarea>
            </div>

            <!-- Hasil -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Hasil</label>
                <textarea name="hasil" rows="3" placeholder="Hasil dari sesi konseling..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent">{{ old('hasil', $session->hasil ?? '') }}</textarea>
            </div>

            <!-- Tindak Lanjut -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Rencana Tindak Lanjut</label>
                <textarea name="tindak_lanjut" rows="3" placeholder="Rencana tindak lanjut atau rekomendasi..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent">{{ old('tindak_lanjut', $session->tindak_lanjut ?? '') }}</textarea>
            </div>

            <!-- Confidential -->
            <div class="flex items-center gap-3 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                <input type="checkbox" name="is_confidential" id="is_confidential" value="1" {{ old('is_confidential', $session->is_confidential ?? false) ? 'checked' : '' }} class="w-5 h-5 text-brand-primary border-gray-300 rounded focus:ring-brand-primary">
                <label for="is_confidential" class="text-sm text-gray-700 flex items-center gap-2">
                    <span class="material-symbols-outlined text-yellow-600">lock</span>
                    <span><strong>Rahasia:</strong> Hanya konselor yang bersangkutan yang dapat mengakses catatan ini</span>
                </label>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-200">
                <a href="{{ route('bk.sessions.index') }}" class="px-5 py-2 text-sm font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors">Batal</a>
                <button type="submit" class="px-5 py-2 text-sm font-semibold text-white bg-gradient-to-r from-brand-primary to-brand-secondary hover:shadow-lg rounded-lg transition-all flex items-center gap-2">
                    <span class="material-symbols-outlined !text-base">save</span>
                    {{ isset($session) ? 'Update' : 'Simpan' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Tambah Rujukan')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-brand-primary to-brand-secondary">
            <h2 class="text-lg font-bold text-white flex items-center gap-2">
                <span class="material-symbols-outlined">forward_to_inbox</span>
                Tambah Rujukan Baru
            </h2>
        </div>

        <form action="{{ route('bk.referrals.store') }}" method="POST" class="p-6 space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Siswa -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Siswa <span class="text-red-500">*</span></label>
                    <select name="student_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                        <option value="">Pilih Siswa</option>
                        @foreach($students as $student)
                            <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>
                                {{ $student->nama_lengkap }} - {{ $student->classRoom->nama_kelas ?? '-' }}
                            </option>
                        @endforeach
                    </select>
                    @error('student_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Sesi Terkait (opsional) -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Sesi Konseling Terkait</label>
                    <select name="session_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                        <option value="">-- Tidak ada --</option>
                        @foreach($sessions as $session)
                            <option value="{{ $session->id }}" {{ old('session_id') == $session->id ? 'selected' : '' }}>
                                {{ $session->student->nama_lengkap }} - {{ $session->tanggal->format('d/m/Y') }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Tanggal Rujuk -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Rujuk <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal_rujuk" value="{{ old('tanggal_rujuk', date('Y-m-d')) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                    @error('tanggal_rujuk') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Tujuan Rujukan -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Tujuan Rujukan <span class="text-red-500">*</span></label>
                    <select name="tujuan_rujukan" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                        <option value="">Pilih Tujuan</option>
                        <option value="psikolog" {{ old('tujuan_rujukan') == 'psikolog' ? 'selected' : '' }}>Psikolog</option>
                        <option value="psikiater" {{ old('tujuan_rujukan') == 'psikiater' ? 'selected' : '' }}>Psikiater</option>
                        <option value="dokter" {{ old('tujuan_rujukan') == 'dokter' ? 'selected' : '' }}>Dokter</option>
                        <option value="lembaga_sosial" {{ old('tujuan_rujukan') == 'lembaga_sosial' ? 'selected' : '' }}>Lembaga Sosial</option>
                        <option value="pihak_berwajib" {{ old('tujuan_rujukan') == 'pihak_berwajib' ? 'selected' : '' }}>Pihak Berwajib</option>
                        <option value="lainnya" {{ old('tujuan_rujukan') == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                    @error('tujuan_rujukan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Nama Tujuan -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Profesional/Lembaga <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_tujuan" value="{{ old('nama_tujuan') }}" required placeholder="Nama psikolog/dokter/lembaga" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                    @error('nama_tujuan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Kontak -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Kontak Tujuan</label>
                    <input type="text" name="kontak_tujuan" value="{{ old('kontak_tujuan') }}" placeholder="No. HP / Email / Alamat" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                </div>
            </div>

            <!-- Alasan Rujukan -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Alasan Rujukan <span class="text-red-500">*</span></label>
                <textarea name="alasan_rujukan" rows="4" required placeholder="Jelaskan alasan mengapa siswa perlu dirujuk..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent">{{ old('alasan_rujukan') }}</textarea>
                @error('alasan_rujukan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Catatan -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Catatan Tambahan</label>
                <textarea name="catatan" rows="3" placeholder="Catatan atau informasi tambahan..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent">{{ old('catatan') }}</textarea>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-200">
                <a href="{{ route('bk.referrals.index') }}" class="px-5 py-2 text-sm font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors">Batal</a>
                <button type="submit" class="px-5 py-2 text-sm font-semibold text-white bg-gradient-to-r from-brand-primary to-brand-secondary hover:shadow-lg rounded-lg transition-all flex items-center gap-2">
                    <span class="material-symbols-outlined !text-base">save</span>
                    Simpan Rujukan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', isset($plan) ? 'Edit RPL' : 'Tambah RPL')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-brand-primary to-brand-secondary">
            <h2 class="text-lg font-bold text-white flex items-center gap-2">
                <span class="material-symbols-outlined">assignment</span>
                {{ isset($plan) ? 'Edit Rencana Pelayanan' : 'Tambah Rencana Pelayanan' }}
            </h2>
        </div>

        <form action="{{ isset($plan) ? route('bk.rpl.update', $plan) : route('bk.rpl.store') }}" method="POST" class="p-6 space-y-6">
            @csrf
            @if(isset($plan)) @method('PUT') @endif

            <!-- Judul -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Judul RPL <span class="text-red-500">*</span></label>
                <input type="text" name="judul" value="{{ old('judul', $plan->judul ?? '') }}" required placeholder="Contoh: Program Bimbingan Karir Kelas XII" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                @error('judul') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Semester -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Semester <span class="text-red-500">*</span></label>
                    <select name="semester" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                        <option value="ganjil" {{ old('semester', $plan->semester ?? '') == 'ganjil' ? 'selected' : '' }}>Ganjil</option>
                        <option value="genap" {{ old('semester', $plan->semester ?? '') == 'genap' ? 'selected' : '' }}>Genap</option>
                    </select>
                    @error('semester') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Tahun Ajaran -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Tahun Ajaran <span class="text-red-500">*</span></label>
                    <input type="text" name="tahun_ajaran" value="{{ old('tahun_ajaran', $plan->tahun_ajaran ?? '2025/2026') }}" required placeholder="2025/2026" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                    @error('tahun_ajaran') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Jenis Layanan -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Jenis Layanan <span class="text-red-500">*</span></label>
                    <select name="jenis_layanan" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                        <option value="">Pilih Jenis</option>
                        @foreach(['orientasi','informasi','penempatan','penguasaan_konten','konseling_individu','bimbingan_kelompok','konseling_kelompok','konsultasi','mediasi'] as $jenis)
                            <option value="{{ $jenis }}" {{ old('jenis_layanan', $plan->jenis_layanan ?? '') == $jenis ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $jenis)) }}</option>
                        @endforeach
                    </select>
                    @error('jenis_layanan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Bidang -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Bidang Layanan <span class="text-red-500">*</span></label>
                    <select name="bidang" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                        <option value="">Pilih Bidang</option>
                        <option value="pribadi" {{ old('bidang', $plan->bidang ?? '') == 'pribadi' ? 'selected' : '' }}>Pribadi</option>
                        <option value="sosial" {{ old('bidang', $plan->bidang ?? '') == 'sosial' ? 'selected' : '' }}>Sosial</option>
                        <option value="belajar" {{ old('bidang', $plan->bidang ?? '') == 'belajar' ? 'selected' : '' }}>Belajar</option>
                        <option value="karir" {{ old('bidang', $plan->bidang ?? '') == 'karir' ? 'selected' : '' }}>Karir</option>
                    </select>
                    @error('bidang') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Sasaran -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Sasaran</label>
                <input type="text" name="sasaran" value="{{ old('sasaran', $plan->sasaran ?? '') }}" placeholder="Contoh: Siswa Kelas XII RPL, Semua Siswa Kelas X" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent">
            </div>

            <!-- Tujuan -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Tujuan Layanan <span class="text-red-500">*</span></label>
                <textarea name="tujuan" rows="3" required placeholder="Tujuan yang ingin dicapai dari program ini..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent">{{ old('tujuan', $plan->tujuan ?? '') }}</textarea>
                @error('tujuan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Materi -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Materi</label>
                <textarea name="materi" rows="3" placeholder="Materi yang akan disampaikan..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent">{{ old('materi', $plan->materi ?? '') }}</textarea>
            </div>

            <!-- Metode -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Metode Pelaksanaan</label>
                <textarea name="metode" rows="3" placeholder="Metode dan strategi yang akan digunakan..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent">{{ old('metode', $plan->metode ?? '') }}</textarea>
            </div>

            <!-- Rencana Evaluasi -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Rencana Evaluasi</label>
                <textarea name="rencana_evaluasi" rows="3" placeholder="Cara mengevaluasi keberhasilan program..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent">{{ old('rencana_evaluasi', $plan->rencana_evaluasi ?? '') }}</textarea>
            </div>

            @if(isset($plan))
            <!-- Status (only on edit) -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
                <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                    <option value="draft" {{ $plan->status == 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="aktif" {{ $plan->status == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="selesai" {{ $plan->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>
            @endif

            <!-- Actions -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-200">
                <a href="{{ route('bk.rpl.index') }}" class="px-5 py-2 text-sm font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors">Batal</a>
                <button type="submit" class="px-5 py-2 text-sm font-semibold text-white bg-gradient-to-r from-brand-primary to-brand-secondary hover:shadow-lg rounded-lg transition-all flex items-center gap-2">
                    <span class="material-symbols-outlined !text-base">save</span>
                    {{ isset($plan) ? 'Update' : 'Simpan' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

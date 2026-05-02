@extends('layouts.app')

@section('title', isset($servicePlan) ? 'Edit RPL' : 'Tambah RPL')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-brand-primary to-brand-secondary">
            <h2 class="text-lg font-bold text-white flex items-center gap-2">
                <span class="material-symbols-outlined">assignment</span>
                {{ isset($servicePlan) ? 'Edit Rencana Pelayanan' : 'Tambah Rencana Pelayanan' }}
            </h2>
        </div>

        <form action="{{ isset($servicePlan) ? route('bk.service-plans.update', $servicePlan) : route('bk.service-plans.store') }}" method="POST" class="p-6 space-y-6">
            @csrf
            @if(isset($servicePlan))
                @method('PUT')
            @endif

            <!-- Judul -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Judul RPL <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title', $servicePlan->title ?? '') }}" required placeholder="Contoh: Program Orientasi Siswa Baru 2025" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent transition-all">
                @error('title')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Jenis Layanan -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Jenis Layanan <span class="text-red-500">*</span></label>
                    <select name="service_type" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent transition-all">
                        <option value="">Pilih Jenis</option>
                        <option value="orientation" {{ (isset($servicePlan) && $servicePlan->service_type == 'orientation') ? 'selected' : '' }}>Orientasi</option>
                        <option value="information" {{ (isset($servicePlan) && $servicePlan->service_type == 'information') ? 'selected' : '' }}>Informasi</option>
                        <option value="placement" {{ (isset($servicePlan) && $servicePlan->service_type == 'placement') ? 'selected' : '' }}>Penempatan & Penyaluran</option>
                        <option value="learning" {{ (isset($servicePlan) && $servicePlan->service_type == 'learning') ? 'selected' : '' }}>Pembelajaran</option>
                        <option value="counseling" {{ (isset($servicePlan) && $servicePlan->service_type == 'counseling') ? 'selected' : '' }}>Konseling Perorangan</option>
                    </select>
                    @error('service_type')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Status <span class="text-red-500">*</span></label>
                    <select name="status" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent transition-all">
                        <option value="draft" {{ (isset($servicePlan) && $servicePlan->status == 'draft') ? 'selected' : '' }}>Draft</option>
                        <option value="active" {{ (isset($servicePlan) && $servicePlan->status == 'active') ? 'selected' : '' }}>Aktif</option>
                        <option value="completed" {{ (isset($servicePlan) && $servicePlan->status == 'completed') ? 'selected' : '' }}>Selesai</option>
                    </select>
                    @error('status')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tanggal Mulai -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Mulai <span class="text-red-500">*</span></label>
                    <input type="date" name="start_date" value="{{ old('start_date', isset($servicePlan) ? $servicePlan->start_date : date('Y-m-d')) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent transition-all">
                    @error('start_date')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tanggal Selesai -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Selesai <span class="text-red-500">*</span></label>
                    <input type="date" name="end_date" value="{{ old('end_date', isset($servicePlan) ? $servicePlan->end_date : '') }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent transition-all">
                    @error('end_date')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Target Audience -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Target Sasaran <span class="text-red-500">*</span></label>
                <input type="text" name="target_audience" value="{{ old('target_audience', $servicePlan->target_audience ?? '') }}" required placeholder="Contoh: Siswa Kelas X, Siswa Kelas XII, Semua Siswa" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent transition-all">
                @error('target_audience')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Deskripsi -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi Program <span class="text-red-500">*</span></label>
                <textarea name="description" rows="4" required placeholder="Jelaskan tujuan, metode, dan rencana kegiatan..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent transition-all">{{ old('description', $servicePlan->description ?? '') }}</textarea>
                @error('description')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tujuan -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Tujuan Layanan</label>
                <textarea name="objectives" rows="3" placeholder="Tujuan yang ingin dicapai dari program ini..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent transition-all">{{ old('objectives', $servicePlan->objectives ?? '') }}</textarea>
                @error('objectives')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Metode -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Metode Pelaksanaan</label>
                <textarea name="methods" rows="3" placeholder="Metode dan strategi yang akan digunakan..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent transition-all">{{ old('methods', $servicePlan->methods ?? '') }}</textarea>
                @error('methods')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Evaluasi -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Rencana Evaluasi</label>
                <textarea name="evaluation" rows="3" placeholder="Cara mengevaluasi keberhasilan program..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent transition-all">{{ old('evaluation', $servicePlan->evaluation ?? '') }}</textarea>
                @error('evaluation')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-200">
                <a href="{{ route('bk.service-plans.index') }}" class="px-5 py-2 text-sm font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2 text-sm font-semibold text-white bg-gradient-to-r from-brand-primary to-brand-secondary hover:shadow-lg rounded-lg transition-all flex items-center gap-2">
                    <span class="material-symbols-outlined !text-base">save</span>
                    {{ isset($servicePlan) ? 'Update' : 'Simpan' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

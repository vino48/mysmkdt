@extends('layouts.app')

@section('content')
<div class="space-y-6 max-w-3xl">
    <!-- Header -->
    <div class="flex items-center gap-3">
        <a href="{{ route('tu.surat-masuk.index') }}" class="p-2 hover:bg-gray-100 rounded-lg">
            <span class="material-symbols-outlined !text-lg text-gray-500">arrow_back</span>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Catat Surat Masuk</h1>
            <p class="text-sm text-gray-500 mt-0.5">Nomor agenda akan digenerate otomatis</p>
        </div>
    </div>

    <form method="POST" action="{{ route('tu.surat-masuk.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4">
            <h3 class="text-sm font-bold text-gray-800 flex items-center gap-2">
                <span class="material-symbols-outlined !text-lg text-green-600">inbox</span> Informasi Surat
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Nomor Surat Masuk <span class="text-red-500">*</span></label>
                    <input type="text" name="nomor_surat_masuk" value="{{ old('nomor_surat_masuk') }}" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-green-500/20 focus:border-green-500" required placeholder="Nomor surat dari pengirim">
                    @error('nomor_surat_masuk') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Asal Surat <span class="text-red-500">*</span></label>
                    <input type="text" name="asal_surat" value="{{ old('asal_surat') }}" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-green-500/20 focus:border-green-500" required placeholder="Instansi/lembaga pengirim">
                    @error('asal_surat') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Tanggal Surat <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal_surat" value="{{ old('tanggal_surat') }}" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-green-500/20 focus:border-green-500" required>
                </div>
                <div>
                    <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Tanggal Diterima <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal_diterima" value="{{ old('tanggal_diterima', now()->format('Y-m-d')) }}" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-green-500/20 focus:border-green-500" required>
                </div>
                <div class="md:col-span-2">
                    <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Perihal <span class="text-red-500">*</span></label>
                    <input type="text" name="perihal" value="{{ old('perihal') }}" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-green-500/20 focus:border-green-500" required placeholder="Perihal surat masuk">
                    @error('perihal') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Sifat Surat <span class="text-red-500">*</span></label>
                    <select name="sifat" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-green-500/20 focus:border-green-500" required>
                        <option value="biasa" {{ old('sifat') === 'biasa' ? 'selected' : '' }}>Biasa</option>
                        <option value="segera" {{ old('sifat') === 'segera' ? 'selected' : '' }}>Segera</option>
                        <option value="rahasia" {{ old('sifat') === 'rahasia' ? 'selected' : '' }}>Rahasia</option>
                    </select>
                </div>
                <div>
                    <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Lampiran</label>
                    <input type="text" name="lampiran" value="{{ old('lampiran') }}" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-green-500/20 focus:border-green-500" placeholder="Jumlah lampiran">
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4">
            <h3 class="text-sm font-bold text-gray-800 flex items-center gap-2">
                <span class="material-symbols-outlined !text-lg text-green-600">attach_file</span> File & Catatan
            </h3>
            <div>
                <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Upload Scan Surat (PDF, maks 10MB)</label>
                <input type="file" name="file_scan" accept=".pdf" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100">
                @error('file_scan') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Catatan</label>
                <textarea name="catatan" rows="3" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-green-500/20 focus:border-green-500" placeholder="Catatan tambahan...">{{ old('catatan') }}</textarea>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('tu.surat-masuk.index') }}" class="px-5 py-2.5 border border-gray-200 text-gray-600 rounded-lg text-xs font-semibold hover:bg-gray-50">Batal</a>
            <button type="submit" class="px-6 py-2.5 bg-green-600 text-white rounded-lg text-xs font-semibold hover:bg-green-700 flex items-center gap-2">
                <span class="material-symbols-outlined !text-sm">save</span> Simpan Surat Masuk
            </button>
        </div>
    </form>
</div>
@endsection

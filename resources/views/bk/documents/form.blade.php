@extends('layouts.app')

@section('title', 'Upload Dokumen')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-brand-primary to-brand-secondary">
            <h2 class="text-lg font-bold text-white flex items-center gap-2">
                <span class="material-symbols-outlined">upload</span>
                Upload Dokumen Baru
            </h2>
        </div>

        <form action="{{ route('bk.documents.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
            @csrf

            <!-- Judul -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Judul Dokumen <span class="text-red-500">*</span></label>
                <input type="text" name="judul" value="{{ old('judul') }}" required placeholder="Contoh: Laporan Konseling Semester Ganjil 2025" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                @error('judul') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Kategori -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Kategori <span class="text-red-500">*</span></label>
                    <select name="kategori" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                        <option value="">Pilih Kategori</option>
                        <option value="dokumen_siswa" {{ old('kategori') == 'dokumen_siswa' ? 'selected' : '' }}>Dokumen Siswa</option>
                        <option value="dokumen_bk" {{ old('kategori') == 'dokumen_bk' ? 'selected' : '' }}>Dokumen BK</option>
                        <option value="administrasi" {{ old('kategori') == 'administrasi' ? 'selected' : '' }}>Administrasi</option>
                        <option value="kebijakan" {{ old('kategori') == 'kebijakan' ? 'selected' : '' }}>Kebijakan</option>
                        <option value="lainnya" {{ old('kategori') == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                    @error('kategori') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Folder -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Folder</label>
                    <select name="folder_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                        <option value="">-- Tanpa Folder --</option>
                        @foreach($folders as $folder)
                            <option value="{{ $folder->id }}" {{ old('folder_id') == $folder->id ? 'selected' : '' }}>{{ $folder->nama_folder }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Visibility -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Hak Akses <span class="text-red-500">*</span></label>
                    <select name="visibility" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                        <option value="public" {{ old('visibility', 'public') == 'public' ? 'selected' : '' }}>Publik (Semua BK)</option>
                        <option value="restricted" {{ old('visibility') == 'restricted' ? 'selected' : '' }}>Terbatas (Konselor terkait)</option>
                        <option value="private" {{ old('visibility') == 'private' ? 'selected' : '' }}>Privat (Hanya saya)</option>
                    </select>
                    @error('visibility') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Siswa Terkait -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Siswa Terkait</label>
                    <select name="student_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                        <option value="">-- Tidak ada --</option>
                        @foreach($students as $student)
                            <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>
                                {{ $student->nama_lengkap }} - {{ $student->classRoom->nama_kelas ?? '-' }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- File Upload -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">File <span class="text-red-500">*</span></label>
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-brand-primary transition-colors">
                    <span class="material-symbols-outlined text-4xl text-gray-400">cloud_upload</span>
                    <p class="text-sm text-gray-600 mt-2">Pilih file atau drag & drop</p>
                    <p class="text-xs text-gray-400 mt-1">Maks. 10MB · PDF, DOC, DOCX, XLS, XLSX, JPG, PNG</p>
                    <input type="file" name="file" required class="mt-3 text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-brand-primary file:text-white hover:file:bg-brand-secondary file:cursor-pointer">
                </div>
                @error('file') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Tags -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Tags</label>
                <input type="text" name="tags" value="{{ old('tags') }}" placeholder="Pisahkan dengan koma: konseling, semester-1, kelas-x" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent">
            </div>

            <!-- Deskripsi -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi</label>
                <textarea name="deskripsi" rows="3" placeholder="Deskripsi singkat tentang dokumen ini..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent">{{ old('deskripsi') }}</textarea>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-200">
                <a href="{{ route('bk.documents.index') }}" class="px-5 py-2 text-sm font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors">Batal</a>
                <button type="submit" class="px-5 py-2 text-sm font-semibold text-white bg-gradient-to-r from-brand-primary to-brand-secondary hover:shadow-lg rounded-lg transition-all flex items-center gap-2">
                    <span class="material-symbols-outlined !text-base">upload</span>
                    Upload Dokumen
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

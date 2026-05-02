@extends('layouts.app')

@section('title', 'Kelola Folder')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                <span class="material-symbols-outlined text-brand-primary">folder_open</span>
                Kelola Folder
            </h1>
            <p class="text-sm text-gray-600 mt-1">Organisasi folder untuk arsip dokumen</p>
        </div>
        <a href="{{ route('bk.documents.index') }}" class="px-4 py-2 bg-gray-100 text-gray-700 text-sm font-semibold rounded-lg hover:bg-gray-200 transition-colors flex items-center gap-2">
            <span class="material-symbols-outlined !text-base">arrow_back</span>
            Kembali ke Dokumen
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Create Folder Form -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-4 py-3 border-b border-gray-200 bg-gradient-to-r from-brand-primary to-brand-secondary">
                <h3 class="text-sm font-bold text-white flex items-center gap-2">
                    <span class="material-symbols-outlined !text-base">create_new_folder</span>
                    Buat Folder Baru
                </h3>
            </div>
            <form action="{{ route('bk.documents.store-folder') }}" method="POST" class="p-4 space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Folder <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_folder" value="{{ old('nama_folder') }}" required placeholder="Contoh: Laporan Semester" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent text-sm">
                    @error('nama_folder') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Parent Folder</label>
                    <select name="parent_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent text-sm">
                        <option value="">-- Root (Tanpa Parent) --</option>
                        @foreach($folders as $folder)
                            <option value="{{ $folder->id }}">{{ $folder->nama_folder }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Deskripsi</label>
                    <textarea name="deskripsi" rows="2" placeholder="Deskripsi folder..." class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent text-sm">{{ old('deskripsi') }}</textarea>
                </div>
                <button type="submit" class="w-full px-4 py-2 bg-gradient-to-r from-brand-primary to-brand-secondary text-white text-sm font-semibold rounded-lg hover:shadow-lg transition-all flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined !text-base">create_new_folder</span>
                    Buat Folder
                </button>
            </form>
        </div>

        <!-- Folder List -->
        <div class="lg:col-span-2 bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-4 py-3 border-b border-gray-200">
                <h3 class="text-sm font-bold text-gray-800 flex items-center gap-2">
                    <span class="material-symbols-outlined !text-base text-brand-primary">folder</span>
                    Daftar Folder ({{ $folders->count() }})
                </h3>
            </div>
            <div class="divide-y divide-gray-100">
                @forelse($folders as $folder)
                <div class="px-4 py-3 hover:bg-gray-50 transition-colors">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center">
                                <span class="material-symbols-outlined text-yellow-600">folder</span>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">{{ $folder->nama_folder }}</p>
                                <p class="text-xs text-gray-500">
                                    {{ $folder->documents_count }} dokumen
                                    @if($folder->deskripsi) · {{ Str::limit($folder->deskripsi, 40) }} @endif
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            @if($folder->documents_count == 0)
                            <form action="{{ route('bk.documents.destroy-folder', $folder) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus folder ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 transition-colors" title="Hapus">
                                    <span class="material-symbols-outlined !text-lg">delete</span>
                                </button>
                            </form>
                            @else
                            <span class="text-xs text-gray-400" title="Folder berisi dokumen, tidak bisa dihapus">
                                <span class="material-symbols-outlined !text-lg text-gray-300">lock</span>
                            </span>
                            @endif
                        </div>
                    </div>
                    @if($folder->children->count() > 0)
                    <div class="ml-12 mt-2 space-y-1">
                        @foreach($folder->children as $child)
                        <div class="flex items-center justify-between py-1">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-gray-400 !text-base">subdirectory_arrow_right</span>
                                <span class="text-xs text-gray-600">{{ $child->nama_folder }}</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
                @empty
                <div class="px-4 py-8 text-center text-gray-500">
                    <span class="material-symbols-outlined text-4xl text-gray-300">folder_off</span>
                    <p class="mt-2">Belum ada folder</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

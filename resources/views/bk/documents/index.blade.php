@extends('layouts.app')

@section('title', 'Arsip Dokumen (DMS)')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                <span class="material-symbols-outlined text-brand-primary">folder</span>
                Arsip Dokumen (DMS)
            </h1>
            <p class="text-sm text-gray-600 mt-1">Sistem manajemen dokumen digital BK</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('bk.documents.folders') }}" class="px-4 py-2 bg-gray-100 text-gray-700 text-sm font-semibold rounded-lg hover:bg-gray-200 transition-colors flex items-center gap-2">
                <span class="material-symbols-outlined !text-base">folder_open</span>
                Kelola Folder
            </a>
            <a href="{{ route('bk.documents.create') }}" class="px-4 py-2 bg-gradient-to-r from-brand-primary to-brand-secondary text-white text-sm font-semibold rounded-lg hover:shadow-lg transition-all flex items-center gap-2">
                <span class="material-symbols-outlined !text-base">upload</span>
                Upload Dokumen
            </a>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul dokumen..." class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent text-sm">
            <select name="folder_id" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent text-sm">
                <option value="">Semua Folder</option>
                @foreach($folders as $folder)
                    <option value="{{ $folder->id }}" {{ request('folder_id') == $folder->id ? 'selected' : '' }}>{{ $folder->nama_folder }}</option>
                @endforeach
            </select>
            <select name="kategori" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent text-sm">
                <option value="">Semua Kategori</option>
                <option value="dokumen_siswa" {{ request('kategori') == 'dokumen_siswa' ? 'selected' : '' }}>Dokumen Siswa</option>
                <option value="dokumen_bk" {{ request('kategori') == 'dokumen_bk' ? 'selected' : '' }}>Dokumen BK</option>
                <option value="administrasi" {{ request('kategori') == 'administrasi' ? 'selected' : '' }}>Administrasi</option>
                <option value="kebijakan" {{ request('kategori') == 'kebijakan' ? 'selected' : '' }}>Kebijakan</option>
                <option value="lainnya" {{ request('kategori') == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
            </select>
            <button type="submit" class="px-4 py-2 bg-brand-primary text-white text-sm font-semibold rounded-lg hover:bg-brand-secondary transition-colors flex items-center justify-center gap-2">
                <span class="material-symbols-outlined !text-base">search</span>
                Filter
            </button>
        </form>
    </div>

    <!-- Summary Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-600 font-semibold uppercase">Total Dokumen</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $summary['total'] }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-blue-600">description</span>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-600 font-semibold uppercase">Upload Bulan Ini</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $summary['bulan_ini'] }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-green-600">upload</span>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-600 font-semibold uppercase">Total Ukuran</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ number_format($summary['total_size'] / 1024 / 1024, 1) }} MB</p>
                </div>
                <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-yellow-600">storage</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Documents Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($documents as $doc)
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 hover:shadow-md transition-shadow">
            <div class="flex items-start gap-3 mb-3">
                <div class="w-10 h-10 bg-brand-primary/10 rounded-lg flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-brand-primary">
                        @if(str_contains($doc->mime_type ?? '', 'pdf')) picture_as_pdf
                        @elseif(str_contains($doc->mime_type ?? '', 'word') || str_contains($doc->mime_type ?? '', 'document')) description
                        @elseif(str_contains($doc->mime_type ?? '', 'image')) image
                        @elseif(str_contains($doc->mime_type ?? '', 'spreadsheet') || str_contains($doc->mime_type ?? '', 'excel')) table_chart
                        @else insert_drive_file
                        @endif
                    </span>
                </div>
                <div class="flex-1 min-w-0">
                    <h3 class="text-sm font-semibold text-gray-800 truncate">{{ $doc->judul }}</h3>
                    <p class="text-xs text-gray-500">{{ $doc->folder->nama_folder ?? 'Tanpa Folder' }}</p>
                </div>
            </div>
            
            <div class="space-y-1.5 mb-3">
                <div class="flex items-center justify-between text-xs">
                    <span class="text-gray-500">Kategori:</span>
                    <span class="px-2 py-0.5 bg-blue-100 text-blue-800 rounded-full font-semibold">{{ ucfirst(str_replace('_', ' ', $doc->kategori)) }}</span>
                </div>
                <div class="flex items-center justify-between text-xs">
                    <span class="text-gray-500">Ukuran:</span>
                    <span class="text-gray-700 font-medium">{{ number_format($doc->file_size / 1024, 1) }} KB</span>
                </div>
                <div class="flex items-center justify-between text-xs">
                    <span class="text-gray-500">Upload:</span>
                    <span class="text-gray-700">{{ $doc->created_at->format('d M Y') }}</span>
                </div>
                @if($doc->visibility != 'public')
                <div class="flex items-center justify-between text-xs">
                    <span class="text-gray-500">Akses:</span>
                    <span class="px-2 py-0.5 {{ $doc->visibility == 'private' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800' }} rounded-full font-semibold">{{ ucfirst($doc->visibility) }}</span>
                </div>
                @endif
            </div>

            @if($doc->deskripsi)
            <p class="text-xs text-gray-600 mb-3 line-clamp-2">{{ $doc->deskripsi }}</p>
            @endif

            <div class="flex items-center gap-2 pt-3 border-t border-gray-200">
                <a href="{{ route('bk.documents.download', $doc) }}" class="flex-1 px-3 py-1.5 bg-brand-primary text-white text-xs font-semibold rounded-lg hover:bg-brand-secondary transition-colors flex items-center justify-center gap-1">
                    <span class="material-symbols-outlined !text-sm">download</span>
                    Download
                </a>
                <form action="{{ route('bk.documents.destroy', $doc) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus dokumen ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="px-3 py-1.5 bg-red-100 text-red-600 text-xs font-semibold rounded-lg hover:bg-red-200 transition-colors flex items-center gap-1">
                        <span class="material-symbols-outlined !text-sm">delete</span>
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div class="col-span-full bg-white rounded-lg shadow-sm border border-gray-200 p-12 text-center">
            <span class="material-symbols-outlined text-6xl text-gray-300">folder_open</span>
            <p class="text-gray-500 mt-4">Belum ada dokumen</p>
            <a href="{{ route('bk.documents.create') }}" class="inline-flex items-center gap-2 mt-4 px-4 py-2 bg-brand-primary text-white text-sm font-semibold rounded-lg hover:bg-brand-secondary transition-colors">
                <span class="material-symbols-outlined !text-base">upload</span>
                Upload Dokumen Pertama
            </a>
        </div>
        @endforelse
    </div>

    @if($documents->hasPages())
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">{{ $documents->links() }}</div>
    @endif
</div>
@endsection

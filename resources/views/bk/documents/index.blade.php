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
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama dokumen..." class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent text-sm">
            <select name="folder_id" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent text-sm">
                <option value="">Semua Folder</option>
                @foreach($folders as $folder)
                    <option value="{{ $folder->id }}" {{ request('folder_id') == $folder->id ? 'selected' : '' }}>{{ $folder->name }}</option>
                @endforeach
            </select>
            <select name="document_type" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent text-sm">
                <option value="">Semua Jenis</option>
                <option value="session_report" {{ request('document_type') == 'session_report' ? 'selected' : '' }}>Laporan Sesi</option>
                <option value="assessment" {{ request('document_type') == 'assessment' ? 'selected' : '' }}>Asesmen</option>
                <option value="referral_letter" {{ request('document_type') == 'referral_letter' ? 'selected' : '' }}>Surat Rujukan</option>
                <option value="consent_form" {{ request('document_type') == 'consent_form' ? 'selected' : '' }}>Form Persetujuan</option>
                <option value="other" {{ request('document_type') == 'other' ? 'selected' : '' }}>Lainnya</option>
            </select>
            <button type="submit" class="px-4 py-2 bg-brand-primary text-white text-sm font-semibold rounded-lg hover:bg-brand-secondary transition-colors flex items-center justify-center gap-2">
                <span class="material-symbols-outlined !text-base">search</span>
                Filter
            </button>
        </form>
    </div>

    <!-- Summary Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-600 font-semibold uppercase">Total Dokumen</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $documents->total() }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-blue-600">description</span>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-600 font-semibold uppercase">Total Folder</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $folders->count() }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-green-600">folder</span>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-600 font-semibold uppercase">Upload Bulan Ini</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $documents->where('created_at', '>=', now()->startOfMonth())->count() }}</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-purple-600">upload</span>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-600 font-semibold uppercase">Total Ukuran</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ number_format($documents->sum('file_size') / 1024 / 1024, 1) }} MB</p>
                </div>
                <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-yellow-600">storage</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Documents Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($documents as $document)
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 hover:shadow-md transition-shadow">
            <div class="flex items-start justify-between mb-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-brand-primary/10 rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined text-brand-primary">
                            @if(str_contains($document->file_type, 'pdf')) picture_as_pdf
                            @elseif(str_contains($document->file_type, 'word')) description
                            @elseif(str_contains($document->file_type, 'image')) image
                            @else insert_drive_file
                            @endif
                        </span>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-sm font-semibold text-gray-800 line-clamp-1">{{ $document->title }}</h3>
                        <p class="text-xs text-gray-500">{{ $document->folder->name ?? 'Tanpa Folder' }}</p>
                    </div>
                </div>
            </div>
            
            <div class="space-y-2 mb-3">
                <div class="flex items-center justify-between text-xs">
                    <span class="text-gray-600">Jenis:</span>
                    <span class="px-2 py-0.5 bg-blue-100 text-blue-800 rounded-full font-semibold">
                        {{ ucfirst(str_replace('_', ' ', $document->document_type)) }}
                    </span>
                </div>
                <div class="flex items-center justify-between text-xs">
                    <span class="text-gray-600">Ukuran:</span>
                    <span class="text-gray-800 font-medium">{{ number_format($document->file_size / 1024, 1) }} KB</span>
                </div>
                <div class="flex items-center justify-between text-xs">
                    <span class="text-gray-600">Upload:</span>
                    <span class="text-gray-800">{{ \Carbon\Carbon::parse($document->created_at)->format('d M Y') }}</span>
                </div>
                @if($document->student_id)
                <div class="flex items-center justify-between text-xs">
                    <span class="text-gray-600">Siswa:</span>
                    <span class="text-gray-800 font-medium">{{ $document->student->name }}</span>
                </div>
                @endif
            </div>

            @if($document->description)
            <p class="text-xs text-gray-600 mb-3 line-clamp-2">{{ $document->description }}</p>
            @endif

            <div class="flex items-center gap-2 pt-3 border-t border-gray-200">
                <a href="{{ route('bk.documents.download', $document) }}" class="flex-1 px-3 py-1.5 bg-brand-primary text-white text-xs font-semibold rounded-lg hover:bg-brand-secondary transition-colors flex items-center justify-center gap-1">
                    <span class="material-symbols-outlined !text-sm">download</span>
                    Download
                </a>
                <form action="{{ route('bk.documents.destroy', $document) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus dokumen ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-3 py-1.5 bg-red-100 text-red-600 text-xs font-semibold rounded-lg hover:bg-red-200 transition-colors flex items-center gap-1">
                        <span class="material-symbols-outlined !text-sm">delete</span>
                        Hapus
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
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
        {{ $documents->links() }}
    </div>
    @endif
</div>
@endsection

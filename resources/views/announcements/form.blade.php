@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('announcements.index') }}" class="text-xs text-gray-400 hover:text-[#033E8C] flex items-center gap-1"><span class="material-symbols-outlined !text-sm">arrow_back</span> Kembali</a>
        <h1 class="text-xl font-bold text-slate-800 mt-2">{{ isset($announcement) ? 'Edit' : 'Buat' }} Pengumuman</h1>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl p-6">
        @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-600 text-xs rounded-lg p-3 mb-4">
            @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
        @endif

        <form method="POST" action="{{ isset($announcement) ? route('announcements.update', $announcement) : route('announcements.store') }}">
            @csrf
            @if(isset($announcement)) @method('PUT') @endif

            <div class="mb-4">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Judul *</label>
                <input type="text" name="judul" value="{{ old('judul', $announcement->judul ?? '') }}" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]" placeholder="Judul pengumuman...">
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Kategori *</label>
                    <select name="kategori" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:border-[#033E8C]">
                        @foreach(['umum' => 'Umum', 'akademik' => 'Akademik', 'keuangan' => 'Keuangan', 'kegiatan' => 'Kegiatan'] as $val => $label)
                        <option value="{{ $val }}" {{ old('kategori', $announcement->kategori ?? '') == $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Prioritas *</label>
                    <select name="prioritas" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:border-[#033E8C]">
                        @foreach(['normal' => 'Normal', 'penting' => 'Penting', 'urgent' => 'Urgent'] as $val => $label)
                        <option value="{{ $val }}" {{ old('prioritas', $announcement->prioritas ?? '') == $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Tanggal Publish *</label>
                    <input type="date" name="tanggal_publish" value="{{ old('tanggal_publish', isset($announcement) ? $announcement->tanggal_publish->format('Y-m-d') : now()->format('Y-m-d')) }}" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:border-[#033E8C]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Expired</label>
                    <input type="date" name="tanggal_expired" value="{{ old('tanggal_expired', isset($announcement) && $announcement->tanggal_expired ? $announcement->tanggal_expired->format('Y-m-d') : '') }}" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:border-[#033E8C]">
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Konten *</label>
                <textarea name="konten" rows="6" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]" placeholder="Isi pengumuman...">{{ old('konten', $announcement->konten ?? '') }}</textarea>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="px-6 py-2 bg-[#033E8C] text-white rounded-lg font-bold text-xs hover:bg-blue-700 transition-colors">{{ isset($announcement) ? 'Simpan' : 'Publikasikan' }}</button>
                <a href="{{ route('announcements.index') }}" class="px-6 py-2 border border-gray-200 text-gray-600 rounded-lg font-bold text-xs hover:bg-gray-50 transition-colors">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

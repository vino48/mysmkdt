@extends('layouts.app')
@php $isEdit = isset($event); @endphp

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('events.index') }}" class="text-xs text-gray-400 hover:text-[#1d63ed] flex items-center gap-1"><span class="material-symbols-outlined !text-sm">arrow_back</span> Kembali</a>
        <h1 class="text-xl font-bold text-slate-800 mt-2">{{ $isEdit ? 'Edit' : 'Tambah' }} Event</h1>
    </div>
    <div class="bg-white border border-gray-200 rounded-xl p-6">
        @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-600 text-xs rounded-lg p-3 mb-4">
            @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
        @endif
        <form method="POST" action="{{ $isEdit ? route('events.update', $event) : route('events.store') }}">
            @csrf
            @if($isEdit) @method('PUT') @endif
            <div class="mb-4">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Judul Event *</label>
                <input type="text" name="judul" value="{{ old('judul', $event->judul ?? '') }}" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]">
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Kategori *</label>
                    <select name="kategori" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]">
                        @foreach(['akademik'=>'Akademik','kesiswaan'=>'Kesiswaan','keagamaan'=>'Keagamaan','olahraga'=>'Olahraga','seni'=>'Seni','lainnya'=>'Lainnya'] as $v => $l)
                        <option value="{{ $v }}" {{ old('kategori', $event->kategori ?? '') == $v ? 'selected' : '' }}>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Lokasi</label>
                    <input type="text" name="lokasi" value="{{ old('lokasi', $event->lokasi ?? '') }}" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]">
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Tanggal Mulai *</label>
                    <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai', isset($event) ? $event->tanggal_mulai->format('Y-m-d') : '') }}" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai', isset($event) && $event->tanggal_selesai ? $event->tanggal_selesai->format('Y-m-d') : '') }}" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]">
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Penyelenggara</label>
                    <input type="text" name="penyelenggara" value="{{ old('penyelenggara', $event->penyelenggara ?? '') }}" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Target Peserta</label>
                    <input type="number" name="peserta_target" value="{{ old('peserta_target', $event->peserta_target ?? '') }}" min="0" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Anggaran (Rp)</label>
                    <input type="number" name="anggaran" value="{{ old('anggaran', $event->anggaran ?? 0) }}" min="0" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]">
                </div>
            </div>
            @if($isEdit)
            <div class="mb-4">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Status</label>
                <select name="status" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]">
                    @foreach(['draft'=>'Draft','disetujui'=>'Disetujui','berlangsung'=>'Berlangsung','selesai'=>'Selesai','batal'=>'Batal'] as $v => $l)
                    <option value="{{ $v }}" {{ old('status', $event->status) == $v ? 'selected' : '' }}>{{ $l }}</option>
                    @endforeach
                </select>
            </div>
            @endif
            <div class="mb-6">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Deskripsi</label>
                <textarea name="deskripsi" rows="3" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]">{{ old('deskripsi', $event->deskripsi ?? '') }}</textarea>
            </div>
            <div class="flex gap-3">
                <button type="submit" class="px-6 py-2 bg-[#1d63ed] text-white rounded-lg font-bold text-xs hover:bg-blue-700">{{ $isEdit ? 'Perbarui' : 'Simpan' }}</button>
                <a href="{{ route('events.index') }}" class="px-6 py-2 border border-gray-200 text-gray-600 rounded-lg font-bold text-xs hover:bg-gray-50">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

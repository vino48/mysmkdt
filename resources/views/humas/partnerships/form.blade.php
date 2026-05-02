@extends('layouts.app')
@php $isEdit = isset($partnership); @endphp

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('partnerships.index') }}" class="text-xs text-gray-400 hover:text-[#1d63ed] flex items-center gap-1"><span class="material-symbols-outlined !text-sm">arrow_back</span> Kembali</a>
        <h1 class="text-xl font-bold text-slate-800 mt-2">{{ $isEdit ? 'Edit' : 'Tambah' }} Kerjasama</h1>
    </div>
    <div class="bg-white border border-gray-200 rounded-xl p-6">
        @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-600 text-xs rounded-lg p-3 mb-4">
            @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
        @endif
        <form method="POST" action="{{ $isEdit ? route('partnerships.update', $partnership) : route('partnerships.store') }}">
            @csrf
            @if($isEdit) @method('PUT') @endif
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Mitra *</label>
                    <input type="text" name="nama_mitra" value="{{ old('nama_mitra', $partnership->nama_mitra ?? '') }}" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Jenis Mitra *</label>
                    <select name="jenis" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]">
                        @foreach(['du_di'=>'DU/DI (Dunia Usaha/Industri)','perguruan_tinggi'=>'Perguruan Tinggi','pemerintah'=>'Pemerintah','ngo'=>'NGO/Yayasan','lainnya'=>'Lainnya'] as $v => $l)
                        <option value="{{ $v }}" {{ old('jenis', $partnership->jenis ?? '') == $v ? 'selected' : '' }}>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="mb-4">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Bidang Kerjasama *</label>
                <input type="text" name="bidang_kerjasama" value="{{ old('bidang_kerjasama', $partnership->bidang_kerjasama ?? '') }}" required placeholder="PKL, Magang, Beasiswa, Pelatihan..." class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]">
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Nomor MoU</label>
                    <input type="text" name="nomor_mou" value="{{ old('nomor_mou', $partnership->nomor_mou ?? '') }}" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Tanggal Mulai *</label>
                    <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai', isset($partnership) ? $partnership->tanggal_mulai->format('Y-m-d') : '') }}" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Tanggal Berakhir</label>
                    <input type="date" name="tanggal_berakhir" value="{{ old('tanggal_berakhir', isset($partnership) && $partnership->tanggal_berakhir ? $partnership->tanggal_berakhir->format('Y-m-d') : '') }}" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]">
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">PIC Mitra</label>
                    <input type="text" name="pic_mitra" value="{{ old('pic_mitra', $partnership->pic_mitra ?? '') }}" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Kontak Mitra</label>
                    <input type="text" name="kontak_mitra" value="{{ old('kontak_mitra', $partnership->kontak_mitra ?? '') }}" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">PIC Sekolah</label>
                    <input type="text" name="pic_sekolah" value="{{ old('pic_sekolah', $partnership->pic_sekolah ?? '') }}" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]">
                </div>
            </div>
            @if($isEdit)
            <div class="mb-4">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Status</label>
                <select name="status" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]">
                    @foreach(['aktif'=>'Aktif','expired'=>'Expired','draft'=>'Draft'] as $v => $l)
                    <option value="{{ $v }}" {{ old('status', $partnership->status) == $v ? 'selected' : '' }}>{{ $l }}</option>
                    @endforeach
                </select>
            </div>
            @endif
            <div class="mb-6">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Deskripsi</label>
                <textarea name="deskripsi" rows="3" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]">{{ old('deskripsi', $partnership->deskripsi ?? '') }}</textarea>
            </div>
            <div class="flex gap-3">
                <button type="submit" class="px-6 py-2 bg-[#1d63ed] text-white rounded-lg font-bold text-xs hover:bg-blue-700">{{ $isEdit ? 'Perbarui' : 'Simpan' }}</button>
                <a href="{{ route('partnerships.index') }}" class="px-6 py-2 border border-gray-200 text-gray-600 rounded-lg font-bold text-xs hover:bg-gray-50">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

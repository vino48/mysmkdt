@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('competency-skills.index') }}" class="text-xs text-gray-400 hover:text-[#033E8C] flex items-center gap-1">
            <span class="material-symbols-outlined !text-sm">arrow_back</span> Kembali
        </a>
        <h1 class="text-xl font-bold text-slate-800 mt-2">{{ isset($competencySkill) ? 'Edit' : 'Tambah' }} Kompetensi Keahlian</h1>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl p-6">
        @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-600 text-xs rounded-lg p-3 mb-4">
            @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
        @endif

        <form method="POST" action="{{ isset($competencySkill) ? route('competency-skills.update', $competencySkill) : route('competency-skills.store') }}">
            @csrf
            @if(isset($competencySkill)) @method('PUT') @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Kode Kompetensi *</label>
                    <input type="text" name="kode_kompetensi" value="{{ old('kode_kompetensi', $competencySkill->kode_kompetensi ?? '') }}" required
                        class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]" placeholder="TKJ">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Bidang Keahlian</label>
                    <input type="text" name="bidang_keahlian" value="{{ old('bidang_keahlian', $competencySkill->bidang_keahlian ?? '') }}"
                        class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]" placeholder="Teknologi Informasi">
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Kompetensi *</label>
                <input type="text" name="nama_kompetensi" value="{{ old('nama_kompetensi', $competencySkill->nama_kompetensi ?? '') }}" required
                    class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]" placeholder="Teknik Komputer & Jaringan">
            </div>

            <div class="mb-4">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Kepala Program Studi</label>
                <select name="kaprodi_id" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]">
                    <option value="">-- Pilih Kaprodi --</option>
                    @foreach($teachers as $teacher)
                    <option value="{{ $teacher->id }}" {{ old('kaprodi_id', $competencySkill->kaprodi_id ?? '') == $teacher->id ? 'selected' : '' }}>{{ $teacher->nama_lengkap }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-6">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Deskripsi</label>
                <textarea name="deskripsi" rows="3" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]">{{ old('deskripsi', $competencySkill->deskripsi ?? '') }}</textarea>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="px-6 py-2 bg-[#033E8C] text-white rounded-lg font-bold text-xs hover:bg-blue-700 transition-colors">
                    {{ isset($competencySkill) ? 'Simpan Perubahan' : 'Tambah Data' }}
                </button>
                <a href="{{ route('competency-skills.index') }}" class="px-6 py-2 border border-gray-200 text-gray-600 rounded-lg font-bold text-xs hover:bg-gray-50 transition-colors">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

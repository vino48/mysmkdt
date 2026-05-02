@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('subjects.index') }}" class="text-xs text-gray-400 hover:text-[#033E8C] flex items-center gap-1"><span class="material-symbols-outlined !text-sm">arrow_back</span> Kembali</a>
        <h1 class="text-xl font-bold text-slate-800 mt-2">{{ isset($subject) ? 'Edit' : 'Tambah' }} Mata Pelajaran</h1>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl p-6">
        @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-600 text-xs rounded-lg p-3 mb-4">
            @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
        @endif

        <form method="POST" action="{{ isset($subject) ? route('subjects.update', $subject) : route('subjects.store') }}">
            @csrf
            @if(isset($subject)) @method('PUT') @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Kode Mapel *</label>
                    <input type="text" name="kode_mapel" value="{{ old('kode_mapel', $subject->kode_mapel ?? '') }}" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]" placeholder="MTK">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Kategori *</label>
                    <select name="kategori" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]">
                        <option value="normatif" {{ old('kategori', $subject->kategori ?? '') == 'normatif' ? 'selected' : '' }}>Normatif (Umum)</option>
                        <option value="adaptif" {{ old('kategori', $subject->kategori ?? '') == 'adaptif' ? 'selected' : '' }}>Adaptif</option>
                        <option value="produktif" {{ old('kategori', $subject->kategori ?? '') == 'produktif' ? 'selected' : '' }}>Produktif (Kejuruan)</option>
                    </select>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Mata Pelajaran *</label>
                <input type="text" name="nama_mapel" value="{{ old('nama_mapel', $subject->nama_mapel ?? '') }}" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]" placeholder="Matematika">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Jurusan (opsional)</label>
                    <select name="competency_skill_id" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]">
                        <option value="">Umum (semua jurusan)</option>
                        @foreach($skills as $skill)
                        <option value="{{ $skill->id }}" {{ old('competency_skill_id', $subject->competency_skill_id ?? '') == $skill->id ? 'selected' : '' }}>{{ $skill->kode_kompetensi }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Jam/Minggu *</label>
                    <input type="number" name="jam_per_minggu" value="{{ old('jam_per_minggu', $subject->jam_per_minggu ?? 2) }}" required min="1" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">KKM *</label>
                    <input type="number" name="kkm" value="{{ old('kkm', $subject->kkm ?? 75) }}" required min="0" max="100" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]">
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Deskripsi</label>
                <textarea name="deskripsi" rows="2" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]">{{ old('deskripsi', $subject->deskripsi ?? '') }}</textarea>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="px-6 py-2 bg-[#033E8C] text-white rounded-lg font-bold text-xs hover:bg-blue-700 transition-colors">{{ isset($subject) ? 'Simpan Perubahan' : 'Tambah Mapel' }}</button>
                <a href="{{ route('subjects.index') }}" class="px-6 py-2 border border-gray-200 text-gray-600 rounded-lg font-bold text-xs hover:bg-gray-50 transition-colors">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('classes.index') }}" class="text-xs text-gray-400 hover:text-[#033E8C] flex items-center gap-1">
            <span class="material-symbols-outlined !text-sm">arrow_back</span> Kembali
        </a>
        <h1 class="text-xl font-bold text-slate-800 mt-2">{{ isset($classRoom) ? 'Edit' : 'Tambah' }} Kelas</h1>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl p-6">
        @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-600 text-xs rounded-lg p-3 mb-4">
            @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
        @endif

        <form method="POST" action="{{ isset($classRoom) ? route('classes.update', $classRoom) : route('classes.store') }}">
            @csrf
            @if(isset($classRoom)) @method('PUT') @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Kelas *</label>
                    <input type="text" name="nama_kelas" value="{{ old('nama_kelas', $classRoom->nama_kelas ?? '') }}" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]" placeholder="X TKJ 1">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Tingkat *</label>
                    <select name="tingkat" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]">
                        <option value="10" {{ old('tingkat', $classRoom->tingkat ?? '') == 10 ? 'selected' : '' }}>X (Sepuluh)</option>
                        <option value="11" {{ old('tingkat', $classRoom->tingkat ?? '') == 11 ? 'selected' : '' }}>XI (Sebelas)</option>
                        <option value="12" {{ old('tingkat', $classRoom->tingkat ?? '') == 12 ? 'selected' : '' }}>XII (Dua Belas)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Nomor Kelas *</label>
                    <input type="number" name="nomor_kelas" value="{{ old('nomor_kelas', $classRoom->nomor_kelas ?? 1) }}" required min="1" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Kompetensi Keahlian *</label>
                    <select name="competency_skill_id" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]">
                        @foreach($skills as $skill)
                        <option value="{{ $skill->id }}" {{ old('competency_skill_id', $classRoom->competency_skill_id ?? '') == $skill->id ? 'selected' : '' }}>{{ $skill->kode_kompetensi }} - {{ $skill->nama_kompetensi }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Wali Kelas</label>
                    <select name="wali_kelas_id" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]">
                        <option value="">-- Pilih Wali Kelas --</option>
                        @foreach($teachers as $teacher)
                        <option value="{{ $teacher->id }}" {{ old('wali_kelas_id', $classRoom->wali_kelas_id ?? '') == $teacher->id ? 'selected' : '' }}>{{ $teacher->nama_lengkap }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Kapasitas *</label>
                    <input type="number" name="kapasitas" value="{{ old('kapasitas', $classRoom->kapasitas ?? 36) }}" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Ruang Kelas</label>
                    <input type="text" name="ruang_kelas" value="{{ old('ruang_kelas', $classRoom->ruang_kelas ?? '') }}" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Tahun Ajaran *</label>
                    <input type="text" name="tahun_ajaran" value="{{ old('tahun_ajaran', $classRoom->tahun_ajaran ?? '2025/2026') }}" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]">
                </div>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="px-6 py-2 bg-[#033E8C] text-white rounded-lg font-bold text-xs hover:bg-blue-700 transition-colors">
                    {{ isset($classRoom) ? 'Simpan Perubahan' : 'Tambah Kelas' }}
                </button>
                <a href="{{ route('classes.index') }}" class="px-6 py-2 border border-gray-200 text-gray-600 rounded-lg font-bold text-xs hover:bg-gray-50 transition-colors">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

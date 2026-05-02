@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('teachers.index') }}" class="text-xs text-gray-400 hover:text-[#033E8C] flex items-center gap-1">
            <span class="material-symbols-outlined !text-sm">arrow_back</span> Kembali
        </a>
        <h1 class="text-xl font-bold text-slate-800 mt-2">{{ isset($teacher) ? 'Edit' : 'Tambah' }} Guru/Pegawai</h1>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl p-6">
        @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-600 text-xs rounded-lg p-3 mb-4">
            @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
        @endif

        <form method="POST" action="{{ isset($teacher) ? route('teachers.update', $teacher) : route('teachers.store') }}">
            @csrf
            @if(isset($teacher)) @method('PUT') @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Lengkap *</label>
                    <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $teacher->nama_lengkap ?? '') }}" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Email *</label>
                    <input type="email" name="email" value="{{ old('email', $teacher->email ?? '') }}" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">NIP</label>
                    <input type="text" name="nip" value="{{ old('nip', $teacher->nip ?? '') }}" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]">
                        <option value="">-- Pilih --</option>
                        <option value="L" {{ old('jenis_kelamin', $teacher->jenis_kelamin ?? '') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ old('jenis_kelamin', $teacher->jenis_kelamin ?? '') == 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">No. HP</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp', $teacher->no_hp ?? '') }}" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Jabatan</label>
                    <input type="text" name="jabatan" value="{{ old('jabatan', $teacher->jabatan ?? '') }}" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]" placeholder="Guru Mapel">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Status Kepegawaian</label>
                    <select name="status_kepegawaian" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]">
                        <option value="Aktif" {{ old('status_kepegawaian', $teacher->status_kepegawaian ?? '') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="Non-Aktif" {{ old('status_kepegawaian', $teacher->status_kepegawaian ?? '') == 'Non-Aktif' ? 'selected' : '' }}>Non-Aktif</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Kompetensi Keahlian</label>
                    <select name="competency_skill_id" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]">
                        <option value="">-- Pilih --</option>
                        @foreach($skills as $skill)
                        <option value="{{ $skill->id }}" {{ old('competency_skill_id', $teacher->competency_skill_id ?? '') == $skill->id ? 'selected' : '' }}>{{ $skill->kode_kompetensi }} - {{ $skill->nama_kompetensi }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Kode Guru Legacy</label>
                <input type="number" name="kode_guru_legacy" value="{{ old('kode_guru_legacy', $teacher->kode_guru_legacy ?? '') }}" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]" placeholder="1-111 (untuk mapping jadwal Excel)">
            </div>

            <div class="flex gap-3">
                <button type="submit" class="px-6 py-2 bg-[#033E8C] text-white rounded-lg font-bold text-xs hover:bg-blue-700 transition-colors">
                    {{ isset($teacher) ? 'Simpan Perubahan' : 'Tambah Guru' }}
                </button>
                <a href="{{ route('teachers.index') }}" class="px-6 py-2 border border-gray-200 text-gray-600 rounded-lg font-bold text-xs hover:bg-gray-50 transition-colors">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

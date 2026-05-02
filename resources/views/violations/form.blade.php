@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('violations.index') }}" class="text-xs text-gray-400 hover:text-[#033E8C] flex items-center gap-1"><span class="material-symbols-outlined !text-sm">arrow_back</span> Kembali</a>
        <h1 class="text-xl font-bold text-slate-800 mt-2">{{ isset($violation) ? 'Edit' : 'Catat' }} Pelanggaran</h1>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl p-6">
        @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-600 text-xs rounded-lg p-3 mb-4">
            @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
        @endif

        <form method="POST" action="{{ isset($violation) ? route('violations.update', $violation) : route('violations.store') }}">
            @csrf
            @if(isset($violation)) @method('PUT') @endif
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Siswa *</label>
                    <select name="student_id" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]">
                        <option value="">-- Pilih Siswa --</option>
                        @foreach($students as $student)
                        <option value="{{ $student->id }}" {{ (isset($violation) && $violation->student_id == $student->id) ? 'selected' : '' }}>{{ $student->nama_lengkap }} ({{ $student->classRoom->nama_kelas ?? '-' }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Tanggal *</label>
                    <input type="date" name="tanggal" value="{{ isset($violation) ? $violation->tanggal->format('Y-m-d') : now()->format('Y-m-d') }}" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Kategori *</label>
                    <select name="kategori" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]">
                        <option value="ringan" {{ (isset($violation) && $violation->kategori == 'ringan') ? 'selected' : '' }}>Ringan (1-10 poin)</option>
                        <option value="sedang" {{ (isset($violation) && $violation->kategori == 'sedang') ? 'selected' : '' }}>Sedang (11-30 poin)</option>
                        <option value="berat" {{ (isset($violation) && $violation->kategori == 'berat') ? 'selected' : '' }}>Berat (31+ poin)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Poin *</label>
                    <input type="number" name="poin" value="{{ isset($violation) ? $violation->poin : 5 }}" required min="1" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]">
                </div>
            </div>
            <div class="mb-4">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Pelanggaran *</label>
                <textarea name="pelanggaran" rows="3" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]" placeholder="Deskripsi pelanggaran yang dilakukan...">{{ isset($violation) ? $violation->pelanggaran : '' }}</textarea>
            </div>
            <div class="mb-4">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Sanksi</label>
                <textarea name="sanksi" rows="2" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]" placeholder="Sanksi yang diberikan...">{{ old('sanksi', isset($violation) ? $violation->sanksi : '') }}</textarea>
            </div>
            <div class="mb-6">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Tindak Lanjut</label>
                <textarea name="tindak_lanjut" rows="2" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]" placeholder="Rencana tindak lanjut...">{{ old('tindak_lanjut', isset($violation) ? $violation->tindak_lanjut : '') }}</textarea>
            </div>
            <div class="flex gap-3">
                <button type="submit" class="px-6 py-2 bg-[#033E8C] text-white rounded-lg font-bold text-xs hover:bg-blue-700 transition-colors">Simpan</button>
                <a href="{{ route('violations.index') }}" class="px-6 py-2 border border-gray-200 text-gray-600 rounded-lg font-bold text-xs hover:bg-gray-50 transition-colors">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

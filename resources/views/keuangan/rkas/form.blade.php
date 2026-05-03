@extends('layouts.app')

@section('content')
<div class="space-y-6 max-w-3xl">
    <div class="flex items-center gap-3">
        <a href="{{ route('keuangan.rkas.index') }}" class="p-2 hover:bg-gray-100 rounded-lg">
            <span class="material-symbols-outlined !text-lg text-gray-500">arrow_back</span>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Tambah RKAS</h1>
            <p class="text-sm text-gray-500 mt-0.5">Rencana Kegiatan dan Anggaran Sekolah</p>
        </div>
    </div>

    <form method="POST" action="{{ route('keuangan.rkas.store') }}" class="space-y-6">
        @csrf
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4">
            <h3 class="text-sm font-bold text-gray-800 flex items-center gap-2">
                <span class="material-symbols-outlined !text-lg text-brand-primary">info</span> Detail Kegiatan
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Nama Kegiatan <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_kegiatan" value="{{ old('nama_kegiatan') }}" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs" required placeholder="Contoh: Pengadaan Buku Pelajaran">
                    @error('nama_kegiatan') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Program (8 SNP)</label>
                    <select name="program" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs">
                        <option value="">— Pilih —</option>
                        @foreach(['Standar Isi','Standar Proses','Standar Kompetensi Lulusan','Standar PTK','Standar Sarpras','Standar Pengelolaan','Standar Pembiayaan','Standar Penilaian'] as $p)
                        <option value="{{ $p }}" {{ old('program') === $p ? 'selected' : '' }}>{{ $p }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Komponen</label>
                    <input type="text" name="komponen" value="{{ old('komponen') }}" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs" placeholder="Komponen kegiatan">
                </div>
                <div>
                    <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Sumber Dana <span class="text-red-500">*</span></label>
                    <select name="sumber_dana" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs" required>
                        @foreach(['BOS','BOP','Komite','Yayasan','Lainnya'] as $sd)
                        <option value="{{ $sd }}" {{ old('sumber_dana') === $sd ? 'selected' : '' }}>{{ $sd }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Tahun Anggaran <span class="text-red-500">*</span></label>
                    <input type="text" name="tahun_anggaran" value="{{ old('tahun_anggaran', date('Y') . '/' . (date('Y')+1)) }}" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs" required placeholder="2025/2026">
                </div>
                <div>
                    <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Semester</label>
                    <select name="semester" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs">
                        <option value="tahunan">Tahunan</option>
                        <option value="1">Semester 1</option>
                        <option value="2">Semester 2</option>
                    </select>
                </div>
                <div>
                    <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Anggaran (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" name="anggaran" value="{{ old('anggaran') }}" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs" required min="0" step="1000" placeholder="0">
                    @error('anggaran') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="md:col-span-2">
                    <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Keterangan</label>
                    <textarea name="keterangan" rows="3" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs" placeholder="Keterangan tambahan...">{{ old('keterangan') }}</textarea>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('keuangan.rkas.index') }}" class="px-5 py-2.5 border border-gray-200 text-gray-600 rounded-lg text-xs font-semibold hover:bg-gray-50">Batal</a>
            <button type="submit" class="px-6 py-2.5 bg-brand-primary text-white rounded-lg text-xs font-semibold hover:bg-blue-700 flex items-center gap-2">
                <span class="material-symbols-outlined !text-sm">save</span> Simpan RKAS
            </button>
        </div>
    </form>
</div>
@endsection

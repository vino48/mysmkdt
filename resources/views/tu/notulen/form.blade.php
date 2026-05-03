@extends('layouts.app')

@section('content')
<div class="space-y-6 max-w-3xl">
    <!-- Header -->
    <div class="flex items-center gap-3">
        <a href="{{ route('tu.notulen.index') }}" class="p-2 hover:bg-gray-100 rounded-lg">
            <span class="material-symbols-outlined !text-lg text-gray-500">arrow_back</span>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Buat Notulen Rapat</h1>
            <p class="text-sm text-gray-500 mt-0.5">Dokumentasikan hasil rapat untuk arsip akreditasi</p>
        </div>
    </div>

    <form method="POST" action="{{ route('tu.notulen.store') }}" class="space-y-6">
        @csrf

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4">
            <h3 class="text-sm font-bold text-gray-800 flex items-center gap-2">
                <span class="material-symbols-outlined !text-lg text-orange-600">info</span> Informasi Rapat
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Judul Rapat <span class="text-red-500">*</span></label>
                    <input type="text" name="judul_rapat" value="{{ old('judul_rapat') }}" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500" required placeholder="Judul/topik rapat">
                    @error('judul_rapat') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Tanggal <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal" value="{{ old('tanggal', now()->format('Y-m-d')) }}" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500" required>
                </div>
                <div>
                    <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Tempat</label>
                    <input type="text" name="tempat" value="{{ old('tempat') }}" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500" placeholder="Ruang rapat, aula, dll">
                </div>
                <div>
                    <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Jam Mulai</label>
                    <input type="time" name="jam_mulai" value="{{ old('jam_mulai') }}" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500">
                </div>
                <div>
                    <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Jam Selesai</label>
                    <input type="time" name="jam_selesai" value="{{ old('jam_selesai') }}" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500">
                </div>
                <div class="md:col-span-2">
                    <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Pimpinan Rapat</label>
                    <input type="text" name="pimpinan_rapat" value="{{ old('pimpinan_rapat') }}" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500" placeholder="Nama pimpinan rapat">
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4">
            <h3 class="text-sm font-bold text-gray-800 flex items-center gap-2">
                <span class="material-symbols-outlined !text-lg text-orange-600">edit_note</span> Isi Notulen
            </h3>
            <div>
                <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Agenda Rapat <span class="text-red-500">*</span></label>
                <textarea name="agenda" rows="4" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500" required placeholder="Poin-poin agenda yang dibahas...">{{ old('agenda') }}</textarea>
                @error('agenda') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Pembahasan</label>
                <textarea name="pembahasan" rows="6" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500" placeholder="Detail pembahasan rapat...">{{ old('pembahasan') }}</textarea>
            </div>
            <div>
                <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Keputusan / Hasil Rapat</label>
                <textarea name="keputusan" rows="4" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500" placeholder="Keputusan yang diambil...">{{ old('keputusan') }}</textarea>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('tu.notulen.index') }}" class="px-5 py-2.5 border border-gray-200 text-gray-600 rounded-lg text-xs font-semibold hover:bg-gray-50">Batal</a>
            <button type="submit" class="px-6 py-2.5 bg-orange-600 text-white rounded-lg text-xs font-semibold hover:bg-orange-700 flex items-center gap-2">
                <span class="material-symbols-outlined !text-sm">save</span> Simpan Notulen
            </button>
        </div>
    </form>
</div>
@endsection

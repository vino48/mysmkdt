@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('lesson-plans.index') }}" class="text-xs text-gray-400 hover:text-[#1d63ed] flex items-center gap-1"><span class="material-symbols-outlined !text-sm">arrow_back</span> Kembali</a>
        <h1 class="text-xl font-bold text-slate-800 mt-2">{{ isset($lessonPlan) ? 'Edit' : 'Buat' }} Modul Ajar</h1>
        <p class="text-gray-400 text-xs mt-1">Format Kurikulum Merdeka</p>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl p-6">
        @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-600 text-xs rounded-lg p-3 mb-4">
            @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
        @endif

        @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-600 text-xs rounded-lg p-3 mb-4">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ isset($lessonPlan) ? route('lesson-plans.update', $lessonPlan) : route('lesson-plans.store') }}">
            @csrf
            @if(isset($lessonPlan)) @method('PUT') @endif

            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-3">Informasi Umum</p>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Mata Pelajaran *</label>
                    <select name="subject_id" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]">
                        @foreach($subjects as $subject)
                        <option value="{{ $subject->id }}" {{ old('subject_id', $lessonPlan->subject_id ?? '') == $subject->id ? 'selected' : '' }}>{{ $subject->nama_mapel }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Kelas *</label>
                    <select name="class_id" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]">
                        @foreach($classes as $class)
                        <option value="{{ $class->id }}" {{ old('class_id', $lessonPlan->class_id ?? '') == $class->id ? 'selected' : '' }}>{{ $class->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Fase</label>
                    <select name="fase" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]">
                        <option value="E" {{ old('fase', $lessonPlan->fase ?? '') == 'E' ? 'selected' : '' }}>Fase E (Kelas 10)</option>
                        <option value="F" {{ old('fase', $lessonPlan->fase ?? '') == 'F' ? 'selected' : '' }}>Fase F (Kelas 11-12)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Alokasi Waktu (JP) *</label>
                    <input type="number" name="alokasi_waktu" value="{{ old('alokasi_waktu', $lessonPlan->alokasi_waktu ?? 2) }}" required min="1" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]">
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Judul Modul Ajar *</label>
                <input type="text" name="judul_modul" value="{{ old('judul_modul', $lessonPlan->judul_modul ?? '') }}" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]" placeholder="Contoh: Topologi Jaringan Komputer">
            </div>

            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-3 mt-6">Capaian & Tujuan Pembelajaran</p>

            <div class="mb-4">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Capaian Pembelajaran (CP) *</label>
                <textarea name="capaian_pembelajaran" rows="3" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]" placeholder="Pada akhir fase E, peserta didik mampu...">{{ old('capaian_pembelajaran', $lessonPlan->capaian_pembelajaran ?? '') }}</textarea>
            </div>

            <div class="mb-4">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Tujuan Pembelajaran (TP) *</label>
                <textarea name="tujuan_pembelajaran" rows="3" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]" placeholder="Peserta didik mampu:&#10;1. Menjelaskan konsep...&#10;2. Mengidentifikasi...&#10;3. Menerapkan...">{{ old('tujuan_pembelajaran', $lessonPlan->tujuan_pembelajaran ?? '') }}</textarea>
            </div>

            <div class="mb-4">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Alur Tujuan Pembelajaran (ATP)</label>
                <textarea name="alur_tujuan_pembelajaran" rows="2" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]" placeholder="Urutan pembelajaran dari sederhana ke kompleks...">{{ old('alur_tujuan_pembelajaran', $lessonPlan->alur_tujuan_pembelajaran ?? '') }}</textarea>
            </div>

            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-3 mt-6">Kegiatan Pembelajaran</p>

            <div class="mb-4">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Materi Pembelajaran</label>
                <textarea name="materi_pembelajaran" rows="3" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]" placeholder="Uraian materi esensial...">{{ old('materi_pembelajaran', $lessonPlan->materi_pembelajaran ?? '') }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Model/Metode Pembelajaran</label>
                    <textarea name="metode_pembelajaran" rows="2" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]" placeholder="PBL, PjBL, Discovery Learning, dll">{{ old('metode_pembelajaran', $lessonPlan->metode_pembelajaran ?? '') }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Media & Sumber Belajar</label>
                    <textarea name="media_sumber_belajar" rows="2" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]" placeholder="LCD, laptop, internet, buku paket, LKPD...">{{ old('media_sumber_belajar', $lessonPlan->media_sumber_belajar ?? '') }}</textarea>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Langkah-langkah Pembelajaran</label>
                <textarea name="langkah_pembelajaran" rows="5" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]" placeholder="Pendahuluan (15 menit):&#10;- Orientasi, apersepsi, motivasi&#10;&#10;Inti (90 menit):&#10;- Stimulasi: menampilkan video/gambar&#10;- Identifikasi masalah&#10;- Pengumpulan data&#10;- Pengolahan data&#10;- Verifikasi&#10;- Generalisasi&#10;&#10;Penutup (15 menit):&#10;- Refleksi, kesimpulan, tindak lanjut">{{ old('langkah_pembelajaran', $lessonPlan->langkah_pembelajaran ?? '') }}</textarea>
            </div>

            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-3 mt-6">Asesmen & Profil Pelajar Pancasila</p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Asesmen Formatif (Proses)</label>
                    <textarea name="asesmen_formatif" rows="2" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]" placeholder="Observasi, tanya jawab, diskusi, LKPD...">{{ old('asesmen_formatif', $lessonPlan->asesmen_formatif ?? '') }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Asesmen Sumatif (Hasil)</label>
                    <textarea name="asesmen_sumatif" rows="2" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]" placeholder="Tes tertulis, proyek, portofolio, praktik...">{{ old('asesmen_sumatif', $lessonPlan->asesmen_sumatif ?? '') }}</textarea>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Profil Pelajar Pancasila</label>
                <textarea name="profil_pelajar_pancasila" rows="2" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]" placeholder="Dimensi: Beriman, Mandiri, Bergotong-royong, Bernalar Kritis, Kreatif, Berkebinekaan Global">{{ old('profil_pelajar_pancasila', $lessonPlan->profil_pelajar_pancasila ?? '') }}</textarea>
            </div>

            <div class="mb-6">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Diferensiasi Pembelajaran</label>
                <textarea name="diferensiasi" rows="2" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]" placeholder="Diferensiasi konten/proses/produk untuk kebutuhan belajar yang berbeda...">{{ old('diferensiasi', $lessonPlan->diferensiasi ?? '') }}</textarea>
            </div>

            @if(isset($lessonPlan))
            <div class="mb-6">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Status</label>
                <select name="status" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]">
                    <option value="draft" {{ $lessonPlan->status == 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="final" {{ $lessonPlan->status == 'final' ? 'selected' : '' }}>Final</option>
                </select>
            </div>
            @endif

            <div class="flex gap-3">
                <button type="submit" class="px-6 py-2 bg-[#1d63ed] text-white rounded-lg font-bold text-xs hover:bg-blue-700 transition-colors">{{ isset($lessonPlan) ? 'Simpan Perubahan' : 'Simpan Modul Ajar' }}</button>
                <a href="{{ route('lesson-plans.index') }}" class="px-6 py-2 border border-gray-200 text-gray-600 rounded-lg font-bold text-xs hover:bg-gray-50 transition-colors">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

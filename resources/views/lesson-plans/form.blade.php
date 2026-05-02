@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('lesson-plans.index') }}" class="text-xs text-gray-400 hover:text-[#1d63ed] flex items-center gap-1"><span class="material-symbols-outlined !text-sm">arrow_back</span> Kembali</a>
        <h1 class="text-xl font-bold text-slate-800 mt-2">{{ isset($lessonPlan) ? 'Edit' : 'Buat' }} RPP</h1>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl p-6">
        @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-600 text-xs rounded-lg p-3 mb-4">
            @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
        @endif

        <form method="POST" action="{{ isset($lessonPlan) ? route('lesson-plans.update', $lessonPlan) : route('lesson-plans.store') }}">
            @csrf
            @if(isset($lessonPlan)) @method('PUT') @endif

            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-3">Informasi Umum</p>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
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
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Alokasi Waktu (JP) *</label>
                    <input type="number" name="alokasi_waktu" value="{{ old('alokasi_waktu', $lessonPlan->alokasi_waktu ?? 2) }}" required min="1" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]">
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Judul RPP *</label>
                <input type="text" name="judul_rpp" value="{{ old('judul_rpp', $lessonPlan->judul_rpp ?? '') }}" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]" placeholder="Contoh: Topologi Jaringan Komputer">
            </div>

            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-3 mt-6">Konten Pembelajaran</p>

            <div class="mb-4">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Kompetensi Dasar *</label>
                <textarea name="kompetensi_dasar" rows="2" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]" placeholder="3.1 Memahami konsep jaringan komputer...">{{ old('kompetensi_dasar', $lessonPlan->kompetensi_dasar ?? '') }}</textarea>
            </div>

            <div class="mb-4">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Tujuan Pembelajaran *</label>
                <textarea name="tujuan_pembelajaran" rows="2" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]" placeholder="Setelah mengikuti pembelajaran, siswa mampu...">{{ old('tujuan_pembelajaran', $lessonPlan->tujuan_pembelajaran ?? '') }}</textarea>
            </div>

            <div class="mb-4">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Materi Pembelajaran</label>
                <textarea name="materi_pembelajaran" rows="3" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]" placeholder="Uraian materi yang akan diajarkan...">{{ old('materi_pembelajaran', $lessonPlan->materi_pembelajaran ?? '') }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Metode Pembelajaran</label>
                    <textarea name="metode_pembelajaran" rows="2" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]" placeholder="Ceramah, diskusi, praktik...">{{ old('metode_pembelajaran', $lessonPlan->metode_pembelajaran ?? '') }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Penilaian</label>
                    <textarea name="penilaian" rows="2" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]" placeholder="Tes tertulis, praktik, observasi...">{{ old('penilaian', $lessonPlan->penilaian ?? '') }}</textarea>
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Langkah-langkah Pembelajaran</label>
                <textarea name="langkah_pembelajaran" rows="4" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]" placeholder="Pendahuluan (10 menit):&#10;- Salam dan doa&#10;- Apersepsi&#10;&#10;Inti (60 menit):&#10;- Penjelasan materi&#10;- Diskusi kelompok&#10;&#10;Penutup (10 menit):&#10;- Kesimpulan&#10;- Tugas">{{ old('langkah_pembelajaran', $lessonPlan->langkah_pembelajaran ?? '') }}</textarea>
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
                <button type="submit" class="px-6 py-2 bg-[#1d63ed] text-white rounded-lg font-bold text-xs hover:bg-blue-700 transition-colors">{{ isset($lessonPlan) ? 'Simpan Perubahan' : 'Simpan RPP' }}</button>
                <a href="{{ route('lesson-plans.index') }}" class="px-6 py-2 border border-gray-200 text-gray-600 rounded-lg font-bold text-xs hover:bg-gray-50 transition-colors">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

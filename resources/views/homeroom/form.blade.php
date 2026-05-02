@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('homeroom.index') }}" class="text-xs text-gray-400 hover:text-[#1d63ed] flex items-center gap-1"><span class="material-symbols-outlined !text-sm">arrow_back</span> Kembali</a>
        <h1 class="text-xl font-bold text-slate-800 mt-2">Catatan untuk {{ $student->nama_lengkap }}</h1>
        <p class="text-gray-400 text-xs mt-1">{{ $student->classRoom->nama_kelas ?? '-' }} • {{ $academicYear?->tahun_ajaran }} Sem {{ $academicYear?->semester }}</p>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl p-6">
        <form method="POST" action="{{ route('homeroom.store') }}">
            @csrf
            <input type="hidden" name="student_id" value="{{ $student->id }}">

            <div class="mb-4">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Catatan Akademik</label>
                <textarea name="catatan_akademik" rows="3" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]" placeholder="Perkembangan akademik siswa...">{{ $note->catatan_akademik ?? '' }}</textarea>
            </div>

            <div class="mb-4">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Catatan Sikap & Perilaku</label>
                <textarea name="catatan_sikap" rows="3" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]" placeholder="Sikap dan perilaku siswa selama semester...">{{ $note->catatan_sikap ?? '' }}</textarea>
            </div>

            <div class="mb-4">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Catatan Kehadiran</label>
                <textarea name="catatan_kehadiran" rows="2" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]" placeholder="Tingkat kehadiran dan kedisiplinan...">{{ $note->catatan_kehadiran ?? '' }}</textarea>
            </div>

            <div class="mb-6">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Rekomendasi</label>
                <textarea name="rekomendasi" rows="2" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]" placeholder="Saran dan rekomendasi untuk siswa/orang tua...">{{ $note->rekomendasi ?? '' }}</textarea>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="px-6 py-2 bg-[#1d63ed] text-white rounded-lg font-bold text-xs hover:bg-blue-700 transition-colors">Simpan Catatan</button>
                <a href="{{ route('homeroom.index') }}" class="px-6 py-2 border border-gray-200 text-gray-600 rounded-lg font-bold text-xs hover:bg-gray-50 transition-colors">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

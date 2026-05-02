@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('homeroom.index') }}" class="text-xs text-gray-400 hover:text-[#1d63ed] flex items-center gap-1"><span class="material-symbols-outlined !text-sm">arrow_back</span> Kembali</a>
        <h1 class="text-xl font-bold text-slate-800 mt-2">Catatan untuk {{ $student->nama_lengkap }}</h1>
        <p class="text-gray-400 text-xs mt-1">{{ $student->classRoom->nama_kelas ?? '-' }} • {{ $academicYear?->tahun_ajaran }} Sem {{ $academicYear?->semester }}</p>
    </div>

    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 text-xs rounded-lg p-3 mb-4 flex items-center gap-2">
        <span class="material-symbols-outlined !text-lg">check_circle</span> {{ session('success') }}
    </div>
    @endif

    {{-- Catatan dari guru lain (visible untuk wali kelas & admin) --}}
    @if($otherNotes->count())
    <div class="bg-amber-50 border border-amber-200 rounded-xl p-5 mb-6">
        <h3 class="text-xs font-bold text-amber-700 uppercase tracking-widest mb-3 flex items-center gap-2">
            <span class="material-symbols-outlined !text-sm">groups</span> Catatan dari Guru Lain ({{ $otherNotes->count() }})
        </h3>
        <div class="space-y-3">
            @foreach($otherNotes as $note)
            <div class="bg-white rounded-lg p-3 border border-amber-100">
                <div class="flex items-center justify-between mb-1">
                    <p class="text-xs font-bold text-slate-800">{{ $note->teacher->nama_lengkap }}</p>
                    <span class="px-2 py-0.5 rounded text-[9px] font-bold uppercase {{ $note->tipe == 'wali_kelas' ? 'bg-blue-50 text-blue-600' : 'bg-gray-100 text-gray-500' }}">{{ str_replace('_', ' ', $note->tipe) }}</span>
                </div>
                @if($note->catatan_akademik)
                <p class="text-[11px] text-gray-600"><span class="font-semibold text-gray-500">Akademik:</span> {{ $note->catatan_akademik }}</p>
                @endif
                @if($note->catatan_sikap)
                <p class="text-[11px] text-gray-600"><span class="font-semibold text-gray-500">Sikap:</span> {{ $note->catatan_sikap }}</p>
                @endif
                @if($note->rekomendasi)
                <p class="text-[11px] text-gray-500 italic mt-1">💡 {{ $note->rekomendasi }}</p>
                @endif
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Form catatan saya --}}
    <div class="bg-white border border-gray-200 rounded-xl p-6">
        <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-3">
            {{ $isWali ? '📋 Catatan Wali Kelas (Anda)' : '📝 Catatan Guru Pengampu (Anda)' }}
        </h3>

        <form method="POST" action="{{ route('homeroom.store') }}">
            @csrf
            <input type="hidden" name="student_id" value="{{ $student->id }}">

            <div class="mb-4">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Catatan Akademik</label>
                <textarea name="catatan_akademik" rows="3" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]" placeholder="Perkembangan akademik, nilai, tugas...">{{ $myNote->catatan_akademik ?? '' }}</textarea>
            </div>

            <div class="mb-4">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Catatan Sikap & Perilaku</label>
                <textarea name="catatan_sikap" rows="3" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]" placeholder="Kedisiplinan, partisipasi, kerja sama...">{{ $myNote->catatan_sikap ?? '' }}</textarea>
            </div>

            @if($isWali)
            <div class="mb-4">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Catatan Kehadiran</label>
                <textarea name="catatan_kehadiran" rows="2" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]" placeholder="Tingkat kehadiran, keterlambatan...">{{ $myNote->catatan_kehadiran ?? '' }}</textarea>
            </div>
            @endif

            <div class="mb-6">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Rekomendasi / Saran</label>
                <textarea name="rekomendasi" rows="2" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]" placeholder="Saran untuk siswa atau orang tua...">{{ $myNote->rekomendasi ?? '' }}</textarea>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="px-6 py-2 bg-[#1d63ed] text-white rounded-lg font-bold text-xs hover:bg-blue-700 transition-colors">Simpan Catatan</button>
                <a href="{{ route('homeroom.index') }}" class="px-6 py-2 border border-gray-200 text-gray-600 rounded-lg font-bold text-xs hover:bg-gray-50 transition-colors">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('journals.index') }}" class="text-xs text-gray-400 hover:text-[#033E8C] flex items-center gap-1"><span class="material-symbols-outlined !text-sm">arrow_back</span> Kembali</a>
        <h1 class="text-xl font-bold text-slate-800 mt-2">{{ isset($journal) ? 'Edit' : 'Tulis' }} Jurnal Mengajar</h1>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl p-6">
        @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-600 text-xs rounded-lg p-3 mb-4">
            @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
        @endif

        <form method="POST" action="{{ isset($journal) ? route('journals.update', $journal) : route('journals.store') }}">
            @csrf
            @if(isset($journal)) @method('PUT') @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Jadwal (Mapel - Kelas) *</label>
                    <select name="schedule_id" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]">
                        <option value="">-- Pilih Jadwal --</option>
                        @foreach($schedules as $sch)
                        <option value="{{ $sch->id }}" {{ old('schedule_id', $journal->schedule_id ?? '') == $sch->id ? 'selected' : '' }}>
                            {{ $sch->hari }} Jam-{{ $sch->jam_ke }} | {{ $sch->subject->nama_mapel ?? '-' }} — {{ $sch->classRoom->nama_kelas ?? '-' }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Tanggal *</label>
                    <input type="date" name="tanggal" value="{{ old('tanggal', isset($journal) ? $journal->tanggal->format('Y-m-d') : now()->format('Y-m-d')) }}" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]">
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Materi Ajar *</label>
                <textarea name="materi_ajar" rows="3" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]" placeholder="Materi yang diajarkan hari ini...">{{ old('materi_ajar', $journal->materi_ajar ?? '') }}</textarea>
            </div>

            <div class="mb-4">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Kegiatan Pembelajaran</label>
                <textarea name="kegiatan_pembelajaran" rows="3" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]" placeholder="Deskripsi kegiatan belajar mengajar...">{{ old('kegiatan_pembelajaran', $journal->kegiatan_pembelajaran ?? '') }}</textarea>
            </div>

            <div class="mb-6">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Catatan</label>
                <textarea name="catatan" rows="2" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]" placeholder="Catatan tambahan (opsional)...">{{ old('catatan', $journal->catatan ?? '') }}</textarea>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="px-6 py-2 bg-[#033E8C] text-white rounded-lg font-bold text-xs hover:bg-blue-700 transition-colors">{{ isset($journal) ? 'Simpan Perubahan' : 'Simpan Jurnal' }}</button>
                <a href="{{ route('journals.index') }}" class="px-6 py-2 border border-gray-200 text-gray-600 rounded-lg font-bold text-xs hover:bg-gray-50 transition-colors">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

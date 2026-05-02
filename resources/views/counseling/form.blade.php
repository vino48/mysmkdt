@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('counseling.index') }}" class="text-xs text-gray-400 hover:text-[#1d63ed] flex items-center gap-1"><span class="material-symbols-outlined !text-sm">arrow_back</span> Kembali</a>
        <h1 class="text-xl font-bold text-slate-800 mt-2">{{ isset($counseling) ? 'Edit' : 'Tambah' }} Catatan BK</h1>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl p-6">
        @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-600 text-xs rounded-lg p-3 mb-4">
            @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
        @endif

        <form method="POST" action="{{ isset($counseling) ? route('counseling.update', $counseling) : route('counseling.store') }}">
            @csrf
            @if(isset($counseling)) @method('PUT') @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Siswa *</label>
                    <select name="student_id" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]">
                        <option value="">-- Pilih Siswa --</option>
                        @foreach($students as $student)
                        <option value="{{ $student->id }}" {{ old('student_id', $counseling->student_id ?? '') == $student->id ? 'selected' : '' }}>{{ $student->nama_lengkap }} ({{ $student->classRoom->nama_kelas ?? '-' }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Tanggal *</label>
                    <input type="date" name="tanggal" value="{{ old('tanggal', isset($counseling) ? $counseling->tanggal->format('Y-m-d') : now()->format('Y-m-d')) }}" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Jenis Bimbingan *</label>
                    <select name="jenis_bimbingan" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]">
                        @foreach(['pribadi' => 'Pribadi', 'sosial' => 'Sosial', 'belajar' => 'Belajar', 'karir' => 'Karir'] as $val => $label)
                        <option value="{{ $val }}" {{ old('jenis_bimbingan', $counseling->jenis_bimbingan ?? '') == $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                @if(isset($counseling))
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Status *</label>
                    <select name="status" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]">
                        @foreach(['open' => 'Open', 'in_progress' => 'In Progress', 'closed' => 'Closed'] as $val => $label)
                        <option value="{{ $val }}" {{ old('status', $counseling->status ?? '') == $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                @endif
            </div>

            <div class="mb-4">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Permasalahan *</label>
                <textarea name="permasalahan" rows="3" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]" placeholder="Deskripsi permasalahan siswa...">{{ old('permasalahan', $counseling->permasalahan ?? '') }}</textarea>
            </div>

            <div class="mb-4">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Solusi / Penanganan</label>
                <textarea name="solusi" rows="3" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]" placeholder="Solusi yang diberikan...">{{ old('solusi', $counseling->solusi ?? '') }}</textarea>
            </div>

            <div class="mb-4">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Tindak Lanjut</label>
                <textarea name="tindak_lanjut" rows="2" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]" placeholder="Rencana tindak lanjut...">{{ old('tindak_lanjut', $counseling->tindak_lanjut ?? '') }}</textarea>
            </div>

            <div class="mb-6">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_confidential" value="1" {{ old('is_confidential', $counseling->is_confidential ?? false) ? 'checked' : '' }} class="w-3.5 h-3.5 rounded border-gray-300 text-[#1d63ed] focus:ring-[#1d63ed]">
                    <span class="text-xs text-gray-600">Tandai sebagai rahasia (hanya BK yang bisa akses)</span>
                </label>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="px-6 py-2 bg-[#1d63ed] text-white rounded-lg font-bold text-xs hover:bg-blue-700 transition-colors">{{ isset($counseling) ? 'Simpan Perubahan' : 'Simpan Catatan' }}</button>
                <a href="{{ route('counseling.index') }}" class="px-6 py-2 border border-gray-200 text-gray-600 rounded-lg font-bold text-xs hover:bg-gray-50 transition-colors">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

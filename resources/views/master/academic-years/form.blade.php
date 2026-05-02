@extends('layouts.app')

@php $isEdit = isset($academicYear); @endphp

@section('content')
<div class="max-w-lg mx-auto">
    <div class="mb-6">
        <a href="{{ route('academic-years.index') }}" class="text-xs text-gray-400 hover:text-[#033E8C] flex items-center gap-1"><span class="material-symbols-outlined !text-sm">arrow_back</span> Kembali</a>
        <h1 class="text-xl font-bold text-slate-800 mt-2">{{ $isEdit ? 'Edit' : 'Tambah' }} Tahun Ajaran</h1>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl p-6">
        @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-600 text-xs rounded-lg p-3 mb-4">
            @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
        @endif

        <form method="POST" action="{{ $isEdit ? route('academic-years.update', $academicYear) : route('academic-years.store') }}">
            @csrf
            @if($isEdit) @method('PUT') @endif
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Tahun Ajaran *</label>
                    <input type="text" name="tahun_ajaran" value="{{ old('tahun_ajaran', $isEdit ? $academicYear->tahun_ajaran : '') }}" required placeholder="2025/2026" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Semester *</label>
                    <select name="semester" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]">
                        <option value="1" {{ old('semester', $isEdit ? $academicYear->semester : '') == '1' ? 'selected' : '' }}>1 (Ganjil)</option>
                        <option value="2" {{ old('semester', $isEdit ? $academicYear->semester : '') == '2' ? 'selected' : '' }}>2 (Genap)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Tanggal Mulai *</label>
                    <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai', $isEdit ? $academicYear->tanggal_mulai?->format('Y-m-d') : '') }}" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Tanggal Selesai *</label>
                    <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai', $isEdit ? $academicYear->tanggal_selesai?->format('Y-m-d') : '') }}" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]">
                </div>
            </div>
            <div class="flex gap-3">
                <button type="submit" class="px-6 py-2 bg-[#033E8C] text-white rounded-lg font-bold text-xs hover:bg-blue-700 transition-colors">{{ $isEdit ? 'Perbarui' : 'Tambah' }}</button>
                <a href="{{ route('academic-years.index') }}" class="px-6 py-2 border border-gray-200 text-gray-600 rounded-lg font-bold text-xs hover:bg-gray-50 transition-colors">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

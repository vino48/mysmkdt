@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('students.index') }}" class="text-xs text-gray-400 hover:text-[#1d63ed] flex items-center gap-1"><span class="material-symbols-outlined !text-sm">arrow_back</span> Kembali</a>
        <h1 class="text-xl font-bold text-slate-800 mt-2">Import Data Siswa</h1>
        <p class="text-gray-400 text-xs mt-1">Upload file Excel untuk menambahkan data siswa secara massal.</p>
    </div>

    @if(session('error'))
    <div class="bg-red-50 border border-red-200 text-red-600 text-xs rounded-lg p-3 mb-4">{{ session('error') }}</div>
    @endif

    <div class="bg-white border border-gray-200 rounded-xl p-6 mb-6">
        <form method="POST" action="{{ route('students.import') }}" enctype="multipart/form-data">
            @csrf
            <div class="mb-6">
                <label class="block text-xs font-semibold text-gray-600 mb-2">File Excel (.xlsx, .xls, .csv)</label>
                <div class="border-2 border-dashed border-gray-200 rounded-xl p-8 text-center hover:border-[#1d63ed] transition-colors">
                    <span class="material-symbols-outlined text-gray-300 !text-4xl mb-2">upload_file</span>
                    <p class="text-xs text-gray-500 mb-3">Pilih file Excel</p>
                    <input type="file" name="file" accept=".xlsx,.xls,.csv" required class="text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#1d63ed] file:text-white hover:file:bg-blue-700 file:cursor-pointer">
                </div>
                @error('file')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="w-full py-2.5 bg-[#1d63ed] text-white rounded-lg font-bold text-xs hover:bg-blue-700 transition-colors">Import Siswa</button>
        </form>
    </div>

    <div class="bg-gray-50 border border-gray-200 rounded-xl p-6">
        <h3 class="font-bold text-sm text-slate-800 mb-3 flex items-center gap-2">
            <span class="material-symbols-outlined !text-lg text-[#1d63ed]">info</span> Format Excel
        </h3>
        <div class="overflow-x-auto">
            <table class="w-full text-[10px] border border-gray-200 rounded">
                <thead class="bg-white">
                    <tr>
                        <th class="border border-gray-200 px-2 py-1.5 text-left font-bold text-gray-600">nis *</th>
                        <th class="border border-gray-200 px-2 py-1.5 text-left font-bold text-gray-600">nisn</th>
                        <th class="border border-gray-200 px-2 py-1.5 text-left font-bold text-gray-600">nama_lengkap *</th>
                        <th class="border border-gray-200 px-2 py-1.5 text-left font-bold text-gray-600">jenis_kelamin</th>
                        <th class="border border-gray-200 px-2 py-1.5 text-left font-bold text-gray-600">kelas</th>
                        <th class="border border-gray-200 px-2 py-1.5 text-left font-bold text-gray-600">tahun_masuk</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="border border-gray-200 px-2 py-1.5 text-gray-500">20240001</td>
                        <td class="border border-gray-200 px-2 py-1.5 text-gray-500">0081234001</td>
                        <td class="border border-gray-200 px-2 py-1.5 text-gray-500">Ahmad Fauzan</td>
                        <td class="border border-gray-200 px-2 py-1.5 text-gray-500">L</td>
                        <td class="border border-gray-200 px-2 py-1.5 text-gray-500">X TKJ 1</td>
                        <td class="border border-gray-200 px-2 py-1.5 text-gray-500">2024</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <p class="text-[10px] text-gray-400 mt-3">
            Kolom tambahan: <code class="bg-gray-200 px-1 rounded">tempat_lahir</code>, <code class="bg-gray-200 px-1 rounded">tanggal_lahir</code>, <code class="bg-gray-200 px-1 rounded">agama</code>, <code class="bg-gray-200 px-1 rounded">nama_ayah</code>, <code class="bg-gray-200 px-1 rounded">nama_ibu</code>, <code class="bg-gray-200 px-1 rounded">no_hp_ortu</code>
        </p>
    </div>
</div>
@endsection

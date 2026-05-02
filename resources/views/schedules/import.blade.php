@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('schedules.index') }}" class="text-xs text-gray-400 hover:text-[#1d63ed] flex items-center gap-1"><span class="material-symbols-outlined !text-sm">arrow_back</span> Kembali</a>
        <h1 class="text-xl font-bold text-slate-800 mt-2">Import Jadwal dari Excel</h1>
        <p class="text-gray-400 text-xs mt-1">Upload file Excel dengan format yang sesuai untuk import jadwal secara massal.</p>
    </div>

    @if(session('error'))
    <div class="bg-red-50 border border-red-200 text-red-600 text-xs rounded-lg p-3 mb-4 flex items-center gap-2">
        <span class="material-symbols-outlined !text-lg">error</span> {{ session('error') }}
    </div>
    @endif

    <div class="bg-white border border-gray-200 rounded-xl p-6 mb-6">
        <form method="POST" action="{{ route('schedules.import') }}" enctype="multipart/form-data">
            @csrf

            <div class="mb-6">
                <label class="block text-xs font-semibold text-gray-600 mb-2">File Excel (.xlsx, .xls, .csv)</label>
                <div class="border-2 border-dashed border-gray-200 rounded-xl p-8 text-center hover:border-[#1d63ed] transition-colors">
                    <span class="material-symbols-outlined text-gray-300 !text-4xl mb-2">upload_file</span>
                    <p class="text-xs text-gray-500 mb-3">Drag & drop atau klik untuk memilih file</p>
                    <input type="file" name="file" accept=".xlsx,.xls,.csv" required class="text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#1d63ed] file:text-white hover:file:bg-blue-700 file:cursor-pointer">
                </div>
                @error('file')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="w-full py-2.5 bg-[#1d63ed] text-white rounded-lg font-bold text-xs hover:bg-blue-700 transition-colors">
                <span class="material-symbols-outlined !text-base align-middle mr-1">cloud_upload</span> Import Jadwal
            </button>
        </form>
    </div>

    <!-- Format Guide -->
    <div class="bg-gray-50 border border-gray-200 rounded-xl p-6">
        <h3 class="font-bold text-sm text-slate-800 mb-3 flex items-center gap-2">
            <span class="material-symbols-outlined !text-lg text-[#1d63ed]">info</span> Format Excel yang Diharapkan
        </h3>
        <div class="overflow-x-auto">
            <table class="w-full text-[10px] border border-gray-200 rounded">
                <thead class="bg-white">
                    <tr>
                        <th class="border border-gray-200 px-2 py-1.5 text-left font-bold text-gray-600">hari</th>
                        <th class="border border-gray-200 px-2 py-1.5 text-left font-bold text-gray-600">jam_ke</th>
                        <th class="border border-gray-200 px-2 py-1.5 text-left font-bold text-gray-600">jam_mulai</th>
                        <th class="border border-gray-200 px-2 py-1.5 text-left font-bold text-gray-600">jam_selesai</th>
                        <th class="border border-gray-200 px-2 py-1.5 text-left font-bold text-gray-600">kelas</th>
                        <th class="border border-gray-200 px-2 py-1.5 text-left font-bold text-gray-600">kode_mapel</th>
                        <th class="border border-gray-200 px-2 py-1.5 text-left font-bold text-gray-600">kode_guru</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="border border-gray-200 px-2 py-1.5 text-gray-500">Senin</td>
                        <td class="border border-gray-200 px-2 py-1.5 text-gray-500">1</td>
                        <td class="border border-gray-200 px-2 py-1.5 text-gray-500">07:00</td>
                        <td class="border border-gray-200 px-2 py-1.5 text-gray-500">07:45</td>
                        <td class="border border-gray-200 px-2 py-1.5 text-gray-500">X TKJ 1</td>
                        <td class="border border-gray-200 px-2 py-1.5 text-gray-500">MTK</td>
                        <td class="border border-gray-200 px-2 py-1.5 text-gray-500">15</td>
                    </tr>
                    <tr>
                        <td class="border border-gray-200 px-2 py-1.5 text-gray-500">Senin</td>
                        <td class="border border-gray-200 px-2 py-1.5 text-gray-500">2</td>
                        <td class="border border-gray-200 px-2 py-1.5 text-gray-500">07:45</td>
                        <td class="border border-gray-200 px-2 py-1.5 text-gray-500">08:30</td>
                        <td class="border border-gray-200 px-2 py-1.5 text-gray-500">X TKJ 1</td>
                        <td class="border border-gray-200 px-2 py-1.5 text-gray-500">BIG</td>
                        <td class="border border-gray-200 px-2 py-1.5 text-gray-500">23</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <p class="text-[10px] text-gray-400 mt-3">
            <strong>Catatan:</strong> Kolom <code class="bg-gray-200 px-1 rounded">kode_guru</code> menggunakan kode guru legacy (1-111). 
            Nama kelas harus sesuai format: "X TKJ 1", "XI DKV 2", dll.
        </p>
    </div>
</div>
@endsection

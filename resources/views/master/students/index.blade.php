@extends('layouts.app')

@section('content')
<x-data-table title="Peserta Didik" subtitle="Master Data Siswa — Referensi Dapodik & API Yayasan">
    <x-slot:actions>
        <!-- Sync Button -->
        <div x-data="{ showSync: false }" class="relative">
            <button @click="showSync = !showSync" type="button" class="inline-flex items-center gap-1.5 px-4 py-2 bg-purple-600 text-white rounded-lg font-bold text-xs hover:bg-purple-700 transition-colors">
                <span class="material-symbols-outlined !text-base">sync</span> Sync API Yayasan
            </button>
            <div x-show="showSync" @click.away="showSync = false" x-transition class="absolute right-0 mt-2 w-80 bg-white border border-gray-200 rounded-xl shadow-xl z-50 p-4">
                <form method="POST" action="{{ route('students.sync') }}" class="space-y-3">
                    @csrf
                    <p class="text-xs font-bold text-gray-700 flex items-center gap-1"><span class="material-symbols-outlined !text-sm text-purple-600">cloud_sync</span> Sync dari Server Yayasan</p>
                    <input type="url" name="api_url" required value="https://api.yayasan.or.id/sisda/v1/siswa/SMK" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    <p class="text-[10px] text-gray-500">API Yayasan: format JSON { responseCode, data: [{idperson, nama, ...}] }. Kelas otomatis dibuat dari KelasFormal.</p>
                    <button type="submit" class="w-full px-4 py-2 bg-purple-600 text-white text-xs font-bold rounded-lg hover:bg-purple-700 flex items-center justify-center gap-1">
                        <span class="material-symbols-outlined !text-sm">sync</span> Mulai Sync
                    </button>
                </form>
            </div>
        </div>
        <a href="{{ route('students.import.form') }}" class="inline-flex items-center gap-1.5 px-4 py-2 border border-gray-200 text-gray-600 rounded-lg font-bold text-xs hover:bg-gray-50 transition-colors">
            <span class="material-symbols-outlined !text-base">upload_file</span> Import
        </a>
        <a href="{{ route('export.students', request()->only('class_id')) }}" class="inline-flex items-center gap-1.5 px-4 py-2 border border-gray-200 text-gray-600 rounded-lg font-bold text-xs hover:bg-gray-50 transition-colors">
            <span class="material-symbols-outlined !text-base">download</span> Excel
        </a>
        <a href="{{ route('students.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-gradient-to-r from-brand-primary to-brand-secondary text-white rounded-lg font-bold text-xs hover:shadow-lg transition-all">
            <span class="material-symbols-outlined !text-base">add</span> Tambah Siswa
        </a>
    </x-slot:actions>

    {{-- Filters --}}
    <form method="GET" class="flex flex-wrap gap-3 mb-4">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama/NIS/NISN..."
            class="px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C] w-full sm:w-auto">
        <select name="class_id" class="px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]">
            <option value="">Semua Kelas</option>
            @foreach($classes as $class)
            <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>{{ $class->nama_kelas }}</option>
            @endforeach
        </select>
        <select name="status" class="px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:ring-2 focus:ring-[#033E8C]/20 focus:border-[#033E8C]">
            <option value="">Semua Status</option>
            <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
            <option value="lulus" {{ request('status') == 'lulus' ? 'selected' : '' }}>Lulus</option>
            <option value="pindah" {{ request('status') == 'pindah' ? 'selected' : '' }}>Pindah</option>
        </select>
        <button type="submit" class="px-4 py-2 bg-gray-100 text-gray-600 rounded-lg text-xs font-semibold hover:bg-gray-200 transition-colors">Filter</button>
    </form>

    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
        <table class="w-full text-xs">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider">NIS</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider">Nama Lengkap</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider hidden md:table-cell">Kelas</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider hidden lg:table-cell">JK</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider hidden lg:table-cell">Status</th>
                    <th class="text-right px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($students as $student)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-4 py-3">
                        <p class="font-mono text-gray-700 text-xs">{{ $student->nis }}</p>
                        <p class="text-[10px] text-gray-400 font-mono">{{ $student->external_id }}</p>
                    </td>
                    <td class="px-4 py-3">
                        <p class="font-semibold text-slate-800">{{ $student->nama_lengkap }}</p>
                        @if($student->is_santri)
                        <span class="inline-flex items-center gap-0.5 px-1.5 py-0.5 bg-green-100 text-green-700 rounded text-[9px] font-bold mt-0.5">
                            <span class="material-symbols-outlined !text-[10px]">mosque</span> Santri
                            @if($student->kelas_diniyah) · {{ $student->tingkat_diniyah }} {{ $student->kelas_diniyah }} @endif
                        </span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-gray-500 hidden md:table-cell">{{ $student->classRoom->nama_kelas ?? '-' }}</td>
                    <td class="px-4 py-3 text-gray-500 hidden lg:table-cell">{{ $student->jenis_kelamin }}</td>
                    <td class="px-4 py-3 hidden lg:table-cell">
                        <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold
                            {{ $student->status == 'aktif' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                            {{ ucfirst($student->status) }}
                        </span>
                        @if($student->sync_status == 'synced')
                        <span class="inline-flex items-center px-1 py-0.5 text-[9px] text-purple-600" title="Synced dari API Yayasan">
                            <span class="material-symbols-outlined !text-[10px]">cloud_done</span>
                        </span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-right">
                        <div class="flex items-center justify-end gap-1">
                            <a href="{{ route('students.show', $student) }}" class="p-1.5 hover:bg-blue-50 rounded-md" title="Detail">
                                <span class="material-symbols-outlined !text-base text-gray-400">visibility</span>
                            </a>
                            <a href="{{ route('students.edit', $student) }}" class="p-1.5 hover:bg-gray-100 rounded-md" title="Edit">
                                <span class="material-symbols-outlined !text-base text-gray-400">edit</span>
                            </a>
                            <form method="POST" action="{{ route('students.destroy', $student) }}" onsubmit="return confirm('Hapus siswa ini?')">
                                @csrf @method('DELETE')
                                <button class="p-1.5 hover:bg-red-50 rounded-md"><span class="material-symbols-outlined !text-base text-gray-400">delete</span></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-4 py-8 text-center text-gray-400">Belum ada data siswa.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($students->hasPages())
    <div class="mt-4">{{ $students->withQueryString()->links() }}</div>
    @endif
</x-data-table>
@endsection

@extends('layouts.app')

@section('content')
<x-data-table title="Data Siswa" subtitle="Kelola data siswa SMK Darut Taqwa">
    <x-slot:actions>
        <a href="{{ route('students.import.form') }}" class="inline-flex items-center gap-1.5 px-4 py-2 border border-gray-200 text-gray-600 rounded-lg font-bold text-xs hover:bg-gray-50 transition-colors">
            <span class="material-symbols-outlined !text-base">upload_file</span> Import
        </a>
        <a href="{{ route('export.students', request()->only('class_id')) }}" class="inline-flex items-center gap-1.5 px-4 py-2 border border-gray-200 text-gray-600 rounded-lg font-bold text-xs hover:bg-gray-50 transition-colors">
            <span class="material-symbols-outlined !text-base">download</span> Excel
        </a>
        <a href="{{ route('students.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#1d63ed] text-white rounded-lg font-bold text-xs hover:bg-blue-700 transition-colors">
            <span class="material-symbols-outlined !text-base">add</span> Tambah Siswa
        </a>
    </x-slot:actions>

    {{-- Filters --}}
    <form method="GET" class="flex flex-wrap gap-3 mb-4">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama/NIS/NISN..."
            class="px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed] w-full sm:w-auto">
        <select name="class_id" class="px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]">
            <option value="">Semua Kelas</option>
            @foreach($classes as $class)
            <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>{{ $class->nama_kelas }}</option>
            @endforeach
        </select>
        <select name="status" class="px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:ring-2 focus:ring-[#1d63ed]/20 focus:border-[#1d63ed]">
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
                    <td class="px-4 py-3 font-mono text-gray-600">{{ $student->nis }}</td>
                    <td class="px-4 py-3 font-medium text-slate-800">{{ $student->nama_lengkap }}</td>
                    <td class="px-4 py-3 text-gray-500 hidden md:table-cell">{{ $student->classRoom->nama_kelas ?? '-' }}</td>
                    <td class="px-4 py-3 text-gray-500 hidden lg:table-cell">{{ $student->jenis_kelamin }}</td>
                    <td class="px-4 py-3 hidden lg:table-cell">
                        <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold uppercase
                            {{ $student->status == 'aktif' ? 'bg-green-50 text-green-600' : 'bg-gray-100 text-gray-500' }}">
                            {{ $student->status }}
                        </span>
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

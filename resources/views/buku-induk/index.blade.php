@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                <span class="material-symbols-outlined text-brand-primary">auto_stories</span>
                Buku Induk Siswa
            </h1>
            <p class="text-sm text-gray-500 mt-1">Data lengkap peserta didik untuk akreditasi (SISPENA/KAN)</p>
        </div>
        @if($selectedClass)
        <a href="{{ route('buku-induk.cetak-kelas', ['class_id' => $selectedClass]) }}" class="px-4 py-2 bg-red-600 text-white rounded-lg text-xs font-semibold hover:bg-red-700 flex items-center gap-2">
            <span class="material-symbols-outlined !text-sm">picture_as_pdf</span> Cetak Buku Induk Kelas
        </a>
        @endif
    </div>

    <!-- Filter -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
        <form method="GET" class="flex flex-wrap items-end gap-3">
            <div class="w-56">
                <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Kelas</label>
                <select name="class_id" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-brand-primary/20 focus:border-brand-primary" onchange="this.form.submit()">
                    <option value="">— Semua Kelas —</option>
                    @foreach($classes as $kelas)
                    <option value="{{ $kelas->id }}" {{ $selectedClass == $kelas->id ? 'selected' : '' }}>
                        {{ $kelas->nama_kelas }} — {{ $kelas->competencySkill?->nama ?? '' }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="flex-1 min-w-[200px]">
                <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Cari</label>
                <input type="text" name="search" value="{{ $search }}" placeholder="Nama, NIS, NISN..." class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-brand-primary/20 focus:border-brand-primary">
            </div>
            <button type="submit" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-xs font-semibold hover:bg-gray-200 flex items-center gap-1">
                <span class="material-symbols-outlined !text-sm">search</span> Filter
            </button>
            @if($selectedClass || $search)
            <a href="{{ route('buku-induk.index') }}" class="px-3 py-2 text-xs text-gray-500 hover:text-red-500">Reset</a>
            @endif
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600 uppercase tracking-wider text-[10px]">No</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600 uppercase tracking-wider text-[10px]">NIS / NISN</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600 uppercase tracking-wider text-[10px]">Nama Lengkap</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600 uppercase tracking-wider text-[10px]">L/P</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600 uppercase tracking-wider text-[10px]">TTL</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600 uppercase tracking-wider text-[10px]">Kelas</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600 uppercase tracking-wider text-[10px]">Nama Ayah</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600 uppercase tracking-wider text-[10px]">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($students as $i => $siswa)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3 text-gray-500">{{ $students->firstItem() + $i }}</td>
                        <td class="px-4 py-3">
                            <p class="font-mono font-semibold text-brand-primary">{{ $siswa->nis }}</p>
                            <p class="text-[10px] text-gray-400 font-mono">{{ $siswa->nisn ?? '-' }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <p class="font-semibold text-gray-800">{{ $siswa->nama_lengkap }}</p>
                            @if($siswa->is_santri)
                            <span class="text-[9px] bg-green-100 text-green-700 px-1.5 py-0.5 rounded font-semibold">Santri</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="w-6 h-6 rounded-full flex items-center justify-center text-[10px] font-bold {{ $siswa->jenis_kelamin === 'L' ? 'bg-blue-100 text-blue-700' : 'bg-pink-100 text-pink-700' }}">
                                {{ $siswa->jenis_kelamin }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-gray-600">
                            <p>{{ $siswa->tempat_lahir ?? '-' }}</p>
                            <p class="text-[10px] text-gray-400">{{ $siswa->tanggal_lahir?->format('d/m/Y') ?? '-' }}</p>
                        </td>
                        <td class="px-4 py-3 text-gray-700 font-medium">{{ $siswa->classRoom?->nama_kelas ?? '-' }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ Str::limit($siswa->nama_ayah ?? '-', 20) }}</td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex items-center justify-center gap-1">
                                <a href="{{ route('buku-induk.show', $siswa) }}" class="p-1.5 hover:bg-blue-50 rounded-lg text-gray-400 hover:text-blue-600" title="Detail Buku Induk">
                                    <span class="material-symbols-outlined !text-base">visibility</span>
                                </a>
                                <a href="{{ route('buku-induk.cetak-siswa', $siswa) }}" class="p-1.5 hover:bg-red-50 rounded-lg text-gray-400 hover:text-red-600" title="Cetak PDF">
                                    <span class="material-symbols-outlined !text-base">picture_as_pdf</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-4 py-12 text-center">
                            <span class="material-symbols-outlined !text-4xl text-gray-300">auto_stories</span>
                            <p class="text-gray-400 mt-2">Pilih kelas untuk melihat data buku induk</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($students->hasPages())
        <div class="px-4 py-3 border-t border-gray-100">{{ $students->withQueryString()->links() }}</div>
        @endif
    </div>
</div>
@endsection

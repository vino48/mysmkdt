@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                <span class="material-symbols-outlined text-brand-primary">badge</span>
                Kartu Pelajar Digital
            </h1>
            <p class="text-sm text-gray-500 mt-1">Generate kartu pelajar dengan QR code per siswa atau per kelas</p>
        </div>
        @if($selectedClass)
        <a href="{{ route('kartu-pelajar.cetak-kelas', ['class_id' => $selectedClass]) }}" class="px-4 py-2 bg-red-600 text-white rounded-lg text-xs font-semibold hover:bg-red-700 flex items-center gap-2">
            <span class="material-symbols-outlined !text-sm">print</span> Cetak Semua ({{ $students->count() }} kartu)
        </a>
        @endif
    </div>

    <!-- Filter -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
        <form method="GET" class="flex items-end gap-3">
            <div class="w-72">
                <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Pilih Kelas</label>
                <select name="class_id" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-brand-primary/20 focus:border-brand-primary" onchange="this.form.submit()">
                    <option value="">— Pilih Kelas —</option>
                    @foreach($classes as $kelas)
                    <option value="{{ $kelas->id }}" {{ $selectedClass == $kelas->id ? 'selected' : '' }}>
                        {{ $kelas->nama_kelas }} — {{ $kelas->competencySkill?->nama ?? '' }} ({{ $kelas->students_count ?? '' }})
                    </option>
                    @endforeach
                </select>
            </div>
        </form>
    </div>

    @if($students->count() > 0)
    <!-- Preview Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($students as $siswa)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow">
            <!-- Card Preview -->
            <div class="bg-gradient-to-br from-brand-primary via-brand-secondary to-blue-400 p-4 text-white relative overflow-hidden">
                <div class="absolute top-0 right-0 w-20 h-20 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/2"></div>
                <div class="absolute bottom-0 left-0 w-16 h-16 bg-white/5 rounded-full translate-y-1/2 -translate-x-1/2"></div>
                <div class="relative">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="material-symbols-outlined !text-sm">school</span>
                        <span class="text-[9px] font-bold uppercase tracking-wider opacity-80">Kartu Pelajar</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center text-lg font-bold">
                            {{ substr($siswa->nama_lengkap, 0, 1) }}
                        </div>
                        <div>
                            <p class="text-sm font-bold leading-tight">{{ $siswa->nama_lengkap }}</p>
                            <p class="text-[10px] opacity-80 mt-0.5">{{ $siswa->classRoom?->nama_kelas ?? '-' }} • {{ $siswa->classRoom?->competencySkill?->nama ?? '-' }}</p>
                        </div>
                    </div>
                    <div class="mt-3 grid grid-cols-2 gap-2 text-[10px]">
                        <div>
                            <p class="opacity-60">NIS</p>
                            <p class="font-bold font-mono">{{ $siswa->nis }}</p>
                        </div>
                        <div>
                            <p class="opacity-60">NISN</p>
                            <p class="font-bold font-mono">{{ $siswa->nisn ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="px-4 py-3 flex items-center justify-between">
                <span class="text-[10px] text-gray-400">{{ $siswa->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }} • {{ $siswa->tanggal_lahir?->format('d/m/Y') ?? '-' }}</span>
                <a href="{{ route('kartu-pelajar.cetak-siswa', $siswa) }}" class="px-3 py-1.5 bg-brand-primary text-white rounded-lg text-[10px] font-semibold hover:bg-blue-700 flex items-center gap-1">
                    <span class="material-symbols-outlined !text-xs">print</span> Cetak
                </a>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="text-center py-16">
        <span class="material-symbols-outlined !text-5xl text-gray-300">badge</span>
        <p class="text-gray-400 mt-3">Pilih kelas untuk melihat daftar siswa</p>
        <p class="text-[11px] text-gray-400 mt-1">Kartu pelajar bisa dicetak per siswa atau per kelas sekaligus</p>
    </div>
    @endif
</div>
@endsection

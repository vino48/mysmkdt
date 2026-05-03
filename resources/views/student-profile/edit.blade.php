@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Profil Saya</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola password dan foto profil Anda</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Foto Profil --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h3 class="text-sm font-bold text-slate-800 mb-4">Foto Profil</h3>
                
                <div class="flex flex-col items-center">
                    @if($student->foto)
                        <img src="{{ Storage::url($student->foto) }}" alt="Foto" class="w-40 h-40 rounded-full object-cover border-4 border-brand-primary mb-4">
                    @else
                        <div class="w-40 h-40 rounded-full bg-gradient-to-br from-brand-primary to-brand-secondary flex items-center justify-center text-white text-5xl font-bold mb-4">
                            {{ substr($student->nama_lengkap, 0, 1) }}
                        </div>
                    @endif

                    <p class="text-xs text-gray-500 text-center mb-4">Format: JPG, PNG (Max 2MB)</p>

                    <form action="{{ route('student-profile.update-foto') }}" method="POST" enctype="multipart/form-data" class="w-full">
                        @csrf
                        <input type="file" name="foto" id="foto" accept="image/jpeg,image/jpg,image/png" class="hidden" onchange="this.form.submit()">
                        <label for="foto" class="block w-full px-4 py-2 bg-brand-primary text-white text-xs font-semibold rounded-lg text-center cursor-pointer hover:bg-blue-700 transition-colors">
                            <span class="material-symbols-outlined !text-sm align-middle">upload</span> Upload Foto
                        </label>
                    </form>

                    @if($student->foto)
                        <form action="{{ route('student-profile.delete-foto') }}" method="POST" class="w-full mt-2">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Hapus foto profil?')" class="w-full px-4 py-2 border border-red-200 text-red-600 text-xs font-semibold rounded-lg hover:bg-red-50 transition-colors">
                                <span class="material-symbols-outlined !text-sm align-middle">delete</span> Hapus Foto
                            </button>
                        </form>
                    @endif

                    @error('foto')
                        <p class="text-xs text-red-500 mt-2">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Info & Password --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Info Siswa --}}
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h3 class="text-sm font-bold text-slate-800 mb-4">Informasi Siswa</h3>
                
                <div class="grid grid-cols-2 gap-4 text-xs">
                    <div>
                        <p class="text-gray-500">Nama Lengkap</p>
                        <p class="font-semibold text-slate-800">{{ $student->nama_lengkap }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">NIS / NISN</p>
                        <p class="font-semibold text-slate-800">{{ $student->nis }} / {{ $student->nisn }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Kelas</p>
                        <p class="font-semibold text-slate-800">{{ $student->class->nama_kelas ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Jurusan</p>
                        <p class="font-semibold text-slate-800">{{ $student->class->competencySkill->nama_jurusan ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Jenis Kelamin</p>
                        <p class="font-semibold text-slate-800">{{ $student->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Tempat, Tanggal Lahir</p>
                        <p class="font-semibold text-slate-800">{{ $student->tempat_lahir }}, {{ $student->tanggal_lahir->format('d/m/Y') }}</p>
                    </div>
                </div>
            </div>

            {{-- Ubah Password --}}
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h3 class="text-sm font-bold text-slate-800 mb-4">Ubah Password</h3>
                
                <form action="{{ route('student-profile.update-password') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-2">Password Lama</label>
                        <input type="password" name="current_password" required class="w-full px-4 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                        @error('current_password')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-2">Password Baru</label>
                        <input type="password" name="password" required class="w-full px-4 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                        @error('password')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-xs text-gray-500 mt-1">Minimal 8 karakter</p>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-2">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" required class="w-full px-4 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                    </div>

                    <button type="submit" class="w-full px-4 py-2 bg-brand-primary text-white text-xs font-semibold rounded-lg hover:bg-blue-700 transition-colors">
                        <span class="material-symbols-outlined !text-sm align-middle">lock_reset</span> Ubah Password
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

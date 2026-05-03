@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Catatan Siswa</h1>
            <p class="text-sm text-gray-500 mt-1">{{ $homeroomClass->nama_kelas }} - {{ $homeroomClass->competencySkill->nama_jurusan }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('wali-kelas.dashboard') }}" class="px-4 py-2 bg-white border border-gray-200 text-gray-700 rounded-lg text-xs font-semibold hover:bg-gray-50 transition-colors">
                <span class="material-symbols-outlined !text-sm align-middle">arrow_back</span> Kembali
            </a>
            <button onclick="document.getElementById('modalTambah').classList.remove('hidden')" class="px-4 py-2 bg-brand-primary text-white rounded-lg text-xs font-semibold hover:bg-blue-700 transition-colors">
                <span class="material-symbols-outlined !text-sm align-middle">add</span> Tambah Catatan
            </button>
        </div>
    </div>

    {{-- Filter --}}
    <div class="bg-white rounded-xl border border-gray-200 p-4 mb-6">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-2">Siswa</label>
                <select name="student_id" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                    <option value="">Semua Siswa</option>
                    @foreach($students as $student)
                        <option value="{{ $student->id }}" {{ request('student_id') == $student->id ? 'selected' : '' }}>
                            {{ $student->nama_lengkap }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-2">Kategori</label>
                <select name="kategori" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                    <option value="">Semua Kategori</option>
                    <option value="akademik" {{ request('kategori') == 'akademik' ? 'selected' : '' }}>Akademik</option>
                    <option value="sikap" {{ request('kategori') == 'sikap' ? 'selected' : '' }}>Sikap</option>
                    <option value="kehadiran" {{ request('kategori') == 'kehadiran' ? 'selected' : '' }}>Kehadiran</option>
                    <option value="prestasi" {{ request('kategori') == 'prestasi' ? 'selected' : '' }}>Prestasi</option>
                    <option value="pelanggaran" {{ request('kategori') == 'pelanggaran' ? 'selected' : '' }}>Pelanggaran</option>
                    <option value="lainnya" {{ request('kategori') == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-2">Prioritas</label>
                <select name="prioritas" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                    <option value="">Semua Prioritas</option>
                    <option value="rendah" {{ request('prioritas') == 'rendah' ? 'selected' : '' }}>Rendah</option>
                    <option value="sedang" {{ request('prioritas') == 'sedang' ? 'selected' : '' }}>Sedang</option>
                    <option value="tinggi" {{ request('prioritas') == 'tinggi' ? 'selected' : '' }}>Tinggi</option>
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 px-4 py-2 bg-brand-primary text-white rounded-lg text-xs font-semibold hover:bg-blue-700 transition-colors">
                    <span class="material-symbols-outlined !text-sm align-middle">search</span> Filter
                </button>
                <a href="{{ route('wali-kelas.catatan.index') }}" class="px-4 py-2 border border-gray-200 text-gray-600 rounded-lg text-xs font-semibold hover:bg-gray-50 transition-colors">
                    <span class="material-symbols-outlined !text-sm align-middle">refresh</span>
                </a>
            </div>
        </form>
    </div>

    {{-- List Catatan --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        @if($notes->count() > 0)
            <div class="divide-y divide-gray-100">
                @foreach($notes as $note)
                    <div class="p-5 hover:bg-gray-50 transition-colors">
                        <div class="flex items-start justify-between mb-3">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-brand-primary to-brand-secondary flex items-center justify-center text-white text-sm font-bold">
                                    {{ substr($note->student->nama_lengkap, 0, 1) }}
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-slate-800">{{ $note->student->nama_lengkap }}</p>
                                    <p class="text-xs text-gray-500">{{ $note->student->nis }} - {{ $note->student->class->nama_kelas }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-1 bg-{{ $note->kategori === 'prestasi' ? 'green' : ($note->kategori === 'pelanggaran' ? 'red' : 'blue') }}-100 text-{{ $note->kategori === 'prestasi' ? 'green' : ($note->kategori === 'pelanggaran' ? 'red' : 'blue') }}-700 rounded-full text-[10px] font-semibold uppercase">
                                    {{ $note->kategori }}
                                </span>
                                <span class="px-2 py-1 bg-{{ $note->prioritas === 'tinggi' ? 'red' : ($note->prioritas === 'sedang' ? 'yellow' : 'gray') }}-100 text-{{ $note->prioritas === 'tinggi' ? 'red' : ($note->prioritas === 'sedang' ? 'yellow' : 'gray') }}-700 rounded-full text-[10px] font-semibold uppercase">
                                    {{ $note->prioritas }}
                                </span>
                                <span class="text-xs text-gray-500">{{ $note->tanggal->format('d M Y') }}</span>
                            </div>
                        </div>
                        <p class="text-xs text-gray-700 leading-relaxed mb-3">{{ $note->catatan }}</p>
                        @if($note->notifikasi_ortu)
                            <div class="flex items-center gap-2 text-xs text-green-600">
                                <span class="material-symbols-outlined !text-sm">check_circle</span>
                                <span>Notifikasi dikirim ke orang tua pada {{ $note->notifikasi_sent_at->format('d M Y H:i') }}</span>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            <div class="p-4 border-t border-gray-200">
                {{ $notes->links() }}
            </div>
        @else
            <div class="text-center py-12 text-gray-400">
                <span class="material-symbols-outlined !text-6xl mb-3">note_alt</span>
                <p class="text-sm">Belum ada catatan siswa</p>
            </div>
        @endif
    </div>
</div>

{{-- Modal Tambah Catatan --}}
<div id="modalTambah" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between p-5 border-b border-gray-200">
            <h3 class="text-sm font-bold text-slate-800">Tambah Catatan Siswa</h3>
            <button onclick="document.getElementById('modalTambah').classList.add('hidden')" class="p-1 hover:bg-gray-100 rounded">
                <span class="material-symbols-outlined !text-lg text-gray-500">close</span>
            </button>
        </div>

        <form action="{{ route('wali-kelas.catatan.store') }}" method="POST" class="p-5 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-2">Siswa <span class="text-red-500">*</span></label>
                <select name="student_id" required class="w-full px-4 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                    <option value="">Pilih Siswa</option>
                    @foreach($students as $student)
                        <option value="{{ $student->id }}">{{ $student->nama_lengkap }} ({{ $student->nis }})</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-2">Tanggal <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="w-full px-4 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-2">Kategori <span class="text-red-500">*</span></label>
                    <select name="kategori" required class="w-full px-4 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                        <option value="akademik">Akademik</option>
                        <option value="sikap">Sikap</option>
                        <option value="kehadiran">Kehadiran</option>
                        <option value="prestasi">Prestasi</option>
                        <option value="pelanggaran">Pelanggaran</option>
                        <option value="lainnya">Lainnya</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-2">Prioritas <span class="text-red-500">*</span></label>
                <div class="grid grid-cols-3 gap-2">
                    <label class="flex items-center gap-2 p-3 border border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50 transition-colors">
                        <input type="radio" name="prioritas" value="rendah" class="text-brand-primary focus:ring-brand-primary">
                        <span class="text-xs font-semibold">Rendah</span>
                    </label>
                    <label class="flex items-center gap-2 p-3 border border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50 transition-colors">
                        <input type="radio" name="prioritas" value="sedang" checked class="text-brand-primary focus:ring-brand-primary">
                        <span class="text-xs font-semibold">Sedang</span>
                    </label>
                    <label class="flex items-center gap-2 p-3 border border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50 transition-colors">
                        <input type="radio" name="prioritas" value="tinggi" class="text-brand-primary focus:ring-brand-primary">
                        <span class="text-xs font-semibold">Tinggi</span>
                    </label>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-2">Catatan <span class="text-red-500">*</span></label>
                <textarea name="catatan" rows="5" required class="w-full px-4 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-brand-primary focus:border-transparent" placeholder="Tulis catatan detail tentang siswa..."></textarea>
            </div>

            <div class="flex items-center gap-2 p-3 bg-blue-50 border border-blue-200 rounded-lg">
                <input type="checkbox" name="notifikasi_ortu" value="1" id="notifikasi" class="text-brand-primary focus:ring-brand-primary">
                <label for="notifikasi" class="text-xs text-blue-800 cursor-pointer">
                    <span class="font-semibold">Kirim notifikasi ke orang tua</span>
                    <span class="block text-blue-600 mt-0.5">Orang tua akan menerima notifikasi tentang catatan ini</span>
                </label>
            </div>

            <div class="flex gap-2 pt-4 border-t border-gray-200">
                <button type="button" onclick="document.getElementById('modalTambah').classList.add('hidden')" class="flex-1 px-4 py-2 border border-gray-200 text-gray-600 rounded-lg text-xs font-semibold hover:bg-gray-50 transition-colors">
                    Batal
                </button>
                <button type="submit" class="flex-1 px-4 py-2 bg-brand-primary text-white rounded-lg text-xs font-semibold hover:bg-blue-700 transition-colors">
                    <span class="material-symbols-outlined !text-sm align-middle">save</span> Simpan Catatan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

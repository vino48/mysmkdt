@extends('layouts.app')

@section('content')
<div class="space-y-6 max-w-4xl">
    <!-- Header -->
    <div class="flex items-center gap-3">
        <a href="{{ route('tu.template.index') }}" class="p-2 hover:bg-gray-100 rounded-lg">
            <span class="material-symbols-outlined !text-lg text-gray-500">arrow_back</span>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-800">{{ isset($template) ? 'Edit Template' : 'Buat Template Baru' }}</h1>
            <p class="text-sm text-gray-500 mt-0.5">Gunakan placeholder {nama_siswa}, {nis}, {kelas}, dll untuk data dinamis</p>
        </div>
    </div>

    <form method="POST" action="{{ isset($template) ? route('tu.template.update', $template) : route('tu.template.store') }}" class="space-y-6">
        @csrf
        @if(isset($template)) @method('PUT') @endif

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4">
            <h3 class="text-sm font-bold text-gray-800 flex items-center gap-2">
                <span class="material-symbols-outlined !text-lg text-brand-primary">info</span> Informasi Template
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Kode Template <span class="text-red-500">*</span></label>
                    <input type="text" name="kode_template" value="{{ old('kode_template', $template->kode_template ?? '') }}" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-brand-primary/20 focus:border-brand-primary font-mono" required placeholder="Contoh: SK-AKTIF-01">
                    @error('kode_template') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Nama Template <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_template" value="{{ old('nama_template', $template->nama_template ?? '') }}" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-brand-primary/20 focus:border-brand-primary" required placeholder="Surat Keterangan Aktif">
                    @error('nama_template') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Kategori <span class="text-red-500">*</span></label>
                    <select name="kategori" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-brand-primary/20 focus:border-brand-primary" required>
                        <option value="">— Pilih Kategori —</option>
                        @foreach(['keterangan_aktif','keterangan_pindah','keterangan_lulus','keterangan_berkelakuan_baik','tugas','keputusan','undangan','pemberitahuan','rekomendasi','peringatan','custom'] as $kat)
                        <option value="{{ $kat }}" {{ old('kategori', $template->kategori ?? '') === $kat ? 'selected' : '' }}>{{ ucwords(str_replace('_', ' ', $kat)) }}</option>
                        @endforeach
                    </select>
                    @error('kategori') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Target <span class="text-red-500">*</span></label>
                    <select name="target" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-brand-primary/20 focus:border-brand-primary" required>
                        <option value="siswa" {{ old('target', $template->target ?? '') === 'siswa' ? 'selected' : '' }}>Siswa</option>
                        <option value="guru" {{ old('target', $template->target ?? '') === 'guru' ? 'selected' : '' }}>Guru/Pegawai</option>
                        <option value="umum" {{ old('target', $template->target ?? '') === 'umum' ? 'selected' : '' }}>Umum</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-bold text-gray-800 flex items-center gap-2">
                    <span class="material-symbols-outlined !text-lg text-brand-primary">edit_note</span> Body Template
                </h3>
                <div class="text-[10px] text-gray-400">Placeholder yang terdeteksi akan otomatis diextract</div>
            </div>

            <!-- Placeholder Reference -->
            <div class="bg-blue-50 rounded-lg p-3 border border-blue-100">
                <p class="text-[10px] font-bold text-blue-700 mb-1">Placeholder yang tersedia:</p>
                <div class="flex flex-wrap gap-1">
                    @foreach(['nama_siswa','nis','nisn','kelas','jurusan','ttl','alamat','nama_ayah','nama_ibu','nama_sekolah','npsn','alamat_sekolah','tahun_ajaran','nama_guru','nip','jabatan'] as $ph)
                    <span class="px-1.5 py-0.5 bg-white text-blue-600 rounded text-[9px] font-mono cursor-pointer hover:bg-blue-100" onclick="insertPlaceholder('{{ $ph }}')">{!! '{' . $ph . '}' !!}</span>
                    @endforeach
                </div>
            </div>

            <textarea name="body_template" id="bodyTemplate" rows="18" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-brand-primary/20 focus:border-brand-primary font-mono leading-relaxed" required placeholder="Ketik isi template surat di sini...">{{ old('body_template', $template->body_template ?? '') }}</textarea>
            @error('body_template') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('tu.template.index') }}" class="px-5 py-2.5 border border-gray-200 text-gray-600 rounded-lg text-xs font-semibold hover:bg-gray-50">Batal</a>
            <button type="submit" class="px-6 py-2.5 bg-brand-primary text-white rounded-lg text-xs font-semibold hover:bg-blue-700 flex items-center gap-2">
                <span class="material-symbols-outlined !text-sm">save</span> {{ isset($template) ? 'Update Template' : 'Simpan Template' }}
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
function insertPlaceholder(name) {
    const textarea = document.getElementById('bodyTemplate');
    const start = textarea.selectionStart;
    const end = textarea.selectionEnd;
    const text = textarea.value;
    textarea.value = text.substring(0, start) + '{' + name + '}' + text.substring(end);
    textarea.selectionStart = textarea.selectionEnd = start + name.length + 2;
    textarea.focus();
}
</script>
@endpush
@endsection

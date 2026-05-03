@extends('layouts.app')

@section('content')
<div class="space-y-6 max-w-4xl">
    <!-- Header -->
    <div class="flex items-center gap-3">
        <a href="{{ route('tu.surat-keluar.index') }}" class="p-2 hover:bg-gray-100 rounded-lg">
            <span class="material-symbols-outlined !text-lg text-gray-500">arrow_back</span>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Buat Surat Keluar</h1>
            <p class="text-sm text-gray-500 mt-0.5">Nomor surat akan digenerate otomatis berdasarkan kategori template</p>
        </div>
    </div>

    <form method="POST" action="{{ route('tu.surat-keluar.store') }}" class="space-y-6">
        @csrf

        <!-- Template & Kategori -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4">
            <h3 class="text-sm font-bold text-gray-800 flex items-center gap-2">
                <span class="material-symbols-outlined !text-lg text-brand-primary">draft</span> Template & Kategori
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Template Surat</label>
                    <select name="template_id" id="templateSelect" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-brand-primary/20 focus:border-brand-primary">
                        <option value="">— Tanpa Template (Custom) —</option>
                        @foreach($templates->groupBy('kategori') as $kategori => $group)
                        <optgroup label="{{ ucwords(str_replace('_', ' ', $kategori)) }}">
                            @foreach($group as $tpl)
                            <option value="{{ $tpl->id }}" data-kategori="{{ $tpl->kategori }}" data-body="{{ $tpl->body_template }}" {{ old('template_id') == $tpl->id ? 'selected' : '' }}>
                                {{ $tpl->nama_template }}
                            </option>
                            @endforeach
                        </optgroup>
                        @endforeach
                    </select>
                    @error('template_id') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Sifat Surat <span class="text-red-500">*</span></label>
                    <select name="sifat" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-brand-primary/20 focus:border-brand-primary" required>
                        <option value="biasa" {{ old('sifat') === 'biasa' ? 'selected' : '' }}>Biasa</option>
                        <option value="segera" {{ old('sifat') === 'segera' ? 'selected' : '' }}>Segera</option>
                        <option value="rahasia" {{ old('sifat') === 'rahasia' ? 'selected' : '' }}>Rahasia</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Detail Surat -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4">
            <h3 class="text-sm font-bold text-gray-800 flex items-center gap-2">
                <span class="material-symbols-outlined !text-lg text-brand-primary">description</span> Detail Surat
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Perihal <span class="text-red-500">*</span></label>
                    <input type="text" name="perihal" value="{{ old('perihal') }}" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-brand-primary/20 focus:border-brand-primary" required placeholder="Perihal surat...">
                    @error('perihal') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Tanggal Surat <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal_surat" value="{{ old('tanggal_surat', now()->format('Y-m-d')) }}" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-brand-primary/20 focus:border-brand-primary" required>
                </div>
                <div>
                    <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Tujuan <span class="text-red-500">*</span></label>
                    <input type="text" name="tujuan" value="{{ old('tujuan') }}" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-brand-primary/20 focus:border-brand-primary" required placeholder="Kepada siapa surat ditujukan...">
                    @error('tujuan') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Lampiran</label>
                    <input type="text" name="lampiran" value="{{ old('lampiran') }}" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-brand-primary/20 focus:border-brand-primary" placeholder="Contoh: 1 (satu) berkas">
                </div>
            </div>

            <!-- Siswa terkait (untuk surat keterangan siswa) -->
            <div id="studentSection" class="hidden">
                <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Siswa Terkait</label>
                <select name="student_id" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-brand-primary/20 focus:border-brand-primary">
                    <option value="">— Pilih Siswa —</option>
                    @foreach($students as $siswa)
                    <option value="{{ $siswa->id }}" {{ old('student_id') == $siswa->id ? 'selected' : '' }}>{{ $siswa->nama_lengkap }} ({{ $siswa->nis }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Isi Surat <span class="text-red-500">*</span></label>
                <textarea name="isi_surat" id="isiSurat" rows="12" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-brand-primary/20 focus:border-brand-primary font-mono" required placeholder="Isi surat...">{{ old('isi_surat') }}</textarea>
                <p class="text-[10px] text-gray-400 mt-1">Gunakan placeholder: {nama_siswa}, {nis}, {kelas}, {ttl}, {nama_sekolah}, dll. Akan otomatis diganti saat cetak.</p>
                @error('isi_surat') <p class="text-red-500 text-[10px] mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <!-- Penandatangan -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4">
            <h3 class="text-sm font-bold text-gray-800 flex items-center gap-2">
                <span class="material-symbols-outlined !text-lg text-brand-primary">draw</span> Penandatangan
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Penandatangan</label>
                    <select name="penandatangan_id" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-brand-primary/20 focus:border-brand-primary">
                        <option value="">— Pilih Pejabat —</option>
                        @foreach($pejabat as $p)
                        <option value="{{ $p->id }}" {{ old('penandatangan_id') == $p->id ? 'selected' : '' }}>{{ $p->nama_lengkap }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Jabatan Penandatangan</label>
                    <input type="text" name="jabatan_penandatangan" value="{{ old('jabatan_penandatangan', 'Kepala Sekolah') }}" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-brand-primary/20 focus:border-brand-primary">
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('tu.surat-keluar.index') }}" class="px-5 py-2.5 border border-gray-200 text-gray-600 rounded-lg text-xs font-semibold hover:bg-gray-50">Batal</a>
            <button type="submit" class="px-6 py-2.5 bg-brand-primary text-white rounded-lg text-xs font-semibold hover:bg-blue-700 flex items-center gap-2">
                <span class="material-symbols-outlined !text-sm">save</span> Simpan & Generate Nomor
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
document.getElementById('templateSelect')?.addEventListener('change', function() {
    const selected = this.options[this.selectedIndex];
    const body = selected.dataset.body || '';
    const kategori = selected.dataset.kategori || '';
    
    if (body) document.getElementById('isiSurat').value = body;
    
    // Show student section for student-related templates
    const studentKategori = ['keterangan_aktif', 'keterangan_pindah', 'keterangan_lulus', 'keterangan_berkelakuan_baik'];
    document.getElementById('studentSection').classList.toggle('hidden', !studentKategori.includes(kategori));
});
</script>
@endpush
@endsection

@extends('layouts.app')

@section('title', isset($teacher) ? 'Edit GTK' : 'Tambah GTK')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('teachers.index') }}" class="text-xs text-gray-400 hover:text-brand-primary flex items-center gap-1">
                <span class="material-symbols-outlined !text-sm">arrow_back</span> Kembali
            </a>
            <h1 class="text-2xl font-bold text-gray-800 mt-2 flex items-center gap-2">
                <span class="material-symbols-outlined text-brand-primary">badge</span>
                {{ isset($teacher) ? 'Edit' : 'Tambah' }} Data GTK (Dapodik)
            </h1>
        </div>
    </div>

    @if($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-600 text-xs rounded-lg p-3">
        @foreach($errors->all() as $error)<p>• {{ $error }}</p>@endforeach
    </div>
    @endif

    <form method="POST" action="{{ isset($teacher) ? route('teachers.update', $teacher) : route('teachers.store') }}" enctype="multipart/form-data"
          x-data="{ tab: 'identitas' }">
        @csrf
        @if(isset($teacher)) @method('PUT') @endif

        <!-- Tab Navigation -->
        <div class="bg-white rounded-t-lg border border-gray-200 border-b-0 px-4 pt-3">
            <div class="flex gap-1 overflow-x-auto">
                @php $tabs = ['identitas' => 'Identitas', 'kepegawaian' => 'Kepegawaian', 'pendidikan' => 'Pendidikan & Sertifikasi', 'keuangan' => 'Keuangan & Beban Jam', 'lainnya' => 'Data Lainnya']; @endphp
                @foreach($tabs as $key => $label)
                <button type="button" @click="tab = '{{ $key }}'" :class="tab === '{{ $key }}' ? 'bg-brand-primary text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'" class="px-4 py-2 text-xs font-semibold rounded-t-lg transition-colors whitespace-nowrap">{{ $label }}</button>
                @endforeach
            </div>
        </div>

        <div class="bg-white rounded-b-lg border border-gray-200 p-6">

            <!-- TAB: Identitas -->
            <div x-show="tab === 'identitas'" class="space-y-4">
                <h3 class="text-sm font-bold text-gray-800 border-b border-gray-200 pb-2 flex items-center gap-2">
                    <span class="material-symbols-outlined !text-base text-brand-primary">person</span> Data Identitas
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Lengkap *</label>
                        <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $teacher->nama_lengkap ?? '') }}" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">NIK (KTP)</label>
                        <input type="text" name="nik" value="{{ old('nik', $teacher->nik ?? '') }}" maxlength="16" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent" placeholder="16 digit">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">NIP</label>
                        <input type="text" name="nip" value="{{ old('nip', $teacher->nip ?? '') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent" placeholder="18 digit">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">NUPTK</label>
                        <input type="text" name="nuptk" value="{{ old('nuptk', $teacher->nuptk ?? '') }}" maxlength="16" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent" placeholder="16 digit">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">NRG</label>
                        <input type="text" name="nrg" value="{{ old('nrg', $teacher->nrg ?? '') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">No. Karpeg</label>
                        <input type="text" name="no_karpeg" value="{{ old('no_karpeg', $teacher->no_karpeg ?? '') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Email *</label>
                        <input type="email" name="email" value="{{ old('email', $teacher->email ?? '') }}" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">No. HP</label>
                        <input type="text" name="no_hp" value="{{ old('no_hp', $teacher->no_hp ?? '') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                            <option value="">-- Pilih --</option>
                            <option value="L" {{ old('jenis_kelamin', $teacher->jenis_kelamin ?? '') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin', $teacher->jenis_kelamin ?? '') == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $teacher->tempat_lahir ?? '') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', isset($teacher) && $teacher->tanggal_lahir ? $teacher->tanggal_lahir->format('Y-m-d') : '') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Agama</label>
                        <select name="agama" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                            <option value="">-- Pilih --</option>
                            @foreach(['Islam','Kristen','Katolik','Hindu','Buddha','Konghucu'] as $agm)
                            <option value="{{ $agm }}" {{ old('agama', $teacher->agama ?? '') == $agm ? 'selected' : '' }}>{{ $agm }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Alamat Lengkap</label>
                    <textarea name="alamat" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent">{{ old('alamat', $teacher->alamat ?? '') }}</textarea>
                </div>
            </div>

            <!-- TAB: Kepegawaian -->
            <div x-show="tab === 'kepegawaian'" class="space-y-4">
                <h3 class="text-sm font-bold text-gray-800 border-b border-gray-200 pb-2 flex items-center gap-2">
                    <span class="material-symbols-outlined !text-base text-brand-primary">work</span> Data Kepegawaian
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Jenis PTK</label>
                        <select name="jenis_ptk" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                            <option value="">-- Pilih --</option>
                            @foreach(['Guru Kelas','Guru Mapel','Guru BK','Kepala Sekolah','Tenaga Administrasi','Tenaga Perpustakaan','Tenaga Laboratorium','Lainnya'] as $jptk)
                            <option value="{{ $jptk }}" {{ old('jenis_ptk', $teacher->jenis_ptk ?? '') == $jptk ? 'selected' : '' }}>{{ $jptk }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Status Pegawai</label>
                        <select name="status_pegawai" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                            <option value="">-- Pilih --</option>
                            @foreach(['PNS','PPPK','GTY','GTT','Honor Sekolah','Honor Daerah'] as $sp)
                            <option value="{{ $sp }}" {{ old('status_pegawai', $teacher->status_pegawai ?? '') == $sp ? 'selected' : '' }}>{{ $sp }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Status Kepegawaian</label>
                        <select name="status_kepegawaian" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                            <option value="Aktif" {{ old('status_kepegawaian', $teacher->status_kepegawaian ?? '') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="Non-Aktif" {{ old('status_kepegawaian', $teacher->status_kepegawaian ?? '') == 'Non-Aktif' ? 'selected' : '' }}>Non-Aktif</option>
                            <option value="Pensiun" {{ old('status_kepegawaian', $teacher->status_kepegawaian ?? '') == 'Pensiun' ? 'selected' : '' }}>Pensiun</option>
                            <option value="Mutasi" {{ old('status_kepegawaian', $teacher->status_kepegawaian ?? '') == 'Mutasi' ? 'selected' : '' }}>Mutasi</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Jabatan</label>
                        <input type="text" name="jabatan" value="{{ old('jabatan', $teacher->jabatan ?? '') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent" placeholder="Guru Mapel / Waka / dll">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Pangkat/Golongan</label>
                        <select name="pangkat_golongan" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                            <option value="">-- Pilih --</option>
                            @foreach(['I/a','I/b','I/c','I/d','II/a','II/b','II/c','II/d','III/a','III/b','III/c','III/d','IV/a','IV/b','IV/c','IV/d','IV/e'] as $gol)
                            <option value="{{ $gol }}" {{ old('pangkat_golongan', $teacher->pangkat_golongan ?? '') == $gol ? 'selected' : '' }}>{{ $gol }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">TMT Pangkat</label>
                        <input type="text" name="tmt_pangkat" value="{{ old('tmt_pangkat', $teacher->tmt_pangkat ?? '') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent" placeholder="01-01-2020">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Sumber Gaji</label>
                        <select name="sumber_gaji" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                            <option value="">-- Pilih --</option>
                            @foreach(['APBN','APBD Provinsi','APBD Kab/Kota','Yayasan','BOS','Lainnya'] as $sg)
                            <option value="{{ $sg }}" {{ old('sumber_gaji', $teacher->sumber_gaji ?? '') == $sg ? 'selected' : '' }}>{{ $sg }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">SK Pengangkatan</label>
                        <input type="text" name="sk_pengangkatan" value="{{ old('sk_pengangkatan', $teacher->sk_pengangkatan ?? '') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">TMT Pengangkatan</label>
                        <input type="date" name="tmt_pengangkatan" value="{{ old('tmt_pengangkatan', isset($teacher) && $teacher->tmt_pengangkatan ? $teacher->tmt_pengangkatan->format('Y-m-d') : '') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Lembaga Pengangkat</label>
                        <select name="lembaga_pengangkat" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                            <option value="">-- Pilih --</option>
                            @foreach(['Kemenag','Kemendikbud','Pemerintah Daerah','Yayasan','Lainnya'] as $lp)
                            <option value="{{ $lp }}" {{ old('lembaga_pengangkat', $teacher->lembaga_pengangkat ?? '') == $lp ? 'selected' : '' }}>{{ $lp }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Tanggal Masuk</label>
                        <input type="date" name="tanggal_masuk" value="{{ old('tanggal_masuk', isset($teacher) && $teacher->tanggal_masuk ? $teacher->tanggal_masuk->format('Y-m-d') : '') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Kompetensi Keahlian</label>
                        <select name="competency_skill_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                            <option value="">-- Pilih --</option>
                            @foreach($skills as $skill)
                            <option value="{{ $skill->id }}" {{ old('competency_skill_id', $teacher->competency_skill_id ?? '') == $skill->id ? 'selected' : '' }}>{{ $skill->kode_kompetensi }} - {{ $skill->nama_kompetensi }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- TAB: Pendidikan & Sertifikasi -->
            <div x-show="tab === 'pendidikan'" class="space-y-4">
                <h3 class="text-sm font-bold text-gray-800 border-b border-gray-200 pb-2 flex items-center gap-2">
                    <span class="material-symbols-outlined !text-base text-brand-primary">school</span> Pendidikan & Sertifikasi
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Pendidikan Terakhir</label>
                        <select name="pendidikan_terakhir" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                            <option value="">-- Pilih --</option>
                            @foreach(['SMA','D1','D2','D3','D4','S1','S2','S3'] as $pend)
                            <option value="{{ $pend }}" {{ old('pendidikan_terakhir', $teacher->pendidikan_terakhir ?? '') == $pend ? 'selected' : '' }}>{{ $pend }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Jurusan/Prodi</label>
                        <input type="text" name="jurusan_pendidikan" value="{{ old('jurusan_pendidikan', $teacher->jurusan_pendidikan ?? '') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent" placeholder="Pendidikan Matematika">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Universitas/PT</label>
                        <input type="text" name="universitas" value="{{ old('universitas', $teacher->universitas ?? '') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Tahun Lulus</label>
                        <input type="number" name="tahun_lulus" value="{{ old('tahun_lulus', $teacher->tahun_lulus ?? '') }}" min="1970" max="2030" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                    </div>
                </div>

                <h4 class="text-xs font-bold text-gray-700 border-b border-gray-100 pb-1 mt-4">Sertifikasi Pendidik</h4>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="flex items-center gap-3 md:col-span-3">
                        <input type="checkbox" name="is_sertifikasi" id="is_sertifikasi" value="1" {{ old('is_sertifikasi', $teacher->is_sertifikasi ?? false) ? 'checked' : '' }} class="w-5 h-5 text-brand-primary border-gray-300 rounded focus:ring-brand-primary">
                        <label for="is_sertifikasi" class="text-sm text-gray-700 font-semibold">Sudah Sertifikasi</label>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">No. Sertifikasi</label>
                        <input type="text" name="no_sertifikasi" value="{{ old('no_sertifikasi', $teacher->no_sertifikasi ?? '') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Tahun Sertifikasi</label>
                        <input type="number" name="tahun_sertifikasi" value="{{ old('tahun_sertifikasi', $teacher->tahun_sertifikasi ?? '') }}" min="2000" max="2030" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Bidang Studi Sertifikasi</label>
                        <input type="text" name="bidang_studi_sertifikasi" value="{{ old('bidang_studi_sertifikasi', $teacher->bidang_studi_sertifikasi ?? '') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                    </div>
                </div>
            </div>

            <!-- TAB: Keuangan & Beban Jam -->
            <div x-show="tab === 'keuangan'" class="space-y-4">
                <h3 class="text-sm font-bold text-gray-800 border-b border-gray-200 pb-2 flex items-center gap-2">
                    <span class="material-symbols-outlined !text-base text-brand-primary">payments</span> Keuangan & Beban Jam Mengajar
                </h3>
                <div class="p-4 bg-blue-50 border border-blue-200 rounded-lg">
                    <p class="text-xs text-blue-800 flex items-center gap-1">
                        <span class="material-symbols-outlined !text-sm">info</span>
                        <strong>Rumus Gaji:</strong> Beban Jam Mengajar × Tarif Per Jam + Tunjangan - Potongan
                    </p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Beban Jam Mengajar (per minggu)</label>
                        <input type="number" name="beban_jam_mengajar" value="{{ old('beban_jam_mengajar', $teacher->beban_jam_mengajar ?? 0) }}" min="0" max="50" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                        <p class="text-xs text-gray-500 mt-1">Jumlah JP per minggu sesuai jadwal</p>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Tarif Per Jam (Rp)</label>
                        <input type="number" name="tarif_per_jam" value="{{ old('tarif_per_jam', $teacher->tarif_per_jam ?? 0) }}" min="0" step="1000" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                        <p class="text-xs text-gray-500 mt-1">Nominal per jam pelajaran</p>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Total Honor/Bulan (estimasi)</label>
                        <div class="w-full px-3 py-2 bg-green-50 border border-green-300 rounded-lg text-sm font-bold text-green-800" x-data="{ jam: {{ old('beban_jam_mengajar', $teacher->beban_jam_mengajar ?? 0) }}, tarif: {{ old('tarif_per_jam', $teacher->tarif_per_jam ?? 0) }} }" x-text="'Rp ' + (jam * tarif).toLocaleString('id-ID')">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">No. Rekening</label>
                        <input type="text" name="no_rekening" value="{{ old('no_rekening', $teacher->no_rekening ?? '') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Bank</label>
                        <select name="nama_bank" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                            <option value="">-- Pilih --</option>
                            @foreach(['BRI','BNI','BCA','Mandiri','BSI','BTN','Bank Jatim','Bank Jateng','Lainnya'] as $bank)
                            <option value="{{ $bank }}" {{ old('nama_bank', $teacher->nama_bank ?? '') == $bank ? 'selected' : '' }}>{{ $bank }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">NPWP</label>
                        <input type="text" name="npwp" value="{{ old('npwp', $teacher->npwp ?? '') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                    </div>
                </div>
            </div>

            <!-- TAB: Data Lainnya -->
            <div x-show="tab === 'lainnya'" class="space-y-4">
                <h3 class="text-sm font-bold text-gray-800 border-b border-gray-200 pb-2 flex items-center gap-2">
                    <span class="material-symbols-outlined !text-base text-brand-primary">more_horiz</span> Data Lainnya
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Golongan Darah</label>
                        <select name="golongan_darah" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                            <option value="">-- Pilih --</option>
                            @foreach(['A','B','AB','O'] as $gd)
                            <option value="{{ $gd }}" {{ old('golongan_darah', $teacher->golongan_darah ?? '') == $gd ? 'selected' : '' }}>{{ $gd }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Status Perkawinan</label>
                        <select name="status_perkawinan" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                            <option value="">-- Pilih --</option>
                            @foreach(['Kawin','Belum Kawin','Cerai Hidup','Cerai Mati'] as $sp)
                            <option value="{{ $sp }}" {{ old('status_perkawinan', $teacher->status_perkawinan ?? '') == $sp ? 'selected' : '' }}>{{ $sp }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Pasangan</label>
                        <input type="text" name="nama_pasangan" value="{{ old('nama_pasangan', $teacher->nama_pasangan ?? '') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Pekerjaan Pasangan</label>
                        <input type="text" name="pekerjaan_pasangan" value="{{ old('pekerjaan_pasangan', $teacher->pekerjaan_pasangan ?? '') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Jumlah Tanggungan</label>
                        <input type="number" name="jumlah_tanggungan" value="{{ old('jumlah_tanggungan', $teacher->jumlah_tanggungan ?? 0) }}" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">No. BPJS Kesehatan</label>
                        <input type="text" name="no_bpjs_kesehatan" value="{{ old('no_bpjs_kesehatan', $teacher->no_bpjs_kesehatan ?? '') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">No. BPJS Ketenagakerjaan</label>
                        <input type="text" name="no_bpjs_ketenagakerjaan" value="{{ old('no_bpjs_ketenagakerjaan', $teacher->no_bpjs_ketenagakerjaan ?? '') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Kode Guru Legacy</label>
                        <input type="number" name="kode_guru_legacy" value="{{ old('kode_guru_legacy', $teacher->kode_guru_legacy ?? '') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent" placeholder="1-111">
                    </div>
                </div>
            </div>

            <!-- Submit -->
            <div class="flex items-center justify-end gap-3 pt-6 mt-6 border-t border-gray-200">
                <a href="{{ route('teachers.index') }}" class="px-5 py-2 text-sm font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors">Batal</a>
                <button type="submit" class="px-6 py-2 text-sm font-semibold text-white bg-gradient-to-r from-brand-primary to-brand-secondary hover:shadow-lg rounded-lg transition-all flex items-center gap-2">
                    <span class="material-symbols-outlined !text-base">save</span>
                    {{ isset($teacher) ? 'Simpan Perubahan' : 'Tambah GTK' }}
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

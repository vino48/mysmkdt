@extends('layouts.app')

@section('title', isset($student) ? 'Edit Peserta Didik' : 'Tambah Peserta Didik')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('students.index') }}" class="text-xs text-gray-400 hover:text-brand-primary flex items-center gap-1">
                <span class="material-symbols-outlined !text-sm">arrow_back</span> Kembali
            </a>
            <h1 class="text-2xl font-bold text-gray-800 mt-2 flex items-center gap-2">
                <span class="material-symbols-outlined text-brand-primary">school</span>
                {{ isset($student) ? 'Edit' : 'Tambah' }} Peserta Didik (Dapodik)
            </h1>
        </div>
    </div>

    @if($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-600 text-xs rounded-lg p-3">
        @foreach($errors->all() as $error)<p>• {{ $error }}</p>@endforeach
    </div>
    @endif

    <form method="POST" action="{{ isset($student) ? route('students.update', $student) : route('students.store') }}" x-data="{ tab: 'pribadi' }">
        @csrf
        @if(isset($student)) @method('PUT') @endif

        <!-- Tab Navigation -->
        <div class="bg-white rounded-t-lg border border-gray-200 border-b-0 px-4 pt-3">
            <div class="flex gap-1 overflow-x-auto">
                @php $tabs = ['pribadi' => 'Data Pribadi', 'alamat' => 'Alamat', 'pendidikan' => 'Pendidikan & Registrasi', 'ortu' => 'Orang Tua / Wali', 'pesantren' => 'Pesantren']; @endphp
                @foreach($tabs as $key => $label)
                <button type="button" @click="tab = '{{ $key }}'" :class="tab === '{{ $key }}' ? 'bg-brand-primary text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'" class="px-4 py-2 text-xs font-semibold rounded-t-lg transition-colors whitespace-nowrap">{{ $label }}</button>
                @endforeach
            </div>
        </div>

        <div class="bg-white rounded-b-lg border border-gray-200 p-6">

            @php $ic = 'w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent'; @endphp

            <!-- TAB: Data Pribadi -->
            <div x-show="tab === 'pribadi'" class="space-y-4">
                <h3 class="text-sm font-bold text-gray-800 border-b border-gray-200 pb-2 flex items-center gap-2">
                    <span class="material-symbols-outlined !text-base text-brand-primary">person</span> A. Data Pribadi Siswa
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Lengkap * <span class="text-[10px] text-gray-400">(sesuai Akta)</span></label>
                        <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $student->nama_lengkap ?? '') }}" required class="{{ $ic }}">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Jenis Kelamin *</label>
                        <select name="jenis_kelamin" required class="{{ $ic }}">
                            <option value="">-- Pilih --</option>
                            <option value="L" {{ old('jenis_kelamin', $student->jenis_kelamin ?? '') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin', $student->jenis_kelamin ?? '') == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">NISN <span class="text-[10px] text-gray-400">(10 digit)</span></label>
                        <input type="text" name="nisn" value="{{ old('nisn', $student->nisn ?? '') }}" maxlength="10" class="{{ $ic }}" placeholder="0012345678">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">NIS *</label>
                        <input type="text" name="nis" value="{{ old('nis', $student->nis ?? '') }}" required class="{{ $ic }}">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">NIK <span class="text-[10px] text-gray-400">(16 digit KTP/KK)</span></label>
                        <input type="text" name="nik" value="{{ old('nik', $student->nik ?? '') }}" maxlength="16" class="{{ $ic }}">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">No. KK</label>
                        <input type="text" name="no_kk" value="{{ old('no_kk', $student->no_kk ?? '') }}" maxlength="16" class="{{ $ic }}">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">No. Akta Kelahiran</label>
                        <input type="text" name="no_akta_lahir" value="{{ old('no_akta_lahir', $student->no_akta_lahir ?? '') }}" class="{{ $ic }}">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Tempat Lahir <span class="text-[10px] text-gray-400">(Kab/Kota)</span></label>
                        <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $student->tempat_lahir ?? '') }}" class="{{ $ic }}">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', isset($student) && $student->tanggal_lahir ? $student->tanggal_lahir->format('Y-m-d') : '') }}" class="{{ $ic }}">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Agama</label>
                        <select name="agama" class="{{ $ic }}">
                            <option value="">-- Pilih --</option>
                            @foreach(['Islam','Kristen','Katolik','Hindu','Buddha','Konghucu'] as $a)
                            <option value="{{ $a }}" {{ old('agama', $student->agama ?? '') == $a ? 'selected' : '' }}>{{ $a }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Golongan Darah</label>
                        <select name="golongan_darah" class="{{ $ic }}">
                            <option value="">-- Pilih --</option>
                            @foreach(['A','B','AB','O'] as $gd)
                            <option value="{{ $gd }}" {{ old('golongan_darah', $student->golongan_darah ?? '') == $gd ? 'selected' : '' }}>{{ $gd }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">No. HP Siswa</label>
                        <input type="text" name="no_hp" value="{{ old('no_hp', $student->no_hp ?? '') }}" class="{{ $ic }}">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email', $student->email ?? '') }}" class="{{ $ic }}">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Anak Ke</label>
                        <input type="number" name="anak_ke" value="{{ old('anak_ke', $student->anak_ke ?? '') }}" min="1" class="{{ $ic }}">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Jumlah Saudara</label>
                        <input type="number" name="jumlah_saudara" value="{{ old('jumlah_saudara', $student->jumlah_saudara ?? '') }}" min="0" class="{{ $ic }}">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Tinggi Badan (cm)</label>
                        <input type="number" name="tinggi_badan" value="{{ old('tinggi_badan', $student->tinggi_badan ?? '') }}" class="{{ $ic }}">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Berat Badan (kg)</label>
                        <input type="number" name="berat_badan" value="{{ old('berat_badan', $student->berat_badan ?? '') }}" class="{{ $ic }}">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Moda Transportasi</label>
                        <select name="moda_transportasi" class="{{ $ic }}">
                            <option value="">-- Pilih --</option>
                            @foreach(['Jalan Kaki','Sepeda','Sepeda Motor','Mobil Pribadi','Angkutan Umum','Ojek','Antar Jemput Sekolah','Lainnya'] as $mt)
                            <option value="{{ $mt }}" {{ old('moda_transportasi', $student->moda_transportasi ?? '') == $mt ? 'selected' : '' }}>{{ $mt }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="flex items-center gap-4 p-3 bg-yellow-50 border border-yellow-200 rounded-lg mt-2">
                    <input type="checkbox" name="berkebutuhan_khusus" id="berkebutuhan_khusus" value="1" {{ old('berkebutuhan_khusus', $student->berkebutuhan_khusus ?? false) ? 'checked' : '' }} class="w-4 h-4 text-brand-primary border-gray-300 rounded">
                    <label for="berkebutuhan_khusus" class="text-xs text-gray-700"><strong>Berkebutuhan Khusus</strong></label>
                    <input type="text" name="jenis_kebutuhan_khusus" value="{{ old('jenis_kebutuhan_khusus', $student->jenis_kebutuhan_khusus ?? '') }}" placeholder="Jenis kebutuhan khusus..." class="flex-1 px-3 py-1.5 border border-gray-300 rounded-lg text-xs">
                </div>
            </div>

            <!-- TAB: Alamat -->
            <div x-show="tab === 'alamat'" class="space-y-4">
                <h3 class="text-sm font-bold text-gray-800 border-b border-gray-200 pb-2 flex items-center gap-2">
                    <span class="material-symbols-outlined !text-base text-brand-primary">home</span> Alamat Lengkap
                </h3>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Alamat Jalan</label>
                    <textarea name="alamat" rows="2" class="{{ $ic }}" placeholder="Nama jalan, nomor rumah...">{{ old('alamat', $student->alamat ?? '') }}</textarea>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">RT</label>
                        <input type="text" name="rt" value="{{ old('rt', $student->rt ?? '') }}" maxlength="5" class="{{ $ic }}" placeholder="001">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">RW</label>
                        <input type="text" name="rw" value="{{ old('rw', $student->rw ?? '') }}" maxlength="5" class="{{ $ic }}" placeholder="002">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Dusun</label>
                        <input type="text" name="dusun" value="{{ old('dusun', $student->dusun ?? '') }}" class="{{ $ic }}">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Kelurahan/Desa</label>
                        <input type="text" name="kelurahan" value="{{ old('kelurahan', $student->kelurahan ?? '') }}" class="{{ $ic }}">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Kecamatan</label>
                        <input type="text" name="kecamatan" value="{{ old('kecamatan', $student->kecamatan ?? '') }}" class="{{ $ic }}">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Kabupaten/Kota</label>
                        <input type="text" name="kabupaten" value="{{ old('kabupaten', $student->kabupaten ?? '') }}" class="{{ $ic }}">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Provinsi</label>
                        <input type="text" name="provinsi" value="{{ old('provinsi', $student->provinsi ?? '') }}" class="{{ $ic }}">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Kode Pos</label>
                        <input type="text" name="kode_pos" value="{{ old('kode_pos', $student->kode_pos ?? '') }}" maxlength="10" class="{{ $ic }}">
                    </div>
                </div>
            </div>

            <!-- TAB: Pendidikan & Registrasi -->
            <div x-show="tab === 'pendidikan'" class="space-y-4">
                <h3 class="text-sm font-bold text-gray-800 border-b border-gray-200 pb-2 flex items-center gap-2">
                    <span class="material-symbols-outlined !text-base text-brand-primary">school</span> B. Data Pendidikan & Registrasi
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Rombongan Belajar (Kelas)</label>
                        <select name="class_id" class="{{ $ic }}">
                            <option value="">-- Pilih Kelas --</option>
                            @foreach($classes as $class)
                            <option value="{{ $class->id }}" {{ old('class_id', $student->class_id ?? '') == $class->id ? 'selected' : '' }}>{{ $class->nama_kelas }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Tahun Masuk *</label>
                        <input type="text" name="tahun_masuk" value="{{ old('tahun_masuk', $student->tahun_masuk ?? date('Y')) }}" required class="{{ $ic }}" placeholder="2025">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Jenis Pendaftaran</label>
                        <select name="jenis_pendaftaran" class="{{ $ic }}">
                            <option value="">-- Pilih --</option>
                            @foreach(['Siswa Baru','Pindahan','Kembali Bersekolah'] as $jp)
                            <option value="{{ $jp }}" {{ old('jenis_pendaftaran', $student->jenis_pendaftaran ?? '') == $jp ? 'selected' : '' }}>{{ $jp }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Tanggal Masuk Sekolah</label>
                        <input type="date" name="tanggal_masuk_sekolah" value="{{ old('tanggal_masuk_sekolah', isset($student) && $student->tanggal_masuk_sekolah ? $student->tanggal_masuk_sekolah->format('Y-m-d') : '') }}" class="{{ $ic }}">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Sekolah Asal</label>
                        <input type="text" name="sekolah_asal" value="{{ old('sekolah_asal', $student->sekolah_asal ?? '') }}" class="{{ $ic }}" placeholder="SMP Negeri 1 Purwosari">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">No. SKHUN</label>
                        <input type="text" name="no_skhun" value="{{ old('no_skhun', $student->no_skhun ?? '') }}" class="{{ $ic }}">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">No. Ijazah</label>
                        <input type="text" name="no_ijazah" value="{{ old('no_ijazah', $student->no_ijazah ?? '') }}" class="{{ $ic }}">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">No. Peserta Ujian</label>
                        <input type="text" name="no_peserta_ujian" value="{{ old('no_peserta_ujian', $student->no_peserta_ujian ?? '') }}" class="{{ $ic }}">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-2">
                    <div class="flex items-center gap-3 p-3 bg-blue-50 border border-blue-200 rounded-lg">
                        <input type="checkbox" name="penerima_kip" id="penerima_kip" value="1" {{ old('penerima_kip', $student->penerima_kip ?? false) ? 'checked' : '' }} class="w-4 h-4 text-brand-primary border-gray-300 rounded">
                        <label for="penerima_kip" class="text-xs text-gray-700"><strong>Penerima KIP</strong></label>
                        <input type="text" name="no_kip" value="{{ old('no_kip', $student->no_kip ?? '') }}" placeholder="No. KIP" class="flex-1 px-3 py-1.5 border border-gray-300 rounded-lg text-xs">
                    </div>
                    <div class="flex items-center gap-3 p-3 bg-blue-50 border border-blue-200 rounded-lg">
                        <input type="checkbox" name="penerima_kps" id="penerima_kps" value="1" {{ old('penerima_kps', $student->penerima_kps ?? false) ? 'checked' : '' }} class="w-4 h-4 text-brand-primary border-gray-300 rounded">
                        <label for="penerima_kps" class="text-xs text-gray-700"><strong>Penerima KPS</strong></label>
                        <input type="text" name="no_kps" value="{{ old('no_kps', $student->no_kps ?? '') }}" placeholder="No. KPS" class="flex-1 px-3 py-1.5 border border-gray-300 rounded-lg text-xs">
                    </div>
                </div>
            </div>

            <!-- TAB: Orang Tua / Wali -->
            <div x-show="tab === 'ortu'" class="space-y-4">
                <h3 class="text-sm font-bold text-gray-800 border-b border-gray-200 pb-2 flex items-center gap-2">
                    <span class="material-symbols-outlined !text-base text-brand-primary">family_restroom</span> C. Data Orang Tua / Wali
                </h3>

                @php $pendidikanOptions = ['Tidak Sekolah','SD/Sederajat','SMP/Sederajat','SMA/Sederajat','D1','D2','D3','D4/S1','S2','S3'];
                     $pekerjaanOptions = ['Tidak Bekerja','PNS/TNI/Polri','Karyawan Swasta','Wiraswasta','Petani','Nelayan','Buruh','Pensiunan','Lainnya'];
                     $penghasilanOptions = ['< Rp 500.000','Rp 500.000 - 1.000.000','Rp 1.000.000 - 2.000.000','Rp 2.000.000 - 5.000.000','> Rp 5.000.000']; @endphp

                <!-- Ayah -->
                <h4 class="text-xs font-bold text-gray-700 border-b border-gray-100 pb-1">Data Ayah Kandung</h4>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Ayah <span class="text-[10px] text-gray-400">(sesuai Akta)</span></label>
                        <input type="text" name="nama_ayah" value="{{ old('nama_ayah', $student->nama_ayah ?? '') }}" class="{{ $ic }}">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">NIK Ayah</label>
                        <input type="text" name="nik_ayah" value="{{ old('nik_ayah', $student->nik_ayah ?? '') }}" maxlength="16" class="{{ $ic }}">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Tanggal Lahir Ayah</label>
                        <input type="date" name="tanggal_lahir_ayah" value="{{ old('tanggal_lahir_ayah', isset($student) && $student->tanggal_lahir_ayah ? $student->tanggal_lahir_ayah->format('Y-m-d') : '') }}" class="{{ $ic }}">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Pendidikan Ayah</label>
                        <select name="pendidikan_ayah" class="{{ $ic }}">
                            <option value="">-- Pilih --</option>
                            @foreach($pendidikanOptions as $p)<option value="{{ $p }}" {{ old('pendidikan_ayah', $student->pendidikan_ayah ?? '') == $p ? 'selected' : '' }}>{{ $p }}</option>@endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Pekerjaan Ayah</label>
                        <select name="pekerjaan_ayah" class="{{ $ic }}">
                            <option value="">-- Pilih --</option>
                            @foreach($pekerjaanOptions as $p)<option value="{{ $p }}" {{ old('pekerjaan_ayah', $student->pekerjaan_ayah ?? '') == $p ? 'selected' : '' }}>{{ $p }}</option>@endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Penghasilan Ayah</label>
                        <select name="penghasilan_ayah" class="{{ $ic }}">
                            <option value="">-- Pilih --</option>
                            @foreach($penghasilanOptions as $p)<option value="{{ $p }}" {{ old('penghasilan_ayah', $student->penghasilan_ayah ?? '') == $p ? 'selected' : '' }}>{{ $p }}</option>@endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">No. HP Ayah</label>
                        <input type="text" name="no_hp_ayah" value="{{ old('no_hp_ayah', $student->no_hp_ayah ?? '') }}" class="{{ $ic }}">
                    </div>
                </div>

                <!-- Ibu -->
                <h4 class="text-xs font-bold text-gray-700 border-b border-gray-100 pb-1 mt-4">Data Ibu Kandung</h4>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Ibu <span class="text-[10px] text-gray-400">(tanpa "Ibu")</span></label>
                        <input type="text" name="nama_ibu" value="{{ old('nama_ibu', $student->nama_ibu ?? '') }}" class="{{ $ic }}">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">NIK Ibu</label>
                        <input type="text" name="nik_ibu" value="{{ old('nik_ibu', $student->nik_ibu ?? '') }}" maxlength="16" class="{{ $ic }}">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Tanggal Lahir Ibu</label>
                        <input type="date" name="tanggal_lahir_ibu" value="{{ old('tanggal_lahir_ibu', isset($student) && $student->tanggal_lahir_ibu ? $student->tanggal_lahir_ibu->format('Y-m-d') : '') }}" class="{{ $ic }}">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Pendidikan Ibu</label>
                        <select name="pendidikan_ibu" class="{{ $ic }}">
                            <option value="">-- Pilih --</option>
                            @foreach($pendidikanOptions as $p)<option value="{{ $p }}" {{ old('pendidikan_ibu', $student->pendidikan_ibu ?? '') == $p ? 'selected' : '' }}>{{ $p }}</option>@endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Pekerjaan Ibu</label>
                        <select name="pekerjaan_ibu" class="{{ $ic }}">
                            <option value="">-- Pilih --</option>
                            @foreach($pekerjaanOptions as $p)<option value="{{ $p }}" {{ old('pekerjaan_ibu', $student->pekerjaan_ibu ?? '') == $p ? 'selected' : '' }}>{{ $p }}</option>@endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Penghasilan Ibu</label>
                        <select name="penghasilan_ibu" class="{{ $ic }}">
                            <option value="">-- Pilih --</option>
                            @foreach($penghasilanOptions as $p)<option value="{{ $p }}" {{ old('penghasilan_ibu', $student->penghasilan_ibu ?? '') == $p ? 'selected' : '' }}>{{ $p }}</option>@endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">No. HP Ibu</label>
                        <input type="text" name="no_hp_ibu" value="{{ old('no_hp_ibu', $student->no_hp_ibu ?? '') }}" class="{{ $ic }}">
                    </div>
                </div>

                <!-- Wali -->
                <h4 class="text-xs font-bold text-gray-700 border-b border-gray-100 pb-1 mt-4">Data Wali <span class="text-[10px] text-gray-400 font-normal">(opsional, jika tinggal dengan wali)</span></h4>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Wali</label>
                        <input type="text" name="nama_wali" value="{{ old('nama_wali', $student->nama_wali ?? '') }}" class="{{ $ic }}">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">NIK Wali</label>
                        <input type="text" name="nik_wali" value="{{ old('nik_wali', $student->nik_wali ?? '') }}" maxlength="16" class="{{ $ic }}">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Pekerjaan Wali</label>
                        <select name="pekerjaan_wali" class="{{ $ic }}">
                            <option value="">-- Pilih --</option>
                            @foreach($pekerjaanOptions as $p)<option value="{{ $p }}" {{ old('pekerjaan_wali', $student->pekerjaan_wali ?? '') == $p ? 'selected' : '' }}>{{ $p }}</option>@endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">No. HP Wali</label>
                        <input type="text" name="no_hp_wali" value="{{ old('no_hp_wali', $student->no_hp_wali ?? '') }}" class="{{ $ic }}">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">No. HP Ortu (utama)</label>
                        <input type="text" name="no_hp_ortu" value="{{ old('no_hp_ortu', $student->no_hp_ortu ?? '') }}" class="{{ $ic }}">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Alamat Orang Tua <span class="text-[10px] text-gray-400">(jika berbeda dengan siswa)</span></label>
                    <textarea name="alamat_ortu" rows="2" class="{{ $ic }}">{{ old('alamat_ortu', $student->alamat_ortu ?? '') }}</textarea>
                </div>
            </div>

            <!-- TAB: Pesantren & Diniyah -->
            <div x-show="tab === 'pesantren'" class="space-y-4">
                <h3 class="text-sm font-bold text-gray-800 border-b border-gray-200 pb-2 flex items-center gap-2">
                    <span class="material-symbols-outlined !text-base text-brand-primary">mosque</span> D. Identitas Pesantren & Diniyah
                </h3>
                <div class="flex items-center gap-3 p-4 bg-green-50 border border-green-200 rounded-lg">
                    <input type="checkbox" name="is_santri" id="is_santri" value="1" {{ old('is_santri', $student->is_santri ?? false) ? 'checked' : '' }} class="w-5 h-5 text-brand-primary border-gray-300 rounded focus:ring-brand-primary">
                    <label for="is_santri" class="text-sm text-gray-700 font-semibold">Siswa ini juga berstatus sebagai Santri</label>
                </div>

                <h4 class="text-xs font-bold text-gray-700 border-b border-gray-100 pb-1">Asrama Pondok</h4>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Asrama</label>
                        <input type="text" name="nama_asrama" value="{{ old('nama_asrama', $student->nama_asrama ?? '') }}" class="{{ $ic }}" placeholder="K (Putra) / P (Putri)">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Nomor Kamar</label>
                        <input type="text" name="nomor_kamar" value="{{ old('nomor_kamar', $student->nomor_kamar ?? '') }}" class="{{ $ic }}" placeholder="07">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">ID Kelas Pondok <span class="text-[10px] text-gray-400">(dari API)</span></label>
                        <input type="text" name="id_kelas_pondok" value="{{ old('id_kelas_pondok', $student->id_kelas_pondok ?? '') }}" class="{{ $ic }} bg-gray-50" readonly>
                    </div>
                </div>

                <h4 class="text-xs font-bold text-gray-700 border-b border-gray-100 pb-1 mt-4">Pendidikan Diniyah</h4>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Tingkat Diniyah</label>
                        <select name="tingkat_diniyah" class="{{ $ic }}">
                            <option value="">-- Pilih --</option>
                            @foreach(['ULA','WUSTHO','ULYA'] as $td)
                            <option value="{{ $td }}" {{ old('tingkat_diniyah', $student->tingkat_diniyah ?? '') == $td ? 'selected' : '' }}>{{ $td }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Kelas Diniyah</label>
                        <input type="text" name="kelas_diniyah" value="{{ old('kelas_diniyah', $student->kelas_diniyah ?? '') }}" class="{{ $ic }}" placeholder="4 I">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">ID Kelas Diniyah <span class="text-[10px] text-gray-400">(dari API)</span></label>
                        <input type="text" name="id_kelas_diniyah" value="{{ old('id_kelas_diniyah', $student->id_kelas_diniyah ?? '') }}" class="{{ $ic }} bg-gray-50" readonly>
                    </div>
                </div>
            </div>

            <!-- Submit -->
            <div class="flex items-center justify-end gap-3 pt-6 mt-6 border-t border-gray-200">
                <a href="{{ route('students.index') }}" class="px-5 py-2 text-sm font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors">Batal</a>
                <button type="submit" class="px-6 py-2 text-sm font-semibold text-white bg-gradient-to-r from-brand-primary to-brand-secondary hover:shadow-lg rounded-lg transition-all flex items-center gap-2">
                    <span class="material-symbols-outlined !text-base">save</span>
                    {{ isset($student) ? 'Simpan Perubahan' : 'Tambah Peserta Didik' }}
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

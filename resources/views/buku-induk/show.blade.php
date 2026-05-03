@extends('layouts.app')

@section('content')
<div class="space-y-6 max-w-5xl">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
            <a href="{{ route('buku-induk.index') }}" class="p-2 hover:bg-gray-100 rounded-lg">
                <span class="material-symbols-outlined !text-lg text-gray-500">arrow_back</span>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Buku Induk Siswa</h1>
                <p class="text-sm text-gray-500 mt-0.5">{{ $student->nama_lengkap }} — {{ $student->nis }}</p>
            </div>
        </div>
        <a href="{{ route('buku-induk.cetak-siswa', $student) }}" class="px-4 py-2 bg-red-600 text-white rounded-lg text-xs font-semibold hover:bg-red-700 flex items-center gap-2">
            <span class="material-symbols-outlined !text-sm">picture_as_pdf</span> Cetak PDF
        </a>
    </div>

    <!-- Identity Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 bg-gradient-to-r from-brand-primary to-brand-secondary">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 bg-white/20 rounded-xl flex items-center justify-center text-white font-bold text-2xl">
                    {{ substr($student->nama_lengkap, 0, 1) }}
                </div>
                <div class="text-white">
                    <h2 class="text-xl font-bold">{{ $student->nama_lengkap }}</h2>
                    <div class="flex items-center gap-4 mt-1 text-sm opacity-80">
                        <span>NIS: {{ $student->nis }}</span>
                        <span>NISN: {{ $student->nisn ?? '-' }}</span>
                        <span>{{ $student->classRoom?->nama_kelas ?? '-' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Data Pribadi -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-sm font-bold text-gray-800 mb-4 flex items-center gap-2 border-b border-gray-100 pb-2">
                <span class="material-symbols-outlined !text-lg text-brand-primary">person</span> Data Pribadi
            </h3>
            <div class="space-y-2 text-xs">
                @foreach([
                    'NIK' => $student->nik,
                    'No. KK' => $student->no_kk,
                    'No. Akta Lahir' => $student->no_akta_lahir,
                    'Jenis Kelamin' => $student->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan',
                    'Tempat, Tanggal Lahir' => ($student->tempat_lahir ?? '-') . ', ' . ($student->tanggal_lahir?->translatedFormat('d F Y') ?? '-'),
                    'Agama' => $student->agama ?? 'Islam',
                    'Golongan Darah' => $student->golongan_darah ?? '-',
                    'Anak Ke' => $student->anak_ke ?? '-',
                    'Jumlah Saudara' => $student->jumlah_saudara ?? '-',
                    'Alamat' => $student->alamat ?? '-',
                    'RT/RW' => ($student->rt ?? '-') . '/' . ($student->rw ?? '-'),
                    'Kel/Kec' => ($student->kelurahan ?? '-') . ', ' . ($student->kecamatan ?? '-'),
                    'Kab/Prov' => ($student->kabupaten ?? '-') . ', ' . ($student->provinsi ?? '-'),
                    'No. HP' => $student->no_hp ?? '-',
                    'Email' => $student->email ?? '-',
                ] as $label => $value)
                <div class="flex">
                    <span class="w-40 text-gray-500 shrink-0">{{ $label }}</span>
                    <span class="text-gray-400 mr-2">:</span>
                    <span class="text-gray-800 font-medium">{{ $value }}</span>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Data Pendidikan -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-sm font-bold text-gray-800 mb-4 flex items-center gap-2 border-b border-gray-100 pb-2">
                <span class="material-symbols-outlined !text-lg text-brand-primary">school</span> Data Pendidikan
            </h3>
            <div class="space-y-2 text-xs">
                @foreach([
                    'Kelas' => $student->classRoom?->nama_kelas ?? '-',
                    'Kompetensi Keahlian' => $student->classRoom?->competencySkill?->nama ?? '-',
                    'Tahun Masuk' => $student->tahun_masuk ?? '-',
                    'Jenis Pendaftaran' => ucfirst($student->jenis_pendaftaran ?? '-'),
                    'Tgl Masuk Sekolah' => $student->tanggal_masuk_sekolah?->format('d/m/Y') ?? '-',
                    'Sekolah Asal' => $student->sekolah_asal ?? '-',
                    'No. SKHUN' => $student->no_skhun ?? '-',
                    'No. Ijazah' => $student->no_ijazah ?? '-',
                    'No. Peserta Ujian' => $student->no_peserta_ujian ?? '-',
                    'Penerima KIP' => $student->penerima_kip ? 'Ya (' . $student->no_kip . ')' : 'Tidak',
                    'Status Santri' => $student->is_santri ? 'Ya — ' . ($student->nama_asrama ?? '') : 'Tidak',
                ] as $label => $value)
                <div class="flex">
                    <span class="w-40 text-gray-500 shrink-0">{{ $label }}</span>
                    <span class="text-gray-400 mr-2">:</span>
                    <span class="text-gray-800 font-medium">{{ $value }}</span>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Data Orang Tua -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-sm font-bold text-gray-800 mb-4 flex items-center gap-2 border-b border-gray-100 pb-2">
                <span class="material-symbols-outlined !text-lg text-brand-primary">family_restroom</span> Data Orang Tua
            </h3>
            <div class="space-y-4">
                <div>
                    <p class="text-[10px] font-bold text-blue-600 uppercase mb-1">Ayah</p>
                    <div class="space-y-1 text-xs">
                        @foreach(['Nama' => $student->nama_ayah, 'NIK' => $student->nik_ayah, 'Pendidikan' => $student->pendidikan_ayah, 'Pekerjaan' => $student->pekerjaan_ayah, 'Penghasilan' => $student->penghasilan_ayah, 'No. HP' => $student->no_hp_ayah] as $l => $v)
                        <div class="flex"><span class="w-24 text-gray-500">{{ $l }}</span><span class="text-gray-400 mr-2">:</span><span class="text-gray-800">{{ $v ?? '-' }}</span></div>
                        @endforeach
                    </div>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-pink-600 uppercase mb-1">Ibu</p>
                    <div class="space-y-1 text-xs">
                        @foreach(['Nama' => $student->nama_ibu, 'NIK' => $student->nik_ibu, 'Pendidikan' => $student->pendidikan_ibu, 'Pekerjaan' => $student->pekerjaan_ibu, 'Penghasilan' => $student->penghasilan_ibu, 'No. HP' => $student->no_hp_ibu] as $l => $v)
                        <div class="flex"><span class="w-24 text-gray-500">{{ $l }}</span><span class="text-gray-400 mr-2">:</span><span class="text-gray-800">{{ $v ?? '-' }}</span></div>
                        @endforeach
                    </div>
                </div>
                @if($student->nama_wali)
                <div>
                    <p class="text-[10px] font-bold text-green-600 uppercase mb-1">Wali</p>
                    <div class="space-y-1 text-xs">
                        @foreach(['Nama' => $student->nama_wali, 'NIK' => $student->nik_wali, 'Pekerjaan' => $student->pekerjaan_wali, 'No. HP' => $student->no_hp_wali] as $l => $v)
                        <div class="flex"><span class="w-24 text-gray-500">{{ $l }}</span><span class="text-gray-400 mr-2">:</span><span class="text-gray-800">{{ $v ?? '-' }}</span></div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Rekap Kehadiran + Catatan -->
        <div class="space-y-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-sm font-bold text-gray-800 mb-4 flex items-center gap-2 border-b border-gray-100 pb-2">
                    <span class="material-symbols-outlined !text-lg text-brand-primary">fact_check</span> Rekap Kehadiran
                </h3>
                <div class="grid grid-cols-4 gap-3">
                    <div class="text-center p-3 bg-green-50 rounded-lg">
                        <p class="text-lg font-bold text-green-700">{{ $rekapAbsensi['hadir'] }}</p>
                        <p class="text-[10px] text-green-600">Hadir</p>
                    </div>
                    <div class="text-center p-3 bg-yellow-50 rounded-lg">
                        <p class="text-lg font-bold text-yellow-700">{{ $rekapAbsensi['sakit'] }}</p>
                        <p class="text-[10px] text-yellow-600">Sakit</p>
                    </div>
                    <div class="text-center p-3 bg-blue-50 rounded-lg">
                        <p class="text-lg font-bold text-blue-700">{{ $rekapAbsensi['izin'] }}</p>
                        <p class="text-[10px] text-blue-600">Izin</p>
                    </div>
                    <div class="text-center p-3 bg-red-50 rounded-lg">
                        <p class="text-lg font-bold text-red-700">{{ $rekapAbsensi['alpha'] }}</p>
                        <p class="text-[10px] text-red-600">Alpha</p>
                    </div>
                </div>
            </div>

            <!-- Prestasi & Pelanggaran -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-sm font-bold text-gray-800 mb-3 flex items-center gap-2 border-b border-gray-100 pb-2">
                    <span class="material-symbols-outlined !text-lg text-brand-accent">emoji_events</span> Prestasi ({{ $student->achievements->count() }})
                </h3>
                @forelse($student->achievements->take(5) as $a)
                <div class="flex items-center gap-2 py-1.5 text-xs">
                    <span class="material-symbols-outlined !text-sm text-yellow-500">star</span>
                    <span class="text-gray-800">{{ $a->nama_prestasi ?? $a->deskripsi ?? '-' }}</span>
                    <span class="text-gray-400 ml-auto">{{ $a->tanggal?->format('d/m/Y') }}</span>
                </div>
                @empty
                <p class="text-xs text-gray-400">Belum ada prestasi tercatat</p>
                @endforelse
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-sm font-bold text-gray-800 mb-3 flex items-center gap-2 border-b border-gray-100 pb-2">
                    <span class="material-symbols-outlined !text-lg text-red-500">gavel</span> Pelanggaran ({{ $student->violations->count() }})
                </h3>
                @forelse($student->violations->take(5) as $v)
                <div class="flex items-center gap-2 py-1.5 text-xs">
                    <span class="material-symbols-outlined !text-sm text-red-400">warning</span>
                    <span class="text-gray-800">{{ $v->jenis_pelanggaran ?? $v->deskripsi ?? '-' }}</span>
                    <span class="text-gray-400 ml-auto">{{ $v->tanggal?->format('d/m/Y') }}</span>
                </div>
                @empty
                <p class="text-xs text-gray-400">Tidak ada pelanggaran tercatat</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

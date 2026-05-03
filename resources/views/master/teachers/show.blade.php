@extends('layouts.app')

@section('title', 'Profil GTK - ' . $teacher->nama_lengkap)

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('teachers.index') }}" class="text-xs text-gray-400 hover:text-brand-primary flex items-center gap-1">
                <span class="material-symbols-outlined !text-sm">arrow_back</span> Kembali
            </a>
            <h1 class="text-2xl font-bold text-gray-800 mt-2">Profil GTK</h1>
        </div>
        <a href="{{ route('teachers.edit', $teacher) }}" class="px-4 py-2 bg-gradient-to-r from-brand-primary to-brand-secondary text-white text-sm font-semibold rounded-lg hover:shadow-lg transition-all flex items-center gap-2">
            <span class="material-symbols-outlined !text-base">edit</span> Edit Data
        </a>
    </div>

    <!-- Header Card -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="bg-gradient-to-r from-brand-primary to-brand-secondary px-6 py-5">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center text-white text-2xl font-bold">
                    {{ strtoupper(substr($teacher->nama_lengkap, 0, 2)) }}
                </div>
                <div class="text-white">
                    <h2 class="text-xl font-bold">{{ $teacher->nama_lengkap }}</h2>
                    <p class="text-sm opacity-90">{{ $teacher->jabatan ?? '-' }} · {{ $teacher->jenis_ptk ?? '-' }}</p>
                    <div class="flex items-center gap-3 mt-1 text-xs opacity-80">
                        @if($teacher->nip)<span>NIP: {{ $teacher->nip }}</span>@endif
                        @if($teacher->nuptk)<span>NUPTK: {{ $teacher->nuptk }}</span>@endif
                        @if($teacher->status_pegawai)<span class="px-2 py-0.5 bg-white/20 rounded-full">{{ $teacher->status_pegawai }}</span>@endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="grid grid-cols-2 md:grid-cols-5 divide-x divide-gray-200 border-b border-gray-200">
            <div class="p-4 text-center">
                <p class="text-lg font-bold text-gray-800">{{ $jadwalCount }}</p>
                <p class="text-xs text-gray-500">JP/Minggu</p>
            </div>
            <div class="p-4 text-center">
                <p class="text-lg font-bold text-gray-800">{{ $teacher->beban_jam_mengajar ?? 0 }}</p>
                <p class="text-xs text-gray-500">Beban Jam</p>
            </div>
            <div class="p-4 text-center">
                <p class="text-lg font-bold text-gray-800">Rp {{ number_format($teacher->tarif_per_jam ?? 0, 0, ',', '.') }}</p>
                <p class="text-xs text-gray-500">Tarif/Jam</p>
            </div>
            <div class="p-4 text-center">
                <p class="text-lg font-bold text-green-600">{{ $absensi->whereIn('status', ['hadir','terlambat'])->count() }}</p>
                <p class="text-xs text-gray-500">Hadir Bln Ini</p>
            </div>
            <div class="p-4 text-center">
                <p class="text-lg font-bold {{ $teacher->is_sertifikasi ? 'text-green-600' : 'text-gray-400' }}">{{ $teacher->is_sertifikasi ? '✓ Ya' : '✗ Belum' }}</p>
                <p class="text-xs text-gray-500">Sertifikasi</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Data Identitas -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-4 py-3 border-b border-gray-200 bg-gray-50">
                <h3 class="text-sm font-bold text-gray-800 flex items-center gap-2">
                    <span class="material-symbols-outlined !text-base text-brand-primary">person</span> Data Identitas
                </h3>
            </div>
            <div class="p-4 space-y-2 text-sm">
                @php $identitas = [
                    'NIK' => $teacher->nik, 'NIP' => $teacher->nip, 'NUPTK' => $teacher->nuptk,
                    'NRG' => $teacher->nrg, 'No. Karpeg' => $teacher->no_karpeg,
                    'Email' => $teacher->email, 'No. HP' => $teacher->no_hp,
                    'Jenis Kelamin' => $teacher->jenis_kelamin == 'L' ? 'Laki-laki' : ($teacher->jenis_kelamin == 'P' ? 'Perempuan' : null),
                    'Tempat, Tgl Lahir' => ($teacher->tempat_lahir ? $teacher->tempat_lahir . ', ' : '') . ($teacher->tanggal_lahir ? $teacher->tanggal_lahir->format('d M Y') : ''),
                    'Agama' => $teacher->agama, 'Alamat' => $teacher->alamat,
                ]; @endphp
                @foreach($identitas as $label => $value)
                <div class="flex justify-between py-1 border-b border-gray-100 last:border-0">
                    <span class="text-gray-500 text-xs">{{ $label }}</span>
                    <span class="text-gray-800 font-medium text-xs text-right max-w-[60%]">{{ $value ?: '-' }}</span>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Data Kepegawaian -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-4 py-3 border-b border-gray-200 bg-gray-50">
                <h3 class="text-sm font-bold text-gray-800 flex items-center gap-2">
                    <span class="material-symbols-outlined !text-base text-brand-primary">work</span> Data Kepegawaian
                </h3>
            </div>
            <div class="p-4 space-y-2 text-sm">
                @php $kepeg = [
                    'Jenis PTK' => $teacher->jenis_ptk, 'Status Pegawai' => $teacher->status_pegawai,
                    'Status' => $teacher->status_kepegawaian, 'Jabatan' => $teacher->jabatan,
                    'Pangkat/Gol' => $teacher->pangkat_golongan, 'TMT Pangkat' => $teacher->tmt_pangkat,
                    'Sumber Gaji' => $teacher->sumber_gaji, 'SK Pengangkatan' => $teacher->sk_pengangkatan,
                    'TMT Pengangkatan' => $teacher->tmt_pengangkatan?->format('d M Y'),
                    'Lembaga Pengangkat' => $teacher->lembaga_pengangkat,
                    'Tanggal Masuk' => $teacher->tanggal_masuk?->format('d M Y'),
                    'Kompetensi' => $teacher->competencySkill?->nama_kompetensi,
                ]; @endphp
                @foreach($kepeg as $label => $value)
                <div class="flex justify-between py-1 border-b border-gray-100 last:border-0">
                    <span class="text-gray-500 text-xs">{{ $label }}</span>
                    <span class="text-gray-800 font-medium text-xs">{{ $value ?: '-' }}</span>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Pendidikan & Sertifikasi -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-4 py-3 border-b border-gray-200 bg-gray-50">
                <h3 class="text-sm font-bold text-gray-800 flex items-center gap-2">
                    <span class="material-symbols-outlined !text-base text-brand-primary">school</span> Pendidikan & Sertifikasi
                </h3>
            </div>
            <div class="p-4 space-y-2 text-sm">
                @php $pendidikan = [
                    'Pendidikan Terakhir' => $teacher->pendidikan_terakhir,
                    'Jurusan/Prodi' => $teacher->jurusan_pendidikan,
                    'Universitas' => $teacher->universitas,
                    'Tahun Lulus' => $teacher->tahun_lulus,
                    'Sertifikasi' => $teacher->is_sertifikasi ? '✓ Sudah' : '✗ Belum',
                    'No. Sertifikasi' => $teacher->no_sertifikasi,
                    'Tahun Sertifikasi' => $teacher->tahun_sertifikasi,
                    'Bidang Studi' => $teacher->bidang_studi_sertifikasi,
                ]; @endphp
                @foreach($pendidikan as $label => $value)
                <div class="flex justify-between py-1 border-b border-gray-100 last:border-0">
                    <span class="text-gray-500 text-xs">{{ $label }}</span>
                    <span class="text-gray-800 font-medium text-xs">{{ $value ?: '-' }}</span>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Keuangan -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-4 py-3 border-b border-gray-200 bg-gray-50">
                <h3 class="text-sm font-bold text-gray-800 flex items-center gap-2">
                    <span class="material-symbols-outlined !text-base text-brand-primary">payments</span> Keuangan & Beban Jam
                </h3>
            </div>
            <div class="p-4 space-y-2 text-sm">
                @php $keuangan = [
                    'Beban Jam/Minggu' => ($teacher->beban_jam_mengajar ?? 0) . ' JP',
                    'Tarif Per Jam' => 'Rp ' . number_format($teacher->tarif_per_jam ?? 0, 0, ',', '.'),
                    'Honor/Bulan (est.)' => 'Rp ' . number_format(($teacher->beban_jam_mengajar ?? 0) * ($teacher->tarif_per_jam ?? 0), 0, ',', '.'),
                    'No. Rekening' => $teacher->no_rekening, 'Bank' => $teacher->nama_bank,
                    'NPWP' => $teacher->npwp,
                    'BPJS Kesehatan' => $teacher->no_bpjs_kesehatan,
                    'BPJS Ketenagakerjaan' => $teacher->no_bpjs_ketenagakerjaan,
                ]; @endphp
                @foreach($keuangan as $label => $value)
                <div class="flex justify-between py-1 border-b border-gray-100 last:border-0">
                    <span class="text-gray-500 text-xs">{{ $label }}</span>
                    <span class="text-gray-800 font-medium text-xs">{{ $value ?: '-' }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Jadwal Mengajar -->
    @if($jadwalList->count() > 0)
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-4 py-3 border-b border-gray-200 bg-gray-50">
            <h3 class="text-sm font-bold text-gray-800 flex items-center gap-2">
                <span class="material-symbols-outlined !text-base text-brand-primary">calendar_month</span> Jadwal Mengajar ({{ $jadwalCount }} JP/Minggu)
            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-2 text-left font-bold text-gray-700">Hari</th>
                        <th class="px-4 py-2 text-center font-bold text-gray-700">Jam Ke</th>
                        <th class="px-4 py-2 text-center font-bold text-gray-700">Waktu</th>
                        <th class="px-4 py-2 text-left font-bold text-gray-700">Mata Pelajaran</th>
                        <th class="px-4 py-2 text-left font-bold text-gray-700">Kelas</th>
                        <th class="px-4 py-2 text-left font-bold text-gray-700">Ruang</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($jadwalList as $j)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2 font-semibold text-gray-800">{{ $j->hari }}</td>
                        <td class="px-4 py-2 text-center">{{ $j->jam_ke }}</td>
                        <td class="px-4 py-2 text-center font-mono">{{ substr($j->jam_mulai, 0, 5) }}-{{ substr($j->jam_selesai, 0, 5) }}</td>
                        <td class="px-4 py-2 text-gray-800">{{ $j->subject->nama_mapel ?? '-' }}</td>
                        <td class="px-4 py-2 text-gray-600">{{ $j->classRoom->nama_kelas ?? '-' }}</td>
                        <td class="px-4 py-2 text-gray-600">{{ $j->ruang_kelas ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection

@extends('layouts.app')

@section('title', 'SDM & Pengajar')

@section('content')
<div x-data="teacherPanel()" class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                <span class="material-symbols-outlined text-brand-primary">badge</span>
                SDM & Pengajar
            </h1>
            <p class="text-sm text-gray-600 mt-1">Data GTK (Guru & Tenaga Kependidikan) — Referensi Dapodik</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('export.teachers') }}" class="px-3 py-2 bg-green-600 text-white text-sm font-semibold rounded-lg hover:bg-green-700 transition-colors flex items-center gap-1">
                <span class="material-symbols-outlined !text-base">table_chart</span> Excel
            </a>
            <a href="{{ route('teachers.create') }}" class="px-4 py-2 bg-gradient-to-r from-brand-primary to-brand-secondary text-white text-sm font-semibold rounded-lg hover:shadow-lg transition-all flex items-center gap-2">
                <span class="material-symbols-outlined !text-base">add</span> Tambah GTK
            </a>
        </div>
    </div>

    <!-- Search -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
        <form method="GET" class="flex flex-wrap gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, NIP, NUPTK, email..."
                class="flex-1 min-w-[200px] px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent">
            <button type="submit" class="px-4 py-2 bg-brand-primary text-white text-sm font-semibold rounded-lg hover:bg-brand-secondary transition-colors flex items-center gap-1">
                <span class="material-symbols-outlined !text-base">search</span> Cari
            </button>
            @if(request('search'))
            <a href="{{ route('teachers.index') }}" class="px-4 py-2 bg-gray-100 text-gray-700 text-sm font-semibold rounded-lg hover:bg-gray-200 transition-colors">Reset</a>
            @endif
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="text-left px-4 py-3 font-bold text-gray-700 uppercase tracking-wider">GTK</th>
                        <th class="text-left px-4 py-3 font-bold text-gray-700 uppercase tracking-wider hidden md:table-cell">Jabatan</th>
                        <th class="text-center px-4 py-3 font-bold text-gray-700 uppercase tracking-wider hidden lg:table-cell">Status</th>
                        <th class="text-center px-4 py-3 font-bold text-gray-700 uppercase tracking-wider hidden lg:table-cell">Beban Jam</th>
                        <th class="text-center px-4 py-3 font-bold text-gray-700 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($teachers as $teacher)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-brand-primary/10 text-brand-primary rounded-full flex items-center justify-center font-bold text-sm shrink-0">
                                    {{ strtoupper(substr($teacher->nama_lengkap, 0, 2)) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="font-semibold text-gray-800 text-sm">{{ $teacher->nama_lengkap }}</p>
                                    <p class="text-gray-500 text-[10px] font-mono">{{ $teacher->id_kepegawaian }}</p>
                                    @if($teacher->no_sertifikasi || $teacher->nrg)
                                    <p class="text-[10px] mt-0.5 flex items-center gap-1">
                                        <span class="inline-flex items-center gap-0.5 px-1.5 py-0.5 bg-green-100 text-green-700 rounded font-bold">
                                            <span class="material-symbols-outlined !text-[10px]">verified</span>
                                            Sertifikasi Guru
                                        </span>
                                    </p>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 hidden md:table-cell">
                            <p class="text-sm text-gray-800">{{ $teacher->jabatan ?? '-' }}</p>
                            <p class="text-[10px] text-gray-500">{{ $teacher->jenis_ptk ?? '' }}</p>
                        </td>
                        <td class="px-4 py-3 text-center hidden lg:table-cell">
                            <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold
                                {{ $teacher->status_kepegawaian == 'Aktif' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                                {{ $teacher->status_kepegawaian ?? '-' }}
                            </span>
                            @if($teacher->status_pegawai)
                            <p class="text-[10px] text-gray-500 mt-0.5">{{ $teacher->status_pegawai }}</p>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center hidden lg:table-cell">
                            <p class="text-sm font-bold text-gray-800">{{ $teacher->beban_jam_mengajar ?? 0 }} <span class="text-[10px] font-normal text-gray-500">JP</span></p>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-center gap-1">
                                <button @click="openDetail({{ $teacher->id }})" class="p-1.5 hover:bg-blue-50 rounded-lg transition-colors" title="Detail">
                                    <span class="material-symbols-outlined !text-lg text-brand-primary">visibility</span>
                                </button>
                                <a href="{{ route('teachers.edit', $teacher) }}" class="p-1.5 hover:bg-gray-100 rounded-lg transition-colors" title="Edit">
                                    <span class="material-symbols-outlined !text-lg text-gray-500">edit</span>
                                </a>
                                <form method="POST" action="{{ route('teachers.destroy', $teacher) }}" onsubmit="return confirm('Hapus data GTK ini?')" class="inline">
                                    @csrf @method('DELETE')
                                    <button class="p-1.5 hover:bg-red-50 rounded-lg transition-colors" title="Hapus">
                                        <span class="material-symbols-outlined !text-lg text-gray-400 hover:text-red-500">delete</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-gray-400">Belum ada data GTK.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($teachers->hasPages())
        <div class="px-4 py-3 border-t border-gray-200">{{ $teachers->withQueryString()->links() }}</div>
        @endif
    </div>

    <!-- ═══════════════════════════════════════════════════════════════ -->
    <!-- SLIDE-IN DETAIL PANEL (dari kanan ke kiri) -->
    <!-- ═══════════════════════════════════════════════════════════════ -->
    
    <!-- Backdrop -->
    <div x-show="showPanel" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         @click="closeDetail()" class="fixed inset-0 bg-black/40 z-40" style="display:none;"></div>

    <!-- Panel -->
    <div x-show="showPanel" x-transition:enter="transition ease-out duration-300 transform" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
         x-transition:leave="transition ease-in duration-200 transform" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
         class="fixed top-0 right-0 h-full w-[70%] bg-white shadow-2xl z-50 overflow-y-auto" style="display:none;">
        
        <!-- Panel Header -->
        <div class="sticky top-0 z-10 bg-gradient-to-r from-brand-primary to-brand-secondary px-6 py-4 flex items-center justify-between">
            <h3 class="text-white font-bold text-base flex items-center gap-2">
                <span class="material-symbols-outlined">badge</span> Detail GTK
            </h3>
            <button @click="closeDetail()" class="text-white/80 hover:text-white transition-colors">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        <!-- Panel Content -->
        <div x-show="loading" class="flex items-center justify-center py-20">
            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-brand-primary"></div>
        </div>

        <div x-show="!loading && detail" class="p-6 space-y-6">
            <!-- Profile Header — Full Width -->
            <div class="flex items-center gap-5 pb-5 border-b border-gray-200">
                <div class="w-16 h-16 bg-brand-primary/10 text-brand-primary rounded-2xl flex items-center justify-center font-bold text-2xl shrink-0" x-text="detail?.initials"></div>
                <div class="flex-1 min-w-0">
                    <h4 class="text-xl font-bold text-gray-800" x-text="detail?.nama_lengkap"></h4>
                    <p class="text-sm text-gray-500 font-mono" x-text="detail?.id_kepegawaian"></p>
                    <template x-if="detail?.no_sertifikasi || detail?.nrg">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-bold mt-2">
                            <span class="material-symbols-outlined !text-sm">verified</span>
                            Sertifikasi Guru
                        </span>
                    </template>
                </div>
                <div class="flex gap-2 shrink-0">
                    <a :href="'/teachers/' + detail?.id + '/edit'" class="px-4 py-2 bg-gradient-to-r from-brand-primary to-brand-secondary text-white text-xs font-semibold rounded-lg hover:shadow-lg transition-all flex items-center gap-1.5">
                        <span class="material-symbols-outlined !text-sm">edit</span> Edit
                    </a>
                    <a :href="'/teachers/' + detail?.id" class="px-4 py-2 bg-gray-100 text-gray-700 text-xs font-semibold rounded-lg hover:bg-gray-200 transition-colors flex items-center gap-1.5">
                        <span class="material-symbols-outlined !text-sm">open_in_full</span> Full
                    </a>
                </div>
            </div>

            <!-- Quick Stats — 5 columns -->
            <div class="grid grid-cols-5 gap-3">
                <div class="bg-blue-50 rounded-xl p-3 text-center">
                    <p class="text-xl font-bold text-blue-700" x-text="detail?.beban_jam_mengajar || 0"></p>
                    <p class="text-[10px] text-blue-600 font-semibold uppercase">JP/Minggu</p>
                </div>
                <div class="bg-green-50 rounded-xl p-3 text-center">
                    <p class="text-sm font-bold text-green-700" x-text="'Rp ' + (detail?.tarif_per_jam || 0).toLocaleString('id-ID')"></p>
                    <p class="text-[10px] text-green-600 font-semibold uppercase">Tarif/Jam</p>
                </div>
                <div class="bg-amber-50 rounded-xl p-3 text-center">
                    <p class="text-sm font-bold text-amber-700" x-text="'Rp ' + ((detail?.beban_jam_mengajar || 0) * (detail?.tarif_per_jam || 0)).toLocaleString('id-ID')"></p>
                    <p class="text-[10px] text-amber-600 font-semibold uppercase">Honor/Bln</p>
                </div>
                <div class="bg-purple-50 rounded-xl p-3 text-center">
                    <p class="text-sm font-bold text-purple-700" x-text="detail?.pangkat_golongan || '-'"></p>
                    <p class="text-[10px] text-purple-600 font-semibold uppercase">Golongan</p>
                </div>
                <div class="bg-cyan-50 rounded-xl p-3 text-center">
                    <p class="text-sm font-bold text-cyan-700" x-text="detail?.status_pegawai || '-'"></p>
                    <p class="text-[10px] text-cyan-600 font-semibold uppercase">Status</p>
                </div>
            </div>

            <!-- Data Sections — 2 Column Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                <template x-for="section in sections" :key="section.title">
                    <div class="border border-gray-200 rounded-xl overflow-hidden">
                        <div class="px-4 py-2.5 bg-gray-50 border-b border-gray-200">
                            <h5 class="text-xs font-bold text-gray-700 flex items-center gap-2">
                                <span class="material-symbols-outlined !text-base text-brand-primary" x-text="section.icon"></span>
                                <span x-text="section.title"></span>
                            </h5>
                        </div>
                        <div class="divide-y divide-gray-100">
                            <template x-for="item in section.items" :key="item.label">
                                <div class="flex justify-between px-4 py-2.5">
                                    <span class="text-xs text-gray-500" x-text="item.label"></span>
                                    <span class="text-xs font-semibold text-gray-800 text-right max-w-[60%] truncate" x-text="item.value || '-'"></span>
                                </div>
                            </template>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>
</div>

<script>
function teacherPanel() {
    return {
        showPanel: false,
        loading: false,
        detail: null,
        sections: [],

        openDetail(id) {
            this.showPanel = true;
            this.loading = true;
            this.detail = null;

            fetch('/teachers/' + id, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
                .then(r => r.json())
                .then(data => {
                    this.detail = data;
                    this.detail.initials = data.nama_lengkap.substring(0, 2).toUpperCase();
                    this.buildSections(data);
                    this.loading = false;
                })
                .catch(() => { this.loading = false; });
        },

        closeDetail() {
            this.showPanel = false;
        },

        buildSections(d) {
            this.sections = [
                {
                    title: 'Identitas', icon: 'person',
                    items: [
                        { label: 'NIP', value: d.nip },
                        { label: 'NIK', value: d.nik },
                        { label: 'NUPTK', value: d.nuptk },
                        { label: 'NRG', value: d.nrg },
                        { label: 'Email', value: d.email },
                        { label: 'No. HP', value: d.no_hp },
                        { label: 'Jenis Kelamin', value: d.jenis_kelamin == 'L' ? 'Laki-laki' : d.jenis_kelamin == 'P' ? 'Perempuan' : null },
                        { label: 'TTL', value: (d.tempat_lahir || '') + (d.tanggal_lahir ? ', ' + new Date(d.tanggal_lahir).toLocaleDateString('id-ID') : '') },
                        { label: 'Agama', value: d.agama },
                    ]
                },
                {
                    title: 'Kepegawaian', icon: 'work',
                    items: [
                        { label: 'Jenis PTK', value: d.jenis_ptk },
                        { label: 'Status Pegawai', value: d.status_pegawai },
                        { label: 'Jabatan', value: d.jabatan },
                        { label: 'Pangkat/Gol', value: d.pangkat_golongan },
                        { label: 'Sumber Gaji', value: d.sumber_gaji },
                        { label: 'Lembaga Pengangkat', value: d.lembaga_pengangkat },
                    ]
                },
                {
                    title: 'Pendidikan & Sertifikasi', icon: 'school',
                    items: [
                        { label: 'Pendidikan', value: d.pendidikan_terakhir },
                        { label: 'Jurusan', value: d.jurusan_pendidikan },
                        { label: 'Universitas', value: d.universitas },
                        { label: 'Tahun Lulus', value: d.tahun_lulus },
                        { label: 'Sertifikasi', value: d.is_sertifikasi ? '✓ Sudah' : '✗ Belum' },
                        { label: 'No. Sertifikasi', value: d.no_sertifikasi },
                        { label: 'Bidang Studi', value: d.bidang_studi_sertifikasi },
                    ]
                },
                {
                    title: 'Keuangan', icon: 'payments',
                    items: [
                        { label: 'Beban Jam', value: (d.beban_jam_mengajar || 0) + ' JP/minggu' },
                        { label: 'Tarif/Jam', value: 'Rp ' + (d.tarif_per_jam || 0).toLocaleString('id-ID') },
                        { label: 'Honor/Bulan', value: 'Rp ' + ((d.beban_jam_mengajar || 0) * (d.tarif_per_jam || 0)).toLocaleString('id-ID') },
                        { label: 'Bank', value: d.nama_bank },
                        { label: 'No. Rekening', value: d.no_rekening },
                        { label: 'NPWP', value: d.npwp },
                    ]
                },
            ];
        }
    }
}
</script>
@endsection

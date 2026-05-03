@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Tagihan SPP Siswa</h1>
            <p class="text-sm text-gray-500 mt-1">{{ $homeroomClass->nama_kelas }} - {{ $homeroomClass->competencySkill->nama_jurusan }}</p>
        </div>
        <a href="{{ route('wali-kelas.dashboard') }}" class="px-4 py-2 bg-white border border-gray-200 text-gray-700 rounded-lg text-xs font-semibold hover:bg-gray-50 transition-colors">
            <span class="material-symbols-outlined !text-sm align-middle">arrow_back</span> Kembali
        </a>
    </div>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        @php
            $totalBelumBayar = 0;
            $totalTerlambat = 0;
            $totalLunas = 0;
            $nominalBelumBayar = 0;
            $nominalTerlambat = 0;
            $nominalLunas = 0;
            
            foreach($students as $student) {
                foreach($student->bills as $bill) {
                    if($bill->status === 'belum_bayar') {
                        $totalBelumBayar++;
                        $nominalBelumBayar += $bill->nominal;
                    } elseif($bill->status === 'terlambat') {
                        $totalTerlambat++;
                        $nominalTerlambat += $bill->nominal;
                    } else {
                        $totalLunas++;
                        $nominalLunas += $bill->nominal;
                    }
                }
            }
        @endphp

        <div class="bg-gradient-to-br from-red-500 to-red-600 rounded-xl p-5 text-white">
            <div class="flex items-center justify-between mb-3">
                <span class="material-symbols-outlined !text-3xl opacity-80">error</span>
                <span class="text-3xl font-bold">{{ $totalBelumBayar }}</span>
            </div>
            <p class="text-sm font-semibold opacity-90 mb-1">Belum Bayar</p>
            <p class="text-xs opacity-75">Rp {{ number_format($nominalBelumBayar, 0, ',', '.') }}</p>
        </div>

        <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-xl p-5 text-white">
            <div class="flex items-center justify-between mb-3">
                <span class="material-symbols-outlined !text-3xl opacity-80">schedule</span>
                <span class="text-3xl font-bold">{{ $totalTerlambat }}</span>
            </div>
            <p class="text-sm font-semibold opacity-90 mb-1">Terlambat</p>
            <p class="text-xs opacity-75">Rp {{ number_format($nominalTerlambat, 0, ',', '.') }}</p>
        </div>

        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl p-5 text-white">
            <div class="flex items-center justify-between mb-3">
                <span class="material-symbols-outlined !text-3xl opacity-80">check_circle</span>
                <span class="text-3xl font-bold">{{ $totalLunas }}</span>
            </div>
            <p class="text-sm font-semibold opacity-90 mb-1">Lunas</p>
            <p class="text-xs opacity-75">Rp {{ number_format($nominalLunas, 0, ',', '.') }}</p>
        </div>
    </div>

    {{-- Student Bills Table --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold text-gray-700">No</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-700">Siswa</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-700">NIS</th>
                        <th class="px-4 py-3 text-center font-semibold text-gray-700">Total Tagihan</th>
                        <th class="px-4 py-3 text-center font-semibold text-gray-700">Belum Bayar</th>
                        <th class="px-4 py-3 text-center font-semibold text-gray-700">Terlambat</th>
                        <th class="px-4 py-3 text-center font-semibold text-gray-700">Lunas</th>
                        <th class="px-4 py-3 text-center font-semibold text-gray-700">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($students as $index => $student)
                        @php
                            $belumBayar = $student->bills->where('status', 'belum_bayar')->count();
                            $terlambat = $student->bills->where('status', 'terlambat')->count();
                            $lunas = $student->bills->where('status', 'lunas')->count();
                            $totalTagihan = $student->bills->count();
                        @endphp
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $index + 1 }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-brand-primary to-brand-secondary flex items-center justify-center text-white text-xs font-bold">
                                        {{ substr($student->nama_lengkap, 0, 1) }}
                                    </div>
                                    <span class="font-semibold">{{ $student->nama_lengkap }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3 font-mono">{{ $student->nis }}</td>
                            <td class="px-4 py-3 text-center font-semibold">{{ $totalTagihan }}</td>
                            <td class="px-4 py-3 text-center">
                                @if($belumBayar > 0)
                                    <span class="px-2 py-1 bg-red-100 text-red-700 rounded-full text-[10px] font-semibold">{{ $belumBayar }}</span>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if($terlambat > 0)
                                    <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded-full text-[10px] font-semibold">{{ $terlambat }}</span>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if($lunas > 0)
                                    <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-[10px] font-semibold">{{ $lunas }}</span>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">
                                <button onclick="showDetail({{ $student->id }})" class="text-brand-primary hover:underline">
                                    Detail
                                </button>
                            </td>
                        </tr>

                        {{-- Detail Row (Hidden by default) --}}
                        <tr id="detail-{{ $student->id }}" class="hidden bg-gray-50">
                            <td colspan="8" class="px-4 py-4">
                                <div class="max-w-5xl mx-auto">
                                    <h4 class="text-xs font-bold text-slate-800 mb-3">Riwayat Tagihan - {{ $student->nama_lengkap }}</h4>
                                    @if($student->bills->count() > 0)
                                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                                            @foreach($student->bills->sortByDesc('tahun')->sortByDesc('bulan') as $bill)
                                                <div class="p-3 bg-white border border-gray-200 rounded-lg">
                                                    <div class="flex items-center justify-between mb-2">
                                                        <span class="text-xs font-semibold text-slate-800">{{ $bill->bulan }} {{ $bill->tahun }}</span>
                                                        <span class="px-2 py-0.5 bg-{{ $bill->status === 'lunas' ? 'green' : ($bill->status === 'terlambat' ? 'yellow' : 'red') }}-100 text-{{ $bill->status === 'lunas' ? 'green' : ($bill->status === 'terlambat' ? 'yellow' : 'red') }}-700 rounded-full text-[10px] font-semibold uppercase">
                                                            {{ str_replace('_', ' ', $bill->status) }}
                                                        </span>
                                                    </div>
                                                    <p class="text-xs text-gray-600 mb-1">Nominal: <span class="font-semibold">Rp {{ number_format($bill->nominal, 0, ',', '.') }}</span></p>
                                                    <p class="text-xs text-gray-600">Jatuh Tempo: {{ $bill->tanggal_jatuh_tempo->format('d M Y') }}</p>
                                                    @if($bill->tanggal_bayar)
                                                        <p class="text-xs text-green-600 mt-1">Dibayar: {{ $bill->tanggal_bayar->format('d M Y') }}</p>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <p class="text-xs text-gray-500 text-center py-4">Belum ada tagihan</p>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Info Box --}}
    <div class="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-xl">
        <div class="flex items-start gap-3">
            <span class="material-symbols-outlined !text-2xl text-blue-600">info</span>
            <div class="flex-1">
                <p class="text-xs font-semibold text-blue-800 mb-1">Informasi Tagihan SPP</p>
                <ul class="text-xs text-blue-700 space-y-1 ml-4 list-disc">
                    <li>Data tagihan dikelola oleh bagian Tata Usaha</li>
                    <li>Status <strong>Terlambat</strong> otomatis jika melewati tanggal jatuh tempo</li>
                    <li>Untuk verifikasi pembayaran, hubungi bagian Keuangan</li>
                    <li>Orang tua dapat melihat tagihan melalui portal siswa</li>
                </ul>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function showDetail(studentId) {
    const detailRow = document.getElementById('detail-' + studentId);
    if (detailRow.classList.contains('hidden')) {
        // Hide all other details
        document.querySelectorAll('[id^="detail-"]').forEach(row => {
            row.classList.add('hidden');
        });
        // Show this detail
        detailRow.classList.remove('hidden');
    } else {
        detailRow.classList.add('hidden');
    }
}
</script>
@endpush
@endsection

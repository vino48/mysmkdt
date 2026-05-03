@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div>
            <h1 class="text-xl font-bold text-slate-800 tracking-tight">Penggajian</h1>
            <p class="text-gray-400 text-xs mt-1">Periode: {{ \Carbon\Carbon::parse($periode)->translatedFormat('F Y') }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('export.payroll', ['periode' => $periode]) }}" class="inline-flex items-center gap-1.5 px-3 py-2 border border-gray-200 text-gray-600 rounded-lg text-xs font-semibold hover:bg-gray-50">
                <span class="material-symbols-outlined !text-base">download</span> Excel
            </a>
            <a href="{{ route('payroll.components') }}" class="px-4 py-2 border border-gray-200 text-gray-600 rounded-lg text-xs font-semibold hover:bg-gray-50">Komponen Gaji</a>
        </div>
    </div>

    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 text-xs rounded-lg p-3 mb-4 flex items-center gap-2">
        <span class="material-symbols-outlined !text-lg">check_circle</span> {{ session('success') }}
    </div>
    @endif

    <!-- Summary -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white border border-gray-200 rounded-xl p-4 text-center">
            <p class="text-2xl font-bold text-slate-800">{{ $summary['total_records'] }}</p>
            <p class="text-[10px] text-gray-400 uppercase font-semibold">Total Pegawai</p>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-4 text-center">
            <p class="text-lg font-bold text-slate-800">Rp {{ number_format($summary['total_gaji'], 0, ',', '.') }}</p>
            <p class="text-[10px] text-gray-400 uppercase font-semibold">Total Gaji</p>
        </div>
        <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 text-center">
            <p class="text-2xl font-bold text-amber-600">{{ $summary['draft'] }}</p>
            <p class="text-[10px] text-amber-500 uppercase font-semibold">Draft</p>
        </div>
        <div class="bg-green-50 border border-green-200 rounded-xl p-4 text-center">
            <p class="text-2xl font-bold text-green-600">{{ $summary['approved'] }}</p>
            <p class="text-[10px] text-green-500 uppercase font-semibold">Approved</p>
        </div>
    </div>

    <!-- Generate & Filter -->
    <div class="flex flex-wrap gap-3 mb-4">
        <form method="GET" class="flex gap-2">
            <input type="month" name="periode" value="{{ $periode }}" class="px-3 py-2 border border-gray-200 rounded-lg text-xs">
            <button type="submit" class="px-4 py-2 bg-gray-100 text-gray-600 rounded-lg text-xs font-semibold hover:bg-gray-200">Lihat</button>
        </form>
        <form method="POST" action="{{ route('payroll.generate') }}" class="flex gap-2">
            @csrf
            <input type="hidden" name="periode" value="{{ $periode }}">
            <button type="submit" class="px-4 py-2 bg-[#033E8C] text-white rounded-lg text-xs font-semibold hover:bg-blue-700" onclick="return confirm('Generate slip gaji untuk semua pegawai?')">Generate Slip Gaji</button>
        </form>
        @if($summary['draft'] > 0)
        <form method="POST" action="{{ route('payroll.approve') }}">
            @csrf
            <input type="hidden" name="periode" value="{{ $periode }}">
            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg text-xs font-semibold hover:bg-green-700" onclick="return confirm('Setujui semua slip gaji?')">Approve Semua</button>
        </form>
        @endif
    </div>

    <!-- Table -->
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
        <table class="w-full text-xs">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase">Pegawai</th>
                    <th class="text-center px-4 py-3 font-semibold text-gray-500 uppercase hidden md:table-cell">Beban Jam</th>
                    <th class="text-right px-4 py-3 font-semibold text-gray-500 uppercase hidden md:table-cell">Honor Mengajar</th>
                    <th class="text-right px-4 py-3 font-semibold text-gray-500 uppercase hidden lg:table-cell">Tunjangan</th>
                    <th class="text-right px-4 py-3 font-semibold text-gray-500 uppercase hidden lg:table-cell">Potongan</th>
                    <th class="text-right px-4 py-3 font-semibold text-gray-500 uppercase">Gaji Bersih</th>
                    <th class="text-center px-4 py-3 font-semibold text-gray-500 uppercase">Status</th>
                    <th class="text-center px-4 py-3 font-semibold text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($records as $record)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">
                        <p class="font-medium text-slate-800">{{ $record->user->nama_lengkap }}</p>
                        <p class="text-[10px] text-gray-400">{{ $record->user->jabatan ?? '-' }}</p>
                    </td>
                    <td class="px-4 py-3 text-center font-mono text-gray-600 hidden md:table-cell">
                        <span class="font-bold">{{ $record->beban_jam_mengajar ?? 0 }}</span>
                        <span class="text-[9px] text-gray-400">× {{ number_format($record->tarif_per_jam ?? 0, 0, ',', '.') }}</span>
                    </td>
                    <td class="px-4 py-3 text-right font-mono text-blue-600 hidden md:table-cell">Rp {{ number_format($record->total_honor_mengajar ?? 0, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-right font-mono text-green-600 hidden lg:table-cell">+{{ number_format($record->total_tunjangan, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-right font-mono text-red-600 hidden lg:table-cell">-{{ number_format($record->total_potongan, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-right font-mono font-bold text-slate-800">Rp {{ number_format($record->gaji_bersih, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-center">
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $record->status == 'approved' ? 'bg-green-50 text-green-600' : 'bg-amber-50 text-amber-600' }}">{{ $record->status }}</span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <a href="{{ route('payroll.slip', $record) }}" class="inline-flex items-center gap-1 px-2 py-0.5 bg-blue-50 text-blue-600 rounded text-[10px] font-bold hover:bg-blue-100" title="Cetak Slip">
                            <span class="material-symbols-outlined !text-sm">receipt_long</span> Slip
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="px-4 py-8 text-center text-gray-400">Belum ada data. Klik "Generate Slip Gaji" untuk membuat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

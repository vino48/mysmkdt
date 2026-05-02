@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div>
            <h1 class="text-xl font-bold text-slate-800 tracking-tight">Pembayaran SPP</h1>
            <p class="text-gray-400 text-xs mt-1">Kelola tagihan dan pembayaran siswa</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('export.payments', request()->query()) }}" class="inline-flex items-center gap-1.5 px-3 py-2 border border-gray-200 text-gray-600 rounded-lg font-bold text-xs hover:bg-gray-50 transition-colors">
                <span class="material-symbols-outlined !text-base">download</span> Excel
            </a>
            <a href="{{ route('payments.types') }}" class="inline-flex items-center gap-1.5 px-4 py-2 border border-gray-200 text-gray-600 rounded-lg font-bold text-xs hover:bg-gray-50 transition-colors">
                <span class="material-symbols-outlined !text-base">settings</span> Jenis Bayar
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 text-xs rounded-lg p-3 mb-4 flex items-center gap-2">
        <span class="material-symbols-outlined !text-lg">check_circle</span> {{ session('success') }}
    </div>
    @endif

    <!-- Summary -->
    @if($summary)
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white border border-gray-200 rounded-xl p-4 text-center">
            <p class="text-2xl font-bold text-slate-800">{{ $summary->total ?? 0 }}</p>
            <p class="text-[10px] text-gray-400 uppercase font-semibold">Total Tagihan</p>
        </div>
        <div class="bg-white border border-green-200 rounded-xl p-4 text-center bg-green-50">
            <p class="text-2xl font-bold text-green-600">{{ $summary->lunas ?? 0 }}</p>
            <p class="text-[10px] text-green-500 uppercase font-semibold">Lunas</p>
        </div>
        <div class="bg-white border border-red-200 rounded-xl p-4 text-center bg-red-50">
            <p class="text-2xl font-bold text-red-600">{{ $summary->belum ?? 0 }}</p>
            <p class="text-[10px] text-red-500 uppercase font-semibold">Belum Bayar</p>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-4 text-center">
            <p class="text-lg font-bold text-slate-800">Rp {{ number_format($summary->total_terbayar ?? 0, 0, ',', '.') }}</p>
            <p class="text-[10px] text-gray-400 uppercase font-semibold">Terbayar</p>
        </div>
    </div>
    @endif

    <!-- Generate Tagihan -->
    <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-6">
        <form method="POST" action="{{ route('payments.generate') }}" class="flex flex-wrap items-end gap-3">
            @csrf
            <div>
                <label class="block text-[10px] font-semibold text-blue-600 mb-1">Jenis Pembayaran</label>
                <select name="payment_type_id" required class="px-3 py-1.5 border border-blue-200 rounded-lg text-xs focus:outline-none focus:border-[#1d63ed]">
                    @foreach($paymentTypes as $type)
                    <option value="{{ $type->id }}">{{ $type->nama }} (Rp {{ number_format($type->nominal, 0, ',', '.') }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[10px] font-semibold text-blue-600 mb-1">Bulan</label>
                <input type="month" name="bulan" value="{{ $bulan }}" class="px-3 py-1.5 border border-blue-200 rounded-lg text-xs focus:outline-none focus:border-[#1d63ed]">
            </div>
            <div>
                <label class="block text-[10px] font-semibold text-blue-600 mb-1">Kelas (opsional)</label>
                <select name="class_id" class="px-3 py-1.5 border border-blue-200 rounded-lg text-xs focus:outline-none focus:border-[#1d63ed]">
                    <option value="">Semua Kelas</option>
                    @foreach($classes as $class)
                    <option value="{{ $class->id }}">{{ $class->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="px-4 py-1.5 bg-[#1d63ed] text-white rounded-lg text-xs font-bold hover:bg-blue-700 transition-colors">Generate Tagihan</button>
        </form>
    </div>

    <!-- Filter -->
    <form method="GET" class="flex flex-wrap gap-3 mb-4">
        <input type="month" name="bulan" value="{{ $bulan }}" class="px-3 py-2 border border-gray-200 rounded-lg text-xs">
        <select name="status" class="px-3 py-2 border border-gray-200 rounded-lg text-xs">
            <option value="">Semua Status</option>
            <option value="belum_bayar" {{ request('status') == 'belum_bayar' ? 'selected' : '' }}>Belum Bayar</option>
            <option value="lunas" {{ request('status') == 'lunas' ? 'selected' : '' }}>Lunas</option>
            <option value="sebagian" {{ request('status') == 'sebagian' ? 'selected' : '' }}>Sebagian</option>
        </select>
        <select name="class_id" class="px-3 py-2 border border-gray-200 rounded-lg text-xs">
            <option value="">Semua Kelas</option>
            @foreach($classes as $class)
            <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>{{ $class->nama_kelas }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 bg-gray-100 text-gray-600 rounded-lg text-xs font-semibold hover:bg-gray-200">Filter</button>
    </form>

    <!-- Table -->
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
        <table class="w-full text-xs">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider">Siswa</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider hidden md:table-cell">Jenis</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider hidden lg:table-cell">Bulan</th>
                    <th class="text-right px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider">Tagihan</th>
                    <th class="text-right px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider">Terbayar</th>
                    <th class="text-center px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="text-right px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($payments as $payment)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-4 py-3">
                        <p class="font-medium text-slate-800">{{ $payment->student->nama_lengkap }}</p>
                        <p class="text-[10px] text-gray-400">{{ $payment->student->classRoom->nama_kelas ?? '-' }}</p>
                    </td>
                    <td class="px-4 py-3 text-gray-500 hidden md:table-cell">{{ $payment->paymentType->nama }}</td>
                    <td class="px-4 py-3 text-gray-500 hidden lg:table-cell">{{ $payment->bulan }}</td>
                    <td class="px-4 py-3 text-right font-mono text-slate-800">Rp {{ number_format($payment->nominal, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-right font-mono text-green-600">Rp {{ number_format($payment->jumlah_bayar, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-center">
                        @php $statusColors = ['lunas' => 'bg-green-50 text-green-600', 'belum_bayar' => 'bg-red-50 text-red-600', 'sebagian' => 'bg-amber-50 text-amber-600']; @endphp
                        <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $statusColors[$payment->status] ?? '' }}">{{ str_replace('_', ' ', $payment->status) }}</span>
                    </td>
                    <td class="px-4 py-3 text-right">
                        @if($payment->status != 'lunas')
                        <form method="POST" action="{{ route('payments.pay', $payment) }}" class="inline-flex items-center gap-1" onsubmit="return confirm('Konfirmasi pembayaran?')">
                            @csrf
                            <input type="hidden" name="jumlah_bayar" value="{{ $payment->nominal - $payment->jumlah_bayar }}">
                            <input type="hidden" name="metode_bayar" value="tunai">
                            <button class="px-2 py-1 bg-green-50 text-green-600 rounded text-[10px] font-bold hover:bg-green-100">Bayar Lunas</button>
                        </form>
                        @else
                        <span class="text-[10px] text-gray-400">✓</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-4 py-8 text-center text-gray-400">Belum ada data pembayaran. Generate tagihan terlebih dahulu.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($payments->hasPages())
    <div class="mt-4">{{ $payments->withQueryString()->links() }}</div>
    @endif
</div>
@endsection

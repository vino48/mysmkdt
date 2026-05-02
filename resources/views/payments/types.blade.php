@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('payments.index') }}" class="text-xs text-gray-400 hover:text-[#1d63ed] flex items-center gap-1"><span class="material-symbols-outlined !text-sm">arrow_back</span> Kembali</a>
        <h1 class="text-xl font-bold text-slate-800 mt-2">Jenis Pembayaran</h1>
    </div>

    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 text-xs rounded-lg p-3 mb-4 flex items-center gap-2">
        <span class="material-symbols-outlined !text-lg">check_circle</span> {{ session('success') }}
    </div>
    @endif

    <!-- Add Form -->
    <div class="bg-white border border-gray-200 rounded-xl p-5 mb-6">
        <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-3">Tambah Jenis Pembayaran</h3>
        <form method="POST" action="{{ route('payments.store-type') }}" class="grid grid-cols-1 md:grid-cols-4 gap-3">
            @csrf
            <input type="text" name="kode" placeholder="SPP" required class="px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:border-[#1d63ed]">
            <input type="text" name="nama" placeholder="SPP Bulanan" required class="px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:border-[#1d63ed]">
            <input type="number" name="nominal" placeholder="500000" required class="px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:border-[#1d63ed]">
            <select name="periode" class="px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:border-[#1d63ed]">
                <option value="bulanan">Bulanan</option>
                <option value="tahunan">Tahunan</option>
                <option value="sekali">Sekali Bayar</option>
            </select>
            <div class="md:col-span-4">
                <button type="submit" class="px-4 py-2 bg-[#1d63ed] text-white rounded-lg text-xs font-bold hover:bg-blue-700">Tambah</button>
            </div>
        </form>
    </div>

    <!-- List -->
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
        <table class="w-full text-xs">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase">Kode</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase">Nama</th>
                    <th class="text-right px-4 py-3 font-semibold text-gray-500 uppercase">Nominal</th>
                    <th class="text-center px-4 py-3 font-semibold text-gray-500 uppercase">Periode</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($types as $type)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3"><span class="px-2 py-0.5 rounded bg-blue-50 text-[#1d63ed] font-bold text-[10px]">{{ $type->kode }}</span></td>
                    <td class="px-4 py-3 font-medium text-slate-800">{{ $type->nama }}</td>
                    <td class="px-4 py-3 text-right font-mono">Rp {{ number_format($type->nominal, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-center text-gray-500">{{ $type->periode }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

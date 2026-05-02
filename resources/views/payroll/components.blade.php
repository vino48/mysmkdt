@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('payroll.index') }}" class="text-xs text-gray-400 hover:text-[#1d63ed] flex items-center gap-1"><span class="material-symbols-outlined !text-sm">arrow_back</span> Kembali</a>
        <h1 class="text-xl font-bold text-slate-800 mt-2">Komponen Gaji</h1>
    </div>

    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 text-xs rounded-lg p-3 mb-4 flex items-center gap-2">
        <span class="material-symbols-outlined !text-lg">check_circle</span> {{ session('success') }}
    </div>
    @endif

    <div class="bg-white border border-gray-200 rounded-xl p-5 mb-6">
        <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-3">Tambah Komponen</h3>
        <form method="POST" action="{{ route('payroll.store-component') }}" class="grid grid-cols-1 md:grid-cols-4 gap-3">
            @csrf
            <input type="text" name="kode_komponen" placeholder="Kode (GP)" required class="px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:border-[#1d63ed]">
            <input type="text" name="nama_komponen" placeholder="Nama Komponen" required class="px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:border-[#1d63ed]">
            <select name="jenis" required class="px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:border-[#1d63ed]">
                <option value="tunjangan">Tunjangan (+)</option>
                <option value="potongan">Potongan (-)</option>
            </select>
            <div class="flex gap-2">
                <input type="number" name="nominal_default" placeholder="Nominal" required class="px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:border-[#1d63ed] flex-1">
                <button type="submit" class="px-4 py-2 bg-[#1d63ed] text-white rounded-lg text-xs font-bold hover:bg-blue-700">Tambah</button>
            </div>
        </form>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
        <table class="w-full text-xs">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase">Kode</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase">Nama</th>
                    <th class="text-center px-4 py-3 font-semibold text-gray-500 uppercase">Jenis</th>
                    <th class="text-right px-4 py-3 font-semibold text-gray-500 uppercase">Nominal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($components as $comp)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3"><span class="px-2 py-0.5 rounded bg-blue-50 text-[#1d63ed] font-bold text-[10px]">{{ $comp->kode_komponen }}</span></td>
                    <td class="px-4 py-3 font-medium text-slate-800">{{ $comp->nama_komponen }}</td>
                    <td class="px-4 py-3 text-center">
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $comp->jenis == 'tunjangan' ? 'bg-green-50 text-green-600' : 'bg-red-50 text-red-600' }}">{{ $comp->jenis }}</span>
                    </td>
                    <td class="px-4 py-3 text-right font-mono">Rp {{ number_format($comp->nominal_default, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

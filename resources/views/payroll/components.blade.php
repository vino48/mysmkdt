@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('payroll.index') }}" class="text-xs text-gray-400 hover:text-[#033E8C] flex items-center gap-1"><span class="material-symbols-outlined !text-sm">arrow_back</span> Kembali</a>
        <h1 class="text-xl font-bold text-slate-800 mt-2">Komponen Gaji</h1>
    </div>

    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 text-xs rounded-lg p-3 mb-4 flex items-center gap-2">
        <span class="material-symbols-outlined !text-lg">check_circle</span> {{ session('success') }}
    </div>
    @endif

    <div class="bg-white border border-gray-200 rounded-xl p-5 mb-6">
        <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-3">
            {{ isset($component) ? 'Edit Komponen' : 'Tambah Komponen' }}
        </h3>
        <form method="POST" action="{{ isset($component) ? route('payroll.update-component', $component) : route('payroll.store-component') }}" class="grid grid-cols-1 md:grid-cols-4 gap-3">
            @csrf
            @if(isset($component)) @method('PUT') @endif
            <input type="text" name="kode_komponen" placeholder="Kode (GP)" required value="{{ old('kode_komponen', $component->kode_komponen ?? '') }}" class="px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:border-[#033E8C]">
            <input type="text" name="nama_komponen" placeholder="Nama Komponen" required value="{{ old('nama_komponen', $component->nama_komponen ?? '') }}" class="px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:border-[#033E8C]">
            <select name="jenis" required class="px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:border-[#033E8C]">
                <option value="tunjangan" {{ (old('jenis', $component->jenis ?? '') == 'tunjangan') ? 'selected' : '' }}>Tunjangan (+)</option>
                <option value="potongan" {{ (old('jenis', $component->jenis ?? '') == 'potongan') ? 'selected' : '' }}>Potongan (-)</option>
            </select>
            <div class="flex gap-2">
                <input type="number" name="nominal_default" placeholder="Nominal" required value="{{ old('nominal_default', $component->nominal_default ?? '') }}" class="px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:border-[#033E8C] flex-1">
                <button type="submit" class="px-4 py-2 bg-[#033E8C] text-white rounded-lg text-xs font-bold hover:bg-blue-700">{{ isset($component) ? 'Update' : 'Tambah' }}</button>
                @if(isset($component))
                <a href="{{ route('payroll.components') }}" class="px-4 py-2 bg-gray-100 text-gray-600 rounded-lg text-xs font-bold hover:bg-gray-200">Batal</a>
                @endif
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
                    <th class="text-center px-4 py-3 font-semibold text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($components as $comp)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3"><span class="px-2 py-0.5 rounded bg-blue-50 text-[#033E8C] font-bold text-[10px]">{{ $comp->kode_komponen }}</span></td>
                    <td class="px-4 py-3 font-medium text-slate-800">{{ $comp->nama_komponen }}</td>
                    <td class="px-4 py-3 text-center">
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $comp->jenis == 'tunjangan' ? 'bg-green-50 text-green-600' : 'bg-red-50 text-red-600' }}">{{ $comp->jenis }}</span>
                    </td>
                    <td class="px-4 py-3 text-right font-mono">Rp {{ number_format($comp->nominal_default, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-center">
                        <div class="flex items-center justify-center gap-1">
                            <a href="{{ route('payroll.edit-component', $comp) }}" class="p-1 text-blue-500 hover:bg-blue-50 rounded" title="Edit">
                                <span class="material-symbols-outlined !text-sm">edit</span>
                            </a>
                            <form method="POST" action="{{ route('payroll.destroy-component', $comp) }}" class="inline" onsubmit="return confirm('Yakin hapus komponen ini?')">
                                @csrf @method('DELETE')
                                <button class="p-1 text-red-500 hover:bg-red-50 rounded" title="Hapus">
                                    <span class="material-symbols-outlined !text-sm">delete</span>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

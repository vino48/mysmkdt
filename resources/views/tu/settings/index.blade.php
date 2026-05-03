@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div>
        <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
            <span class="material-symbols-outlined text-brand-primary">tune</span>
            Setting KOP & Penomoran Surat
        </h1>
        <p class="text-sm text-gray-500 mt-1">Konfigurasi KOP surat dan format penomoran per kategori</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- KOP Surat -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-5 py-3 border-b border-gray-100 bg-gradient-to-r from-brand-primary to-brand-secondary">
                <h3 class="text-sm font-bold text-white flex items-center gap-2">
                    <span class="material-symbols-outlined !text-lg">description</span> KOP Surat Default
                </h3>
            </div>
            <form method="POST" action="{{ route('tu.settings.update-kop') }}" class="p-5 space-y-3">
                @csrf
                @foreach($kop as $setting)
                <div>
                    <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">{{ ucwords(str_replace('_', ' ', $setting->key)) }}</label>
                    @if(in_array($setting->key, ['alamat_sekolah']))
                    <textarea name="{{ $setting->key }}" rows="2" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-brand-primary/20 focus:border-brand-primary">{{ $setting->value }}</textarea>
                    @else
                    <input type="text" name="{{ $setting->key }}" value="{{ $setting->value }}" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-brand-primary/20 focus:border-brand-primary">
                    @endif
                    @if($setting->description)
                    <p class="text-[10px] text-gray-400 mt-0.5">{{ $setting->description }}</p>
                    @endif
                </div>
                @endforeach
                <button type="submit" class="w-full px-4 py-2.5 bg-brand-primary text-white rounded-lg text-xs font-semibold hover:bg-blue-700 flex items-center justify-center gap-2 mt-4">
                    <span class="material-symbols-outlined !text-sm">save</span> Simpan KOP
                </button>
            </form>
        </div>

        <!-- Preview KOP -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-5 py-3 border-b border-gray-100">
                <h3 class="text-sm font-bold text-gray-800 flex items-center gap-2">
                    <span class="material-symbols-outlined !text-lg text-gray-500">preview</span> Preview KOP Surat
                </h3>
            </div>
            <div class="p-6">
                <div class="border-2 border-gray-800 rounded-lg p-6 bg-white">
                    <div class="text-center border-b-2 border-gray-800 pb-3">
                        @php
                            $kopData = $kop->pluck('value', 'key');
                        @endphp
                        <p class="text-[10px] font-bold uppercase tracking-wider">{{ $kopData['nama_yayasan'] ?? 'YAYASAN' }}</p>
                        <h2 class="text-lg font-black uppercase tracking-wide mt-0.5">{{ $kopData['nama_sekolah'] ?? 'SMK' }}</h2>
                        <p class="text-[10px] text-gray-600 mt-1">{{ $kopData['alamat_sekolah'] ?? 'Alamat' }}</p>
                        <p class="text-[10px] text-gray-600">
                            Telp: {{ $kopData['telp_sekolah'] ?? '-' }} | Email: {{ $kopData['email_sekolah'] ?? '-' }}
                        </p>
                        @if($kopData['website_sekolah'] ?? false)
                        <p class="text-[10px] text-blue-600">{{ $kopData['website_sekolah'] }}</p>
                        @endif
                        <p class="text-[9px] text-gray-500 mt-1">NPSN: {{ $kopData['npsn'] ?? '-' }} | NSS: {{ $kopData['nss'] ?? '-' }}</p>
                    </div>
                    <div class="mt-4 text-center text-[10px] text-gray-400">
                        <p>— Isi surat akan tampil di sini —</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Format Penomoran -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-5 py-3 border-b border-gray-100 bg-gradient-to-r from-brand-accent/20 to-yellow-50">
            <h3 class="text-sm font-bold text-gray-800 flex items-center gap-2">
                <span class="material-symbols-outlined !text-lg text-brand-accent">tag</span> Format Penomoran Surat per Kategori
            </h3>
            <p class="text-[11px] text-gray-500 mt-0.5">Setiap kategori surat memiliki kode klasifikasi dan counter terpisah</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600 uppercase tracking-wider text-[10px]">Kategori</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600 uppercase tracking-wider text-[10px]">Kode Klasifikasi</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600 uppercase tracking-wider text-[10px]">Kode Surat</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600 uppercase tracking-wider text-[10px]">Format</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600 uppercase tracking-wider text-[10px]">Contoh</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600 uppercase tracking-wider text-[10px]">Counter</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-600 uppercase tracking-wider text-[10px]">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($formats as $fmt)
                    <tr class="hover:bg-gray-50 transition-colors" x-data="{ editing: false }">
                        <td class="px-4 py-3">
                            <span class="font-semibold text-gray-800">{{ ucwords(str_replace('_', ' ', $fmt->kategori_surat)) }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <template x-if="!editing">
                                <span class="font-mono text-brand-primary font-semibold">{{ $fmt->kode_klasifikasi }}</span>
                            </template>
                            <template x-if="editing">
                                <input type="text" form="fmt-{{ $fmt->id }}" name="kode_klasifikasi" value="{{ $fmt->kode_klasifikasi }}" class="w-20 px-2 py-1 border border-gray-200 rounded text-xs font-mono">
                            </template>
                        </td>
                        <td class="px-4 py-3">
                            <template x-if="!editing">
                                <span class="font-mono text-gray-700">{{ $fmt->kode_surat }}</span>
                            </template>
                            <template x-if="editing">
                                <input type="text" form="fmt-{{ $fmt->id }}" name="kode_surat" value="{{ $fmt->kode_surat }}" class="w-16 px-2 py-1 border border-gray-200 rounded text-xs font-mono">
                            </template>
                        </td>
                        <td class="px-4 py-3 font-mono text-[10px] text-gray-500">{{ $fmt->format_nomor }}</td>
                        <td class="px-4 py-3 font-mono text-[10px] text-green-700 font-semibold">{{ $fmt->contoh_nomor }}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-blue-700">{{ $fmt->counter_terakhir }}</span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex items-center justify-center gap-1">
                                <template x-if="!editing">
                                    <button @click="editing = true" class="p-1 hover:bg-blue-50 rounded text-gray-400 hover:text-blue-600" title="Edit">
                                        <span class="material-symbols-outlined !text-sm">edit</span>
                                    </button>
                                </template>
                                <template x-if="editing">
                                    <div class="flex gap-1">
                                        <form id="fmt-{{ $fmt->id }}" method="POST" action="{{ route('tu.settings.update-format', $fmt) }}">
                                            @csrf @method('PUT')
                                            <button type="submit" class="p-1 hover:bg-green-50 rounded text-green-600" title="Simpan">
                                                <span class="material-symbols-outlined !text-sm">check</span>
                                            </button>
                                        </form>
                                        <button @click="editing = false" class="p-1 hover:bg-gray-100 rounded text-gray-400" title="Batal">
                                            <span class="material-symbols-outlined !text-sm">close</span>
                                        </button>
                                    </div>
                                </template>
                                <form method="POST" action="{{ route('tu.settings.reset-counter', $fmt) }}" onsubmit="return confirm('Reset counter {{ ucwords(str_replace('_', ' ', $fmt->kategori_surat)) }} ke 0?')">
                                    @csrf
                                    <button class="p-1 hover:bg-red-50 rounded text-gray-400 hover:text-red-600" title="Reset Counter">
                                        <span class="material-symbols-outlined !text-sm">restart_alt</span>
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
</div>
@endsection

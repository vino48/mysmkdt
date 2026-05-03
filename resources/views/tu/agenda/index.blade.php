@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div>
        <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
            <span class="material-symbols-outlined text-brand-primary">menu_book</span>
            Buku Agenda Surat
        </h1>
        <p class="text-sm text-gray-500 mt-1">Catatan agenda surat masuk & keluar otomatis dari sistem</p>
    </div>

    <!-- Filter -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
        <form method="GET" class="flex flex-wrap items-end gap-3">
            <div class="w-40">
                <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Jenis</label>
                <select name="jenis" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-brand-primary/20 focus:border-brand-primary">
                    <option value="">Semua</option>
                    <option value="masuk" {{ request('jenis') === 'masuk' ? 'selected' : '' }}>Surat Masuk</option>
                    <option value="keluar" {{ request('jenis') === 'keluar' ? 'selected' : '' }}>Surat Keluar</option>
                </select>
            </div>
            <div class="w-48">
                <label class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Bulan</label>
                <input type="month" name="bulan" value="{{ request('bulan') }}" class="w-full mt-1 px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-brand-primary/20 focus:border-brand-primary">
            </div>
            <button type="submit" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-xs font-semibold hover:bg-gray-200 flex items-center gap-1">
                <span class="material-symbols-outlined !text-sm">filter_list</span> Filter
            </button>
            @if(request()->hasAny(['jenis', 'bulan']))
            <a href="{{ route('tu.agenda.index') }}" class="px-3 py-2 text-xs text-gray-500 hover:text-red-500">Reset</a>
            @endif
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600 uppercase tracking-wider text-[10px]">No. Agenda</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600 uppercase tracking-wider text-[10px]">Jenis</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600 uppercase tracking-wider text-[10px]">Tanggal</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600 uppercase tracking-wider text-[10px]">No. Surat</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600 uppercase tracking-wider text-[10px]">Asal / Tujuan</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-600 uppercase tracking-wider text-[10px]">Perihal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($entries as $entry)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3 font-mono font-semibold text-brand-primary">{{ $entry->nomor_agenda }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $entry->jenis === 'masuk' ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700' }}">
                                {{ ucfirst($entry->jenis) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-gray-600">{{ $entry->tanggal?->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 font-mono text-gray-700">{{ $entry->nomor_surat }}</td>
                        <td class="px-4 py-3 text-gray-700">{{ Str::limit($entry->asal_tujuan, 30) }}</td>
                        <td class="px-4 py-3 text-gray-800 font-medium">{{ Str::limit($entry->perihal, 40) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-12 text-center">
                            <span class="material-symbols-outlined !text-4xl text-gray-300">menu_book</span>
                            <p class="text-gray-400 mt-2">Buku agenda masih kosong</p>
                            <p class="text-[11px] text-gray-400 mt-1">Agenda otomatis terisi saat surat masuk/keluar dicatat</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($entries->hasPages())
        <div class="px-4 py-3 border-t border-gray-100">{{ $entries->withQueryString()->links() }}</div>
        @endif
    </div>
</div>
@endsection

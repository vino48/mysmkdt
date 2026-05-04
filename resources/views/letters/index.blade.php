@extends('layouts.app')

@section('content')
<x-data-table title="Surat Keterangan" subtitle="Generate dan kelola surat keterangan siswa">
    <x-slot:actions>
        <a href="{{ route('letters.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#033E8C] text-white rounded-lg font-bold text-xs hover:bg-blue-700 transition-colors">
            <span class="material-symbols-outlined !text-base">add</span> Buat Surat
        </a>
    </x-slot:actions>

    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
        <table class="w-full text-xs">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider">No. Surat</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider">Jenis</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider">Siswa</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider hidden md:table-cell">Tanggal</th>
                    <th class="text-right px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($letters as $letter)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-4 py-3 font-mono text-xs text-slate-800">{{ $letter->nomor_surat }}</td>
                    <td class="px-4 py-3">
                        @php $jenisLabel = ['keterangan_aktif' => 'Ket. Aktif', 'keterangan_lulus' => 'Ket. Lulus', 'izin' => 'Izin', 'pindah' => 'Pindah']; @endphp
                        <span class="px-2 py-0.5 rounded bg-blue-50 text-[#033E8C] font-bold text-[10px]">{{ $jenisLabel[$letter->jenis] ?? $letter->jenis }}</span>
                    </td>
                    <td class="px-4 py-3">
                        <p class="font-medium text-slate-800">{{ $letter->student->nama_lengkap }}</p>
                        <p class="text-[10px] text-gray-400">{{ $letter->student->classRoom->nama_kelas ?? '-' }}</p>
                    </td>
                    <td class="px-4 py-3 text-gray-500 hidden md:table-cell">{{ $letter->tanggal_terbit->format('d M Y') }}</td>
                    <td class="px-4 py-3 text-right">
                        <div class="flex items-center justify-end gap-1">
                            <x-print-preview id="letter-{{ $letter->id }}" title="Cetak Surat" :url="route('letters.print', $letter)">
                                <button class="p-1.5 hover:bg-blue-50 rounded-md" title="Cetak PDF">
                                    <span class="material-symbols-outlined !text-base text-[#033E8C]">picture_as_pdf</span>
                                </button>
                            </x-print-preview>
                            <form method="POST" action="{{ route('letters.destroy', $letter) }}" onsubmit="return confirm('Hapus surat ini?')">
                                @csrf @method('DELETE')
                                <button class="p-1.5 hover:bg-red-50 rounded-md"><span class="material-symbols-outlined !text-base text-gray-400">delete</span></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-gray-400">Belum ada surat yang dibuat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($letters->hasPages())
    <div class="mt-4">{{ $letters->withQueryString()->links() }}</div>
    @endif
</x-data-table>
@endsection

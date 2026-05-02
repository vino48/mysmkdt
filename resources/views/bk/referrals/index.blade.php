@extends('layouts.app')

@section('title', 'Rujukan')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                <span class="material-symbols-outlined text-brand-primary">forward_to_inbox</span>
                Rujukan
            </h1>
            <p class="text-sm text-gray-600 mt-1">Kelola rujukan siswa ke profesional eksternal</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('export.bk-referrals', request()->query()) }}" class="px-3 py-2 bg-green-600 text-white text-sm font-semibold rounded-lg hover:bg-green-700 transition-colors flex items-center gap-1" title="Export Excel">
                <span class="material-symbols-outlined !text-base">table_chart</span>
                Excel
            </a>
            <a href="{{ route('bk.referrals.create') }}" class="px-4 py-2 bg-gradient-to-r from-brand-primary to-brand-secondary text-white text-sm font-semibold rounded-lg hover:shadow-lg transition-all flex items-center gap-2">
                <span class="material-symbols-outlined !text-base">add</span>
                Tambah Rujukan
            </a>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama siswa..." class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent text-sm">
            <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent text-sm">
                <option value="">Semua Status</option>
                <option value="dirujuk" {{ request('status') == 'dirujuk' ? 'selected' : '' }}>Dirujuk</option>
                <option value="diterima" {{ request('status') == 'diterima' ? 'selected' : '' }}>Diterima</option>
                <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                <option value="batal" {{ request('status') == 'batal' ? 'selected' : '' }}>Batal</option>
            </select>
            <button type="submit" class="px-4 py-2 bg-brand-primary text-white text-sm font-semibold rounded-lg hover:bg-brand-secondary transition-colors flex items-center justify-center gap-2">
                <span class="material-symbols-outlined !text-base">search</span>
                Filter
            </button>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Tanggal</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Siswa</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Tujuan Rujukan</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Nama Tujuan</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Alasan</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 text-center text-xs font-bold text-gray-700 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($referrals as $referral)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $referral->tanggal_rujuk->format('d/m/Y') }}</td>
                        <td class="px-4 py-3">
                            <p class="text-sm font-semibold text-gray-800">{{ $referral->student->nama_lengkap }}</p>
                            <p class="text-xs text-gray-500">{{ $referral->student->classRoom->nama_kelas ?? '-' }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold
                                @if($referral->tujuan_rujukan == 'psikolog') bg-purple-100 text-purple-800
                                @elseif($referral->tujuan_rujukan == 'psikiater') bg-pink-100 text-pink-800
                                @elseif($referral->tujuan_rujukan == 'dokter') bg-red-100 text-red-800
                                @elseif($referral->tujuan_rujukan == 'lembaga_sosial') bg-blue-100 text-blue-800
                                @else bg-gray-100 text-gray-800
                                @endif">{{ ucfirst(str_replace('_', ' ', $referral->tujuan_rujukan)) }}</span>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-800">{{ $referral->nama_tujuan }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600 max-w-[200px] truncate">{{ $referral->alasan_rujukan }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold
                                @if($referral->status == 'dirujuk') bg-yellow-100 text-yellow-800
                                @elseif($referral->status == 'diterima') bg-blue-100 text-blue-800
                                @elseif($referral->status == 'selesai') bg-green-100 text-green-800
                                @else bg-red-100 text-red-800
                                @endif">{{ ucfirst($referral->status) }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-center gap-1" x-data="{ showStatus: false }">
                                @if(in_array($referral->status, ['dirujuk', 'diterima']))
                                <button @click="showStatus = !showStatus" class="text-brand-primary hover:text-brand-secondary transition-colors" title="Update Status">
                                    <span class="material-symbols-outlined !text-lg">sync</span>
                                </button>
                                @endif
                                <form action="{{ route('bk.referrals.destroy', $referral) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus rujukan ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 transition-colors" title="Hapus">
                                        <span class="material-symbols-outlined !text-lg">delete</span>
                                    </button>
                                </form>
                                <!-- Inline Status Update -->
                                <div x-show="showStatus" x-transition class="absolute right-4 mt-24 bg-white border border-gray-200 rounded-lg shadow-lg p-3 z-10 w-56">
                                    <form action="{{ route('bk.referrals.update-status', $referral) }}" method="POST" class="space-y-2">
                                        @csrf
                                        <select name="status" class="w-full px-2 py-1 border border-gray-300 rounded text-xs">
                                            <option value="diterima">Diterima</option>
                                            <option value="selesai">Selesai</option>
                                            <option value="batal">Batal</option>
                                        </select>
                                        <textarea name="hasil_rujukan" rows="2" placeholder="Hasil rujukan..." class="w-full px-2 py-1 border border-gray-300 rounded text-xs"></textarea>
                                        <button type="submit" class="w-full px-2 py-1 bg-brand-primary text-white text-xs font-semibold rounded hover:bg-brand-secondary">Update</button>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                            <span class="material-symbols-outlined text-4xl text-gray-300">forward_to_inbox</span>
                            <p class="mt-2">Belum ada data rujukan</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($referrals->hasPages())
        <div class="px-4 py-3 border-t border-gray-200">{{ $referrals->links() }}</div>
        @endif
    </div>
</div>
@endsection

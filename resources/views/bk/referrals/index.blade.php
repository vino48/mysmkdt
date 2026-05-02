@extends('layouts.app')

@section('title', 'Rujukan (Referrals)')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                <span class="material-symbols-outlined text-brand-primary">forward_to_inbox</span>
                Rujukan (Referrals)
            </h1>
            <p class="text-sm text-gray-600 mt-1">Kelola rujukan siswa ke profesional eksternal</p>
        </div>
        <a href="{{ route('bk.referrals.create') }}" class="px-4 py-2 bg-gradient-to-r from-brand-primary to-brand-secondary text-white text-sm font-semibold rounded-lg hover:shadow-lg transition-all flex items-center gap-2">
            <span class="material-symbols-outlined !text-base">add</span>
            Tambah Rujukan
        </a>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama siswa..." class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent text-sm">
            <select name="referral_type" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent text-sm">
                <option value="">Semua Jenis</option>
                <option value="psychologist" {{ request('referral_type') == 'psychologist' ? 'selected' : '' }}>Psikolog</option>
                <option value="psychiatrist" {{ request('referral_type') == 'psychiatrist' ? 'selected' : '' }}>Psikiater</option>
                <option value="medical" {{ request('referral_type') == 'medical' ? 'selected' : '' }}>Medis</option>
                <option value="social_worker" {{ request('referral_type') == 'social_worker' ? 'selected' : '' }}>Pekerja Sosial</option>
                <option value="other" {{ request('referral_type') == 'other' ? 'selected' : '' }}>Lainnya</option>
            </select>
            <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent text-sm">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>Dalam Proses</option>
                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Selesai</option>
            </select>
            <button type="submit" class="px-4 py-2 bg-brand-primary text-white text-sm font-semibold rounded-lg hover:bg-brand-secondary transition-colors flex items-center justify-center gap-2">
                <span class="material-symbols-outlined !text-base">search</span>
                Filter
            </button>
        </form>
    </div>

    <!-- Summary Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-600 font-semibold uppercase">Total Rujukan</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $referrals->total() }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-blue-600">forward_to_inbox</span>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-600 font-semibold uppercase">Pending</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $referrals->where('status', 'pending')->count() }}</p>
                </div>
                <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-yellow-600">schedule</span>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-600 font-semibold uppercase">Dalam Proses</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $referrals->where('status', 'in_progress')->count() }}</p>
                </div>
                <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-orange-600">pending</span>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-600 font-semibold uppercase">Selesai</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $referrals->where('status', 'completed')->count() }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-green-600">check_circle</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Siswa</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Jenis Rujukan</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Tujuan</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Tanggal</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 text-center text-xs font-bold text-gray-700 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($referrals as $referral)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3">
                            <p class="text-sm font-semibold text-gray-800">{{ $referral->student->name }}</p>
                            <p class="text-xs text-gray-500">{{ $referral->student->classRoom->name ?? '-' }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold
                                @if($referral->referral_type == 'psychologist') bg-purple-100 text-purple-800
                                @elseif($referral->referral_type == 'psychiatrist') bg-pink-100 text-pink-800
                                @elseif($referral->referral_type == 'medical') bg-red-100 text-red-800
                                @elseif($referral->referral_type == 'social_worker') bg-blue-100 text-blue-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                {{ ucfirst(str_replace('_', ' ', $referral->referral_type)) }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <p class="text-sm text-gray-800 font-medium">{{ $referral->referred_to }}</p>
                            <p class="text-xs text-gray-500">{{ $referral->institution }}</p>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ \Carbon\Carbon::parse($referral->referral_date)->format('d M Y') }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold
                                @if($referral->status == 'pending') bg-yellow-100 text-yellow-800
                                @elseif($referral->status == 'in_progress') bg-orange-100 text-orange-800
                                @else bg-green-100 text-green-800
                                @endif">
                                {{ ucfirst(str_replace('_', ' ', $referral->status)) }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('bk.referrals.edit', $referral) }}" class="text-brand-primary hover:text-brand-secondary transition-colors" title="Edit">
                                    <span class="material-symbols-outlined !text-lg">edit</span>
                                </a>
                                <form action="{{ route('bk.referrals.destroy', $referral) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus rujukan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 transition-colors" title="Hapus">
                                        <span class="material-symbols-outlined !text-lg">delete</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                            <span class="material-symbols-outlined text-4xl text-gray-300">forward_to_inbox</span>
                            <p class="mt-2">Belum ada data rujukan</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($referrals->hasPages())
        <div class="px-4 py-3 border-t border-gray-200">
            {{ $referrals->links() }}
        </div>
        @endif
    </div>
</div>
@endsection

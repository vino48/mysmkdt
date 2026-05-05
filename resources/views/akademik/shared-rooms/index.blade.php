@extends('layouts.app')

@section('title', 'Ruang Sharing')
@section('page-title', 'Manajemen Ruang Sharing')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Ruang Sharing</h2>
            <p class="text-sm text-gray-500">Kelola ruang yang dipakai bersama antar konsentrasi (perlu dijadwalkan agar tidak bentrok)</p>
        </div>
        <button onclick="openModal()" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Ruang
        </button>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Nama Ruang</th>
                    <th class="px-4 py-3 text-center font-medium text-gray-600">Kode</th>
                    <th class="px-4 py-3 text-center font-medium text-gray-600">Tipe</th>
                    <th class="px-4 py-3 text-center font-medium text-gray-600">Kapasitas</th>
                    <th class="px-4 py-3 text-center font-medium text-gray-600">Sharing</th>
                    <th class="px-4 py-3 text-center font-medium text-gray-600">Status</th>
                    <th class="px-4 py-3 text-center font-medium text-gray-600">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($rooms as $room)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            <p class="font-medium text-gray-800">{{ $room->nama_ruang }}</p>
                            @if($room->fasilitas)
                                <p class="text-xs text-gray-500">{{ Str::limit($room->fasilitas, 50) }}</p>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center font-mono text-gray-600">{{ $room->kode_ruang ?? '-' }}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-700">
                                {{ $room->tipe_ruang_label }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">{{ $room->kapasitas ?? '-' }}</td>
                        <td class="px-4 py-3 text-center">
                            @if($room->is_shared)
                                <span class="text-orange-600 font-medium">Ya</span>
                            @else
                                <span class="text-gray-400">Tidak</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if($room->is_active)
                                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">Aktif</span>
                            @else
                                <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-500">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex justify-center gap-2">
                                <button onclick="editRoom({{ json_encode($room) }})" class="text-blue-600 hover:text-blue-800">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </button>
                                <form method="POST" action="{{ route('akademik.shared-rooms.destroy', $room) }}" onsubmit="return confirm('Hapus ruang ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                            Belum ada ruang sharing. Klik "Tambah Ruang" untuk menambahkan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Modal Add/Edit --}}
<div id="roomModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
    <div class="bg-white rounded-lg shadow-xl p-6 w-full max-w-md">
        <h3 class="text-lg font-semibold mb-4" id="modalTitle">Tambah Ruang</h3>
        <form method="POST" id="roomForm">
            @csrf
            <div id="methodField"></div>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Ruang *</label>
                    <input type="text" name="nama_ruang" id="nama_ruang" required class="w-full rounded-lg border-gray-300 text-sm" placeholder="Contoh: Lab Komputer 1">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kode Ruang</label>
                        <input type="text" name="kode_ruang" id="kode_ruang" class="w-full rounded-lg border-gray-300 text-sm" placeholder="LAB-01">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kapasitas</label>
                        <input type="number" name="kapasitas" id="kapasitas" min="1" class="w-full rounded-lg border-gray-300 text-sm" placeholder="36">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tipe Ruang</label>
                    <select name="tipe_ruang" id="tipe_ruang" class="w-full rounded-lg border-gray-300 text-sm">
                        <option value="">-- Pilih Tipe --</option>
                        <option value="lab_komputer">Lab Komputer</option>
                        <option value="bengkel">Bengkel</option>
                        <option value="ruang_praktik">Ruang Praktik</option>
                        <option value="aula">Aula/Hall</option>
                        <option value="perpustakaan">Perpustakaan</option>
                        <option value="lab_bahasa">Lab Bahasa</option>
                        <option value="studio">Studio</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Fasilitas</label>
                    <textarea name="fasilitas" id="fasilitas" rows="2" class="w-full rounded-lg border-gray-300 text-sm" placeholder="Deskripsi fasilitas..."></textarea>
                </div>
                <div class="flex items-center gap-3">
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="is_shared" id="is_shared" value="1" checked class="rounded border-gray-300 text-blue-600">
                        <span class="text-sm">Dipakai bersama (sharing)</span>
                    </label>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Catatan</label>
                    <input type="text" name="catatan" id="catatan" class="w-full rounded-lg border-gray-300 text-sm" placeholder="Catatan tambahan...">
                </div>
            </div>
            <div class="flex justify-end gap-3 mt-6">
                <button type="button" onclick="closeModal()" class="px-4 py-2 text-sm text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">Batal</button>
                <button type="submit" class="px-4 py-2 text-sm text-white bg-blue-600 rounded-lg hover:bg-blue-700">Simpan</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function openModal() {
    document.getElementById('modalTitle').textContent = 'Tambah Ruang';
    document.getElementById('roomForm').action = '{{ route("akademik.shared-rooms.store") }}';
    document.getElementById('methodField').innerHTML = '';
    clearForm();
    document.getElementById('roomModal').classList.remove('hidden');
}

function editRoom(room) {
    document.getElementById('modalTitle').textContent = 'Edit Ruang';
    document.getElementById('roomForm').action = '/akademik/shared-rooms/' + room.id;
    document.getElementById('methodField').innerHTML = '@method("PUT")';
    document.getElementById('nama_ruang').value = room.nama_ruang || '';
    document.getElementById('kode_ruang').value = room.kode_ruang || '';
    document.getElementById('kapasitas').value = room.kapasitas || '';
    document.getElementById('tipe_ruang').value = room.tipe_ruang || '';
    document.getElementById('fasilitas').value = room.fasilitas || '';
    document.getElementById('is_shared').checked = room.is_shared;
    document.getElementById('catatan').value = room.catatan || '';
    document.getElementById('roomModal').classList.remove('hidden');
}

function closeModal() { document.getElementById('roomModal').classList.add('hidden'); }

function clearForm() {
    ['nama_ruang', 'kode_ruang', 'kapasitas', 'tipe_ruang', 'fasilitas', 'catatan'].forEach(id => {
        document.getElementById(id).value = '';
    });
    document.getElementById('is_shared').checked = true;
}
</script>
@endpush
@endsection

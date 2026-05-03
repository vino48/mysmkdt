@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Komunikasi Orang Tua</h1>
            <p class="text-sm text-gray-500 mt-1">{{ $homeroomClass->nama_kelas }} - {{ $homeroomClass->competencySkill->nama_jurusan }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('wali-kelas.dashboard') }}" class="px-4 py-2 bg-white border border-gray-200 text-gray-700 rounded-lg text-xs font-semibold hover:bg-gray-50 transition-colors">
                <span class="material-symbols-outlined !text-sm align-middle">arrow_back</span> Kembali
            </a>
            <button onclick="document.getElementById('modalKirim').classList.remove('hidden')" class="px-4 py-2 bg-brand-primary text-white rounded-lg text-xs font-semibold hover:bg-blue-700 transition-colors">
                <span class="material-symbols-outlined !text-sm align-middle">send</span> Kirim Pesan
            </button>
        </div>
    </div>

    {{-- Filter --}}
    <div class="bg-white rounded-xl border border-gray-200 p-4 mb-6">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-2">Siswa</label>
                <select name="student_id" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                    <option value="">Semua Siswa</option>
                    @foreach($students as $student)
                        <option value="{{ $student->id }}" {{ request('student_id') == $student->id ? 'selected' : '' }}>
                            {{ $student->nama_lengkap }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-2">Jenis Pesan</label>
                <select name="jenis" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                    <option value="">Semua Jenis</option>
                    <option value="pengumuman" {{ request('jenis') == 'pengumuman' ? 'selected' : '' }}>Pengumuman</option>
                    <option value="undangan" {{ request('jenis') == 'undangan' ? 'selected' : '' }}>Undangan</option>
                    <option value="laporan" {{ request('jenis') == 'laporan' ? 'selected' : '' }}>Laporan</option>
                    <option value="konsultasi" {{ request('jenis') == 'konsultasi' ? 'selected' : '' }}>Konsultasi</option>
                    <option value="lainnya" {{ request('jenis') == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 px-4 py-2 bg-brand-primary text-white rounded-lg text-xs font-semibold hover:bg-blue-700 transition-colors">
                    <span class="material-symbols-outlined !text-sm align-middle">search</span> Filter
                </button>
                <a href="{{ route('wali-kelas.komunikasi.index') }}" class="px-4 py-2 border border-gray-200 text-gray-600 rounded-lg text-xs font-semibold hover:bg-gray-50 transition-colors">
                    <span class="material-symbols-outlined !text-sm align-middle">refresh</span>
                </a>
            </div>
        </form>
    </div>

    {{-- Communications List --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        @if($communications->count() > 0)
            <div class="divide-y divide-gray-100">
                @foreach($communications as $comm)
                    <div class="p-5 hover:bg-gray-50 transition-colors">
                        <div class="flex items-start justify-between mb-3">
                            <div class="flex items-center gap-3 flex-1">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-brand-primary to-brand-secondary flex items-center justify-center text-white text-sm font-bold">
                                    {{ substr($comm->student->nama_lengkap, 0, 1) }}
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-center gap-2 mb-1">
                                        <p class="text-sm font-bold text-slate-800">{{ $comm->judul }}</p>
                                        @if(!$comm->is_read)
                                            <span class="px-2 py-0.5 bg-red-100 text-red-700 rounded-full text-[10px] font-semibold">BARU</span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-gray-500">Kepada: Orang Tua {{ $comm->student->nama_lengkap }} ({{ $comm->student->nis }})</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-1 bg-{{ $comm->jenis === 'pengumuman' ? 'blue' : ($comm->jenis === 'undangan' ? 'purple' : ($comm->jenis === 'laporan' ? 'green' : 'gray')) }}-100 text-{{ $comm->jenis === 'pengumuman' ? 'blue' : ($comm->jenis === 'undangan' ? 'purple' : ($comm->jenis === 'laporan' ? 'green' : 'gray')) }}-700 rounded-full text-[10px] font-semibold uppercase">
                                    {{ $comm->jenis }}
                                </span>
                                <span class="text-xs text-gray-500">{{ $comm->created_at->diffForHumans() }}</span>
                            </div>
                        </div>

                        <p class="text-xs text-gray-700 leading-relaxed mb-3">{{ Str::limit($comm->pesan, 200) }}</p>

                        @if($comm->lampiran)
                            <div class="flex items-center gap-2 text-xs text-blue-600 mb-3">
                                <span class="material-symbols-outlined !text-sm">attach_file</span>
                                <a href="{{ Storage::url($comm->lampiran) }}" target="_blank" class="hover:underline">Lihat Lampiran</a>
                            </div>
                        @endif

                        <div class="flex items-center justify-between pt-3 border-t border-gray-100">
                            <div class="flex items-center gap-4 text-xs">
                                @if($comm->is_read)
                                    <div class="flex items-center gap-1 text-green-600">
                                        <span class="material-symbols-outlined !text-sm">check_circle</span>
                                        <span>Dibaca {{ $comm->read_at->format('d M Y H:i') }}</span>
                                    </div>
                                @else
                                    <div class="flex items-center gap-1 text-gray-400">
                                        <span class="material-symbols-outlined !text-sm">schedule</span>
                                        <span>Belum dibaca</span>
                                    </div>
                                @endif

                                @if($comm->balasan)
                                    <div class="flex items-center gap-1 text-blue-600">
                                        <span class="material-symbols-outlined !text-sm">reply</span>
                                        <span>Ada balasan</span>
                                    </div>
                                @endif
                            </div>

                            <button onclick="toggleDetail({{ $comm->id }})" class="text-brand-primary hover:underline text-xs font-semibold">
                                Lihat Detail
                            </button>
                        </div>

                        {{-- Detail (Hidden by default) --}}
                        <div id="detail-{{ $comm->id }}" class="hidden mt-4 pt-4 border-t border-gray-200">
                            <div class="bg-gray-50 rounded-lg p-4 mb-3">
                                <p class="text-xs font-semibold text-slate-800 mb-2">Pesan Lengkap:</p>
                                <p class="text-xs text-gray-700 leading-relaxed whitespace-pre-line">{{ $comm->pesan }}</p>
                            </div>

                            @if($comm->balasan)
                                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                                    <div class="flex items-center gap-2 mb-2">
                                        <span class="material-symbols-outlined !text-sm text-blue-600">reply</span>
                                        <p class="text-xs font-semibold text-blue-800">Balasan dari Orang Tua:</p>
                                    </div>
                                    <p class="text-xs text-blue-700 leading-relaxed whitespace-pre-line">{{ $comm->balasan }}</p>
                                    <p class="text-xs text-blue-600 mt-2">{{ $comm->replied_at->format('d M Y H:i') }}</p>
                                </div>
                            @else
                                <div class="text-center py-3 text-gray-400">
                                    <span class="material-symbols-outlined !text-2xl mb-1">mail_outline</span>
                                    <p class="text-xs">Belum ada balasan dari orang tua</p>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="p-4 border-t border-gray-200">
                {{ $communications->links() }}
            </div>
        @else
            <div class="text-center py-12 text-gray-400">
                <span class="material-symbols-outlined !text-6xl mb-3">forum</span>
                <p class="text-sm">Belum ada komunikasi dengan orang tua</p>
            </div>
        @endif
    </div>
</div>

{{-- Modal Kirim Pesan --}}
<div id="modalKirim" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between p-5 border-b border-gray-200">
            <h3 class="text-sm font-bold text-slate-800">Kirim Pesan ke Orang Tua</h3>
            <button onclick="document.getElementById('modalKirim').classList.add('hidden')" class="p-1 hover:bg-gray-100 rounded">
                <span class="material-symbols-outlined !text-lg text-gray-500">close</span>
            </button>
        </div>

        <form action="{{ route('wali-kelas.komunikasi.store') }}" method="POST" enctype="multipart/form-data" class="p-5 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-2">Siswa <span class="text-red-500">*</span></label>
                <select name="student_id" required class="w-full px-4 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                    <option value="">Pilih Siswa</option>
                    @foreach($students as $student)
                        <option value="{{ $student->id }}">{{ $student->nama_lengkap }} ({{ $student->nis }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-2">Jenis Pesan <span class="text-red-500">*</span></label>
                <select name="jenis" required class="w-full px-4 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                    <option value="pengumuman">Pengumuman</option>
                    <option value="undangan">Undangan</option>
                    <option value="laporan">Laporan</option>
                    <option value="konsultasi">Konsultasi</option>
                    <option value="lainnya">Lainnya</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-2">Judul Pesan <span class="text-red-500">*</span></label>
                <input type="text" name="judul" required maxlength="255" class="w-full px-4 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-brand-primary focus:border-transparent" placeholder="Contoh: Undangan Pertemuan Orang Tua">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-2">Isi Pesan <span class="text-red-500">*</span></label>
                <textarea name="pesan" rows="6" required class="w-full px-4 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-brand-primary focus:border-transparent" placeholder="Tulis pesan untuk orang tua siswa..."></textarea>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-2">Lampiran (Opsional)</label>
                <input type="file" name="lampiran" accept=".pdf,.jpg,.jpeg,.png" class="w-full px-4 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                <p class="text-xs text-gray-500 mt-1">Format: PDF, JPG, PNG (Max 5MB)</p>
            </div>

            <div class="p-3 bg-blue-50 border border-blue-200 rounded-lg">
                <div class="flex items-start gap-2">
                    <span class="material-symbols-outlined !text-lg text-blue-600">info</span>
                    <div class="flex-1">
                        <p class="text-xs font-semibold text-blue-800 mb-1">Informasi Pengiriman</p>
                        <ul class="text-xs text-blue-700 space-y-0.5 ml-4 list-disc">
                            <li>Pesan akan dikirim ke portal orang tua siswa</li>
                            <li>Orang tua dapat membalas pesan melalui portal</li>
                            <li>Anda akan mendapat notifikasi saat ada balasan</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="flex gap-2 pt-4 border-t border-gray-200">
                <button type="button" onclick="document.getElementById('modalKirim').classList.add('hidden')" class="flex-1 px-4 py-2 border border-gray-200 text-gray-600 rounded-lg text-xs font-semibold hover:bg-gray-50 transition-colors">
                    Batal
                </button>
                <button type="submit" class="flex-1 px-4 py-2 bg-brand-primary text-white rounded-lg text-xs font-semibold hover:bg-blue-700 transition-colors">
                    <span class="material-symbols-outlined !text-sm align-middle">send</span> Kirim Pesan
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function toggleDetail(commId) {
    const detailDiv = document.getElementById('detail-' + commId);
    if (detailDiv.classList.contains('hidden')) {
        // Hide all other details
        document.querySelectorAll('[id^="detail-"]').forEach(div => {
            div.classList.add('hidden');
        });
        // Show this detail
        detailDiv.classList.remove('hidden');
    } else {
        detailDiv.classList.add('hidden');
    }
}
</script>
@endpush
@endsection

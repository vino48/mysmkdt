@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Tanda Tangan Digital</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola tanda tangan digital untuk validasi dokumen</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Upload Signature --}}
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="text-sm font-bold text-slate-800 mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined !text-lg text-brand-primary">draw</span>
                Upload Tanda Tangan
            </h3>

            @if($teacher->signature)
                <div class="mb-6 p-4 bg-gray-50 rounded-lg border border-gray-200">
                    <p class="text-xs text-gray-600 mb-3 font-semibold">Tanda Tangan Aktif:</p>
                    <div class="bg-white p-4 rounded-lg border border-gray-200 flex items-center justify-center" style="min-height: 150px;">
                        <img src="{{ Storage::url($teacher->signature) }}" alt="Signature" class="max-h-32 object-contain">
                    </div>
                    <p class="text-xs text-gray-500 mt-2">Diupload: {{ \Carbon\Carbon::parse($teacher->updated_at)->format('d M Y H:i') }}</p>
                </div>

                <form action="{{ route('signature.delete') }}" method="POST" class="mb-4">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Hapus tanda tangan digital? Anda perlu upload ulang.')" class="w-full px-4 py-2 border border-red-200 text-red-600 text-xs font-semibold rounded-lg hover:bg-red-50 transition-colors">
                        <span class="material-symbols-outlined !text-sm align-middle">delete</span> Hapus Tanda Tangan
                    </button>
                </form>
            @else
                <div class="mb-6 p-8 bg-gray-50 rounded-lg border-2 border-dashed border-gray-300 text-center">
                    <span class="material-symbols-outlined !text-5xl text-gray-300 mb-2">draw</span>
                    <p class="text-xs text-gray-500">Belum ada tanda tangan digital</p>
                </div>
            @endif

            <form action="{{ route('signature.upload') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-4">
                    <label class="block text-xs font-semibold text-gray-700 mb-2">Upload File PNG (Background Transparan)</label>
                    <input type="file" name="signature" accept="image/png" required class="w-full px-4 py-2 border border-gray-200 rounded-lg text-xs focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                    @error('signature')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-gray-500 mt-2">
                        <span class="material-symbols-outlined !text-xs align-middle">info</span>
                        Format: PNG dengan background transparan, Max 1MB
                    </p>
                </div>

                <button type="submit" class="w-full px-4 py-2 bg-brand-primary text-white text-xs font-semibold rounded-lg hover:bg-blue-700 transition-colors">
                    <span class="material-symbols-outlined !text-sm align-middle">upload</span> Upload Tanda Tangan
                </button>
            </form>

            <div class="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                <p class="text-xs font-semibold text-blue-800 mb-2">💡 Tips Membuat Tanda Tangan Digital:</p>
                <ul class="text-xs text-blue-700 space-y-1 ml-4 list-disc">
                    <li>Tanda tangan di kertas putih dengan tinta hitam</li>
                    <li>Foto dengan pencahayaan baik</li>
                    <li>Gunakan tools online untuk remove background (remove.bg)</li>
                    <li>Simpan sebagai PNG dengan background transparan</li>
                </ul>
            </div>
        </div>

        {{-- QR Code Verification --}}
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="text-sm font-bold text-slate-800 mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined !text-lg text-brand-primary">qr_code_2</span>
                QR Code Verifikasi
            </h3>

            @if($teacher->signature_qr)
                <div class="mb-6">
                    <div class="bg-gray-50 p-6 rounded-lg border border-gray-200 flex flex-col items-center">
                        <img src="{{ Storage::url($teacher->signature_qr) }}" alt="QR Code" class="w-64 h-64 object-contain mb-4">
                        <p class="text-xs text-gray-600 text-center">Scan QR Code ini untuk verifikasi tanda tangan digital</p>
                    </div>

                    <div class="mt-4 grid grid-cols-2 gap-2">
                        <a href="{{ Storage::url($teacher->signature_qr) }}" download class="px-4 py-2 border border-gray-200 text-gray-700 text-xs font-semibold rounded-lg hover:bg-gray-50 transition-colors text-center">
                            <span class="material-symbols-outlined !text-sm align-middle">download</span> Download QR
                        </a>
                        <button onclick="printQR()" class="px-4 py-2 bg-brand-primary text-white text-xs font-semibold rounded-lg hover:bg-blue-700 transition-colors">
                            <span class="material-symbols-outlined !text-sm align-middle">print</span> Print QR
                        </button>
                    </div>
                </div>

                <div class="p-4 bg-green-50 border border-green-200 rounded-lg">
                    <p class="text-xs font-semibold text-green-800 mb-2">✅ Tanda Tangan Terverifikasi</p>
                    <div class="text-xs text-green-700 space-y-1">
                        <p><strong>Nama:</strong> {{ $teacher->nama_lengkap }}</p>
                        <p><strong>NIP:</strong> {{ $teacher->nip ?? '-' }}</p>
                        <p><strong>Jabatan:</strong> {{ $teacher->jabatan ?? '-' }}</p>
                        <p><strong>Status:</strong> <span class="px-2 py-0.5 bg-green-100 text-green-700 rounded-full text-[10px] font-semibold">Aktif</span></p>
                    </div>
                </div>
            @else
                <div class="p-8 bg-gray-50 rounded-lg border-2 border-dashed border-gray-300 text-center">
                    <span class="material-symbols-outlined !text-5xl text-gray-300 mb-2">qr_code_scanner</span>
                    <p class="text-xs text-gray-500">QR Code akan dibuat otomatis setelah upload tanda tangan</p>
                </div>

                <div class="mt-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                    <p class="text-xs font-semibold text-yellow-800 mb-2">⚠️ Belum Ada QR Code</p>
                    <p class="text-xs text-yellow-700">Upload tanda tangan digital terlebih dahulu untuk generate QR Code verifikasi.</p>
                </div>
            @endif
        </div>
    </div>

    {{-- Usage Info --}}
    <div class="mt-6 bg-gradient-to-r from-brand-primary to-brand-secondary rounded-xl p-6 text-white">
        <h3 class="text-sm font-bold mb-3 flex items-center gap-2">
            <span class="material-symbols-outlined !text-lg">info</span>
            Penggunaan Tanda Tangan Digital
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
            <div class="bg-white/10 backdrop-blur-sm rounded-lg p-4">
                <span class="material-symbols-outlined !text-2xl mb-2">description</span>
                <p class="font-semibold mb-1">Surat Keluar</p>
                <p class="text-white/80">Otomatis muncul di surat keluar TU dengan QR Code</p>
            </div>
            <div class="bg-white/10 backdrop-blur-sm rounded-lg p-4">
                <span class="material-symbols-outlined !text-2xl mb-2">badge</span>
                <p class="font-semibold mb-1">Kartu Pelajar & Ujian</p>
                <p class="text-white/80">Validasi kartu siswa dengan tanda tangan digital</p>
            </div>
            <div class="bg-white/10 backdrop-blur-sm rounded-lg p-4">
                <span class="material-symbols-outlined !text-2xl mb-2">verified</span>
                <p class="font-semibold mb-1">Dokumen Resmi</p>
                <p class="text-white/80">Semua dokumen PDF dengan verifikasi QR Code</p>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function printQR() {
    const qrUrl = "{{ $teacher->signature_qr ? Storage::url($teacher->signature_qr) : '' }}";
    if (!qrUrl) return;
    
    const printWindow = window.open('', '_blank');
    printWindow.document.write(`
        <html>
        <head>
            <title>QR Code - {{ $teacher->nama_lengkap }}</title>
            <style>
                body { 
                    display: flex; 
                    flex-direction: column;
                    align-items: center; 
                    justify-content: center; 
                    min-height: 100vh; 
                    margin: 0;
                    font-family: Arial, sans-serif;
                }
                img { 
                    max-width: 400px; 
                    margin-bottom: 20px;
                }
                .info {
                    text-align: center;
                    margin-top: 20px;
                }
                @media print {
                    body { margin: 20px; }
                }
            </style>
        </head>
        <body>
            <img src="${qrUrl}" alt="QR Code">
            <div class="info">
                <h2>{{ $teacher->nama_lengkap }}</h2>
                <p>NIP: {{ $teacher->nip ?? '-' }}</p>
                <p>{{ $teacher->jabatan ?? '-' }}</p>
                <p style="font-size: 12px; color: #666; margin-top: 20px;">
                    Scan QR Code untuk verifikasi tanda tangan digital
                </p>
            </div>
        </body>
        </html>
    `);
    printWindow.document.close();
    printWindow.focus();
    setTimeout(() => {
        printWindow.print();
    }, 250);
}
</script>
@endpush
@endsection

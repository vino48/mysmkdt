<?php

namespace App\Modules\Kepegawaian\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class TeacherSignatureController extends Controller
{
    public function index()
    {
        $teacher = auth()->user();
        return view('teacher-signature.index', compact('teacher'));
    }

    public function upload(Request $request)
    {
        $request->validate([
            'signature' => ['required', 'image', 'mimes:png', 'max:1024'],
        ], [
            'signature.mimes' => 'Tanda tangan harus berformat PNG dengan background transparan',
        ]);

        $user = auth()->user();

        // Delete old signature
        if ($user->signature && Storage::disk('public')->exists($user->signature)) {
            Storage::disk('public')->delete($user->signature);
        }
        if ($user->signature_qr && Storage::disk('public')->exists($user->signature_qr)) {
            Storage::disk('public')->delete($user->signature_qr);
        }

        // Store new signature
        $signaturePath = $request->file('signature')->store('signatures', 'public');

        // Generate QR Code for signature verification
        $qrData = json_encode([
            'type' => 'signature_verification',
            'teacher_id' => $user->id,
            'teacher_name' => $user->nama_lengkap,
            'nip' => $user->nip ?? '-',
            'generated_at' => now()->toIso8601String(),
            'hash' => hash('sha256', $user->id . $user->email . now()->timestamp),
        ]);

        $qrCode = QrCode::format('png')
            ->size(300)
            ->margin(1)
            ->errorCorrection('H')
            ->generate($qrData);

        $qrPath = 'signatures/qr_' . $user->id . '_' . time() . '.png';
        Storage::disk('public')->put($qrPath, $qrCode);

        $user->update([
            'signature' => $signaturePath,
            'signature_qr' => $qrPath,
        ]);

        return back()->with('success', 'Tanda tangan digital berhasil diunggah dan QR Code telah dibuat!');
    }

    public function delete()
    {
        $user = auth()->user();

        if ($user->signature && Storage::disk('public')->exists($user->signature)) {
            Storage::disk('public')->delete($user->signature);
        }
        if ($user->signature_qr && Storage::disk('public')->exists($user->signature_qr)) {
            Storage::disk('public')->delete($user->signature_qr);
        }

        $user->update([
            'signature' => null,
            'signature_qr' => null,
        ]);

        return back()->with('success', 'Tanda tangan digital berhasil dihapus!');
    }

    public function verify($hash)
    {
        // Verification endpoint for QR code scanning
        return view('teacher-signature.verify', compact('hash'));
    }
}

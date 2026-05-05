<?php

namespace App\Modules\Kesiswaan\Controllers;

use App\Http\Controllers\Controller;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class StudentProfileController extends Controller
{
    public function edit()
    {
        $student = Student::where('user_id', auth()->id())->firstOrFail();
        return view('student-profile.edit', compact('student'));
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        auth()->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Password berhasil diubah!');
    }

    public function updateFoto(Request $request)
    {
        $request->validate([
            'foto' => ['required', 'image', 'mimes:jpeg,jpg,png', 'max:2048'],
        ]);

        $student = Student::where('user_id', auth()->id())->firstOrFail();

        // Delete old photo
        if ($student->foto && Storage::disk('public')->exists($student->foto)) {
            Storage::disk('public')->delete($student->foto);
        }

        // Store new photo
        $path = $request->file('foto')->store('student-photos', 'public');

        $student->update(['foto' => $path]);

        return back()->with('success', 'Foto profil berhasil diperbarui!');
    }

    public function deleteFoto()
    {
        $student = Student::where('user_id', auth()->id())->firstOrFail();

        if ($student->foto && Storage::disk('public')->exists($student->foto)) {
            Storage::disk('public')->delete($student->foto);
        }

        $student->update(['foto' => null]);

        return back()->with('success', 'Foto profil berhasil dihapus!');
    }
}


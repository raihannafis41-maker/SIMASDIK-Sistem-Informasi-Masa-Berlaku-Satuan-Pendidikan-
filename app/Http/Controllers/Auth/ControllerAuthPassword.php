<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ModelUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class ControllerAuthPassword extends Controller
{
    /**
     * Menampilkan halaman ganti password.
     */
    public function index()
    {
        /** @var ModelUser|null $user */
        $user = Auth::guard('web')->user();

        abort_unless($user instanceof ModelUser, 401);

        return view('auth.password');
    }

    /**
     * Memproses perubahan password.
     */
    public function update(Request $request)
    {
        /** @var ModelUser|null $user */
        $user = Auth::guard('web')->user();

        abort_unless($user instanceof ModelUser, 401);

        $validated = $request->validate([
            'passwordlama' => [
                'required',
                'string',
            ],

            'passwordbaru' => [
                'required',
                'string',
                'confirmed',
                Password::min(8),
            ],
        ], [
            'passwordlama.required' => 'Password lama wajib diisi.',
            'passwordbaru.required' => 'Password baru wajib diisi.',
            'passwordbaru.confirmed' => 'Konfirmasi password baru tidak sesuai.',
            'passwordbaru.min' => 'Password baru minimal 8 karakter.',
        ]);

        // Memeriksa password lama.
        if (!Hash::check($validated['passwordlama'], $user->password)) {
            throw ValidationException::withMessages([
                'passwordlama' => 'Password lama yang dimasukkan tidak sesuai.',
            ]);
        }

        // Memastikan password baru berbeda.
        if (Hash::check($validated['passwordbaru'], $user->password)) {
            throw ValidationException::withMessages([
                'passwordbaru' => 'Password baru harus berbeda dari password lama.',
            ]);
        }

        // ModelUser menggunakan hashed cast,
        // sehingga password otomatis di-hash saat disimpan.
        $user->password = $validated['passwordbaru'];
        $user->save();

        // Memperbarui sesi keamanan.
        $request->session()->regenerate();

        return back()->with(
            'success',
            'Password berhasil diperbarui.'
        );
    }
}

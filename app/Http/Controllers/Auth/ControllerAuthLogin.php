<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ModelUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ControllerAuthLogin extends Controller
{
    /**
     * Menampilkan halaman login Admin dan Petugas.
     */
    public function index()
    {
        $user = Auth::guard('web')->user();

        if ($user) {
            return $this->redirectByRole($user->role);
        }

        return view('auth.login');
    }

    /**
     * Memproses login Kepala Sekolah, Admin, dan Petugas.
     */
    public function login(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | LOGIN KEPALA SEKOLAH MENGGUNAKAN NPSN
        |--------------------------------------------------------------------------
        */

        if ($request->filled('npsn')) {
            $data = $request->validate([
                'npsn' => ['required', 'digits:8'],
            ], [
                'npsn.required' => 'NPSN wajib diisi.',
                'npsn.digits' => 'NPSN harus terdiri dari 8 digit.',
            ]);

            $npsn = $data['npsn'];
            $hariIni = now()->toDateString();

            $key = Str::transliterate(
                Str::lower('npsn|' . $npsn . '|' . $request->ip())
            );

            if (RateLimiter::tooManyAttempts($key, 5)) {
                throw ValidationException::withMessages([
                    'npsn' => 'Terlalu banyak percobaan login. Silakan coba kembali dalam ' .
                        RateLimiter::availableIn($key) . ' detik.',
                ]);
            }

            /*
             * Cari Kepala Sekolah aktif berdasarkan NPSN
             * dan masa jabatan yang masih berlaku.
             */
            $kepala = DB::table('sekolah')
                ->join(
                    'kepalasekolah',
                    'sekolah.idsekolah',
                    '=',
                    'kepalasekolah.idsekolah'
                )
                ->where('sekolah.npsn', $npsn)
                ->where('kepalasekolah.statusaktif', 1)
                ->whereNotNull('kepalasekolah.iduser')
                ->whereDate('kepalasekolah.tanggalmulai', '<=', $hariIni)
                ->where(function ($query) use ($hariIni) {
                    $query->whereNull('kepalasekolah.tanggalselesai')
                        ->orWhereDate(
                            'kepalasekolah.tanggalselesai',
                            '>=',
                            $hariIni
                        );
                })
                ->select(
                    'kepalasekolah.iduser',
                    'kepalasekolah.idkepala'
                )
                ->first();

            if (!$kepala) {
                RateLimiter::hit($key, 60);

                throw ValidationException::withMessages([
                    'npsn' => 'NPSN tidak ditemukan, Kepala Sekolah belum aktif, atau masa jabatan sudah berakhir.',
                ]);
            }

            /*
             * Pastikan akun terhubung dengan role Kepala Sekolah.
             */
            $user = ModelUser::query()
                ->where('iduser', $kepala->iduser)
                ->where('role', 'kepala_sekolah')
                ->where('aktif', 1)
                ->first();

            if (!$user) {
                RateLimiter::hit($key, 60);

                throw ValidationException::withMessages([
                    'npsn' => 'Akun Kepala Sekolah belum aktif atau belum terhubung dengan benar.',
                ]);
            }

            RateLimiter::clear($key);

            Auth::guard('web')->login($user, false);

            $request->session()->regenerate();

            return $this->redirectByRole($user->role);
        }

        /*
        |--------------------------------------------------------------------------
        | LOGIN ADMIN DAN PETUGAS MENGGUNAKAN USERNAME DAN PASSWORD
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([
            'username' => [
                'required',
                'string',
                'max:100',
            ],
            'password' => [
                'required',
                'string',
            ],
        ]);

        $username = Str::lower($validated['username']);

        $key = Str::transliterate(
            Str::lower($username . '|' . $request->ip())
        );

        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages([
                'username' => 'Terlalu banyak percobaan login. Silakan coba kembali dalam ' .
                    RateLimiter::availableIn($key) . ' detik.',
            ]);
        }

        $berhasil = Auth::guard('web')->attempt([
            'username' => $username,
            'password' => $validated['password'],
            'aktif' => 1,
        ], $request->boolean('remember'));

        if (!$berhasil) {
            RateLimiter::hit($key, 60);

            throw ValidationException::withMessages([
                'username' => 'Username atau password tidak sesuai, atau akun tidak aktif.',
            ]);
        }

        $user = Auth::guard('web')->user();

        /*
         * Username dan password hanya untuk Admin dan Petugas.
         */
        if (!in_array($user->role, ['admin', 'petugas'], true)) {
            Auth::guard('web')->logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            RateLimiter::hit($key, 60);

            throw ValidationException::withMessages([
                'username' => 'Role ini harus menggunakan metode login khusus.',
            ]);
        }

        RateLimiter::clear($key);

        $request->session()->regenerate();

        return $this->redirectByRole($user->role);
    }

    /**
     * Mengarahkan pengguna berdasarkan role.
     */
    private function redirectByRole(string $role)
    {
        return match ($role) {
            'admin' => redirect('/admin/dashboard'),
            'petugas' => redirect('/petugas/dashboard'),
            'kepala_sekolah' => redirect('/kepala-sekolah/dashboard'),
            default => abort(403, 'Role pengguna tidak dikenali.'),
        };
    }
}

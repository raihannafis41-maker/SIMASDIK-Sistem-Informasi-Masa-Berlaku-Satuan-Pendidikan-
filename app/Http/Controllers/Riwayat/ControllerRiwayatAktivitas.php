<?php

namespace App\Http\Controllers\Riwayat;

use App\Http\Controllers\Controller;
use App\Models\ModelRiwayatAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ControllerRiwayatAktivitas extends Controller
{
    /**
     * Mengambil pengguna yang sedang login.
     */
    private function user()
    {
        return Auth::guard('web')->user();
    }

    /**
     * Query riwayat berdasarkan hak akses.
     */
    private function queryRiwayat()
    {
        $user = $this->user();

        $query = ModelRiwayatAktivitas::with('user');

        if ($user->role === 'petugas') {
            $query->where('iduser', $user->iduser);
        }

        if ($user->role === 'kepala_sekolah') {
            abort(403, 'Anda tidak memiliki akses ke riwayat aktivitas.');
        }

        return $query;
    }

    /**
     * Menampilkan daftar riwayat aktivitas.
     */
    public function index(Request $request)
    {
        $user = $this->user();

        abort_unless(
            in_array($user->role, ['admin', 'petugas']),
            403,
            'Anda tidak memiliki akses.'
        );

        $query = $this->queryRiwayat();

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('aktivitas', 'like', "%{$cari}%")
                    ->orWhere('tabelreferensi', 'like', "%{$cari}%")
                    ->orWhere('idreferensi', 'like', "%{$cari}%");

                if ($this->user()->role === 'admin') {
                    $q->orWhereHas('user', function ($userQuery) use ($cari) {
                        $userQuery->where('nama', 'like', "%{$cari}%")
                            ->orWhere('username', 'like', "%{$cari}%");
                    });
                }
            });
        }

        if ($request->filled('tanggalmulai')) {
            $query->whereDate(
                'createdat',
                '>=',
                $request->tanggalmulai
            );
        }

        if ($request->filled('tanggalakhir')) {
            $query->whereDate(
                'createdat',
                '<=',
                $request->tanggalakhir
            );
        }

        if (
            $request->filled('iduser') &&
            $user->role === 'admin'
        ) {
            $query->where('iduser', $request->iduser);
        }

        $riwayat = $query
            ->latest('idaktivitas')
            ->paginate(20)
            ->withQueryString();

        return view('admin.riwayataktivitas.index', compact('riwayat'));
    }

    /**
     * Menampilkan detail riwayat aktivitas.
     */
    public function show($id)
    {
        $user = $this->user();

        abort_unless(
            in_array($user->role, ['admin', 'petugas']),
            403
        );

        $riwayat = $this->queryRiwayat()
            ->where('idaktivitas', $id)
            ->firstOrFail();

        return view('riwayat.aktivitas.show', compact('riwayat'));
    }
}

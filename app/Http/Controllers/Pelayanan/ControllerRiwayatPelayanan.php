<?php

namespace App\Http\Controllers\Pelayanan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ControllerRiwayatPelayanan extends Controller
{
    /**
     * Memastikan pengguna yang sedang login aktif.
     */
    private function user()
    {
        $user = auth('web')->user();

        abort_unless(
            $user && $user->aktif,
            403,
            'Akun tidak aktif atau belum login.'
        );

        abort_unless(
            in_array($user->role, ['petugas', 'kepala_sekolah']),
            403,
            'Anda tidak memiliki akses ke riwayat pelayanan.'
        );

        return $user;
    }

    /**
     * Mengambil sekolah yang terhubung dengan akun Kepala Sekolah.
     */
    private function sekolahKepala($user)
    {
        $kepala = DB::table('kepalasekolah')
            ->where('iduser', $user->iduser)
            ->where('statusaktif', 1)
            ->where(function ($query) {
                $query->whereNull('tanggalselesai')
                    ->orWhereDate(
                        'tanggalselesai',
                        '>=',
                        now()->toDateString()
                    );
            })
            ->first();

        abort_unless(
            $kepala && $kepala->idsekolah,
            403,
            'Akun Kepala Sekolah belum terhubung dengan sekolah aktif.'
        );

        return $kepala->idsekolah;
    }

    /**
     * Menentukan tampilan berdasarkan role pengguna.
     */
    private function viewPath($user, string $halaman): string
    {
        if ($user->role === 'kepala_sekolah') {
            return 'kepala.pelayanan.riwayat.' . $halaman;
        }

        return 'petugas.pelayanan.riwayat.' . $halaman;
    }

    /**
     * Menampilkan daftar riwayat pelayanan.
     */
    public function index(Request $request)
    {
        $user = $this->user();

        $request->validate([
            'status' => [
                'nullable',
                Rule::in(['aktif', 'dilepaskan', 'selesai']),
            ],
            'cari' => [
                'nullable',
                'string',
                'max:100',
            ],
        ]);

        $query = DB::table('pelayananpetugas')
            ->join(
                'permintaanpelayanan',
                'pelayananpetugas.idpermintaan',
                '=',
                'permintaanpelayanan.idpermintaan'
            )
            ->join(
                'sekolah',
                'permintaanpelayanan.idsekolah',
                '=',
                'sekolah.idsekolah'
            )
            ->select(
                'pelayananpetugas.idpelayanan',
                'pelayananpetugas.idpermintaan',
                'pelayananpetugas.iduser',
                'pelayananpetugas.diambilpada',
                'pelayananpetugas.dilepaskanpada',
                'pelayananpetugas.statuspelayanan',
                'pelayananpetugas.alasanpelepasan',
                'permintaanpelayanan.nomorpermintaan',
                'permintaanpelayanan.judul',
                'permintaanpelayanan.jenispelayanan',
                'permintaanpelayanan.prioritas',
                'permintaanpelayanan.statuspermintaan',
                'sekolah.idsekolah',
                'sekolah.namasekolah',
                'sekolah.npsn',
                'sekolah.alamat'
            );

        if ($user->role === 'petugas') {
            $query->where(
                'pelayananpetugas.iduser',
                $user->iduser
            );
        }

        if ($user->role === 'kepala_sekolah') {
            $idsekolah = $this->sekolahKepala($user);

            $query->where(
                'permintaanpelayanan.idsekolah',
                $idsekolah
            );
        }

        if ($request->filled('status')) {
            $query->where(
                'pelayananpetugas.statuspelayanan',
                $request->status
            );
        }

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where(
                    'permintaanpelayanan.nomorpermintaan',
                    'like',
                    "%{$cari}%"
                )
                    ->orWhere(
                        'permintaanpelayanan.judul',
                        'like',
                        "%{$cari}%"
                    )
                    ->orWhere(
                        'sekolah.namasekolah',
                        'like',
                        "%{$cari}%"
                    )
                    ->orWhere(
                        'sekolah.npsn',
                        'like',
                        "%{$cari}%"
                    );
            });
        }

        $riwayat = $query
            ->orderByDesc('pelayananpetugas.diambilpada')
            ->paginate(15)
            ->withQueryString();

        return view(
            $this->viewPath($user, 'index'),
            compact('riwayat')
        );
    }

    /**
     * Menampilkan detail riwayat pelayanan.
     */
    public function show(int $idriwayat)
    {
        $user = $this->user();

        $query = DB::table('pelayananpetugas')
            ->join(
                'permintaanpelayanan',
                'pelayananpetugas.idpermintaan',
                '=',
                'permintaanpelayanan.idpermintaan'
            )
            ->join(
                'sekolah',
                'permintaanpelayanan.idsekolah',
                '=',
                'sekolah.idsekolah'
            )
            ->where(
                'pelayananpetugas.idpelayanan',
                $idriwayat
            );

        if ($user->role === 'petugas') {
            $query->where(
                'pelayananpetugas.iduser',
                $user->iduser
            );
        }

        if ($user->role === 'kepala_sekolah') {
            $idsekolah = $this->sekolahKepala($user);

            $query->where(
                'permintaanpelayanan.idsekolah',
                $idsekolah
            );
        }

        $riwayat = $query
            ->select(
                'pelayananpetugas.*',
                'permintaanpelayanan.nomorpermintaan',
                'permintaanpelayanan.judul',
                'permintaanpelayanan.jenispelayanan',
                'permintaanpelayanan.deskripsi',
                'permintaanpelayanan.prioritas',
                'permintaanpelayanan.statuspermintaan',
                'sekolah.idsekolah',
                'sekolah.namasekolah',
                'sekolah.npsn',
                'sekolah.alamat',
                'sekolah.rt',
                'sekolah.rw',
                'sekolah.kodepos'
            )
            ->first();

        abort_if(
            !$riwayat,
            404,
            'Riwayat pelayanan tidak ditemukan.'
        );

        $riwayatStatus = DB::table('riwayatpelayanan')
            ->leftJoin(
                'user',
                'riwayatpelayanan.iduser',
                '=',
                'user.iduser'
            )
            ->where(
                'riwayatpelayanan.idpermintaan',
                $riwayat->idpermintaan
            )
            ->select(
                'riwayatpelayanan.*',
                'user.nama as namauser'
            )
            ->orderBy('riwayatpelayanan.idriwayat')
            ->get();

        return view(
            $this->viewPath($user, 'show'),
            compact('riwayat', 'riwayatStatus')
        );
    }
}

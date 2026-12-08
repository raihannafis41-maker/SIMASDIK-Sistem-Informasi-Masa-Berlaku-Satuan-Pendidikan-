<?php

namespace App\Http\Controllers\Pelayanan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ControllerAntrianPelayanan extends Controller
{
    private function petugas()
    {
        $user = auth('web')->user();

        abort_unless(
            $user && $user->aktif && $user->role === 'petugas',
            403
        );

        return $user;
    }

    public function index(Request $request)
    {
        $user = $this->petugas();

        $tugasAktif = DB::table('petugastugasaktif')
            ->join(
                'permintaanpelayanan',
                'petugastugasaktif.idpermintaan',
                '=',
                'permintaanpelayanan.idpermintaan'
            )
            ->join(
                'sekolah',
                'permintaanpelayanan.idsekolah',
                '=',
                'sekolah.idsekolah'
            )
            ->where('petugastugasaktif.iduser', $user->iduser)
            ->select(
                'permintaanpelayanan.*',
                'sekolah.namasekolah',
                'sekolah.alamat',
                'petugastugasaktif.diambilpada'
            )
            ->first();

        $query = DB::table('permintaanpelayanan')
            ->join('sekolah', 'permintaanpelayanan.idsekolah', '=', 'sekolah.idsekolah')
            ->select(
                'permintaanpelayanan.*',
                'sekolah.namasekolah',
                'sekolah.npsn',
                'sekolah.alamat'
            )
            ->where('permintaanpelayanan.statuspermintaan', 'menunggu');

        if ($request->filled('prioritas')) {
            $query->where('permintaanpelayanan.prioritas', $request->prioritas);
        }

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('permintaanpelayanan.nomorpermintaan', 'like', "%{$cari}%")
                    ->orWhere('permintaanpelayanan.judul', 'like', "%{$cari}%")
                    ->orWhere('sekolah.namasekolah', 'like', "%{$cari}%");
            });
        }

        $antrian = $query
            ->orderByRaw("
                CASE permintaanpelayanan.prioritas
                    WHEN 'mendesak' THEN 1
                    WHEN 'tinggi' THEN 2
                    WHEN 'normal' THEN 3
                    ELSE 4
                END
            ")
            ->orderBy('permintaanpelayanan.dibuatpada')
            ->paginate(15)
            ->withQueryString();

        $statusPetugas = DB::table('statuspetugas')
            ->where('iduser', $user->iduser)
            ->first();

        return view('petugas.pelayanan.antrian.index', compact(
            'antrian',
            'tugasAktif',
            'statusPetugas'
        ));
    }

    public function show(int $id)
    {
        $this->petugas();

        $permintaan = DB::table('permintaanpelayanan')
            ->join('sekolah', 'permintaanpelayanan.idsekolah', '=', 'sekolah.idsekolah')
            ->where('permintaanpelayanan.idpermintaan', $id)
            ->select(
                'permintaanpelayanan.*',
                'sekolah.namasekolah',
                'sekolah.npsn',
                'sekolah.alamat',
                'sekolah.rt',
                'sekolah.rw',
                'sekolah.kodepos'
            )
            ->first();

        abort_if(!$permintaan, 404, 'Permintaan pelayanan tidak ditemukan.');

        $riwayat = DB::table('riwayatpelayanan')
            ->leftJoin('user', 'riwayatpelayanan.iduser', '=', 'user.iduser')
            ->where('riwayatpelayanan.idpermintaan', $id)
            ->select('riwayatpelayanan.*', 'user.nama as namauser')
            ->orderByDesc('riwayatpelayanan.idriwayat')
            ->get();

        return view('petugas.pelayanan.antrian.show', compact(
            'permintaan',
            'riwayat'
        ));
    }
}

<?php

namespace App\Http\Controllers\Laporan;

use App\Http\Controllers\Controller;
use App\Models\ModelSekolah;
use App\Models\ModelDokumenSekolah;
use App\Models\ModelPermintaanPelayanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ControllerLaporan extends Controller
{
    /**
     * Mengambil pengguna yang sedang login.
     */
    private function user()
    {
        return Auth::guard('web')->user();
    }

    /**
     * Menentukan akses data sekolah berdasarkan role.
     */
    private function querySekolah()
    {
        $user = $this->user();

        $query = ModelSekolah::with([
            'jenisSekolah',
            'desa.kecamatan',
        ]);

        if ($user->role === 'petugas') {
            $query->where('dibuatoleh', $user->iduser);
        }

        if ($user->role === 'kepala_sekolah') {
            $query->whereHas('kepalaSekolah', function ($q) use ($user) {
                $q->where('iduser', $user->iduser)
                    ->where('statusaktif', 1);
            });
        }

        return $query;
    }

    /**
     * Menentukan akses data dokumen berdasarkan role.
     */
    private function queryDokumen()
    {
        $user = $this->user();

        $query = ModelDokumenSekolah::with([
            'sekolah',
            'jenisDokumen',
        ]);

        if ($user->role === 'petugas') {
            $query->whereHas('sekolah', function ($q) use ($user) {
                $q->where('dibuatoleh', $user->iduser);
            });
        }

        if ($user->role === 'kepala_sekolah') {
            $query->whereHas('sekolah.kepalaSekolah', function ($q) use ($user) {
                $q->where('iduser', $user->iduser)
                    ->where('statusaktif', 1);
            });
        }

        return $query;
    }

    /**
     * Menampilkan halaman utama laporan.
     */
    public function index()
    {
        $user = $this->user();

        abort_unless(
            in_array($user->role, [
                'admin',
                'petugas',
                'kepala_sekolah',
            ]),
            403
        );

        return view('admin.laporan.index');
    }

    /**
     * Laporan data sekolah.
     */
    public function sekolah(Request $request)
    {
        $user = $this->user();

        abort_unless(
            in_array($user->role, [
                'admin',
                'petugas',
                'kepala_sekolah',
            ]),
            403
        );

        $query = $this->querySekolah();

        if ($request->filled('statuspendataan')) {
            $query->where(
                'statuspendataan',
                $request->statuspendataan
            );
        }

        if ($request->filled('statusoperasional')) {
            $query->where(
                'statusoperasional',
                $request->statusoperasional
            );
        }

        if ($request->filled('idjenis')) {
            $query->where('idjenis', $request->idjenis);
        }

        if ($request->filled('iddesa')) {
            $query->where('iddesa', $request->iddesa);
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

        $sekolah = $query
            ->latest('idsekolah')
            ->paginate(20)
            ->withQueryString();

        $totalSekolah = (clone $this->querySekolah())->count();

        return view('laporan.sekolah', compact(
            'sekolah',
            'totalSekolah'
        ));
    }

    /**
     * Laporan dokumen sekolah.
     */
    public function dokumen(Request $request)
    {
        $user = $this->user();

        abort_unless(
            in_array($user->role, [
                'admin',
                'petugas',
                'kepala_sekolah',
            ]),
            403
        );

        $query = $this->queryDokumen();

        if ($request->filled('statusverifikasi')) {
            $query->where(
                'statusverifikasi',
                $request->statusverifikasi
            );
        }

        if ($request->filled('statusdokumen')) {
            $query->where(
                'statusdokumen',
                $request->statusdokumen
            );
        }

        if ($request->filled('idjenisdokumen')) {
            $query->where(
                'idjenisdokumen',
                $request->idjenisdokumen
            );
        }

        if ($request->filled('tanggalmulai')) {
            $query->whereDate(
                'tanggalterbit',
                '>=',
                $request->tanggalmulai
            );
        }

        if ($request->filled('tanggalakhir')) {
            $query->whereDate(
                'tanggalterbit',
                '<=',
                $request->tanggalakhir
            );
        }

        $dokumen = $query
            ->latest('iddokumen')
            ->paginate(20)
            ->withQueryString();

        $totalDokumen = (clone $this->queryDokumen())->count();

        return view('laporan.dokumen', compact(
            'dokumen',
            'totalDokumen'
        ));
    }

    /**
     * Laporan masa berlaku dokumen.
     */
    public function masaBerlaku(Request $request)
    {
        $user = $this->user();

        abort_unless(
            in_array($user->role, [
                'admin',
                'petugas',
                'kepala_sekolah',
            ]),
            403
        );

        $query = $this->queryDokumen()
            ->where('statusverifikasi', 'terverifikasi')
            ->where('statusdokumen', 'aktif');

        if ($request->filled('statusmasa')) {
            $hariIni = now()->toDateString();
            $batas30Hari = now()->addDays(30)->toDateString();

            switch ($request->statusmasa) {
                case 'berlaku':
                    $query->where(function ($q) use ($batas30Hari) {
                        $q->whereNull('tanggalberakhir')
                            ->orWhere('tanggalberakhir', '>', $batas30Hari);
                    });
                    break;

                case 'segera_berakhir':
                    $query->whereDate('tanggalberakhir', '>', $hariIni)
                        ->whereDate('tanggalberakhir', '<=', $batas30Hari);
                    break;

                case 'berakhir_hari_ini':
                    $query->whereDate('tanggalberakhir', $hariIni);
                    break;

                case 'kedaluwarsa':
                    $query->whereDate('tanggalberakhir', '<', $hariIni);
                    break;
            }
        }

        $dokumen = $query
            ->latest('tanggalberakhir')
            ->paginate(20)
            ->withQueryString();

        return view('laporan.masa-berlaku', compact('dokumen'));
    }

    /**
     * Laporan permintaan pelayanan.
     */
    public function pelayanan(Request $request)
    {
        $user = $this->user();

        abort_unless(
            in_array($user->role, [
                'admin',
                'petugas',
                'kepala_sekolah',
            ]),
            403
        );

        $query = ModelPermintaanPelayanan::with([
            'sekolah',
            'pemohon',
        ]);

        if ($user->role === 'petugas') {
            $query->whereHas('pelayananPetugas', function ($q) use ($user) {
                $q->where('iduser', $user->iduser);
            });
        }

        if ($user->role === 'kepala_sekolah') {
            $query->where('iduserpemohon', $user->iduser);
        }

        if ($request->filled('statuspermintaan')) {
            $query->where(
                'statuspermintaan',
                $request->statuspermintaan
            );
        }

        if ($request->filled('jenispelayanan')) {
            $query->where(
                'jenispelayanan',
                $request->jenispelayanan
            );
        }

        if ($request->filled('tanggalmulai')) {
            $query->whereDate(
                'dibuatpada',
                '>=',
                $request->tanggalmulai
            );
        }

        if ($request->filled('tanggalakhir')) {
            $query->whereDate(
                'dibuatpada',
                '<=',
                $request->tanggalakhir
            );
        }

        $pelayanan = $query
            ->latest('idpermintaan')
            ->paginate(20)
            ->withQueryString();

        return view('laporan.pelayanan', compact('pelayanan'));
    }

    /**
     * Ringkasan laporan.
     */
    public function ringkasan()
    {
        $user = $this->user();

        abort_unless(
            in_array($user->role, [
                'admin',
                'petugas',
                'kepala_sekolah',
            ]),
            403
        );

        $totalSekolah = $this->querySekolah()->count();

        $totalDokumen = $this->queryDokumen()->count();

        $totalDokumenAktif = (clone $this->queryDokumen())
            ->where('statusdokumen', 'aktif')
            ->where('statusverifikasi', 'terverifikasi')
            ->count();

        $totalPermintaan = ModelPermintaanPelayanan::query();

        if ($user->role === 'petugas') {
            $totalPermintaan->whereHas('pelayananPetugas', function ($q) use ($user) {
                $q->where('iduser', $user->iduser);
            });
        }

        if ($user->role === 'kepala_sekolah') {
            $totalPermintaan->where('iduserpemohon', $user->iduser);
        }

        $jumlahPermintaan = $totalPermintaan->count();

        return view('laporan.ringkasan', compact(
            'totalSekolah',
            'totalDokumen',
            'totalDokumenAktif',
            'jumlahPermintaan'
        ));
    }
}

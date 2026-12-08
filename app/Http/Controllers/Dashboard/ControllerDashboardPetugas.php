<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ControllerDashboardPetugas extends Controller
{
    public function index()
    {
        $user = Auth::guard('web')->user();

        abort_unless(
            $user && $user->role === 'petugas' && $user->aktif,
            403,
            'Anda tidak memiliki akses.'
        );

        $iduser = $user->iduser;

        /*
        |--------------------------------------------------------------------------
        | DATA SEKOLAH
        |--------------------------------------------------------------------------
        */

        $totalSekolah = DB::table('sekolah')->count();

        $sekolahTerverifikasi = DB::table('sekolah')
            ->where('statuspendataan', 'terverifikasi')
            ->count();

        $sekolahBelumVerifikasi = DB::table('sekolah')
            ->where('statuspendataan', 'belum_diverifikasi')
            ->count();

        $sekolahPerluPerbaikan = DB::table('sekolah')
            ->where('statuspendataan', 'perlu_perbaikan')
            ->count();

        $lokasiBelumVerifikasi = DB::table('sekolah')
            ->where('statuslokasi', 'belum_diverifikasi')
            ->count();

        /*
        |--------------------------------------------------------------------------
        | DATA DOKUMEN
        |--------------------------------------------------------------------------
        */

        $totalDokumen = DB::table('dokumensekolah')
            ->count();

        $dokumenMenunggu = DB::table('dokumensekolah')
            ->where('statusverifikasi', 'menunggu')
            ->count();

        /*
        |--------------------------------------------------------------------------
        | DATA MASA BERLAKU DOKUMEN
        |--------------------------------------------------------------------------
        */

        $hariIni = now()->toDateString();

        $dokumenSegeraBerakhir = DB::table('dokumensekolah')
            ->whereNotNull('tanggalberakhir')
            ->whereDate('tanggalberakhir', '>', $hariIni)
            ->whereDate('tanggalberakhir', '<=', now()->addDays(30)->toDateString())
            ->count();

        $dokumenKedaluwarsa = DB::table('dokumensekolah')
            ->whereNotNull('tanggalberakhir')
            ->whereDate('tanggalberakhir', '<', $hariIni)
            ->count();

        /*
        |--------------------------------------------------------------------------
        | DATA PENGAJUAN PERUBAHAN SEKOLAH
        |--------------------------------------------------------------------------
        */

        $totalPengajuan = DB::table('pengajuanperubahansekolah')
            ->where('iduser', $iduser)
            ->count();

        $pengajuanMenunggu = DB::table('pengajuanperubahansekolah')
            ->where('iduser', $iduser)
            ->where('statuspengajuan', 'menunggu')
            ->count();

        /*
        |--------------------------------------------------------------------------
        | STATUS KETERSEDIAAN PETUGAS
        |--------------------------------------------------------------------------
        */

        $statusPetugas = DB::table('statuspetugas')
            ->where('iduser', $iduser)
            ->value('statusketersediaan') ?? 'tidak_tersedia';

        /*
        |--------------------------------------------------------------------------
        | TUGAS AKTIF
        |--------------------------------------------------------------------------
        */

        $tugasAktif = DB::table('petugastugasaktif')
            ->where('petugastugasaktif.iduser', $iduser)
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
            ->select(
                'permintaanpelayanan.*',
                'sekolah.namasekolah',
                'petugastugasaktif.diambilpada'
            )
            ->first();

        /*
        |--------------------------------------------------------------------------
        | TOTAL PELAYANAN SELESAI
        |--------------------------------------------------------------------------
        */

        $totalPelayananSelesai = DB::table('pelayananpetugas')
            ->where('iduser', $iduser)
            ->where('statuspelayanan', 'selesai')
            ->count();

        /*
        |--------------------------------------------------------------------------
        | RIWAYAT PELAYANAN TERAKHIR
        |--------------------------------------------------------------------------
        */

        $riwayatPelayanan = DB::table('pelayananpetugas')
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
            ->where('pelayananpetugas.iduser', $iduser)
            ->orderByDesc('pelayananpetugas.idpelayanan')
            ->limit(5)
            ->select(
                'pelayananpetugas.*',
                'permintaanpelayanan.nomorpermintaan',
                'permintaanpelayanan.judul',
                'sekolah.namasekolah'
            )
            ->get();

        return view('petugas.dashboard.dashboardpetugas', compact(
            'totalSekolah',
            'sekolahTerverifikasi',
            'sekolahBelumVerifikasi',
            'sekolahPerluPerbaikan',
            'lokasiBelumVerifikasi',
            'totalDokumen',
            'dokumenMenunggu',
            'dokumenSegeraBerakhir',
            'dokumenKedaluwarsa',
            'totalPengajuan',
            'pengajuanMenunggu',
            'statusPetugas',
            'tugasAktif',
            'totalPelayananSelesai',
            'riwayatPelayanan'
        ));
    }
}

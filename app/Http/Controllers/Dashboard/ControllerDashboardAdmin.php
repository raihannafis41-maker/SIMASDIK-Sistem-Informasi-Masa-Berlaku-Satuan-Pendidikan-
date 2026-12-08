<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ControllerDashboardAdmin extends Controller
{
    public function index()
    {
        abort_unless(
            Auth::guard('web')->user()?->role === 'admin',
            403,
            'Anda tidak memiliki akses.'
        );

        $totalUser = DB::table('user')->count();

        $totalPetugas = DB::table('user')
            ->where('role', 'petugas')
            ->where('aktif', 1)
            ->count();

        $totalKepalaSekolah = DB::table('user')
            ->where('role', 'kepala_sekolah')
            ->where('aktif', 1)
            ->count();

        $totalSekolah = DB::table('sekolah')->count();

        $sekolahTerverifikasi = DB::table('sekolah')
            ->where('statuspendataan', 'terverifikasi')
            ->count();

        $sekolahBelumVerifikasi = DB::table('sekolah')
            ->where('statuspendataan', 'belum_diverifikasi')
            ->count();

        $totalDokumen = DB::table('dokumensekolah')->count();

        $dokumenMenunggu = DB::table('dokumensekolah')
            ->where('statusverifikasi', 'menunggu')
            ->count();

        $dokumenTerverifikasi = DB::table('dokumensekolah')
            ->where('statusverifikasi', 'terverifikasi')
            ->where('statusdokumen', 'aktif')
            ->count();

        $totalPermintaan = DB::table('permintaanpelayanan')->count();

        $permintaanMenunggu = DB::table('permintaanpelayanan')
            ->where('statuspermintaan', 'menunggu')
            ->count();

        $permintaanDiproses = DB::table('permintaanpelayanan')
            ->where('statuspermintaan', 'sedang_dilayani')
            ->count();

        $permintaanSelesai = DB::table('permintaanpelayanan')
            ->where('statuspermintaan', 'selesai')
            ->count();

        $totalPengajuan = DB::table('pengajuanperubahansekolah')
            ->count();

        $pengajuanMenunggu = DB::table('pengajuanperubahansekolah')
            ->where('statuspengajuan', 'menunggu')
            ->count();

        $petugasTersedia = DB::table('statuspetugas')
            ->where('statusketersediaan', 'tersedia')
            ->count();

        $dokumenTerbaru = DB::table('dokumensekolah')
            ->join(
                'sekolah',
                'dokumensekolah.idsekolah',
                '=',
                'sekolah.idsekolah'
            )
            ->join(
                'jenisdokumen',
                'dokumensekolah.idjenisdokumen',
                '=',
                'jenisdokumen.idjenisdokumen'
            )
            ->select(
                'dokumensekolah.*',
                'sekolah.namasekolah',
                'jenisdokumen.namadokumen'
            )
            ->orderByDesc('dokumensekolah.iddokumen')
            ->limit(5)
            ->get();

        $permintaanTerbaru = DB::table('permintaanpelayanan')
            ->join(
                'sekolah',
                'permintaanpelayanan.idsekolah',
                '=',
                'sekolah.idsekolah'
            )
            ->select(
                'permintaanpelayanan.*',
                'sekolah.namasekolah'
            )
            ->orderByDesc('permintaanpelayanan.idpermintaan')
            ->limit(5)
            ->get();

        return view('admin.dashboard.dashboardadmin', compact(
            'totalUser',
            'totalPetugas',
            'totalKepalaSekolah',
            'totalSekolah',
            'sekolahTerverifikasi',
            'sekolahBelumVerifikasi',
            'totalDokumen',
            'dokumenMenunggu',
            'dokumenTerverifikasi',
            'totalPermintaan',
            'permintaanMenunggu',
            'permintaanDiproses',
            'permintaanSelesai',
            'totalPengajuan',
            'pengajuanMenunggu',
            'petugasTersedia',
            'dokumenTerbaru',
            'permintaanTerbaru'
        ));
    }
}

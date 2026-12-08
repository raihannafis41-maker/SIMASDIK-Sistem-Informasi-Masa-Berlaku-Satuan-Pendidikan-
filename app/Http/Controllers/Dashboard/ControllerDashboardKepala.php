<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ControllerDashboardKepala extends Controller
{
    public function index()
    {
        $user = Auth::guard('web')->user();

        abort_unless(
            $user && $user->role === 'kepala_sekolah',
            403,
            'Anda tidak memiliki akses.'
        );

        $kepala = DB::table('kepalasekolah')
            ->where('iduser', $user->iduser)
            ->where('statusaktif', 1)
            ->first();

        abort_unless(
            $kepala,
            403,
            'Data Kepala Sekolah aktif tidak ditemukan.'
        );

        $sekolah = DB::table('sekolah')
            ->where('idsekolah', $kepala->idsekolah)
            ->first();

        abort_unless($sekolah, 404, 'Data sekolah tidak ditemukan.');

        $totalDokumen = DB::table('dokumensekolah')
            ->where('idsekolah', $sekolah->idsekolah)
            ->count();

        $dokumenMenunggu = DB::table('dokumensekolah')
            ->where('idsekolah', $sekolah->idsekolah)
            ->where('statusverifikasi', 'menunggu')
            ->count();

        $dokumenTerverifikasi = DB::table('dokumensekolah')
            ->where('idsekolah', $sekolah->idsekolah)
            ->where('statusverifikasi', 'terverifikasi')
            ->where('statusdokumen', 'aktif')
            ->count();

        $dokumenKedaluwarsa = DB::table('dokumensekolah')
            ->where('idsekolah', $sekolah->idsekolah)
            ->where('statusverifikasi', 'terverifikasi')
            ->where('statusdokumen', 'aktif')
            ->whereNotNull('tanggalberakhir')
            ->whereDate('tanggalberakhir', '<', now()->toDateString())
            ->count();

        $permintaanMenunggu = DB::table('permintaanpelayanan')
            ->where('idsekolah', $sekolah->idsekolah)
            ->where('statuspermintaan', 'menunggu')
            ->count();

        $permintaanDiproses = DB::table('permintaanpelayanan')
            ->where('idsekolah', $sekolah->idsekolah)
            ->where('statuspermintaan', 'sedang_dilayani')
            ->count();

        $permintaanSelesai = DB::table('permintaanpelayanan')
            ->where('idsekolah', $sekolah->idsekolah)
            ->where('statuspermintaan', 'selesai')
            ->count();

        $dokumenTerbaru = DB::table('dokumensekolah')
            ->join(
                'jenisdokumen',
                'dokumensekolah.idjenisdokumen',
                '=',
                'jenisdokumen.idjenisdokumen'
            )
            ->where('dokumensekolah.idsekolah', $sekolah->idsekolah)
            ->orderByDesc('dokumensekolah.iddokumen')
            ->limit(5)
            ->select(
                'dokumensekolah.*',
                'jenisdokumen.namadokumen'
            )
            ->get();

        $permintaanTerbaru = DB::table('permintaanpelayanan')
            ->where('idsekolah', $sekolah->idsekolah)
            ->orderByDesc('idpermintaan')
            ->limit(5)
            ->get();

        return view('kepala.dashboard', compact(
            'kepala',
            'sekolah',
            'totalDokumen',
            'dokumenMenunggu',
            'dokumenTerverifikasi',
            'dokumenKedaluwarsa',
            'permintaanMenunggu',
            'permintaanDiproses',
            'permintaanSelesai',
            'dokumenTerbaru',
            'permintaanTerbaru'
        ));
    }
}

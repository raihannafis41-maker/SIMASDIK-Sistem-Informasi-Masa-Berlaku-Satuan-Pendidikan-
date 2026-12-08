<?php

namespace App\Http\Controllers\Notifikasi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ControllerRiwayatNotifikasi extends Controller
{
    private function admin()
    {
        $user = auth('web')->user();

        abort_unless(
            $user && $user->aktif && $user->role === 'admin',
            403
        );

        return $user;
    }

    public function index(Request $request)
    {
        $this->admin();

        $query = DB::table('riwayatnotifikasi')
            ->leftJoin(
                'sekolah',
                'riwayatnotifikasi.idsekolah',
                '=',
                'sekolah.idsekolah'
            )
            ->leftJoin(
                'dokumensekolah',
                'riwayatnotifikasi.iddokumen',
                '=',
                'dokumensekolah.iddokumen'
            )
            ->leftJoin(
                'kepalasekolah',
                'riwayatnotifikasi.idkepala',
                '=',
                'kepalasekolah.idkepala'
            )
            ->leftJoin(
                'aturannotifikasi',
                'riwayatnotifikasi.idaturan',
                '=',
                'aturannotifikasi.idaturan'
            )
            ->select(
                'riwayatnotifikasi.*',
                'sekolah.namasekolah',
                'dokumensekolah.nomordokumen',
                'kepalasekolah.nama as namakepala',
                'aturannotifikasi.namaaturan'
            );

        if ($request->filled('status')) {
            $query->where(
                'riwayatnotifikasi.statuspengiriman',
                $request->status
            );
        }

        if ($request->filled('tanggal')) {
            $query->whereDate(
                'riwayatnotifikasi.createdat',
                $request->tanggal
            );
        }

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('sekolah.namasekolah', 'like', "%{$cari}%")
                    ->orWhere('kepalasekolah.nama', 'like', "%{$cari}%")
                    ->orWhere('riwayatnotifikasi.nomortujuan', 'like', "%{$cari}%")
                    ->orWhere('dokumensekolah.nomordokumen', 'like', "%{$cari}%")
                    ->orWhere('aturannotifikasi.namaaturan', 'like', "%{$cari}%");
            });
        }

        $riwayat = $query
            ->orderByDesc('riwayatnotifikasi.idnotifikasi')
            ->paginate(20)
            ->withQueryString();

        return view('admin.notifikasi.riwayat.index', compact('riwayat'));
    }

    public function show(int $id)
    {
        $this->admin();

        $notifikasi = DB::table('riwayatnotifikasi')
            ->leftJoin(
                'sekolah',
                'riwayatnotifikasi.idsekolah',
                '=',
                'sekolah.idsekolah'
            )
            ->leftJoin(
                'dokumensekolah',
                'riwayatnotifikasi.iddokumen',
                '=',
                'dokumensekolah.iddokumen'
            )
            ->leftJoin(
                'kepalasekolah',
                'riwayatnotifikasi.idkepala',
                '=',
                'kepalasekolah.idkepala'
            )
            ->leftJoin(
                'aturannotifikasi',
                'riwayatnotifikasi.idaturan',
                '=',
                'aturannotifikasi.idaturan'
            )
            ->where('riwayatnotifikasi.idnotifikasi', $id)
            ->select(
                'riwayatnotifikasi.*',
                'sekolah.namasekolah',
                'sekolah.npsn',
                'dokumensekolah.nomordokumen',
                'dokumensekolah.tanggalberakhir',
                'kepalasekolah.nama as namakepala',
                'aturannotifikasi.namaaturan',
                'aturannotifikasi.hari'
            )
            ->first();

        abort_if(!$notifikasi, 404, 'Riwayat notifikasi tidak ditemukan.');

        return view('admin.notifikasi.riwayat.show', compact('notifikasi'));
    }
}

<?php

namespace App\Http\Controllers\Dokumen;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ControllerRiwayatDokumen extends Controller
{
    /**
     * Memastikan pengguna memiliki akses.
     */
    private function pengguna()
    {
        $user = auth('web')->user();

        abort_unless(
            $user &&
            $user->aktif &&
            in_array($user->role, [
                'admin',
                'petugas',
                'kepala_sekolah',
            ]),
            403,
            'Anda tidak memiliki hak akses.'
        );

        return $user;
    }

    /**
     * Query dasar riwayat dokumen.
     */
    private function queryRiwayat($user)
    {
        $query = DB::table('riwayatstatusdokumen')
            ->join(
                'dokumensekolah',
                'riwayatstatusdokumen.iddokumen',
                '=',
                'dokumensekolah.iddokumen'
            )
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
            ->leftJoin(
                'user',
                'riwayatstatusdokumen.iduser',
                '=',
                'user.iduser'
            )
            ->select(
                'riwayatstatusdokumen.idriwayatstatus',
                'riwayatstatusdokumen.iddokumen',
                'riwayatstatusdokumen.iduser',
                'riwayatstatusdokumen.statuslama',
                'riwayatstatusdokumen.statusbaru',
                'riwayatstatusdokumen.keterangan',
                'riwayatstatusdokumen.createdat',
                'dokumensekolah.nomordokumen',
                'dokumensekolah.tanggalterbit',
                'dokumensekolah.mulaiberlaku',
                'dokumensekolah.tanggalberakhir',
                'dokumensekolah.statusdokumen',
                'sekolah.idsekolah',
                'sekolah.namasekolah',
                'sekolah.npsn',
                'jenisdokumen.namadokumen',
                'user.nama as namauser'
            );

        // Petugas hanya melihat sekolah yang dibuat olehnya.
        if ($user->role === 'petugas') {
            $query->where(
                'sekolah.dibuatoleh',
                $user->iduser
            );
        }

        // Kepala sekolah hanya melihat sekolah yang menjadi tanggung jawabnya.
        if ($user->role === 'kepala_sekolah') {
            $query->whereExists(function ($sub) use ($user) {
                $sub->select(DB::raw(1))
                    ->from('kepalasekolah')
                    ->whereColumn(
                        'kepalasekolah.idsekolah',
                        'sekolah.idsekolah'
                    )
                    ->where(
                        'kepalasekolah.iduser',
                        $user->iduser
                    )
                    ->where('kepalasekolah.statusaktif', 1);
            });
        }

        return $query;
    }

    /**
     * Menampilkan daftar riwayat dokumen.
     */
    public function index(Request $request)
    {
        $user = $this->pengguna();

        $query = $this->queryRiwayat($user);

        if ($request->filled('cari')) {
            $cari = trim($request->cari);

            $query->where(function ($q) use ($cari) {
                $q->where(
                    'sekolah.namasekolah',
                    'like',
                    "%{$cari}%"
                )
                ->orWhere(
                    'sekolah.npsn',
                    'like',
                    "%{$cari}%"
                )
                ->orWhere(
                    'dokumensekolah.nomordokumen',
                    'like',
                    "%{$cari}%"
                )
                ->orWhere(
                    'jenisdokumen.namadokumen',
                    'like',
                    "%{$cari}%"
                )
                ->orWhere(
                    'riwayatstatusdokumen.statusbaru',
                    'like',
                    "%{$cari}%"
                );
            });
        }

        if ($request->filled('statusbaru')) {
            $query->where(
                'riwayatstatusdokumen.statusbaru',
                $request->statusbaru
            );
        }

        $riwayat = $query
            ->orderByDesc(
                'riwayatstatusdokumen.idriwayatstatus'
            )
            ->paginate(20)
            ->withQueryString();

        return view(
            'admin.dokumen.riwayat',
            compact('riwayat', 'user')
        );
    }

    /**
     * Menampilkan detail riwayat dokumen.
     */
    public function show(int $id)
    {
        $user = $this->pengguna();

        $riwayat = $this->queryRiwayat($user)
            ->where(
                'riwayatstatusdokumen.idriwayatstatus',
                $id
            )
            ->first();

        abort_if(
            !$riwayat,
            404,
            'Riwayat dokumen tidak ditemukan.'
        );

        return view(
            'admin.dokumen.riwayat',
            compact('riwayat', 'user')
        );
    }
}

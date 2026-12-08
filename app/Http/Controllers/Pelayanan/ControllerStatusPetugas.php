<?php

namespace App\Http\Controllers\Pelayanan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ControllerStatusPetugas extends Controller
{
    /**
     * Memastikan pengguna adalah Petugas aktif.
     */
    private function petugas()
    {
        $user = auth('web')->user();

        abort_unless(
            $user &&
            $user->aktif &&
            $user->role === 'petugas',
            403,
            'Akses hanya untuk Petugas.'
        );

        return $user;
    }

    /**
     * Menampilkan status ketersediaan Petugas.
     */
    public function index()
    {
        $user = $this->petugas();

        $statusPetugas = DB::table('statuspetugas')
            ->where('iduser', $user->iduser)
            ->first();

        // Hari menggunakan angka:
        // 1 = Senin, 2 = Selasa, ..., 7 = Minggu.
        $jadwal = DB::table('jadwalkerjapetugas')
            ->where('iduser', $user->iduser)
            ->orderBy('hari')
            ->orderBy('jammulai')
            ->get();

        // Memeriksa apakah Petugas masih memiliki tugas aktif.
        $tugasAktif = DB::table('petugastugasaktif')
            ->join(
                'permintaanpelayanan',
                'petugastugasaktif.idpermintaan',
                '=',
                'permintaanpelayanan.idpermintaan'
            )
            ->where('petugastugasaktif.iduser', $user->iduser)
            ->select('permintaanpelayanan.*')
            ->first();

        return view(
            'petugas.pelayanan.status.index',
            compact(
                'statusPetugas',
                'jadwal',
                'tugasAktif'
            )
        );
    }

    /**
     * Memperbarui status ketersediaan Petugas.
     */
    public function update(Request $request)
    {
        $user = $this->petugas();

        $data = $request->validate([
            'statusketersediaan' => [
                'required',
                Rule::in([
                    'tersedia',
                    'istirahat',
                    'tidak_tersedia',
                    'selesai_bekerja',
                ]),
            ],
        ]);

        DB::transaction(function () use ($user, $data) {

            $status = DB::table('statuspetugas')
                ->where('iduser', $user->iduser)
                ->lockForUpdate()
                ->first();

            // Petugas tidak boleh mengubah status
            // selama masih mempunyai tugas aktif.
            $tugasAktif = DB::table('petugastugasaktif')
                ->where('iduser', $user->iduser)
                ->exists();

            abort_if(
                $tugasAktif,
                422,
                'Selesaikan atau lepaskan tugas aktif sebelum mengubah status ketersediaan.'
            );

            $sekarang = now();

            $nilai = [
                'statusketersediaan' => $data['statusketersediaan'],
                'mulaistatus' => $sekarang,
                'diperbaruipada' => $sekarang,
                'updatedat' => $sekarang,
            ];

            if ($status) {
                DB::table('statuspetugas')
                    ->where('iduser', $user->iduser)
                    ->update($nilai);
            } else {
                DB::table('statuspetugas')->insert([
                    'iduser' => $user->iduser,
                    ...$nilai,
                    'createdat' => $sekarang,
                ]);
            }

            // Mencatat perubahan aktivitas Petugas.
            DB::table('riwayataktivitas')->insert([
                'iduser' => $user->iduser,
                'aktivitas' => 'Mengubah status ketersediaan Petugas',
                'tabelreferensi' => 'statuspetugas',
                'idreferensi' => $user->iduser,

                'datasebelum' => json_encode([
                    'statusketersediaan' =>
                        $status->statusketersediaan ?? null,
                ]),

                'datasesudah' => json_encode([
                    'statusketersediaan' =>
                        $data['statusketersediaan'],
                ]),

                'ipaddress' => request()->ip(),

                'useragent' => substr(
                    (string) request()->userAgent(),
                    0,
                    255
                ),

                'createdat' => $sekarang,
            ]);
        });

        return back()->with(
            'success',
            'Status ketersediaan berhasil diperbarui.'
        );
    }
}
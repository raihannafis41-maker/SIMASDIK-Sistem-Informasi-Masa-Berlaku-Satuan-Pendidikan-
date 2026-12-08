<?php

namespace App\Http\Controllers\Pelayanan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ControllerAmbilTugas extends Controller
{
    /**
     * Memastikan pengguna adalah Petugas aktif.
     */
    private function petugas()
    {
        $user = auth('web')->user();

        abort_unless(
            $user && $user->aktif && $user->role === 'petugas',
            403,
            'Akses hanya untuk Petugas aktif.'
        );

        return $user;
    }

    /**
     * Memeriksa apakah Petugas sedang berada dalam jadwal kerja.
     */
    private function sedangDalamJadwal(int $idUser): bool
    {
        // ISO weekday: Senin = 1 sampai Minggu = 7
        $hari = now()->dayOfWeekIso;

        $waktu = now()->format('H:i:s');

        return DB::table('jadwalkerjapetugas')
            ->where('iduser', $idUser)
            ->where('hari', $hari)
            ->where('aktif', 1)
            ->where('jammulai', '<=', $waktu)
            ->where('jamselesai', '>=', $waktu)
            ->exists();
    }

    /**
     * Mencatat aktivitas Petugas.
     */
    private function catatAktivitas(
        int $idUser,
        int $idPermintaan,
        string $aktivitas,
        string $statusLama,
        string $statusBaru
    ): void {
        DB::table('riwayataktivitas')->insert([
            'iduser' => $idUser,
            'aktivitas' => $aktivitas,
            'tabelreferensi' => 'permintaanpelayanan',
            'idreferensi' => $idPermintaan,
            'datasebelum' => json_encode([
                'statuspermintaan' => $statusLama,
            ]),
            'datasesudah' => json_encode([
                'statuspermintaan' => $statusBaru,
            ]),
            'ipaddress' => request()->ip(),
            'useragent' => substr(
                (string) request()->userAgent(),
                0,
                255
            ),
            'createdat' => now(),
        ]);
    }

    /**
     * Mengambil permintaan pelayanan.
     */
    public function ambil(int $id)
    {
        $user = $this->petugas();

        DB::transaction(function () use ($id, $user) {

            // Mengunci data Petugas agar tidak mengambil dua tugas bersamaan.
            DB::table('user')
                ->where('iduser', $user->iduser)
                ->lockForUpdate()
                ->first();

            // Mengunci permintaan agar tidak diambil Petugas lain.
            $permintaan = DB::table('permintaanpelayanan')
                ->where('idpermintaan', $id)
                ->lockForUpdate()
                ->first();

            abort_if(
                !$permintaan,
                404,
                'Permintaan pelayanan tidak ditemukan.'
            );

            abort_unless(
                $permintaan->statuspermintaan === 'menunggu',
                422,
                'Permintaan ini sudah tidak tersedia di antrean.'
            );

            // Memastikan status Petugas tersedia.
            $status = DB::table('statuspetugas')
                ->where('iduser', $user->iduser)
                ->lockForUpdate()
                ->first();

            abort_unless(
                $status && $status->statusketersediaan === 'tersedia',
                422,
                'Status Petugas harus tersedia untuk mengambil tugas.'
            );

            // Memastikan Petugas sedang dalam jadwal kerja.
            abort_unless(
                $this->sedangDalamJadwal($user->iduser),
                422,
                'Kamu hanya dapat mengambil tugas pada jadwal kerja aktif.'
            );

            // Memastikan Petugas belum mempunyai tugas aktif.
            $sudahAdaTugas = DB::table('petugastugasaktif')
                ->where('iduser', $user->iduser)
                ->exists();

            abort_if(
                $sudahAdaTugas,
                422,
                'Selesaikan atau lepaskan tugas aktif sebelum mengambil tugas baru.'
            );

            // Memastikan permintaan belum diambil Petugas lain.
            $sudahDiambil = DB::table('petugastugasaktif')
                ->where('idpermintaan', $id)
                ->exists();

            abort_if(
                $sudahDiambil,
                422,
                'Permintaan sudah diambil Petugas lain.'
            );

            $waktu = now();

            // Menyimpan tugas aktif.
            DB::table('petugastugasaktif')->insert([
                'iduser' => $user->iduser,
                'idpermintaan' => $id,
                'diambilpada' => $waktu,
            ]);

            // Mencatat penugasan Petugas.
            DB::table('pelayananpetugas')->insert([
                'idpermintaan' => $id,
                'iduser' => $user->iduser,
                'diambilpada' => $waktu,
                'dilepaskanpada' => null,
                'statuspelayanan' => 'aktif',
                'alasanpelepasan' => null,
                'createdat' => $waktu,
                'updatedat' => $waktu,
            ]);

            // Mengubah status permintaan.
            DB::table('permintaanpelayanan')
                ->where('idpermintaan', $id)
                ->update([
                    'statuspermintaan' => 'sedang_dilayani',
                    'updatedat' => $waktu,
                ]);

            // Mengubah status ketersediaan Petugas.
            DB::table('statuspetugas')
                ->where('iduser', $user->iduser)
                ->update([
                    'statusketersediaan' => 'sedang_melayani',
                    'mulaistatus' => $waktu,
                    'diperbaruipada' => $waktu,
                    'updatedat' => $waktu,
                ]);

            // Mencatat riwayat pelayanan.
            DB::table('riwayatpelayanan')->insert([
                'idpermintaan' => $id,
                'iduser' => $user->iduser,
                'statuslama' => 'menunggu',
                'statusbaru' => 'sedang_dilayani',
                'keterangan' => 'Permintaan berhasil diambil oleh Petugas.',
                'createdat' => $waktu,
            ]);

            $this->catatAktivitas(
                $user->iduser,
                $id,
                'Mengambil tugas pelayanan',
                'menunggu',
                'sedang_dilayani'
            );
        });

        return redirect()
            ->route('petugas.antrian.index')
            ->with(
                'success',
                'Tugas berhasil diambil. Kamu sekarang menjadi Petugas penanggung jawab.'
            );
    }

    /**
     * Melepaskan tugas pelayanan.
     */
    public function lepaskan(Request $request, int $id)
    {
        $user = $this->petugas();

        $data = $request->validate([
            'alasanpelepasan' => [
                'required',
                'string',
                'max:1000',
            ],
        ]);

        DB::transaction(function () use ($id, $user, $data) {

            // Mengunci data Petugas.
            DB::table('user')
                ->where('iduser', $user->iduser)
                ->lockForUpdate()
                ->first();

            // Memastikan tugas merupakan milik Petugas yang login.
            $aktif = DB::table('petugastugasaktif')
                ->where('iduser', $user->iduser)
                ->where('idpermintaan', $id)
                ->lockForUpdate()
                ->first();

            abort_if(
                !$aktif,
                404,
                'Tugas aktif tidak ditemukan atau bukan milikmu.'
            );

            $permintaan = DB::table('permintaanpelayanan')
                ->where('idpermintaan', $id)
                ->lockForUpdate()
                ->first();

            abort_if(
                !$permintaan,
                404,
                'Permintaan pelayanan tidak ditemukan.'
            );

            abort_unless(
                $permintaan->statuspermintaan === 'sedang_dilayani',
                422,
                'Status permintaan tidak memungkinkan untuk dilepaskan.'
            );

            $waktu = now();

            // Memperbarui catatan penugasan.
            $jumlahDiubah = DB::table('pelayananpetugas')
                ->where('idpermintaan', $id)
                ->where('iduser', $user->iduser)
                ->where('statuspelayanan', 'aktif')
                ->update([
                    'statuspelayanan' => 'dilepaskan',
                    'dilepaskanpada' => $waktu,
                    'alasanpelepasan' => $data['alasanpelepasan'],
                    'updatedat' => $waktu,
                ]);

            abort_if(
                !$jumlahDiubah,
                422,
                'Catatan penugasan aktif tidak ditemukan.'
            );

            // Menghapus tugas aktif Petugas.
            DB::table('petugastugasaktif')
                ->where('iduser', $user->iduser)
                ->where('idpermintaan', $id)
                ->delete();

            // Mengembalikan permintaan ke antrean.
            DB::table('permintaanpelayanan')
                ->where('idpermintaan', $id)
                ->update([
                    'statuspermintaan' => 'menunggu',
                    'updatedat' => $waktu,
                ]);

            // Mengembalikan status Petugas.
            DB::table('statuspetugas')
                ->where('iduser', $user->iduser)
                ->update([
                    'statusketersediaan' => 'tersedia',
                    'mulaistatus' => $waktu,
                    'diperbaruipada' => $waktu,
                    'updatedat' => $waktu,
                ]);

            // Mencatat riwayat pelayanan.
            DB::table('riwayatpelayanan')->insert([
                'idpermintaan' => $id,
                'iduser' => $user->iduser,
                'statuslama' => 'sedang_dilayani',
                'statusbaru' => 'menunggu',
                'keterangan' => 'Petugas melepaskan tugas: ' . $data['alasanpelepasan'],
                'createdat' => $waktu,
            ]);

            $this->catatAktivitas(
                $user->iduser,
                $id,
                'Melepaskan tugas pelayanan',
                'sedang_dilayani',
                'menunggu'
            );
        });

        return redirect()
            ->route('petugas.antrian.index')
            ->with(
                'success',
                'Tugas berhasil dilepaskan dan dikembalikan ke antrean.'
            );
    }

    /**
     * Menyelesaikan tugas pelayanan.
     */
    public function selesai(int $id)
    {
        $user = $this->petugas();

        DB::transaction(function () use ($id, $user) {

            // Mengunci data Petugas.
            DB::table('user')
                ->where('iduser', $user->iduser)
                ->lockForUpdate()
                ->first();

            // Memastikan tugas merupakan milik Petugas yang login.
            $aktif = DB::table('petugastugasaktif')
                ->where('iduser', $user->iduser)
                ->where('idpermintaan', $id)
                ->lockForUpdate()
                ->first();

            abort_if(
                !$aktif,
                404,
                'Tugas aktif tidak ditemukan atau bukan milikmu.'
            );

            $permintaan = DB::table('permintaanpelayanan')
                ->where('idpermintaan', $id)
                ->lockForUpdate()
                ->first();

            abort_if(
                !$permintaan,
                404,
                'Permintaan pelayanan tidak ditemukan.'
            );

            abort_unless(
                $permintaan->statuspermintaan === 'sedang_dilayani',
                422,
                'Permintaan ini tidak dapat diselesaikan.'
            );

            $waktu = now();

            // Memperbarui catatan penugasan.
            $jumlahDiubah = DB::table('pelayananpetugas')
                ->where('idpermintaan', $id)
                ->where('iduser', $user->iduser)
                ->where('statuspelayanan', 'aktif')
                ->update([
                    'statuspelayanan' => 'selesai',
                    'dilepaskanpada' => $waktu,
                    'updatedat' => $waktu,
                ]);

            abort_if(
                !$jumlahDiubah,
                422,
                'Catatan penugasan aktif tidak ditemukan.'
            );

            // Menghapus tugas aktif Petugas.
            DB::table('petugastugasaktif')
                ->where('iduser', $user->iduser)
                ->where('idpermintaan', $id)
                ->delete();

            // Mengubah status permintaan menjadi selesai.
            DB::table('permintaanpelayanan')
                ->where('idpermintaan', $id)
                ->update([
                    'statuspermintaan' => 'selesai',
                    'selesaipada' => $waktu,
                    'updatedat' => $waktu,
                ]);

            // Mengembalikan status Petugas menjadi tersedia.
            DB::table('statuspetugas')
                ->where('iduser', $user->iduser)
                ->update([
                    'statusketersediaan' => 'tersedia',
                    'mulaistatus' => $waktu,
                    'diperbaruipada' => $waktu,
                    'updatedat' => $waktu,
                ]);

            // Mencatat riwayat pelayanan.
            DB::table('riwayatpelayanan')->insert([
                'idpermintaan' => $id,
                'iduser' => $user->iduser,
                'statuslama' => 'sedang_dilayani',
                'statusbaru' => 'selesai',
                'keterangan' => 'Petugas menyelesaikan permintaan pelayanan.',
                'createdat' => $waktu,
            ]);

            $this->catatAktivitas(
                $user->iduser,
                $id,
                'Menyelesaikan tugas pelayanan',
                'sedang_dilayani',
                'selesai'
            );
        });

        return redirect()
            ->route('petugas.antrian.index')
            ->with(
                'success',
                'Permintaan pelayanan berhasil diselesaikan.'
            );
    }
}

<?php

namespace App\Http\Controllers\Pelayanan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ControllerPermintaanPelayanan extends Controller
{
    /**
     * Memastikan pengguna adalah Admin atau Kepala Sekolah aktif.
     */
    private function pengguna()
    {
        $user = auth('web')->user();

        abort_unless(
            $user &&
            $user->aktif &&
            in_array($user->role, ['admin', 'kepala_sekolah']),
            403
        );

        return $user;
    }

    /**
     * Mengambil sekolah yang terhubung dengan Kepala Sekolah aktif.
     */
    private function sekolahKepala($user)
    {
        return DB::table('kepalasekolah')
            ->where('iduser', $user->iduser)
            ->where('statusaktif', 1)
            ->value('idsekolah');
    }

    /**
     * Halaman daftar permintaan pelayanan.
     */
    public function index(Request $request)
    {
        $user = $this->pengguna();

        $query = DB::table('permintaanpelayanan')
            ->join(
                'sekolah',
                'permintaanpelayanan.idsekolah',
                '=',
                'sekolah.idsekolah'
            )
            ->leftJoin(
                'user',
                'permintaanpelayanan.iduserpemohon',
                '=',
                'user.iduser'
            )
            ->select(
                'permintaanpelayanan.*',
                'sekolah.namasekolah',
                'sekolah.npsn',
                'user.nama as namapemohon'
            );

        if ($user->role === 'kepala_sekolah') {
            $idSekolah = $this->sekolahKepala($user);

            abort_if(
                !$idSekolah,
                403,
                'Akun belum terhubung dengan sekolah aktif.'
            );

            $query->where(
                'permintaanpelayanan.idsekolah',
                $idSekolah
            );
        }

        if ($request->filled('status')) {
            $query->where(
                'permintaanpelayanan.statuspermintaan',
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
                );
            });
        }

        $permintaan = $query
            ->orderByDesc('permintaanpelayanan.idpermintaan')
            ->paginate(15)
            ->withQueryString();

        if ($user->role === 'admin') {
            return view(
                'admin.pelayanan.permintaan.index',
                compact('permintaan')
            );
        }

        return view(
            'kepala.permintaan.index',
            compact('permintaan')
        );
    }

    /**
     * Form pengajuan permintaan oleh Kepala Sekolah.
     */
    public function create()
    {
        $user = $this->pengguna();

        abort_unless($user->role === 'kepala_sekolah', 403);

        $idSekolah = $this->sekolahKepala($user);

        abort_if(
            !$idSekolah,
            403,
            'Akun belum terhubung dengan sekolah aktif.'
        );

        $sekolah = DB::table('sekolah')
            ->where('idsekolah', $idSekolah)
            ->first();

        abort_if(!$sekolah, 404, 'Data sekolah tidak ditemukan.');

        return view(
            'kepala.permintaan.create',
            compact('sekolah')
        );
    }

    /**
     * Menyimpan pengajuan permintaan pelayanan.
     */
    public function store(Request $request)
    {
        $user = $this->pengguna();

        abort_unless($user->role === 'kepala_sekolah', 403);

        $idSekolah = $this->sekolahKepala($user);

        abort_if(
            !$idSekolah,
            403,
            'Akun belum terhubung dengan sekolah aktif.'
        );

        $data = $request->validate([
            'jenispelayanan' => [
                'required',
                'string',
                'max:100',
            ],
            'judul' => [
                'required',
                'string',
                'max:180',
            ],
            'deskripsi' => [
                'required',
                'string',
                'max:5000',
            ],
            'prioritas' => [
                'required',
                Rule::in([
                    'rendah',
                    'normal',
                    'tinggi',
                    'mendesak',
                ]),
            ],
        ]);

        $idPermintaan = DB::transaction(function () use (
            $data,
            $user,
            $idSekolah,
            $request
        ) {
            $waktu = now();

            $nomor = 'SIM-' .
                $waktu->format('Ymd') .
                '-' .
                strtoupper(bin2hex(random_bytes(3)));

            $id = DB::table('permintaanpelayanan')->insertGetId([
                'idsekolah' => $idSekolah,
                'iduserpemohon' => $user->iduser,
                'nomorpermintaan' => $nomor,
                'jenispelayanan' => $data['jenispelayanan'],
                'judul' => $data['judul'],
                'deskripsi' => $data['deskripsi'],
                'prioritas' => $data['prioritas'],
                'statuspermintaan' => 'menunggu',
                'dibuatpada' => $waktu,
                'selesaipada' => null,
                'createdat' => $waktu,
                'updatedat' => $waktu,
            ]);

            DB::table('riwayatpelayanan')->insert([
                'idpermintaan' => $id,
                'iduser' => $user->iduser,
                'statuslama' => null,
                'statusbaru' => 'menunggu',
                'keterangan' => 'Kepala Sekolah mengajukan permintaan pelayanan.',
                'createdat' => $waktu,
            ]);

            DB::table('riwayataktivitas')->insert([
                'iduser' => $user->iduser,
                'aktivitas' => 'Mengajukan permintaan pelayanan',
                'tabelreferensi' => 'permintaanpelayanan',
                'idreferensi' => $id,
                'datasebelum' => null,
                'datasesudah' => json_encode($data),
                'ipaddress' => $request->ip(),
                'useragent' => substr(
                    (string) $request->userAgent(),
                    0,
                    255
                ),
                'createdat' => $waktu,
            ]);

            return $id;
        });

        return redirect()
            ->route('kepala.permintaan.index')
            ->with('success', 'Permintaan pelayanan berhasil dikirim.');
    }

    /**
     * Detail permintaan pelayanan.
     */
    public function show(int $id)
    {
        $user = $this->pengguna();

        $query = DB::table('permintaanpelayanan')
            ->join(
                'sekolah',
                'permintaanpelayanan.idsekolah',
                '=',
                'sekolah.idsekolah'
            )
            ->leftJoin(
                'user',
                'permintaanpelayanan.iduserpemohon',
                '=',
                'user.iduser'
            )
            ->where(
                'permintaanpelayanan.idpermintaan',
                $id
            )
            ->select(
                'permintaanpelayanan.*',
                'sekolah.namasekolah',
                'sekolah.npsn',
                'user.nama as namapemohon'
            );

        if ($user->role === 'kepala_sekolah') {
            $idSekolah = $this->sekolahKepala($user);

            abort_if(
                !$idSekolah,
                403,
                'Akun belum terhubung dengan sekolah aktif.'
            );

            $query->where(
                'permintaanpelayanan.idsekolah',
                $idSekolah
            );
        }

        $permintaan = $query->first();

        abort_if(
            !$permintaan,
            404,
            'Permintaan pelayanan tidak ditemukan.'
        );

        $riwayat = DB::table('riwayatpelayanan')
            ->leftJoin(
                'user',
                'riwayatpelayanan.iduser',
                '=',
                'user.iduser'
            )
            ->where(
                'riwayatpelayanan.idpermintaan',
                $id
            )
            ->select(
                'riwayatpelayanan.*',
                'user.nama as namauser'
            )
            ->orderByDesc('riwayatpelayanan.idriwayat')
            ->get();

        if ($user->role === 'admin') {
            return view(
                'admin.pelayanan.permintaan.show',
                compact('permintaan', 'riwayat')
            );
        }

        return view(
            'kepala.permintaan.show',
            compact('permintaan', 'riwayat')
        );
    }

    /**
     * Membatalkan permintaan yang masih menunggu.
     */
    public function batalkan(int $id)
    {
        $user = $this->pengguna();

        abort_unless($user->role === 'kepala_sekolah', 403);

        $idSekolah = $this->sekolahKepala($user);

        abort_if(
            !$idSekolah,
            403,
            'Akun belum terhubung dengan sekolah aktif.'
        );

        DB::transaction(function () use (
            $id,
            $idSekolah,
            $user
        ) {
            $permintaan = DB::table('permintaanpelayanan')
                ->where('idpermintaan', $id)
                ->where('idsekolah', $idSekolah)
                ->lockForUpdate()
                ->first();

            abort_if(
                !$permintaan,
                404,
                'Permintaan tidak ditemukan.'
            );

            abort_unless(
                $permintaan->statuspermintaan === 'menunggu',
                422,
                'Permintaan hanya dapat dibatalkan selama masih menunggu.'
            );

            $waktu = now();

            DB::table('permintaanpelayanan')
                ->where('idpermintaan', $id)
                ->update([
                    'statuspermintaan' => 'dibatalkan',
                    'updatedat' => $waktu,
                ]);

            DB::table('riwayatpelayanan')->insert([
                'idpermintaan' => $id,
                'iduser' => $user->iduser,
                'statuslama' => 'menunggu',
                'statusbaru' => 'dibatalkan',
                'keterangan' => 'Permintaan dibatalkan oleh Kepala Sekolah.',
                'createdat' => $waktu,
            ]);

            DB::table('riwayataktivitas')->insert([
                'iduser' => $user->iduser,
                'aktivitas' => 'Membatalkan permintaan pelayanan',
                'tabelreferensi' => 'permintaanpelayanan',
                'idreferensi' => $id,
                'datasebelum' => json_encode([
                    'statuspermintaan' => 'menunggu',
                ]),
                'datasesudah' => json_encode([
                    'statuspermintaan' => 'dibatalkan',
                ]),
                'ipaddress' => request()->ip(),
                'useragent' => substr(
                    (string) request()->userAgent(),
                    0,
                    255
                ),
                'createdat' => $waktu,
            ]);
        });

        return redirect()
            ->route('kepala.permintaan.index')
            ->with('success', 'Permintaan berhasil dibatalkan.');
    }
}
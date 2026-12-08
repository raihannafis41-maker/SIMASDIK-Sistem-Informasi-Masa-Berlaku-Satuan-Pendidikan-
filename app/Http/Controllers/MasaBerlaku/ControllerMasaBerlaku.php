<?php

namespace App\Http\Controllers\MasaBerlaku;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ControllerMasaBerlaku extends Controller
{
    /**
     * Memastikan pengguna memiliki hak akses.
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
                    'kepala_sekolah'
                ]),
            403,
            'Anda tidak memiliki akses ke halaman masa berlaku.'
        );

        return $user;
    }

    /**
     * Menentukan folder tampilan berdasarkan role.
     */
    private function halaman(string $halaman): string
    {
        $user = $this->pengguna();

        return match ($user->role) {
            'admin' => 'admin.masaberlaku.' . $halaman,
            'petugas' => 'petugas.masa-berlaku.' . $halaman,
            'kepala_sekolah' => 'kepala.masa-berlaku.' . $halaman,
            default => abort(403),
        };
    }

    /**
     * Mengambil ID sekolah milik Kepala Sekolah yang login.
     */
    private function sekolahKepala($user): int
    {
        $idsekolah = DB::table('kepalasekolah')
            ->where('iduser', $user->iduser)
            ->where('statusaktif', 1)
            ->value('idsekolah');

        abort_unless(
            $idsekolah,
            403,
            'Data sekolah Kepala Sekolah aktif tidak ditemukan.'
        );

        return (int) $idsekolah;
    }

    /**
     * Query sekolah beserta dokumennya.
     */
    private function queryDokumen()
    {
        $user = $this->pengguna();

        $query = DB::table('sekolah')
            ->leftJoin(
                'dokumensekolah',
                'sekolah.idsekolah',
                '=',
                'dokumensekolah.idsekolah'
            )
            ->leftJoin(
                'jenisdokumen',
                'dokumensekolah.idjenisdokumen',
                '=',
                'jenisdokumen.idjenisdokumen'
            )
            ->select(
                'sekolah.idsekolah',
                'sekolah.namasekolah',
                'sekolah.npsn',
                'sekolah.alamat',
                'sekolah.dibuatoleh',
                'dokumensekolah.*',
                'jenisdokumen.namadokumen'
            );

        // Petugas hanya melihat sekolah dalam cakupannya.
        if ($user->role === 'petugas') {
            $query->where('sekolah.dibuatoleh', $user->iduser);
        }

        // Kepala Sekolah hanya melihat sekolahnya sendiri.
        if ($user->role === 'kepala_sekolah') {
            $idsekolah = $this->sekolahKepala($user);

            $query->where('sekolah.idsekolah', $idsekolah);
        }

        // Admin melihat seluruh sekolah.
        return $query;
    }

    /**
     * Menghitung status masa berlaku dokumen.
     */
    private function statusMasaBerlaku($dokumen): array
    {
        // Sekolah belum mempunyai dokumen.
        if (empty($dokumen->iddokumen)) {
            return [
                'kode' => 'belum_ada_dokumen',
                'status' => 'Belum Ada Dokumen',
                'sisaHari' => null,
            ];
        }

        if ($dokumen->statusdokumen === 'digantikan') {
            return [
                'kode' => 'digantikan',
                'status' => 'Digantikan',
                'sisaHari' => null,
            ];
        }

        if ($dokumen->statusdokumen === 'tidak_berlaku') {
            return [
                'kode' => 'tidak_berlaku',
                'status' => 'Tidak Berlaku',
                'sisaHari' => null,
            ];
        }

        if ($dokumen->statusverifikasi !== 'terverifikasi') {
            return [
                'kode' => 'menunggu_verifikasi',
                'status' => 'Menunggu Verifikasi',
                'sisaHari' => null,
            ];
        }

        if (empty($dokumen->tanggalberakhir)) {
            return [
                'kode' => 'berlaku',
                'status' => 'Berlaku',
                'sisaHari' => null,
            ];
        }

        $hariIni = Carbon::today();

        $tanggalBerakhir = Carbon::parse(
            $dokumen->tanggalberakhir
        )->startOfDay();

        $sisaHari = (int) $hariIni->diffInDays(
            $tanggalBerakhir,
            false
        );

        if ($sisaHari < 0) {
            return [
                'kode' => 'kedaluwarsa',
                'status' => 'Kedaluwarsa',
                'sisaHari' => $sisaHari,
            ];
        }

        if ($sisaHari === 0) {
            return [
                'kode' => 'berakhir_hari_ini',
                'status' => 'Berakhir Hari Ini',
                'sisaHari' => 0,
            ];
        }

        if ($sisaHari <= 30) {
            return [
                'kode' => 'segera_berakhir',
                'status' => 'Segera Berakhir',
                'sisaHari' => $sisaHari,
            ];
        }

        return [
            'kode' => 'berlaku',
            'status' => 'Berlaku',
            'sisaHari' => $sisaHari,
        ];
    }

    /**
     * Halaman daftar masa berlaku.
     */
    public function index(Request $request)
    {
        $this->pengguna();

        $query = $this->queryDokumen();

        // Pencarian sekolah dan dokumen.
        if ($request->filled('cari')) {
            $cari = trim($request->cari);

            $query->where(function ($q) use ($cari) {
                $q->where('sekolah.namasekolah', 'like', "%{$cari}%")
                    ->orWhere('sekolah.npsn', 'like', "%{$cari}%")
                    ->orWhere('jenisdokumen.namadokumen', 'like', "%{$cari}%")
                    ->orWhere('dokumensekolah.nomordokumen', 'like', "%{$cari}%");
            });
        }

        // Filter status masa berlaku.
        $filter = $request->get('status', '');

        $statusValid = [
            'belum_ada_dokumen',
            'berlaku',
            'segera_berakhir',
            'berakhir_hari_ini',
            'kedaluwarsa',
            'menunggu_verifikasi',
            'digantikan',
            'tidak_berlaku',
        ];

        if (in_array($filter, $statusValid, true)) {
            if ($filter === 'belum_ada_dokumen') {
                $query->whereNull('dokumensekolah.iddokumen');
            } else {
                $semuaDokumenFilter = (clone $query)->get();

                $idDokumen = $semuaDokumenFilter
                    ->filter(function ($item) use ($filter) {
                        return !empty($item->iddokumen)
                            && $this->statusMasaBerlaku($item)['kode'] === $filter;
                    })
                    ->pluck('iddokumen')
                    ->all();

                $query->whereIn(
                    'dokumensekolah.iddokumen',
                    $idDokumen
                );
            }
        }

        // Dokumen dengan tanggal berakhir terdekat ditampilkan dahulu.
        $dataDokumen = $query
            ->orderByRaw('dokumensekolah.tanggalberakhir IS NULL ASC')
            ->orderBy('dokumensekolah.tanggalberakhir', 'asc')
            ->orderBy('sekolah.namasekolah', 'asc')
            ->paginate(10)
            ->withQueryString();

        // Tambahkan informasi status pada setiap baris.
        $dataDokumen->getCollection()->transform(function ($item) {
            $masa = $this->statusMasaBerlaku($item);

            // Nama properti untuk Blade Admin.
            $item->kodestatus = $masa['kode'];
            $item->statusmasaberlaku = $masa['status'];

            // Nama properti untuk tampilan lama.
            $item->kodemasa = $masa['kode'];
            $item->statusmasa = $masa['status'];

            $item->sisahari = $masa['sisaHari'];

            return $item;
        });

        // Statistik berdasarkan seluruh dokumen dalam kewenangan pengguna.
        $semuaDokumen = $this->queryDokumen()->get();

        $ringkasan = [
            'total' => 0,
            'belum_ada_dokumen' => 0,
            'berlaku' => 0,
            'segera_berakhir' => 0,
            'berakhir_hari_ini' => 0,
            'kedaluwarsa' => 0,
            'menunggu_verifikasi' => 0,
            'digantikan' => 0,
            'tidak_berlaku' => 0,
        ];

        foreach ($semuaDokumen as $item) {
            $kode = $this->statusMasaBerlaku($item)['kode'];

            if ($kode !== 'belum_ada_dokumen') {
                $ringkasan['total']++;
            }

            if (array_key_exists($kode, $ringkasan)) {
                $ringkasan[$kode]++;
            }
        }

        // Variabel dikirim sesuai kebutuhan setiap tampilan.
        return view($this->halaman('index'), [
            'dataDokumen' => $dataDokumen,
            'ringkasan' => $ringkasan,

            // Kompatibilitas dengan tampilan lama.
            'dokumen' => $dataDokumen,
            'statistik' => $ringkasan,

            'filter' => $filter,
            'cari' => $request->cari,
        ]);
    }

    /**
     * Detail masa berlaku dokumen.
     */
    public function show(int $iddokumen)
    {
        $this->pengguna();

        $dokumen = $this->queryDokumen()
            ->where('dokumensekolah.iddokumen', $iddokumen)
            ->whereNotNull('dokumensekolah.iddokumen')
            ->first();

        abort_if(
            !$dokumen,
            404,
            'Dokumen tidak ditemukan atau Anda tidak memiliki akses.'
        );

        $masaBerlaku = $this->statusMasaBerlaku($dokumen);

        return view($this->halaman('show'), [
            'dokumen' => $dokumen,
            'masaBerlaku' => $masaBerlaku,
        ]);
    }
}

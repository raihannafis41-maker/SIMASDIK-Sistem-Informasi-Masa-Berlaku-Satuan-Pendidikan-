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
                    'kepala_sekolah',
                ], true),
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
     * Mengambil ID sekolah milik Kepala Sekolah.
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
     * Query sekolah beserta seluruh dokumennya.
     *
     * Dokumen lama dan dokumen perpanjangan tetap ditampilkan
     * sebagai baris terpisah.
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
                'jenisdokumen.namadokumen as namadokumen'
            );

        // Petugas hanya melihat sekolah dalam cakupannya.
        if ($user->role === 'petugas') {
            $query->where(
                'sekolah.dibuatoleh',
                $user->iduser
            );
        }

        // Kepala Sekolah hanya melihat sekolahnya sendiri.
        if ($user->role === 'kepala_sekolah') {
            $query->where(
                'sekolah.idsekolah',
                $this->sekolahKepala($user)
            );
        }

        return $query;
    }

    /**
     * Menghitung status masa berlaku dokumen.
     *
     * Sisa hari hanya dihitung jika dokumen:
     * - Sudah terverifikasi.
     * - Berstatus aktif.
     * - Memiliki tanggal berakhir.
     */
    private function statusMasaBerlaku($dokumen): array
    {
        if (empty($dokumen->iddokumen)) {
            return [
                'kode' => 'belum_ada_dokumen',
                'status' => 'Belum Ada Dokumen',
                'sisaHari' => null,
            ];
        }

        $statusDokumen = strtolower(trim(
            (string) ($dokumen->statusdokumen ?? '')
        ));

        $statusVerifikasi = strtolower(trim(
            (string) ($dokumen->statusverifikasi ?? '')
        ));

        // Dokumen lama yang sudah digantikan.
        if ($statusDokumen === 'digantikan') {
            return [
                'kode' => 'digantikan',
                'status' => 'Digantikan',
                'sisaHari' => null,
            ];
        }

        // Dokumen yang tidak berlaku.
        if ($statusDokumen === 'tidak_berlaku') {
            return [
                'kode' => 'tidak_berlaku',
                'status' => 'Tidak Berlaku',
                'sisaHari' => null,
            ];
        }

        // Dokumen belum disetujui.
        if ($statusVerifikasi !== 'terverifikasi') {
            return [
                'kode' => 'menunggu_verifikasi',
                'status' => 'Menunggu Verifikasi',
                'sisaHari' => null,
            ];
        }

        // Dokumen terverifikasi tetapi tidak aktif.
        if ($statusDokumen !== 'aktif') {
            return [
                'kode' => 'tidak_berlaku',
                'status' => 'Tidak Berlaku',
                'sisaHari' => null,
            ];
        }

        // Tanggal berakhir belum tersedia.
        if (
            empty($dokumen->tanggalberakhir) ||
            $dokumen->tanggalberakhir === '0000-00-00'
        ) {
            return [
                'kode' => 'berlaku',
                'status' => 'Berlaku',
                'sisaHari' => null,
            ];
        }

        try {
            $hariIni = Carbon::today(config('app.timezone'));

            $tanggalBerakhir = Carbon::parse(
                $dokumen->tanggalberakhir,
                config('app.timezone')
            )->startOfDay();

            $sisaHari = (int) $hariIni->diffInDays(
                $tanggalBerakhir,
                false
            );
        } catch (\Throwable $e) {
            return [
                'kode' => 'berlaku',
                'status' => 'Berlaku',
                'sisaHari' => null,
            ];
        }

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
     * Memeriksa apakah dokumen sudah memiliki pengajuan perpanjangan.
     */
    private function sudahDiperpanjang(int $iddokumen): bool
    {
        return DB::table('dokumensekolah')
            ->where('iddokumensebelumnya', $iddokumen)
            ->exists();
    }

    /**
     * Memeriksa apakah WhatsApp sudah berhasil dikirim hari ini.
     */
    private function sudahKirimHariIni(int $iddokumen): bool
    {
        return DB::table('riwayatnotifikasi')
            ->where('iddokumen', $iddokumen)
            ->where('statuspengiriman', 'terkirim')
            ->whereDate(
                'waktudikirim',
                Carbon::today(config('app.timezone'))->toDateString()
            )
            ->exists();
    }

    /**
     * Halaman daftar masa berlaku.
     */
    public function index(Request $request)
    {
        $user = $this->pengguna();

        $query = $this->queryDokumen();

        // Pencarian sekolah dan dokumen.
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
                        'jenisdokumen.namadokumen',
                        'like',
                        "%{$cari}%"
                    )
                    ->orWhere(
                        'dokumensekolah.nomordokumen',
                        'like',
                        "%{$cari}%"
                    );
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

        // Urutkan berdasarkan tanggal berakhir terdekat.
        $dataDokumen = $query
            ->orderByRaw(
                'dokumensekolah.tanggalberakhir IS NULL ASC'
            )
            ->orderBy(
                'dokumensekolah.tanggalberakhir',
                'asc'
            )
            ->orderBy(
                'sekolah.namasekolah',
                'asc'
            )
            ->orderByDesc('dokumensekolah.iddokumen')
            ->paginate(10)
            ->withQueryString();

        // Tambahkan status dan sisa hari ke setiap dokumen.
        $dataDokumen->getCollection()->transform(function ($item) use ($user) {
            $masa = $this->statusMasaBerlaku($item);

            $item->kodestatus = $masa['kode'];
            $item->statusmasaberlaku = $masa['status'];
            $item->kodemasa = $masa['kode'];
            $item->statusmasa = $masa['status'];

            // Nilai ini digunakan oleh kolom Sisa Hari di Blade.
            $item->sisahari = $masa['sisaHari'];

            // Properti default untuk semua role.
            $item->sudahdiperpanjang = false;
            $item->sudahterkirimharini = false;
            $item->bolehkirimwa = false;

            // Pemeriksaan WhatsApp hanya untuk Petugas.
            if (
                $user->role === 'petugas' &&
                !empty($item->iddokumen)
            ) {
                $item->sudahdiperpanjang = $this->sudahDiperpanjang(
                    (int) $item->iddokumen
                );

                $item->sudahterkirimharini = $this->sudahKirimHariIni(
                    (int) $item->iddokumen
                );

                $statusBolehKirim = in_array($item->kodemasa, [
                    'segera_berakhir',
                    'berakhir_hari_ini',
                    'kedaluwarsa',
                ], true);

                $item->bolehkirimwa =
                    $statusBolehKirim
                    && !$item->sudahdiperpanjang
                    && !$item->sudahterkirimharini;
            }

            return $item;
        });

        // Statistik seluruh dokumen dalam kewenangan pengguna.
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
            ->where(
                'dokumensekolah.iddokumen',
                $iddokumen
            )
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

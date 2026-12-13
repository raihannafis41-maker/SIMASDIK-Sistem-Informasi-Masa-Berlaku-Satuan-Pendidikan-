<?php

namespace App\Http\Controllers\Laporan;

use App\Http\Controllers\Controller;
use App\Models\ModelSekolah;
use App\Models\ModelDokumenSekolah;
use App\Models\ModelPermintaanPelayanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Pagination\LengthAwarePaginator;
use Carbon\Carbon;

class ControllerLaporan extends Controller
{
    /**
     * Mengambil pengguna yang sedang login.
     */
    private function user()
    {
        $user = Auth::guard('web')->user();

        abort_unless(
            $user &&
                $user->aktif &&
                in_array($user->role, [
                    'admin',
                    'petugas',
                    'kepala_sekolah',
                ]),
            403,
            'Anda tidak memiliki akses ke laporan.'
        );

        return $user;
    }

    /**
     * Menentukan tampilan laporan berdasarkan role.
     */
    private function viewLaporan($user, string $jenisTampilan)
    {
        if ($user->role === 'petugas') {
            return 'petugas.laporan.' . $jenisTampilan;
        }

        return 'admin.laporan.' . $jenisTampilan;
    }

    /**
     * Query sekolah sesuai hak akses pengguna.
     */
    private function querySekolah()
    {
        $user = $this->user();

        $query = ModelSekolah::with([
            'jenisSekolah',
            'desa.kecamatan',
        ]);

        if ($user->role === 'petugas') {
            $query->where('dibuatoleh', $user->iduser);
        }

        if ($user->role === 'kepala_sekolah') {
            $query->whereHas('kepalaSekolah', function ($q) use ($user) {
                $q->where('iduser', $user->iduser)
                    ->where('statusaktif', 1);
            });
        }

        return $query;
    }

    /**
     * Query dokumen sesuai hak akses pengguna.
     */
    private function queryDokumen()
    {
        $user = $this->user();

        $query = ModelDokumenSekolah::with([
            'sekolah',
            'jenisDokumen',
        ]);

        if ($user->role === 'petugas') {
            $query->whereHas('sekolah', function ($q) use ($user) {
                $q->where('dibuatoleh', $user->iduser);
            });
        }

        if ($user->role === 'kepala_sekolah') {
            $query->whereHas('sekolah.kepalaSekolah', function ($q) use ($user) {
                $q->where('iduser', $user->iduser)
                    ->where('statusaktif', 1);
            });
        }

        return $query;
    }

    /**
     * Menghitung status masa berlaku dokumen.
     */
    private function statusMasaBerlaku($dokumen): array
    {
        if ($dokumen->statusdokumen === 'digantikan') {
            return [
                'kode' => 'digantikan',
                'label' => 'Digantikan',
            ];
        }

        if ($dokumen->statusdokumen === 'tidak_berlaku') {
            return [
                'kode' => 'tidak_berlaku',
                'label' => 'Tidak Berlaku',
            ];
        }

        if ($dokumen->statusverifikasi !== 'terverifikasi') {
            return [
                'kode' => 'menunggu_verifikasi',
                'label' => 'Menunggu Verifikasi',
            ];
        }

        if (!$dokumen->tanggalberakhir) {
            return [
                'kode' => 'berlaku',
                'label' => 'Berlaku',
            ];
        }

        $sisaHari = Carbon::today()->diffInDays(
            Carbon::parse($dokumen->tanggalberakhir)->startOfDay(),
            false
        );

        if ($sisaHari < 0) {
            return [
                'kode' => 'kedaluwarsa',
                'label' => 'Kedaluwarsa',
            ];
        }

        if ($sisaHari === 0) {
            return [
                'kode' => 'berakhir_hari_ini',
                'label' => 'Berakhir Hari Ini',
            ];
        }

        if ($sisaHari <= 30) {
            return [
                'kode' => 'segera_berakhir',
                'label' => 'Segera Berakhir',
            ];
        }

        return [
            'kode' => 'berlaku',
            'label' => 'Berlaku',
        ];
    }

    /**
     * Memeriksa periode tanggal.
     */
    private function filterTanggal($query, Request $request, string $kolom)
    {
        if ($request->filled('tanggalmulai')) {
            $query->whereDate(
                $kolom,
                '>=',
                $request->tanggalmulai
            );
        }

        if ($request->filled('tanggalakhir')) {
            $query->whereDate(
                $kolom,
                '<=',
                $request->tanggalakhir
            );
        }

        return $query;
    }

    /**
     * Membuat pagination untuk hasil laporan.
     */
    private function pagination($data, Request $request)
    {
        $perHalaman = 20;
        $halaman = LengthAwarePaginator::resolveCurrentPage();

        return new LengthAwarePaginator(
            $data->forPage($halaman, $perHalaman)->values(),
            $data->count(),
            $perHalaman,
            $halaman,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );
    }

    /**
     * Halaman utama laporan.
     */
    public function index(Request $request)
    {
        $user = $this->user();

        $jenis = $request->get('jenis', 'sekolah');

        $data = collect();
        $kolom = [];
        $ringkasan = [];

        /*
        |--------------------------------------------------------------------------
        | LAPORAN DATA SEKOLAH
        |--------------------------------------------------------------------------
        */
        if ($jenis === 'sekolah') {
            $query = $this->querySekolah();

            $this->filterTanggal($query, $request, 'createdat');

            $sekolah = $query
                ->orderBy('namasekolah')
                ->get();

            $data = $sekolah->map(function ($item) {
                return [
                    'namasekolah' => $item->namasekolah,
                    'npsn' => $item->npsn,
                    'jenis' => $item->jenisSekolah->namajenis
                        ?? $item->jenisSekolah->namasekolah
                        ?? '-',
                    'statuspendataan' => $item->statuspendataan ?? '-',
                    'statusoperasional' => $item->statusoperasional ?? '-',
                    'createdat' => $item->createdat
                        ? Carbon::parse($item->createdat)->format('d-m-Y')
                        : '-',
                ];
            });

            $kolom = [
                'namasekolah' => 'Nama Sekolah',
                'npsn' => 'NPSN',
                'jenis' => 'Jenis Sekolah',
                'statuspendataan' => 'Status Pendataan',
                'statusoperasional' => 'Status Operasional',
                'createdat' => 'Tanggal Pendataan',
            ];

            $ringkasan = [
                'total_sekolah' => $sekolah->count(),
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | LAPORAN DATA DOKUMEN
        |--------------------------------------------------------------------------
        */ elseif ($jenis === 'dokumen') {
            $query = $this->queryDokumen();

            if ($request->filled('statusverifikasi')) {
                $query->where(
                    'statusverifikasi',
                    $request->statusverifikasi
                );
            }

            if ($request->filled('statusdokumen')) {
                $query->where(
                    'statusdokumen',
                    $request->statusdokumen
                );
            }

            if ($request->filled('idjenisdokumen')) {
                $query->where(
                    'idjenisdokumen',
                    $request->idjenisdokumen
                );
            }

            $this->filterTanggal($query, $request, 'tanggalterbit');

            $dokumen = $query
                ->orderByDesc('iddokumen')
                ->get();

            $data = $dokumen->map(function ($item) {
                return [
                    'namasekolah' => $item->sekolah->namasekolah ?? '-',
                    'npsn' => $item->sekolah->npsn ?? '-',
                    'namadokumen' => $item->jenisDokumen->namadokumen ?? '-',
                    'nomordokumen' => $item->nomordokumen ?? '-',
                    'tanggalterbit' => $item->tanggalterbit
                        ? Carbon::parse($item->tanggalterbit)->format('d-m-Y')
                        : '-',
                    'tanggalberakhir' => $item->tanggalberakhir
                        ? Carbon::parse($item->tanggalberakhir)->format('d-m-Y')
                        : '-',
                    'statusverifikasi' => $item->statusverifikasi ?? '-',
                    'statusdokumen' => $item->statusdokumen ?? '-',
                ];
            });

            $kolom = [
                'namasekolah' => 'Nama Sekolah',
                'npsn' => 'NPSN',
                'namadokumen' => 'Jenis Dokumen',
                'nomordokumen' => 'Nomor Dokumen',
                'tanggalterbit' => 'Tanggal Terbit',
                'tanggalberakhir' => 'Tanggal Berakhir',
                'statusverifikasi' => 'Status Verifikasi',
                'statusdokumen' => 'Status Dokumen',
            ];

            $ringkasan = [
                'total_dokumen' => $dokumen->count(),
                'terverifikasi' => $dokumen
                    ->where('statusverifikasi', 'terverifikasi')
                    ->count(),
                'menunggu_verifikasi' => $dokumen
                    ->where('statusverifikasi', '!=', 'terverifikasi')
                    ->count(),
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | LAPORAN MONITORING MASA BERLAKU
        |--------------------------------------------------------------------------
        */ elseif ($jenis === 'masaberlaku') {
            $query = $this->queryDokumen()
                ->where('statusverifikasi', 'terverifikasi')
                ->where('statusdokumen', 'aktif');

            $this->filterTanggal($query, $request, 'tanggalberakhir');

            $semuaDokumen = $query
                ->orderBy('tanggalberakhir')
                ->get();

            $hasil = $semuaDokumen->map(function ($item) {
                $masa = $this->statusMasaBerlaku($item);

                return [
                    'namasekolah' => $item->sekolah->namasekolah ?? '-',
                    'npsn' => $item->sekolah->npsn ?? '-',
                    'namadokumen' => $item->jenisDokumen->namadokumen ?? '-',
                    'nomordokumen' => $item->nomordokumen ?? '-',
                    'tanggalberakhir' => $item->tanggalberakhir
                        ? Carbon::parse($item->tanggalberakhir)->format('d-m-Y')
                        : '-',
                    'statusmasa' => $masa['label'],
                ];
            });

            if ($request->filled('statusmasa')) {
                $hasil = $hasil->filter(function ($item) use ($request) {
                    $status = match ($item['statusmasa']) {
                        'Berlaku' => 'berlaku',
                        'Segera Berakhir' => 'segera_berakhir',
                        'Berakhir Hari Ini' => 'berakhir_hari_ini',
                        'Kedaluwarsa' => 'kedaluwarsa',
                        default => '',
                    };

                    return $status === $request->statusmasa;
                })->values();
            }

            $data = $hasil;

            $kolom = [
                'namasekolah' => 'Nama Sekolah',
                'npsn' => 'NPSN',
                'namadokumen' => 'Jenis Dokumen',
                'nomordokumen' => 'Nomor Dokumen',
                'tanggalberakhir' => 'Tanggal Berakhir',
                'statusmasa' => 'Status Masa Berlaku',
            ];

            $ringkasan = [
                'total_dokumen' => $hasil->count(),
                'berlaku' => $hasil->where('statusmasa', 'Berlaku')->count(),
                'segera_berakhir' => $hasil->where('statusmasa', 'Segera Berakhir')->count(),
                'berakhir_hari_ini' => $hasil->where('statusmasa', 'Berakhir Hari Ini')->count(),
                'kedaluwarsa' => $hasil->where('statusmasa', 'Kedaluwarsa')->count(),
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | LAPORAN DATA PELAYANAN
        |--------------------------------------------------------------------------
        */ elseif ($jenis === 'pelayanan') {
            $query = ModelPermintaanPelayanan::with([
                'sekolah',
                'pemohon',
            ]);

            if ($user->role === 'petugas') {
                $query->whereHas('pelayananPetugas', function ($q) use ($user) {
                    $q->where('iduser', $user->iduser);
                });
            }

            if ($user->role === 'kepala_sekolah') {
                $query->where('iduserpemohon', $user->iduser);
            }

            if ($request->filled('statuspermintaan')) {
                $query->where(
                    'statuspermintaan',
                    $request->statuspermintaan
                );
            }

            if ($request->filled('jenispelayanan')) {
                $query->where(
                    'jenispelayanan',
                    $request->jenispelayanan
                );
            }

            $this->filterTanggal($query, $request, 'dibuatpada');

            $pelayanan = $query
                ->orderByDesc('idpermintaan')
                ->get();

            $data = $pelayanan->map(function ($item) {
                return [
                    'namasekolah' => $item->sekolah->namasekolah ?? '-',
                    'npsn' => $item->sekolah->npsn ?? '-',
                    'jenispelayanan' => $item->jenispelayanan ?? '-',
                    'pemohon' => $item->pemohon->nama ?? '-',
                    'statuspermintaan' => $item->statuspermintaan ?? '-',
                    'tanggal' => $item->dibuatpada
                        ? Carbon::parse($item->dibuatpada)->format('d-m-Y')
                        : '-',
                ];
            });

            $kolom = [
                'namasekolah' => 'Nama Sekolah',
                'npsn' => 'NPSN',
                'jenispelayanan' => 'Jenis Pelayanan',
                'pemohon' => 'Pemohon',
                'statuspermintaan' => 'Status Permintaan',
                'tanggal' => 'Tanggal Permintaan',
            ];

            $ringkasan = [
                'total_pelayanan' => $pelayanan->count(),
            ];
        } else {
            abort(404, 'Jenis laporan tidak ditemukan.');
        }

        $dataLaporan = $this->pagination($data, $request);

        // Tampilan dibedakan berdasarkan role pengguna.
        return view(
            $this->viewLaporan($user, 'index'),
            compact(
                'dataLaporan',
                'kolom',
                'ringkasan'
            )
        );
    }

    /**
     * Cetak laporan berdasarkan role pengguna.
     */
    public function cetak(Request $request)
    {
        $user = $this->user();

        $jenis = $request->query('jenis', 'sekolah');

        $tanggalmulai = $request->query('tanggalmulai');
        $tanggalakhir = $request->query('tanggalakhir');

        $request->merge([
            'jenis' => $jenis,
            'tanggalmulai' => $tanggalmulai,
            'tanggalakhir' => $tanggalakhir,
        ]);

        $request->validate([
            'jenis' => 'required|in:sekolah,dokumen,masaberlaku,pelayanan',
            'tanggalmulai' => 'nullable|date',
            'tanggalakhir' => 'nullable|date|after_or_equal:tanggalmulai',
        ]);

        // Ambil data laporan menggunakan filter dan hak akses yang sama.
        $data = $this->index($request);

        $viewData = $data->getData();

        // Tampilan cetak juga dibedakan berdasarkan role.
        return view(
            $this->viewLaporan($user, 'cetak'),
            (array) $viewData
        );
    }
}

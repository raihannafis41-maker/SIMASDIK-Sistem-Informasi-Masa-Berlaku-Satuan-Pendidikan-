<?php

namespace App\Http\Controllers\Lokasi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

class ControllerLokasi extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Pemeriksaan Hak Akses Petugas
    |--------------------------------------------------------------------------
    */

    private function petugas()
    {
        $user = auth('web')->user();

        abort_unless(
            $user && $user->role === 'petugas' && $user->aktif,
            403,
            'Akses hanya untuk Petugas aktif.'
        );

        return $user;
    }

    /*
    |--------------------------------------------------------------------------
    | Mengambil Data Sekolah
    |--------------------------------------------------------------------------
    */

    private function sekolahPetugas(int $id)
    {
        // Petugas dapat mengakses lokasi semua sekolah.
        return DB::table('sekolah')
            ->where('idsekolah', $id)
            ->first();
    }

    /*
    |--------------------------------------------------------------------------
    | Mengambil Batas Wilayah Kabupaten Aceh Tamiang dari BIG
    |--------------------------------------------------------------------------
    */

    private function batasAcehTamiang(): array
    {
        return Cache::remember(
            'simasdik.batas.aceh.tamiang.v2',
            now()->addHours(24),
            function () {
                $url = 'https://geoservices.big.go.id/rbi/rest/services/BATASWILAYAH/BATAS_KABKOTA_AR/MapServer/0/query';

                $response = Http::timeout(40)
                    ->acceptJson()
                    ->get($url, [
                        'where' => "WADMKK='Aceh Tamiang' AND WADMPR='Aceh'",
                        'outFields' => 'NAMOBJ,WADMKK,WADMPR',
                        'returnGeometry' => 'true',
                        'outSR' => 4326,
                        'f' => 'geojson',
                    ]);

                if (!$response->successful()) {
                    throw new \RuntimeException(
                        'Layanan batas wilayah BIG gagal diakses. HTTP ' .
                            $response->status()
                    );
                }

                $json = $response->json();

                if (isset($json['error'])) {
                    throw new \RuntimeException(
                        'BIG mengembalikan kesalahan: ' .
                            ($json['error']['message'] ?? 'Kesalahan tidak diketahui.')
                    );
                }

                $features = $json['features'] ?? [];

                $feature = collect($features)->first(function ($item) {
                    $properties = $item['properties'] ?? [];

                    $namaKabupaten = strtolower(
                        (string) ($properties['WADMKK'] ?? '')
                    );

                    $namaProvinsi = strtolower(
                        (string) ($properties['WADMPR'] ?? '')
                    );

                    return str_contains($namaKabupaten, 'aceh tamiang')
                        && str_contains($namaProvinsi, 'aceh');
                });

                // Jika nama atribut tidak tersedia, gunakan fitur pertama.
                $geometry = $feature['geometry']
                    ?? ($features[0]['geometry'] ?? null);

                if (
                    !$geometry ||
                    !in_array(
                        $geometry['type'] ?? '',
                        ['Polygon', 'MultiPolygon'],
                        true
                    ) ||
                    empty($geometry['coordinates'])
                ) {
                    throw new \RuntimeException(
                        'Polygon Kabupaten Aceh Tamiang tidak ditemukan atau tidak valid.'
                    );
                }

                return $geometry;
            }
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Memeriksa Apakah Titik Berada pada Garis Polygon
    |--------------------------------------------------------------------------
    */

    private function titikPadaGaris(
        float $longitude,
        float $latitude,
        array $a,
        array $b
    ): bool {
        $ax = (float) $a[0];
        $ay = (float) $a[1];
        $bx = (float) $b[0];
        $by = (float) $b[1];

        $cross = (
            ($longitude - $ax) * ($by - $ay)
        ) - (
            ($latitude - $ay) * ($bx - $ax)
        );

        if (abs($cross) > 0.0000001) {
            return false;
        }

        return $longitude >= min($ax, $bx) - 0.0000001
            && $longitude <= max($ax, $bx) + 0.0000001
            && $latitude >= min($ay, $by) - 0.0000001
            && $latitude <= max($ay, $by) + 0.0000001;
    }

    /*
    |--------------------------------------------------------------------------
    | Memeriksa Titik di Dalam Satu Ring Polygon
    |--------------------------------------------------------------------------
    */

    private function titikDalamRing(
        float $longitude,
        float $latitude,
        array $ring
    ): bool {
        $inside = false;
        $jumlah = count($ring);

        if ($jumlah < 3) {
            return false;
        }

        for ($i = 0, $j = $jumlah - 1; $i < $jumlah; $j = $i++) {
            $a = $ring[$j];
            $b = $ring[$i];

            if (
                $this->titikPadaGaris(
                    $longitude,
                    $latitude,
                    $a,
                    $b
                )
            ) {
                return true;
            }

            $xi = (float) $a[0];
            $yi = (float) $a[1];
            $xj = (float) $b[0];
            $yj = (float) $b[1];

            if (
                (($yi > $latitude) !== ($yj > $latitude)) &&
                (
                    $longitude <
                    (($xj - $xi) * ($latitude - $yi) / ($yj - $yi)) + $xi
                )
            ) {
                $inside = !$inside;
            }
        }

        return $inside;
    }

    /*
    |--------------------------------------------------------------------------
    | Memeriksa Titik di Dalam Polygon
    |--------------------------------------------------------------------------
    */

    private function titikDalamPolygon(
        float $longitude,
        float $latitude,
        array $rings
    ): bool {
        if (empty($rings[0])) {
            return false;
        }

        if (!$this->titikDalamRing($longitude, $latitude, $rings[0])) {
            return false;
        }

        // Ring berikutnya merupakan area yang dikecualikan.
        for ($i = 1; $i < count($rings); $i++) {
            if (
                $this->titikDalamRing(
                    $longitude,
                    $latitude,
                    $rings[$i]
                )
            ) {
                return false;
            }
        }

        return true;
    }

    /*
    |--------------------------------------------------------------------------
    | Validasi Koordinat Kabupaten Aceh Tamiang
    |--------------------------------------------------------------------------
    */

    private function lokasiDalamAcehTamiang(
        float $latitude,
        float $longitude
    ): bool {
        $geometry = $this->batasAcehTamiang();

        $type = $geometry['type'];
        $coordinates = $geometry['coordinates'];

        if ($type === 'Polygon') {
            return $this->titikDalamPolygon(
                $longitude,
                $latitude,
                $coordinates
            );
        }

        if ($type === 'MultiPolygon') {
            foreach ($coordinates as $polygon) {
                if (
                    $this->titikDalamPolygon(
                        $longitude,
                        $latitude,
                        $polygon
                    )
                ) {
                    return true;
                }
            }
        }

        return false;
    }

    /*
    |--------------------------------------------------------------------------
    | Membaca Input Koordinat Google Maps
    |--------------------------------------------------------------------------
    |
    | Contoh:
    | 4.292690176051997, 98.06126925951898
    |
    */

    private function bacaKoordinat(string $input): ?array
    {
        $pola = '/^\s*(-?\d+(?:\.\d+)?)\s*[,;]\s*(-?\d+(?:\.\d+)?)\s*$/';

        if (!preg_match($pola, $input, $matches)) {
            return null;
        }

        $latitude = (float) $matches[1];
        $longitude = (float) $matches[2];

        if (
            $latitude < -90 ||
            $latitude > 90 ||
            $longitude < -180 ||
            $longitude > 180
        ) {
            throw ValidationException::withMessages([
                'alamatdicari' => 'Format koordinat tidak valid. Periksa kembali latitude dan longitude.',
            ]);
        }

        return [
            'latitude' => $latitude,
            'longitude' => $longitude,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Halaman Utama Verifikasi Lokasi Petugas
    |--------------------------------------------------------------------------
    */

    public function index(int $id)
    {
        $this->petugas();

        $sekolah = $this->sekolahPetugas($id);

        abort_if(
            !$sekolah,
            404,
            'Data sekolah tidak ditemukan.'
        );

        $riwayatLokasi = DB::table('verifikasilokasi')
            ->leftJoin(
                'user',
                'verifikasilokasi.iduser',
                '=',
                'user.iduser'
            )
            ->where('verifikasilokasi.idsekolah', $id)
            ->select(
                'verifikasilokasi.*',
                'user.nama as namapetugas'
            )
            ->orderByDesc('verifikasilokasi.idverifikasi')
            ->get();

        return view(
            'petugas.lokasi.index',
            compact('sekolah', 'riwayatLokasi')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Pencarian Lokasi Sekolah
    |--------------------------------------------------------------------------
    */

    public function cari(Request $request, int $id)
    {
        $this->petugas();

        $sekolah = $this->sekolahPetugas($id);

        abort_if(
            !$sekolah,
            404,
            'Data sekolah tidak ditemukan.'
        );

        $request->validate([
            'alamatdicari' => [
                'required',
                'string',
                'min:5',
                'max:255',
            ],
        ]);

        $alamat = trim($request->alamatdicari);

        /*
         * Ambil polygon terlebih dahulu.
         * Jika gagal, pencarian dihentikan.
         */

        try {
            $this->batasAcehTamiang();
        } catch (\Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Validasi batas wilayah sedang tidak tersedia. Lokasi belum dapat diproses. Silakan coba kembali.'
                );
        }

        /*
         * CARA 1:
         * Petugas memasukkan koordinat Google Maps secara langsung.
         */

        try {
            $koordinat = $this->bacaKoordinat($alamat);

            if ($koordinat !== null) {
                $latitude = $koordinat['latitude'];
                $longitude = $koordinat['longitude'];

                $dalamWilayah = $this->lokasiDalamAcehTamiang(
                    $latitude,
                    $longitude
                );

                if (!$dalamWilayah) {
                    session()->forget(
                        'simasdik.kandidatlokasi.' . $id
                    );

                    return back()
                        ->withInput()
                        ->with(
                            'error',
                            'Koordinat ditolak karena berada di luar wilayah Kabupaten Aceh Tamiang.'
                        );
                }

                $hasil = [
                    [
                        'placeid' => null,
                        'nama' => 'Koordinat Google Maps: ' .
                            $latitude . ', ' . $longitude,
                        'latitude' => (string) $latitude,
                        'longitude' => (string) $longitude,
                        'sumberpeta' => 'Koordinat Google Maps',
                        'jenis' => 'koordinat',
                    ],
                ];

                session([
                    'simasdik.kandidatlokasi.' . $id => $hasil,
                ]);

                return view(
                    'petugas.lokasi.hasil',
                    compact('sekolah', 'hasil', 'alamat')
                );
            }
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Koordinat tidak dapat diperiksa karena layanan batas wilayah bermasalah.'
                );
        }

        /*
         * CARA 2:
         * Petugas mencari menggunakan nama atau alamat sekolah.
         */

        if (!str_contains(strtolower($alamat), 'aceh tamiang')) {
            $alamat .= ', Kabupaten Aceh Tamiang, Aceh, Indonesia';
        } elseif (!str_contains(strtolower($alamat), 'indonesia')) {
            $alamat .= ', Indonesia';
        }

        try {
            $response = Http::timeout(20)
                ->withHeaders([
                    'User-Agent' => 'SIMASDIK/1.0 (school-location-verification)',
                    'Accept-Language' => 'id',
                ])
                ->get(
                    'https://nominatim.openstreetmap.org/search',
                    [
                        'q' => $alamat,
                        'format' => 'jsonv2',
                        'addressdetails' => 1,
                        'limit' => 10,
                        'countrycodes' => 'id',
                    ]
                );

            if (!$response->successful()) {
                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'Layanan pencarian lokasi sedang tidak tersedia. Silakan coba kembali.'
                    );
            }

            $dataNominatim = $response->json();

            if (!is_array($dataNominatim) || empty($dataNominatim)) {
                session()->forget(
                    'simasdik.kandidatlokasi.' . $id
                );

                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'Alamat tidak ditemukan oleh layanan pencarian. Coba gunakan alamat yang lebih lengkap atau masukkan koordinat Google Maps.'
                    );
            }

            $hasil = collect($dataNominatim)
                ->filter(function ($item) {
                    return isset($item['lat'], $item['lon'])
                        && is_numeric($item['lat'])
                        && is_numeric($item['lon']);
                })
                ->filter(function ($item) {
                    try {
                        return $this->lokasiDalamAcehTamiang(
                            (float) $item['lat'],
                            (float) $item['lon']
                        );
                    } catch (\Throwable $e) {
                        report($e);

                        return false;
                    }
                })
                ->map(function ($item) {
                    return [
                        'placeid' => $item['place_id'] ?? null,
                        'nama' => $item['display_name'] ?? '',
                        'latitude' => (string) $item['lat'],
                        'longitude' => (string) $item['lon'],
                        'sumberpeta' => 'OpenStreetMap Nominatim',
                        'jenis' => $item['type'] ?? null,
                    ];
                })
                ->values()
                ->all();

            if (empty($hasil)) {
                session()->forget(
                    'simasdik.kandidatlokasi.' . $id
                );

                return back()
                    ->withInput()
                    ->with(
                        'error',
                        'Hasil pencarian ditemukan atau diperiksa, tetapi tidak ada titik yang lolos validasi batas Kabupaten Aceh Tamiang. Coba masukkan koordinat Google Maps.'
                    );
            }

            session([
                'simasdik.kandidatlokasi.' . $id => $hasil,
            ]);

            return view(
                'petugas.lokasi.hasil',
                compact('sekolah', 'hasil', 'alamat')
            );
        } catch (\Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Terjadi gangguan saat mencari atau memeriksa lokasi. Lokasi belum dapat diproses. Silakan coba kembali.'
                );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Konfirmasi dan Verifikasi Lokasi Sekolah
    |--------------------------------------------------------------------------
    */

    public function konfirmasi(Request $request, int $id)
    {
        $user = $this->petugas();

        $sekolah = $this->sekolahPetugas($id);

        abort_if(
            !$sekolah,
            404,
            'Data sekolah tidak ditemukan.'
        );

        $request->validate([
            'indekskandidat' => [
                'required',
                'integer',
                'min:0',
                'max:9',
            ],
            'alamatdicari' => [
                'required',
                'string',
                'max:255',
            ],
            'catatan' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        $kandidat = session(
            'simasdik.kandidatlokasi.' . $id,
            []
        );

        $pilihan = $kandidat[$request->integer('indekskandidat')] ?? null;

        if (!$pilihan) {
            throw ValidationException::withMessages([
                'indekskandidat' =>
                'Kandidat lokasi tidak ditemukan. Silakan lakukan pencarian kembali.',
            ]);
        }

        $latitude = (float) $pilihan['latitude'];
        $longitude = (float) $pilihan['longitude'];

        $sumberPeta = $pilihan['sumberpeta']
            ?? 'OpenStreetMap Nominatim';

        /*
         * Validasi ulang saat konfirmasi.
         * Tidak hanya mengandalkan hasil pencarian.
         */

        try {
            $dalamWilayah = $this->lokasiDalamAcehTamiang(
                $latitude,
                $longitude
            );
        } catch (\Throwable $e) {
            report($e);

            return back()
                ->with(
                    'error',
                    'Batas wilayah tidak dapat diperiksa. Lokasi tidak disimpan. Silakan coba kembali.'
                );
        }

        if (!$dalamWilayah) {
            session()->forget(
                'simasdik.kandidatlokasi.' . $id
            );

            throw ValidationException::withMessages([
                'indekskandidat' =>
                'Lokasi ditolak karena berada di luar wilayah Kabupaten Aceh Tamiang. Data lokasi tidak disimpan.',
            ]);
        }

        /*
         * Simpan lokasi dan langsung verifikasi oleh Petugas.
         */

        DB::transaction(function () use (
            $id,
            $user,
            $sekolah,
            $pilihan,
            $request,
            $latitude,
            $longitude,
            $sumberPeta
        ) {
            DB::table('sekolah')
                ->where('idsekolah', $id)
                ->update([
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                    'placeid' => $pilihan['placeid'] ?? null,
                    'sumberlokasi' => $sumberPeta,
                    'statuslokasi' => 'terverifikasi',
                    'updatedat' => now(),
                ]);

            DB::table('verifikasilokasi')->insert([
                'idsekolah' => $id,
                'iduser' => $user->iduser,
                'alamatdicari' => $request->alamatdicari,
                'latitudeditemukan' => $latitude,
                'longitudeditemukan' => $longitude,
                'sumberpeta' => $sumberPeta,
                'placeid' => $pilihan['placeid'] ?? null,
                'hasilverifikasi' => 'sesuai',
                'catatan' => $request->catatan,
                'tanggalverifikasi' => now(),
                'createdat' => now(),
                'updatedat' => now(),
            ]);

            DB::table('riwayataktivitas')->insert([
                'iduser' => $user->iduser,
                'aktivitas' => 'Memverifikasi dan menyimpan lokasi sekolah',
                'tabelreferensi' => 'sekolah',
                'idreferensi' => $id,
                'datasebelum' => json_encode([
                    'latitude' => $sekolah->latitude,
                    'longitude' => $sekolah->longitude,
                    'statuslokasi' => $sekolah->statuslokasi,
                ]),
                'datasesudah' => json_encode([
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                    'statuslokasi' => 'terverifikasi',
                ]),
                'ipaddress' => $request->ip(),
                'useragent' => substr(
                    (string) $request->userAgent(),
                    0,
                    255
                ),
                'createdat' => now(),
            ]);
        });

        session()->forget(
            'simasdik.kandidatlokasi.' . $id
        );

        return redirect()
            ->route('petugas.lokasi.index', $id)
            ->with(
                'success',
                'Lokasi sekolah berhasil disimpan dan diverifikasi oleh Petugas.'
            );
    }
}

<?php

namespace App\Http\Controllers\Lokasi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ControllerVerifikasiLokasi extends Controller
{
    // ======================================================
    // PEMERIKSAAN HAK AKSES
    // ======================================================

    private function admin()
    {
        $user = auth('web')->user();

        abort_unless(
            $user && $user->role === 'admin' && $user->aktif,
            403,
            'Akses hanya untuk Admin aktif.'
        );

        return $user;
    }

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

    // ======================================================
    // VERIFIKASI LOKASI ADMIN
    // ======================================================

    public function index(Request $request)
    {
        $this->admin();

        $query = DB::table('verifikasilokasi')
            ->join(
                'sekolah',
                'verifikasilokasi.idsekolah',
                '=',
                'sekolah.idsekolah'
            )
            ->leftJoin(
                'user',
                'verifikasilokasi.iduser',
                '=',
                'user.iduser'
            )
            ->select(
                'verifikasilokasi.*',
                'sekolah.namasekolah',
                'sekolah.npsn',
                'sekolah.statuslokasi',
                'user.nama as namapemeriksa'
            );

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('sekolah.namasekolah', 'like', "%{$cari}%")
                    ->orWhere('sekolah.npsn', 'like', "%{$cari}%")
                    ->orWhere('verifikasilokasi.alamatdicari', 'like', "%{$cari}%");
            });
        }

        if ($request->filled('hasilverifikasi')) {
            $query->where(
                'verifikasilokasi.hasilverifikasi',
                $request->hasilverifikasi
            );
        }

        $verifikasiLokasi = $query
            ->orderByDesc('verifikasilokasi.idverifikasi')
            ->paginate(15)
            ->withQueryString();

        return view(
            'admin.lokasi.verifikasi.index',
            compact('verifikasiLokasi')
        );
    }

    public function show(int $id)
    {
        $this->admin();

        $verifikasi = DB::table('verifikasilokasi')
            ->join(
                'sekolah',
                'verifikasilokasi.idsekolah',
                '=',
                'sekolah.idsekolah'
            )
            ->leftJoin(
                'user',
                'verifikasilokasi.iduser',
                '=',
                'user.iduser'
            )
            ->where('verifikasilokasi.idverifikasi', $id)
            ->select(
                'verifikasilokasi.*',
                'sekolah.namasekolah',
                'sekolah.npsn',
                'sekolah.alamat',
                'sekolah.latitude',
                'sekolah.longitude',
                'sekolah.statuslokasi',
                'user.nama as namapemeriksa'
            )
            ->first();

        abort_if(!$verifikasi, 404, 'Data verifikasi lokasi tidak ditemukan.');

        return view(
            'admin.lokasi.verifikasi.show',
            compact('verifikasi')
        );
    }

    public function update(Request $request, int $id)
    {
        $admin = $this->admin();

        $data = $request->validate([
            'hasilverifikasi' => [
                'required',
                Rule::in(['sesuai', 'tidak_sesuai', 'perlu_pemeriksaan']),
            ],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($id, $admin, $data, $request) {
            $verifikasi = DB::table('verifikasilokasi')
                ->where('idverifikasi', $id)
                ->lockForUpdate()
                ->first();

            abort_if(!$verifikasi, 404, 'Data verifikasi lokasi tidak ditemukan.');

            $sekolah = DB::table('sekolah')
                ->where('idsekolah', $verifikasi->idsekolah)
                ->lockForUpdate()
                ->first();

            abort_if(!$sekolah, 404, 'Data sekolah tidak ditemukan.');

            $hasil = $data['hasilverifikasi'];

            $statusLokasi = match ($hasil) {
                'sesuai' => 'terverifikasi',
                'tidak_sesuai' => 'perlu_perbaikan',
                default => 'belum_diverifikasi',
            };

            DB::table('verifikasilokasi')
                ->where('idverifikasi', $id)
                ->update([
                    'iduser' => $admin->iduser,
                    'hasilverifikasi' => $hasil,
                    'catatan' => $data['catatan'] ?? null,
                    'tanggalverifikasi' => now(),
                    'updatedat' => now(),
                ]);

            DB::table('sekolah')
                ->where('idsekolah', $sekolah->idsekolah)
                ->update([
                    'statuslokasi' => $statusLokasi,
                    'updatedat' => now(),
                ]);

            DB::table('riwayataktivitas')->insert([
                'iduser' => $admin->iduser,
                'aktivitas' => match ($hasil) {
                    'sesuai' => 'Memverifikasi lokasi sekolah',
                    'tidak_sesuai' => 'Meminta perbaikan lokasi sekolah',
                    default => 'Meminta pemeriksaan ulang lokasi sekolah',
                },
                'tabelreferensi' => 'sekolah',
                'idreferensi' => $sekolah->idsekolah,
                'datasebelum' => json_encode([
                    'statuslokasi' => $sekolah->statuslokasi,
                ]),
                'datasesudah' => json_encode([
                    'statuslokasi' => $statusLokasi,
                    'hasilverifikasi' => $hasil,
                    'catatan' => $data['catatan'] ?? null,
                ]),
                'ipaddress' => $request->ip(),
                'useragent' => substr((string) $request->userAgent(), 0, 255),
                'createdat' => now(),
            ]);
        });

        return redirect()
            ->route('admin.lokasi.index')
            ->with('success', 'Hasil verifikasi lokasi berhasil disimpan.');
    }

    // ======================================================
    // VERIFIKASI LOKASI LANGSUNG OLEH PETUGAS
    // ======================================================

    public function indexPetugas(Request $request)
    {
        $petugas = $this->petugas();

        $query = DB::table('verifikasilokasi')
            ->join(
                'sekolah',
                'verifikasilokasi.idsekolah',
                '=',
                'sekolah.idsekolah'
            )
            ->leftJoin(
                'user',
                'verifikasilokasi.iduser',
                '=',
                'user.iduser'
            )
            ->where('sekolah.dibuatoleh', $petugas->iduser)
            ->select(
                'verifikasilokasi.*',
                'sekolah.namasekolah',
                'sekolah.npsn',
                'sekolah.alamat',
                'sekolah.latitude',
                'sekolah.longitude',
                'sekolah.statuslokasi',
                'user.nama as namapemeriksa'
            );

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('sekolah.namasekolah', 'like', "%{$cari}%")
                    ->orWhere('sekolah.npsn', 'like', "%{$cari}%")
                    ->orWhere('verifikasilokasi.alamatdicari', 'like', "%{$cari}%");
            });
        }

        if ($request->filled('hasilverifikasi')) {
            $query->where(
                'verifikasilokasi.hasilverifikasi',
                $request->hasilverifikasi
            );
        }

        $verifikasiLokasi = $query
            ->orderByDesc('verifikasilokasi.idverifikasi')
            ->paginate(15)
            ->withQueryString();

        return view(
            'petugas.lokasi.verifikasi.index',
            compact('verifikasiLokasi')
        );
    }

    public function showPetugas(int $id)
    {
        $petugas = $this->petugas();

        $verifikasi = DB::table('verifikasilokasi')
            ->join(
                'sekolah',
                'verifikasilokasi.idsekolah',
                '=',
                'sekolah.idsekolah'
            )
            ->leftJoin(
                'user',
                'verifikasilokasi.iduser',
                '=',
                'user.iduser'
            )
            ->where('verifikasilokasi.idverifikasi', $id)
            ->where('sekolah.dibuatoleh', $petugas->iduser)
            ->select(
                'verifikasilokasi.*',
                'sekolah.namasekolah',
                'sekolah.npsn',
                'sekolah.alamat',
                'sekolah.latitude',
                'sekolah.longitude',
                'sekolah.placeid',
                'sekolah.statuslokasi',
                'user.nama as namapemeriksa'
            )
            ->first();

        abort_if(!$verifikasi, 404, 'Data verifikasi lokasi tidak ditemukan.');

        return view(
            'petugas.lokasi.verifikasi.show',
            compact('verifikasi')
        );
    }

    public function updatePetugas(Request $request, int $id)
    {
        $petugas = $this->petugas();

        $data = $request->validate([
            'hasilverifikasi' => [
                'required',
                Rule::in(['sesuai', 'tidak_sesuai']),
            ],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($id, $petugas, $data, $request) {
            $verifikasi = DB::table('verifikasilokasi')
                ->where('idverifikasi', $id)
                ->lockForUpdate()
                ->first();

            abort_if(!$verifikasi, 404, 'Data verifikasi lokasi tidak ditemukan.');

            $sekolah = DB::table('sekolah')
                ->where('idsekolah', $verifikasi->idsekolah)
                ->where('dibuatoleh', $petugas->iduser)
                ->lockForUpdate()
                ->first();

            abort_if(!$sekolah, 404, 'Sekolah tidak ditemukan atau bukan milik Petugas ini.');

            abort_if(
                $sekolah->latitude === null || $sekolah->longitude === null,
                422,
                'Lokasi sekolah belum memiliki koordinat. Cari dan konfirmasi lokasi terlebih dahulu.'
            );

            $hasil = $data['hasilverifikasi'];

            $statusLokasi = $hasil === 'sesuai'
                ? 'terverifikasi'
                : 'perlu_perbaikan';

            DB::table('verifikasilokasi')
                ->where('idverifikasi', $id)
                ->update([
                    'iduser' => $petugas->iduser,
                    'hasilverifikasi' => $hasil,
                    'catatan' => $data['catatan'] ?? null,
                    'tanggalverifikasi' => now(),
                    'updatedat' => now(),
                ]);

            DB::table('sekolah')
                ->where('idsekolah', $sekolah->idsekolah)
                ->update([
                    'statuslokasi' => $statusLokasi,
                    'updatedat' => now(),
                ]);

            DB::table('riwayataktivitas')->insert([
                'iduser' => $petugas->iduser,
                'aktivitas' => $hasil === 'sesuai'
                    ? 'Memverifikasi lokasi sekolah secara langsung'
                    : 'Menyatakan lokasi sekolah tidak sesuai dan perlu perbaikan',
                'tabelreferensi' => 'sekolah',
                'idreferensi' => $sekolah->idsekolah,
                'datasebelum' => json_encode([
                    'statuslokasi' => $sekolah->statuslokasi,
                ]),
                'datasesudah' => json_encode([
                    'statuslokasi' => $statusLokasi,
                    'hasilverifikasi' => $hasil,
                    'catatan' => $data['catatan'] ?? null,
                ]),
                'ipaddress' => $request->ip(),
                'useragent' => substr((string) $request->userAgent(), 0, 255),
                'createdat' => now(),
            ]);
        });

        return redirect()
            ->route('petugas.verifikasi-lokasi.index')
            ->with('success', 'Verifikasi lokasi berhasil disimpan.');
    }
}

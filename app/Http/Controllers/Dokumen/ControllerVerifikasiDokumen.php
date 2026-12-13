<?php

namespace App\Http\Controllers\Dokumen;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ControllerVerifikasiDokumen extends Controller
{
    /**
     * Memeriksa pengguna yang sedang login.
     */
    private function pengguna()
    {
        $user = auth('web')->user();

        abort_unless(
            $user && $user->aktif &&
                in_array($user->role, ['admin', 'petugas']),
            403
        );

        return $user;
    }

    /**
     * Memastikan dokumen termasuk sekolah milik Petugas.
     */
    private function periksaAksesSekolah($user, int $idsekolah): void
    {
        if ($user->role === 'petugas') {
            $akses = DB::table('sekolah')
                ->where('idsekolah', $idsekolah)
                ->where('dibuatoleh', $user->iduser)
                ->exists();

            abort_unless($akses, 403, 'Anda tidak memiliki akses ke dokumen sekolah ini.');
        }
    }

    /**
     * Daftar seluruh dokumen untuk Admin.
     */
    public function daftar(Request $request)
    {
        $user = $this->pengguna();

        abort_unless($user->role === 'admin', 403);

        $query = DB::table('dokumensekolah')
            ->join('sekolah', 'dokumensekolah.idsekolah', '=', 'sekolah.idsekolah')
            ->join('jenisdokumen', 'dokumensekolah.idjenisdokumen', '=', 'jenisdokumen.idjenisdokumen')
            ->select(
                'dokumensekolah.*',
                'sekolah.namasekolah',
                'sekolah.npsn',
                'jenisdokumen.namadokumen'
            );

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('sekolah.namasekolah', 'like', "%{$cari}%")
                    ->orWhere('sekolah.npsn', 'like', "%{$cari}%")
                    ->orWhere('dokumensekolah.nomordokumen', 'like', "%{$cari}%")
                    ->orWhere('jenisdokumen.namadokumen', 'like', "%{$cari}%");
            });
        }

        if ($request->filled('statusverifikasi')) {
            $query->where('dokumensekolah.statusverifikasi', $request->statusverifikasi);
        }

        $dokumen = $query
            ->orderByDesc('dokumensekolah.iddokumen')
            ->paginate(15)
            ->withQueryString();

        return view('admin.dokumen.index', compact('dokumen'));
    }

    /**
     * Daftar dokumen untuk Admin dan Petugas.
     */
    public function index(Request $request)
    {
        $user = $this->pengguna();

        $query = DB::table('dokumensekolah')
            ->join('sekolah', 'dokumensekolah.idsekolah', '=', 'sekolah.idsekolah')
            ->join('jenisdokumen', 'dokumensekolah.idjenisdokumen', '=', 'jenisdokumen.idjenisdokumen')
            ->select(
                'dokumensekolah.*',
                'sekolah.namasekolah',
                'sekolah.npsn',
                'jenisdokumen.namadokumen'
            );

        if ($user->role === 'petugas') {
            $query->where('sekolah.dibuatoleh', $user->iduser);
        }

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('sekolah.namasekolah', 'like', "%{$cari}%")
                    ->orWhere('sekolah.npsn', 'like', "%{$cari}%")
                    ->orWhere('dokumensekolah.nomordokumen', 'like', "%{$cari}%")
                    ->orWhere('jenisdokumen.namadokumen', 'like', "%{$cari}%");
            });
        }

        if ($request->filled('statusverifikasi')) {
            $query->where(
                'dokumensekolah.statusverifikasi',
                $request->statusverifikasi
            );
        } else {
            $query->where('dokumensekolah.statusverifikasi', 'menunggu');
        }

        $dokumen = $query
            ->orderByDesc('dokumensekolah.iddokumen')
            ->paginate(15)
            ->withQueryString();

        $view = $user->role === 'admin'
            ? 'admin.dokumen.verifikasi.index'
            : 'petugas.dokumen.verifikasi.index';

        return view($view, compact('dokumen'));
    }

    /**
     * Detail dokumen.
     */
    public function show(int $id)
    {
        $user = $this->pengguna();

        $dokumen = DB::table('dokumensekolah')
            ->join('sekolah', 'dokumensekolah.idsekolah', '=', 'sekolah.idsekolah')
            ->join('jenisdokumen', 'dokumensekolah.idjenisdokumen', '=', 'jenisdokumen.idjenisdokumen')
            ->leftJoin('user', 'dokumensekolah.diverifikasioleh', '=', 'user.iduser')
            ->where('dokumensekolah.iddokumen', $id)
            ->select(
                'dokumensekolah.*',
                'sekolah.namasekolah',
                'sekolah.npsn',
                'jenisdokumen.namadokumen',
                'user.nama as namaverifikator'
            )
            ->first();

        abort_if(!$dokumen, 404, 'Dokumen tidak ditemukan.');

        $this->periksaAksesSekolah($user, $dokumen->idsekolah);

        $view = $user->role === 'admin'
            ? 'admin.dokumen.verifikasi.show'
            : 'petugas.dokumen.verifikasi.show';

        return view($view, compact('dokumen'));
    }

    /**
     * Download dokumen.
     */
    public function download(int $id)
    {
        $user = $this->pengguna();

        $dokumen = DB::table('dokumensekolah')
            ->where('iddokumen', $id)
            ->first();

        abort_if(!$dokumen, 404, 'Dokumen tidak ditemukan.');

        $this->periksaAksesSekolah($user, $dokumen->idsekolah);

        abort_unless(
            $dokumen->filedokumen &&
                Storage::disk('local')->exists($dokumen->filedokumen),
            404,
            'File dokumen tidak ditemukan.'
        );

        return Storage::disk('local')->download(
            $dokumen->filedokumen,
            'dokumen-' . $dokumen->iddokumen
        );
    }

    /**
     * Memproses verifikasi dokumen.
     */
    public function update(Request $request, int $id)
    {
        $user = $this->pengguna();

        $data = $request->validate([
            'statusverifikasi' => [
                'required',
                Rule::in(['terverifikasi', 'ditolak', 'perlu_perbaikan']),
            ],
            'catatan' => [
                Rule::requiredIf(
                    in_array($request->statusverifikasi, ['ditolak', 'perlu_perbaikan'])
                ),
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        DB::transaction(function () use ($id, $user, $data, $request) {
            $dokumen = DB::table('dokumensekolah')
                ->where('iddokumen', $id)
                ->lockForUpdate()
                ->first();

            abort_if(!$dokumen, 404, 'Dokumen tidak ditemukan.');

            $this->periksaAksesSekolah($user, $dokumen->idsekolah);

            if ($dokumen->statusverifikasi !== 'menunggu') {
                abort(422, 'Dokumen ini sudah pernah diproses.');
            }

            $statusBaru = $data['statusverifikasi'];

            DB::table('dokumensekolah')
                ->where('iddokumen', $id)
                ->update([
                    'diverifikasioleh' => $user->iduser,
                    'statusverifikasi' => $statusBaru,
                    'diverifikasipada' => now(),
                    'catatan' => $data['catatan'] ?? null,
                    'updatedat' => now(),
                ]);

            if ($statusBaru === 'terverifikasi' && $dokumen->iddokumensebelumnya) {
                DB::table('dokumensekolah')
                    ->where('iddokumen', $dokumen->iddokumensebelumnya)
                    ->where('idsekolah', $dokumen->idsekolah)
                    ->update([
                        'statusdokumen' => 'digantikan',
                        'updatedat' => now(),
                    ]);
            }

            DB::table('riwayatstatusdokumen')->insert([
                'iddokumen' => $id,
                'iduser' => $user->iduser,
                'statuslama' => $dokumen->statusverifikasi,
                'statusbaru' => $statusBaru,
                'keterangan' => $data['catatan'] ?? 'Status verifikasi dokumen diperbarui.',
                'createdat' => now(),
            ]);

            DB::table('riwayataktivitas')->insert([
                'iduser' => $user->iduser,
                'aktivitas' => 'Memproses verifikasi dokumen sekolah',
                'tabelreferensi' => 'dokumensekolah',
                'idreferensi' => $id,
                'datasebelum' => json_encode([
                    'statusverifikasi' => $dokumen->statusverifikasi,
                ]),
                'datasesudah' => json_encode([
                    'statusverifikasi' => $statusBaru,
                    'catatan' => $data['catatan'] ?? null,
                ]),
                'ipaddress' => $request->ip(),
                'useragent' => substr((string) $request->userAgent(), 0, 255),
                'createdat' => now(),
            ]);
        });

        $route = $user->role === 'admin'
            ? 'admin.dokumen.verifikasi.index'
            : 'petugas.dokumen.index';

        return redirect()
            ->route($route)
            ->with('success', 'Verifikasi dokumen berhasil disimpan.');
    }
}

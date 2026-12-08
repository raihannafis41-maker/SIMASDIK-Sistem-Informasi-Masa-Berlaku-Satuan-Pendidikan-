<?php

namespace App\Http\Controllers\Dokumen;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ControllerVerifikasiDokumen extends Controller
{
    private function admin()
    {
        $user = auth('web')->user();

        abort_unless($user && $user->role === 'admin' && $user->aktif, 403);

        return $user;
    }

    /**
     * Daftar seluruh dokumen sekolah untuk Admin.
     * Menggunakan View bersama admin.dokumen.index.
     */
    public function daftar(Request $request)
    {
        $this->admin();

        $query = DB::table('dokumensekolah')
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
            $query->where(
                'dokumensekolah.statusverifikasi',
                $request->statusverifikasi
            );
        }

        $dokumen = $query
            ->orderByDesc('dokumensekolah.iddokumen')
            ->paginate(15)
            ->withQueryString();

        return view('admin.dokumen.index', compact('dokumen'));
    }

    /**
     * Daftar dokumen yang menunggu atau sudah diproses untuk verifikasi.
     */
    public function index(Request $request)
    {
        $this->admin();

        $query = DB::table('dokumensekolah')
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

        return view('admin.dokumen.verifikasi.index', compact('dokumen'));
    }

    public function show(int $id)
    {
        $this->admin();

        $dokumen = DB::table('dokumensekolah')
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
                'dokumensekolah.diverifikasioleh',
                '=',
                'user.iduser'
            )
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

        return view('admin.dokumen.verifikasi.show', compact('dokumen'));
    }

    public function download(int $id)
    {
        $this->admin();

        $dokumen = DB::table('dokumensekolah')
            ->where('iddokumen', $id)
            ->first();

        abort_if(!$dokumen, 404, 'Dokumen tidak ditemukan.');

        abort_unless(
            \Illuminate\Support\Facades\Storage::disk('local')
                ->exists($dokumen->filedokumen),
            404,
            'File dokumen tidak ditemukan.'
        );

        return \Illuminate\Support\Facades\Storage::disk('local')->download(
            $dokumen->filedokumen,
            'dokumen-' . $dokumen->iddokumen
        );
    }

    public function update(Request $request, int $id)
    {
        $admin = $this->admin();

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

        DB::transaction(function () use ($id, $admin, $data, $request) {
            $dokumen = DB::table('dokumensekolah')
                ->where('iddokumen', $id)
                ->lockForUpdate()
                ->first();

            abort_if(!$dokumen, 404, 'Dokumen tidak ditemukan.');

            if ($dokumen->statusverifikasi !== 'menunggu') {
                abort(422, 'Dokumen ini sudah pernah diproses.');
            }

            $statusBaru = $data['statusverifikasi'];

            DB::table('dokumensekolah')
                ->where('iddokumen', $id)
                ->update([
                    'diverifikasioleh' => $admin->iduser,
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
                'iduser' => $admin->iduser,
                'statuslama' => $dokumen->statusverifikasi,
                'statusbaru' => $statusBaru,
                'keterangan' => $data['catatan'] ?? 'Status verifikasi dokumen diperbarui.',
                'createdat' => now(),
            ]);

            DB::table('riwayataktivitas')->insert([
                'iduser' => $admin->iduser,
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

        return redirect()
            ->route('admin.dokumen.verifikasi.index')
            ->with('success', 'Verifikasi dokumen berhasil disimpan.');
    }
}

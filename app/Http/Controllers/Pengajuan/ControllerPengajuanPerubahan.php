<?php

namespace App\Http\Controllers\Pengajuan;

use App\Http\Controllers\Controller;
use App\Models\ModelSekolah;
use App\Models\ModelPengajuanPerubahanSekolah;
use App\Models\ModelRiwayatAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ControllerPengajuanPerubahan extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | PENGGUNA LOGIN
    |--------------------------------------------------------------------------
    */

    private function user()
    {
        $user = Auth::guard('web')->user();

        abort_unless($user && $user->aktif, 403, 'Akun tidak aktif.');

        return $user;
    }

    /*
    |--------------------------------------------------------------------------
    | DATA SEKOLAH KEPALA SEKOLAH
    |--------------------------------------------------------------------------
    */

    private function sekolahKepala()
    {
        $user = $this->user();

        abort_unless(
            $user->role === 'kepala_sekolah',
            403,
            'Akses hanya untuk Kepala Sekolah.'
        );

        $kepala = DB::table('kepalasekolah')
            ->where('iduser', $user->iduser)
            ->where('statusaktif', 1)
            ->where(function ($query) {
                $query->whereNull('tanggalselesai')
                    ->orWhereDate(
                        'tanggalselesai',
                        '>=',
                        now()->toDateString()
                    );
            })
            ->first();

        abort_unless(
            $kepala,
            403,
            'Data Kepala Sekolah aktif tidak ditemukan.'
        );

        return ModelSekolah::where(
            'idsekolah',
            $kepala->idsekolah
        )->firstOrFail();
    }

    /*
    |--------------------------------------------------------------------------
    | DATA SEKOLAH PETUGAS
    |--------------------------------------------------------------------------
    */

    private function sekolahPetugas(Request $request)
    {
        $user = $this->user();

        abort_unless(
            $user->role === 'petugas',
            403,
            'Akses hanya untuk Petugas.'
        );

        $query = ModelSekolah::where(
            'dibuatoleh',
            $user->iduser
        );

        if ($request->filled('idsekolah')) {
            $query->where(
                'idsekolah',
                $request->idsekolah
            );
        }

        $jumlah = (clone $query)->count();

        abort_unless(
            $jumlah > 0,
            404,
            'Data sekolah yang dikelola tidak ditemukan.'
        );

        abort_if(
            $jumlah > 1 && !$request->filled('idsekolah'),
            422,
            'Pilih sekolah terlebih dahulu untuk membuat pengajuan.'
        );

        return $query->firstOrFail();
    }

    /*
    |--------------------------------------------------------------------------
    | MENCATAT AKTIVITAS
    |--------------------------------------------------------------------------
    */

    private function catatAktivitas(
        string $aktivitas,
        string $tabel,
        int $idreferensi,
        ?array $sebelum = null,
        ?array $sesudah = null
    ): void {
        $user = $this->user();

        ModelRiwayatAktivitas::create([
            'iduser' => $user->iduser,
            'aktivitas' => $aktivitas,
            'tabelreferensi' => $tabel,
            'idreferensi' => $idreferensi,
            'datasebelum' => $sebelum,
            'datasesudah' => $sesudah,
            'ipaddress' => request()->ip(),
            'useragent' => request()->userAgent(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | QUERY PENGAJUAN BERDASARKAN HAK AKSES
    |--------------------------------------------------------------------------
    */

    private function queryPengajuan()
    {
        $user = $this->user();

        $query = ModelPengajuanPerubahanSekolah::with([
            'sekolah',
            'pengaju',
            'verifikator',
        ]);

        if ($user->role === 'petugas') {
            $query->where('iduser', $user->iduser);
        }

        if ($user->role === 'kepala_sekolah') {
            $sekolah = $this->sekolahKepala();

            $query->where(
                'idsekolah',
                $sekolah->idsekolah
            );
        }

        return $query;
    }

    /*
    |--------------------------------------------------------------------------
    | DAFTAR PENGAJUAN
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $user = $this->user();

        abort_unless(
            in_array($user->role, [
                'admin',
                'petugas',
                'kepala_sekolah',
            ]),
            403,
            'Anda tidak memiliki akses.'
        );

        $query = $this->queryPengajuan();

        if ($request->filled('status')) {
            $query->where(
                'statuspengajuan',
                $request->status
            );
        }

        if (
            $request->filled('sekolah') &&
            $user->role === 'admin'
        ) {
            $query->whereHas('sekolah', function ($q) use ($request) {
                $q->where(
                    'namasekolah',
                    'like',
                    '%' . $request->sekolah . '%'
                );
            });
        }

        $pengajuan = $query
            ->latest('idpengajuan')
            ->paginate(10)
            ->withQueryString();

        if ($user->role === 'kepala_sekolah') {
            return view(
                'kepala.pengajuan.index',
                compact('pengajuan')
            );
        }

        if ($user->role === 'petugas') {
            return view(
                'petugas.pengajuan.index',
                compact('pengajuan')
            );
        }

        return view(
            'admin.pengajuan.index',
            compact('pengajuan')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | FORM PENGAJUAN PERUBAHAN
    |--------------------------------------------------------------------------
    */

    public function create(Request $request)
    {
        $user = $this->user();

        if ($user->role === 'kepala_sekolah') {
            $sekolah = $this->sekolahKepala();

            return view(
                'kepala.pengajuan.create',
                compact('sekolah')
            );
        }

        if ($user->role === 'petugas') {
            $sekolah = $this->sekolahPetugas($request);

            return view(
                'petugas.pengajuan.create',
                compact('sekolah')
            );
        }

        abort(403, 'Admin tidak dapat membuat pengajuan perubahan.');
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN PENGAJUAN PERUBAHAN
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $user = $this->user();

        abort_unless(
            in_array($user->role, ['petugas', 'kepala_sekolah']),
            403,
            'Anda tidak memiliki akses untuk membuat pengajuan.'
        );

        if ($user->role === 'kepala_sekolah') {
            $sekolah = $this->sekolahKepala();
        } else {
            $sekolah = $this->sekolahPetugas($request);
        }

        $validated = $request->validate([
            'idsekolah' => [
                'required',
                'integer',
            ],
            'jenisperubahan' => [
                'required',
                'string',
                'max:100',
            ],
            'datausulan' => [
                'required',
                'array',
                'min:1',
            ],
            'datausulan.*' => [
                'nullable',
                'string',
                'max:5000',
            ],
            'catatan' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        abort_unless(
            (int) $validated['idsekolah'] === (int) $sekolah->idsekolah,
            403,
            'Anda tidak memiliki akses untuk mengajukan perubahan sekolah tersebut.'
        );

        $kolomDiizinkan = [
            'idjenis',
            'iddesa',
            'npsn',
            'namasekolah',
            'statussekolah',
            'tahunberdiri',
            'penyelenggara',
            'alamat',
            'rt',
            'rw',
            'kodepos',
            'latitude',
            'longitude',
            'statusoperasional',
        ];

        $dataUsulan = array_intersect_key(
            $validated['datausulan'],
            array_flip($kolomDiizinkan)
        );

        if (empty($dataUsulan)) {
            return back()
                ->withInput()
                ->withErrors([
                    'datausulan' => 'Tidak ada data perubahan yang valid.',
                ]);
        }

        $dataSebelum = $sekolah->only($kolomDiizinkan);

        $pengajuan = DB::transaction(function () use (
            $sekolah,
            $user,
            $validated,
            $dataSebelum,
            $dataUsulan
        ) {
            return ModelPengajuanPerubahanSekolah::create([
                'idsekolah' => $sekolah->idsekolah,
                'iduser' => $user->iduser,
                'jenisperubahan' => $validated['jenisperubahan'],
                'datasebelum' => $dataSebelum,
                'datausulan' => $dataUsulan,
                'statuspengajuan' => 'menunggu',
                'catatan' => $validated['catatan'] ?? null,
            ]);
        });

        $this->catatAktivitas(
            'Mengajukan perubahan data sekolah',
            'pengajuanperubahansekolah',
            $pengajuan->idpengajuan,
            null,
            $pengajuan->toArray()
        );

        if ($user->role === 'kepala_sekolah') {
            return redirect()
                ->route('kepala.pengajuan.index')
                ->with(
                    'success',
                    'Pengajuan perubahan berhasil dikirim dan menunggu verifikasi Admin.'
                );
        }

        return redirect()
            ->route('petugas.pengajuan.index')
            ->with(
                'success',
                'Pengajuan perubahan berhasil dikirim.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | DETAIL PENGAJUAN
    |--------------------------------------------------------------------------
    */

    public function show($id)
    {
        $user = $this->user();

        abort_unless(
            in_array($user->role, [
                'admin',
                'petugas',
                'kepala_sekolah',
            ]),
            403
        );

        $pengajuan = $this->queryPengajuan()
            ->where('idpengajuan', $id)
            ->firstOrFail();

        if ($user->role === 'kepala_sekolah') {
            return view(
                'kepala.pengajuan.show',
                compact('pengajuan')
            );
        }

        if ($user->role === 'petugas') {
            return view(
                'petugas.pengajuan.show',
                compact('pengajuan')
            );
        }

        return view(
            'admin.pengajuan.show',
            compact('pengajuan')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | VERIFIKASI PENGAJUAN OLEH ADMIN
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, $id)
    {
        $user = $this->user();

        abort_unless(
            $user->role === 'admin',
            403,
            'Hanya Admin yang dapat memproses pengajuan.'
        );

        $validated = $request->validate([
            'statuspengajuan' => [
                'required',
                Rule::in([
                    'disetujui',
                    'ditolak',
                    'perlu_perbaikan',
                ]),
            ],
            'catatan' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        DB::transaction(function () use (
            $id,
            $validated,
            $user
        ) {
            $pengajuan = ModelPengajuanPerubahanSekolah::with('sekolah')
                ->lockForUpdate()
                ->findOrFail($id);

            if ($pengajuan->statuspengajuan !== 'menunggu') {
                abort(422, 'Pengajuan ini sudah diproses.');
            }

            $sebelum = $pengajuan->toArray();

            if ($validated['statuspengajuan'] === 'disetujui') {
                $kolomDiizinkan = [
                    'idjenis',
                    'iddesa',
                    'npsn',
                    'namasekolah',
                    'statussekolah',
                    'tahunberdiri',
                    'penyelenggara',
                    'alamat',
                    'rt',
                    'rw',
                    'kodepos',
                    'latitude',
                    'longitude',
                    'statusoperasional',
                ];

                $dataUsulan = $pengajuan->datausulan ?? [];

                $perubahan = array_intersect_key(
                    $dataUsulan,
                    array_flip($kolomDiizinkan)
                );

                if (!empty($perubahan)) {
                    $pengajuan->sekolah->update($perubahan);
                }
            }

            $pengajuan->update([
                'statuspengajuan' => $validated['statuspengajuan'],
                'diverifikasioleh' => $user->iduser,
                'catatan' => $validated['catatan'] ?? null,
                'diverifikasipada' => now(),
            ]);

            $this->catatAktivitas(
                'Memproses pengajuan perubahan sekolah: ' .
                    $validated['statuspengajuan'],
                'pengajuanperubahansekolah',
                $pengajuan->idpengajuan,
                $sebelum,
                $pengajuan->fresh()->toArray()
            );
        });

        return redirect()
            ->route('admin.pengajuan.index')
            ->with(
                'success',
                'Pengajuan perubahan berhasil diproses.'
            );
    }
}

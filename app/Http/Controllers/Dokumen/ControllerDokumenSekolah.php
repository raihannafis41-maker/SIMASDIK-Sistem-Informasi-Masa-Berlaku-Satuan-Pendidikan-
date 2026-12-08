<?php

namespace App\Http\Controllers\Dokumen;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ControllerDokumenSekolah extends Controller
{
    /**
     * Memastikan pengguna adalah Admin, Petugas,
     * atau Kepala Sekolah aktif.
     */
    private function pengguna()
    {
        $user = auth('web')->user();

        abort_unless(
            $user &&
            in_array($user->role, ['admin', 'petugas', 'kepala_sekolah']) &&
            $user->aktif,
            403,
            'Akses tidak diizinkan.'
        );

        return $user;
    }

    /**
     * Mengambil data sekolah sesuai hak akses.
     */
    private function sekolahPengguna($user)
    {
        $query = DB::table('sekolah');

        if ($user->role === 'petugas') {
            $query->where('dibuatoleh', $user->iduser);
        } elseif ($user->role === 'kepala_sekolah') {
            $query->join(
                'kepalasekolah',
                'sekolah.idsekolah',
                '=',
                'kepalasekolah.idsekolah'
            )
            ->where('kepalasekolah.iduser', $user->iduser)
            ->where('kepalasekolah.statusaktif', 1)
            ->select('sekolah.*');
        }

        return $query;
    }

    /**
     * Memastikan sekolah termasuk kewenangan pengguna.
     */
    private function pastikanSekolah($user, int $idsekolah)
    {
        $sekolah = $this->sekolahPengguna($user)
            ->where('sekolah.idsekolah', $idsekolah)
            ->first();

        abort_if(
            !$sekolah,
            404,
            'Sekolah tidak ditemukan atau bukan kewenangan Anda.'
        );

        return $sekolah;
    }

    /**
     * Query daftar dokumen.
     */
    private function queryDokumen($user)
    {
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
            ->leftJoin(
                'user',
                'dokumensekolah.diverifikasioleh',
                '=',
                'user.iduser'
            )
            ->select(
                'dokumensekolah.*',
                'sekolah.namasekolah',
                'sekolah.npsn',
                'jenisdokumen.namadokumen',
                'user.nama as namaverifikator'
            );

        if ($user->role === 'petugas') {
            $query->where('sekolah.dibuatoleh', $user->iduser);
        } elseif ($user->role === 'kepala_sekolah') {
            $query->join(
                'kepalasekolah',
                'sekolah.idsekolah',
                '=',
                'kepalasekolah.idsekolah'
            )
            ->where('kepalasekolah.iduser', $user->iduser)
            ->where('kepalasekolah.statusaktif', 1);
        }

        return $query;
    }

    /**
     * Daftar dokumen.
     */
    public function index(Request $request)
    {
        $user = $this->pengguna();

        $query = $this->queryDokumen($user);

        if ($request->filled('cari')) {
            $cari = trim($request->cari);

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

        if ($request->filled('statusdokumen')) {
            $query->where(
                'dokumensekolah.statusdokumen',
                $request->statusdokumen
            );
        }

        $dokumen = $query
            ->orderByDesc('dokumensekolah.iddokumen')
            ->paginate(15)
            ->withQueryString();

        if ($user->role === 'admin') {
            return view('admin.dokumen.index', compact('dokumen'));
        }

        if ($user->role === 'kepala_sekolah') {
            return view('kepala.riwayat-dokumen.index', compact('dokumen'));
        }

        return view('petugas.dokumen.index', compact('dokumen'));
    }

    /**
     * Form tambah dokumen.
     * Dapat digunakan Petugas dan Kepala Sekolah.
     */
    public function create()
    {
        $user = $this->pengguna();

        abort_if(
            $user->role === 'admin',
            403,
            'Admin tidak dapat mengunggah dokumen melalui halaman ini.'
        );

        $sekolah = $this->sekolahPengguna($user)
            ->orderBy('sekolah.namasekolah')
            ->get();

        abort_if(
            $sekolah->isEmpty(),
            404,
            'Belum ada sekolah yang terdaftar.'
        );

        $jenisDokumen = DB::table('jenisdokumen')
            ->where('aktif', 1)
            ->orderBy('namadokumen')
            ->get();

        $dokumenSebelumnya = DB::table('dokumensekolah')
            ->whereIn(
                'idsekolah',
                $sekolah->pluck('idsekolah')
            )
            ->orderByDesc('iddokumen')
            ->get();

        if ($user->role === 'kepala_sekolah') {
            return view(
                'kepala.dokumen.create',
                compact('sekolah', 'jenisDokumen', 'dokumenSebelumnya')
            );
        }

        return view(
            'petugas.dokumen.create',
            compact('sekolah', 'jenisDokumen', 'dokumenSebelumnya')
        );
    }

    /**
     * Menyimpan dokumen baru atau dokumen perpanjangan.
     */
    public function store(Request $request)
    {
        $user = $this->pengguna();

        abort_if(
            $user->role === 'admin',
            403,
            'Admin tidak dapat mengunggah dokumen.'
        );

        $sekolahPilihan = $request->input('idsekolah');

        $data = $request->validate([
            'idsekolah' => [
                'required',
                'integer',
            ],

            'idjenisdokumen' => [
                'required',
                'integer',
                Rule::exists('jenisdokumen', 'idjenisdokumen')
                    ->where('aktif', 1),
            ],

            'iddokumensebelumnya' => [
                'nullable',
                'integer',
            ],

            'nomordokumen' => [
                'required',
                'string',
                'max:100',
            ],

            'tanggalterbit' => [
                'required',
                'date',
            ],

            'mulaiberlaku' => [
                'required',
                'date',
                'after_or_equal:tanggalterbit',
            ],

            'tanggalberakhir' => [
                'nullable',
                'date',
                'after_or_equal:mulaiberlaku',
            ],

            'filedokumen' => [
                'required',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:10240',
            ],
        ]);

        $sekolah = $this->pastikanSekolah(
            $user,
            (int) $data['idsekolah']
        );

        $jenis = DB::table('jenisdokumen')
            ->where('idjenisdokumen', $data['idjenisdokumen'])
            ->where('aktif', 1)
            ->first();

        abort_if(
            !$jenis,
            422,
            'Jenis dokumen tidak ditemukan atau tidak aktif.'
        );

        if (!$jenis->memilikimasaberlaku) {
            $data['tanggalberakhir'] = null;
        } elseif (empty($data['tanggalberakhir'])) {
            return back()
                ->withInput()
                ->withErrors([
                    'tanggalberakhir' =>
                        'Tanggal berakhir wajib diisi untuk jenis dokumen ini.',
                ]);
        }

        $dokumenLama = null;

        if (!empty($data['iddokumensebelumnya'])) {
            $dokumenLama = DB::table('dokumensekolah')
                ->where('iddokumen', $data['iddokumensebelumnya'])
                ->where('idsekolah', $sekolah->idsekolah)
                ->first();

            abort_if(
                !$dokumenLama,
                404,
                'Dokumen sebelumnya tidak ditemukan.'
            );

            abort_if(
                (int) $dokumenLama->idjenisdokumen !==
                (int) $data['idjenisdokumen'],
                422,
                'Jenis dokumen pengganti harus sama.'
            );

            abort_if(
                $dokumenLama->statusdokumen === 'digantikan',
                422,
                'Dokumen sebelumnya sudah digantikan.'
            );

            $pengajuanBerjalan = DB::table('dokumensekolah')
                ->where('iddokumensebelumnya', $dokumenLama->iddokumen)
                ->where('statusverifikasi', 'menunggu')
                ->exists();

            abort_if(
                $pengajuanBerjalan,
                422,
                'Dokumen ini sudah memiliki pengajuan perpanjangan yang menunggu verifikasi.'
            );
        }

        $file = $request->file('filedokumen')
            ->store('dokumen-sekolah', 'local');

        try {
            $idDokumen = DB::transaction(function () use (
                $data,
                $user,
                $file,
                $request,
                $dokumenLama
            ) {
                if ($dokumenLama) {
                    $dokumenLamaTerkunci = DB::table('dokumensekolah')
                        ->where('iddokumen', $dokumenLama->iddokumen)
                        ->lockForUpdate()
                        ->first();

                    abort_if(
                        !$dokumenLamaTerkunci ||
                        $dokumenLamaTerkunci->statusdokumen === 'digantikan',
                        422,
                        'Dokumen lama sudah tidak dapat diperpanjang.'
                    );
                }

                $idDokumen = DB::table('dokumensekolah')
                    ->insertGetId([
                        'idsekolah' => $data['idsekolah'],
                        'idjenisdokumen' => $data['idjenisdokumen'],
                        'iddokumensebelumnya' =>
                            $data['iddokumensebelumnya'] ?? null,
                        'diverifikasioleh' => null,
                        'nomordokumen' => $data['nomordokumen'],
                        'tanggalterbit' => $data['tanggalterbit'],
                        'mulaiberlaku' => $data['mulaiberlaku'],
                        'tanggalberakhir' =>
                            $data['tanggalberakhir'] ?? null,
                        'filedokumen' => $file,
                        'statusverifikasi' => 'menunggu',
                        'statusdokumen' => 'aktif',
                        'diverifikasipada' => null,
                        'catatan' => null,
                        'createdat' => now(),
                        'updatedat' => now(),
                    ]);

                DB::table('riwayatstatusdokumen')->insert([
                    'iddokumen' => $idDokumen,
                    'iduser' => $user->iduser,
                    'statuslama' => null,
                    'statusbaru' => 'menunggu',
                    'keterangan' => $dokumenLama
                        ? 'Pengajuan perpanjangan dokumen menunggu verifikasi.'
                        : 'Dokumen baru diunggah dan menunggu verifikasi.',
                    'createdat' => now(),
                ]);

                DB::table('riwayataktivitas')->insert([
                    'iduser' => $user->iduser,
                    'aktivitas' => $dokumenLama
                        ? 'Mengajukan perpanjangan dokumen sekolah'
                        : 'Mengunggah dokumen sekolah',
                    'tabelreferensi' => 'dokumensekolah',
                    'idreferensi' => $idDokumen,
                    'datasebelum' => null,
                    'datasesudah' => json_encode([
                        'idsekolah' => $data['idsekolah'],
                        'nomordokumen' => $data['nomordokumen'],
                        'iddokumensebelumnya' =>
                            $data['iddokumensebelumnya'] ?? null,
                        'statusverifikasi' => 'menunggu',
                    ]),
                    'ipaddress' => $request->ip(),
                    'useragent' => substr(
                        (string) $request->userAgent(),
                        0,
                        255
                    ),
                    'createdat' => now(),
                ]);

                return $idDokumen;
            });
        } catch (\Throwable $e) {
            Storage::disk('local')->delete($file);
            throw $e;
        }

        if ($user->role === 'kepala_sekolah') {
            return redirect()
                ->route('kepala.riwayat-dokumen.index')
                ->with(
                    'success',
                    'Dokumen berhasil diajukan dan menunggu verifikasi Admin.'
                );
        }

        return redirect()
            ->route('petugas.dokumen.index')
            ->with(
                'success',
                'Dokumen berhasil diunggah dan menunggu verifikasi.'
            );
    }

    /**
     * Detail dokumen.
     */
    public function show(int $id)
    {
        $user = $this->pengguna();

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
                'sekolah.alamat',
                'jenisdokumen.namadokumen',
                'jenisdokumen.memilikimasaberlaku',
                'user.nama as namaverifikator'
            );

        if ($user->role === 'petugas') {
            $query->where('sekolah.dibuatoleh', $user->iduser);
        } elseif ($user->role === 'kepala_sekolah') {
            $query->join(
                'kepalasekolah',
                'sekolah.idsekolah',
                '=',
                'kepalasekolah.idsekolah'
            )
            ->where('kepalasekolah.iduser', $user->iduser)
            ->where('kepalasekolah.statusaktif', 1);
        }

        $dokumen = $query->first();

        abort_if(!$dokumen, 404, 'Dokumen tidak ditemukan.');

        $riwayat = DB::table('riwayatstatusdokumen')
            ->leftJoin(
                'user',
                'riwayatstatusdokumen.iduser',
                '=',
                'user.iduser'
            )
            ->where('riwayatstatusdokumen.iddokumen', $id)
            ->select(
                'riwayatstatusdokumen.*',
                'user.nama'
            )
            ->orderByDesc('riwayatstatusdokumen.createdat')
            ->get();

        if ($user->role === 'admin') {
            return view('admin.dokumen.show', compact('dokumen', 'riwayat'));
        }

        if ($user->role === 'kepala_sekolah') {
            return view('kepala.dokumen.show', compact('dokumen', 'riwayat'));
        }

        return view('petugas.dokumen.show', compact('dokumen', 'riwayat'));
    }

    /**
     * Unduh dokumen.
     */
    public function download(int $id)
    {
        $user = $this->pengguna();

        $query = DB::table('dokumensekolah')
            ->join(
                'sekolah',
                'dokumensekolah.idsekolah',
                '=',
                'sekolah.idsekolah'
            )
            ->where('dokumensekolah.iddokumen', $id)
            ->select('dokumensekolah.*');

        if ($user->role === 'petugas') {
            $query->where('sekolah.dibuatoleh', $user->iduser);
        } elseif ($user->role === 'kepala_sekolah') {
            $query->join(
                'kepalasekolah',
                'sekolah.idsekolah',
                '=',
                'kepalasekolah.idsekolah'
            )
            ->where('kepalasekolah.iduser', $user->iduser)
            ->where('kepalasekolah.statusaktif', 1);
        }

        $dokumen = $query->first();

        abort_if(!$dokumen, 404, 'Dokumen tidak ditemukan.');

        abort_unless(
            Storage::disk('local')->exists($dokumen->filedokumen),
            404,
            'File dokumen tidak ditemukan.'
        );

        return Storage::disk('local')->download(
            $dokumen->filedokumen,
            'dokumen-' . $dokumen->iddokumen
        );
    }
}

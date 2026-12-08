<?php

namespace App\Http\Controllers\Dokumen;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ControllerDokumenKepala extends Controller
{
    /**
     * Mengambil data Kepala Sekolah dan sekolah yang menjadi tanggung jawabnya.
     */
    private function dataKepala()
    {
        $user = auth()->user();

        abort_unless(
            $user && $user->role === 'kepala_sekolah' && $user->aktif,
            403,
            'Akses hanya untuk Kepala Sekolah aktif.'
        );

        $kepala = DB::table('kepalasekolah')
            ->where('iduser', $user->iduser)
            ->where('statusaktif', 1)
            ->where(function ($query) {
                $query->whereNull('tanggalselesai')
                    ->orWhereDate('tanggalselesai', '>=', now()->toDateString());
            })
            ->first();

        abort_unless($kepala, 403, 'Data Kepala Sekolah aktif tidak ditemukan.');

        $sekolah = DB::table('sekolah')
            ->where('idsekolah', $kepala->idsekolah)
            ->first();

        abort_unless($sekolah, 404, 'Data sekolah tidak ditemukan.');

        return [$user, $kepala, $sekolah];
    }

    /**
     * Form tambah/perpanjang dokumen.
     */
    public function create()
    {
        [$user, $kepala, $sekolah] = $this->dataKepala();

        $jenisDokumen = DB::table('jenisdokumen')
            ->where('aktif', 1)
            ->orderBy('namadokumen')
            ->get();

        $dokumenSebelumnya = DB::table('dokumensekolah')
            ->where('idsekolah', $sekolah->idsekolah)
            ->where('statusdokumen', 'aktif')
            ->orderByDesc('iddokumen')
            ->get();

        return view('kepala.dokumen.create', compact(
            'sekolah',
            'jenisDokumen',
            'dokumenSebelumnya'
        ));
    }

    /**
     * Menyimpan pengajuan dokumen baru atau perpanjangan.
     */
    public function store(Request $request)
    {
        [$user, $kepala, $sekolah] = $this->dataKepala();

        $validator = Validator::make($request->all(), [
            'idsekolah' => ['required', 'integer'],
            'idjenisdokumen' => [
                'required',
                'integer',
                'exists:jenisdokumen,idjenisdokumen'
            ],
            'iddokumensebelumnya' => ['nullable', 'integer'],
            'nomordokumen' => ['required', 'string', 'max:100'],
            'tanggalterbit' => ['required', 'date'],
            'mulaiberlaku' => ['required', 'date', 'after_or_equal:tanggalterbit'],
            'tanggalberakhir' => ['nullable', 'date', 'after_or_equal:mulaiberlaku'],
            'filedokumen' => [
                'required',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:10240'
            ],
        ], [
            'nomordokumen.required' => 'Nomor dokumen wajib diisi.',
            'tanggalterbit.required' => 'Tanggal terbit wajib diisi.',
            'mulaiberlaku.required' => 'Tanggal mulai berlaku wajib diisi.',
            'filedokumen.required' => 'File dokumen wajib diunggah.',
            'filedokumen.mimes' => 'File harus berformat PDF, JPG, JPEG, atau PNG.',
            'filedokumen.max' => 'Ukuran file maksimal 10 MB.',
            'mulaiberlaku.after_or_equal' => 'Tanggal mulai berlaku tidak boleh sebelum tanggal terbit.',
            'tanggalberakhir.after_or_equal' => 'Tanggal berakhir tidak boleh sebelum mulai berlaku.',
        ]);

        $validator->after(function ($validator) use ($request, $sekolah) {
            if ((int) $request->idsekolah !== (int) $sekolah->idsekolah) {
                $validator->errors()->add(
                    'idsekolah',
                    'Kamu tidak memiliki akses untuk sekolah tersebut.'
                );
            }

            $jenis = DB::table('jenisdokumen')
                ->where('idjenisdokumen', $request->idjenisdokumen)
                ->where('aktif', 1)
                ->first();

            if (!$jenis) {
                $validator->errors()->add(
                    'idjenisdokumen',
                    'Jenis dokumen tidak tersedia atau tidak aktif.'
                );
                return;
            }

            if ($jenis->memilikimasaberlaku && !$request->tanggalberakhir) {
                $validator->errors()->add(
                    'tanggalberakhir',
                    'Tanggal berakhir wajib diisi untuk jenis dokumen ini.'
                );
            }

            if (!$jenis->memilikimasaberlaku && $request->tanggalberakhir) {
                // Tanggal berakhir akan dikosongkan saat penyimpanan.
            }

            if ($request->filled('iddokumensebelumnya')) {
                $dokumenLama = DB::table('dokumensekolah')
                    ->where('iddokumen', $request->iddokumensebelumnya)
                    ->where('idsekolah', $sekolah->idsekolah)
                    ->where('idjenisdokumen', $request->idjenisdokumen)
                    ->where('statusdokumen', 'aktif')
                    ->first();

                if (!$dokumenLama) {
                    $validator->errors()->add(
                        'iddokumensebelumnya',
                        'Dokumen sebelumnya tidak valid atau bukan milik sekolah ini.'
                    );
                }
            }
        });

        $validator->validate();

        $jenis = DB::table('jenisdokumen')
            ->where('idjenisdokumen', $request->idjenisdokumen)
            ->first();

        $tanggalBerakhir = $jenis->memilikimasaberlaku
            ? $request->tanggalberakhir
            : null;

        $dokumenLamaId = $request->filled('iddokumensebelumnya')
            ? $request->iddokumensebelumnya
            : null;

        $pathFile = $request->file('filedokumen')
            ->store('dokumen-sekolah', 'public');

        try {
            DB::transaction(function () use (
                $request,
                $user,
                $sekolah,
                $jenis,
                $tanggalBerakhir,
                $dokumenLamaId,
                $pathFile
            ) {
                $sekarang = now();

                $iddokumen = DB::table('dokumensekolah')->insertGetId([
                    'idsekolah' => $sekolah->idsekolah,
                    'idjenisdokumen' => $jenis->idjenisdokumen,
                    'iddokumensebelumnya' => $dokumenLamaId,
                    'diverifikasioleh' => null,
                    'nomordokumen' => $request->nomordokumen,
                    'tanggalterbit' => $request->tanggalterbit,
                    'mulaiberlaku' => $request->mulaiberlaku,
                    'tanggalberakhir' => $tanggalBerakhir,
                    'filedokumen' => $pathFile,
                    'statusverifikasi' => 'menunggu',
                    'statusdokumen' => 'aktif',
                    'diverifikasipada' => null,
                    'catatan' => null,
                    'createdat' => $sekarang,
                    'updatedat' => $sekarang,
                ]);

                DB::table('riwayatstatusdokumen')->insert([
                    'iddokumen' => $iddokumen,
                    'iduser' => $user->iduser,
                    'statuslama' => null,
                    'statusbaru' => 'menunggu',
                    'keterangan' => $dokumenLamaId
                        ? 'Pengajuan perpanjangan dokumen oleh Kepala Sekolah. Menunggu verifikasi.'
                        : 'Pengajuan dokumen baru oleh Kepala Sekolah. Menunggu verifikasi.',
                    'createdat' => $sekarang,
                ]);

                DB::table('riwayataktivitas')->insert([
                    'iduser' => $user->iduser,
                    'aktivitas' => $dokumenLamaId
                        ? 'Mengajukan perpanjangan dokumen sekolah'
                        : 'Mengajukan dokumen sekolah baru',
                    'tabelreferensi' => 'dokumensekolah',
                    'idreferensi' => $iddokumen,
                    'datasebelum' => null,
                    'datasesudah' => json_encode([
                        'idsekolah' => $sekolah->idsekolah,
                        'idjenisdokumen' => $jenis->idjenisdokumen,
                        'iddokumensebelumnya' => $dokumenLamaId,
                        'nomordokumen' => $request->nomordokumen,
                        'statusverifikasi' => 'menunggu',
                    ]),
                    'ipaddress' => request()->ip(),
                    'useragent' => request()->userAgent(),
                    'createdat' => $sekarang,
                ]);
            });
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($pathFile);
            throw $e;
        }

        return redirect()
            ->route('kepala.masa-berlaku.index')
            ->with('success', 'Dokumen berhasil diajukan dan sedang menunggu verifikasi.');
    }

    /**
     * Mengunduh dokumen milik sekolah Kepala Sekolah yang sedang login.
     */
    public function download($iddokumen)
    {
        [$user, $kepala, $sekolah] = $this->dataKepala();

        $dokumen = DB::table('dokumensekolah')
            ->where('iddokumen', $iddokumen)
            ->where('idsekolah', $sekolah->idsekolah)
            ->first();

        abort_unless($dokumen, 404, 'Dokumen tidak ditemukan.');

        abort_unless(
            Storage::disk('public')->exists($dokumen->filedokumen),
            404,
            'File dokumen tidak ditemukan.'
        );

        return Storage::disk('public')->download($dokumen->filedokumen);
    }
}

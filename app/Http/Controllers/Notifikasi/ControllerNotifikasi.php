<?php

namespace App\Http\Controllers\Notifikasi;

use App\Http\Controllers\Controller;
use App\Services\NotifikasiService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ControllerNotifikasi extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Pemeriksaan Hak Akses Admin
    |--------------------------------------------------------------------------
    */

    private function admin()
    {
        $user = auth('web')->user();

        abort_unless(
            $user && $user->aktif && $user->role === 'admin',
            403,
            'Akses hanya untuk Admin aktif.'
        );

        return $user;
    }

    /*
    |--------------------------------------------------------------------------
    | Daftar Riwayat Notifikasi (Admin)
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $this->admin();

        $query = DB::table('riwayatnotifikasi')
            ->join(
                'sekolah',
                'riwayatnotifikasi.idsekolah',
                '=',
                'sekolah.idsekolah'
            )
            ->join(
                'dokumensekolah',
                'riwayatnotifikasi.iddokumen',
                '=',
                'dokumensekolah.iddokumen'
            )
            ->leftJoin(
                'kepalasekolah',
                'riwayatnotifikasi.idkepala',
                '=',
                'kepalasekolah.idkepala'
            )
            ->select(
                'riwayatnotifikasi.*',
                'sekolah.namasekolah',
                'dokumensekolah.nomordokumen',
                'kepalasekolah.nama as namakepala'
            );

        if ($request->filled('status')) {
            $query->where(
                'riwayatnotifikasi.statuspengiriman',
                $request->status
            );
        }

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('sekolah.namasekolah', 'like', "%{$cari}%")
                    ->orWhere(
                        'riwayatnotifikasi.nomortujuan',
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

        $notifikasi = $query
            ->orderByDesc('riwayatnotifikasi.idnotifikasi')
            ->paginate(20)
            ->withQueryString();

        $ringkasan = [
            'menunggu' => DB::table('riwayatnotifikasi')
                ->where('statuspengiriman', 'menunggu')
                ->count(),

            'terkirim' => DB::table('riwayatnotifikasi')
                ->where('statuspengiriman', 'terkirim')
                ->count(),

            'gagal' => DB::table('riwayatnotifikasi')
                ->where('statuspengiriman', 'gagal')
                ->count(),

            'dibatalkan' => DB::table('riwayatnotifikasi')
                ->where('statuspengiriman', 'dibatalkan')
                ->count(),
        ];

        return view('admin.notifikasi.index', compact(
            'notifikasi',
            'ringkasan'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Penjadwalan Notifikasi (Admin)
    |--------------------------------------------------------------------------
    */

    public function jadwalkan()
    {
        $this->admin();

        $jumlahDibuat = 0;
        $jumlahDilewati = 0;

        $aturan = DB::table('aturannotifikasi')
            ->where('aktif', 1)
            ->get();

        foreach ($aturan as $itemAturan) {
            $tanggalTarget = today()->addDays((int) $itemAturan->hari);

            $query = DB::table('dokumensekolah')
                ->join(
                    'sekolah',
                    'dokumensekolah.idsekolah',
                    '=',
                    'sekolah.idsekolah'
                )
                ->where(
                    'dokumensekolah.statusverifikasi',
                    'terverifikasi'
                )
                ->where('dokumensekolah.statusdokumen', 'aktif')
                ->whereDate(
                    'dokumensekolah.tanggalberakhir',
                    $tanggalTarget
                );

            if ($itemAturan->idjenisdokumen !== null) {
                $query->where(
                    'dokumensekolah.idjenisdokumen',
                    $itemAturan->idjenisdokumen
                );
            }

            $dokumenList = $query
                ->select(
                    'dokumensekolah.*',
                    'sekolah.idsekolah',
                    'sekolah.namasekolah'
                )
                ->get();

            foreach ($dokumenList as $dokumen) {
                $kepala = DB::table('kepalasekolah')
                    ->where('idsekolah', $dokumen->idsekolah)
                    ->where('statusaktif', 1)
                    ->where('persetujuanwhatsapp', 1)
                    ->whereNotNull('whatsapp')
                    ->whereNotNull('whatsappdiverifikasiat')
                    ->first();

                if (!$kepala) {
                    $jumlahDilewati++;
                    continue;
                }

                $nomor = $this->formatNomor($kepala->whatsapp);

                if (!$nomor) {
                    $jumlahDilewati++;
                    continue;
                }

                $kunci = hash('sha256', implode('|', [
                    $dokumen->iddokumen,
                    $kepala->idkepala,
                    $itemAturan->idaturan,
                    $tanggalTarget->toDateString(),
                ]));

                $sudahAda = DB::table('riwayatnotifikasi')
                    ->where('kunciunik', $kunci)
                    ->exists();

                if ($sudahAda) {
                    continue;
                }

                $pesan = $this->buatPesan(
                    $itemAturan->templatepesan,
                    [
                        'nama_kepala' => $kepala->nama,
                        'nama_sekolah' => $dokumen->namasekolah,
                        'nomor_dokumen' => $dokumen->nomordokumen,
                        'tanggal_berakhir' => $dokumen->tanggalberakhir,
                        'hari' => (string) $itemAturan->hari,
                        'nama_aturan' => $itemAturan->namaaturan,
                    ]
                );

                DB::table('riwayatnotifikasi')->insert([
                    'idsekolah' => $dokumen->idsekolah,
                    'iddokumen' => $dokumen->iddokumen,
                    'idkepala' => $kepala->idkepala,
                    'idaturan' => $itemAturan->idaturan,
                    'nomortujuan' => $nomor,
                    'isipesan' => $pesan,
                    'providermessageid' => null,
                    'statuspengiriman' => 'menunggu',
                    'waktudijadwalkan' => now(),
                    'waktudikirim' => null,
                    'pesanerror' => null,
                    'kunciunik' => $kunci,
                    'createdat' => now(),
                    'updatedat' => now(),
                ]);

                $jumlahDibuat++;
            }
        }

        return back()->with(
            'success',
            "Penjadwalan selesai. {$jumlahDibuat} notifikasi dibuat dan {$jumlahDilewati} data dilewati."
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Pengiriman Notifikasi Terjadwal (Admin)
    |--------------------------------------------------------------------------
    */

    public function kirim(int $id)
    {
        $this->admin();

        $hasil = DB::transaction(function () use ($id) {
            $notifikasi = DB::table('riwayatnotifikasi')
                ->where('idnotifikasi', $id)
                ->lockForUpdate()
                ->first();

            abort_if(
                !$notifikasi,
                404,
                'Notifikasi tidak ditemukan.'
            );

            abort_unless(
                $notifikasi->statuspengiriman === 'menunggu',
                422,
                'Notifikasi ini tidak dalam status menunggu.'
            );

            $kepala = DB::table('kepalasekolah')
                ->where('idkepala', $notifikasi->idkepala)
                ->where('idsekolah', $notifikasi->idsekolah)
                ->where('statusaktif', 1)
                ->where('persetujuanwhatsapp', 1)
                ->whereNotNull('whatsapp')
                ->whereNotNull('whatsappdiverifikasiat')
                ->first();

            if (!$kepala) {
                DB::table('riwayatnotifikasi')
                    ->where('idnotifikasi', $id)
                    ->update([
                        'statuspengiriman' => 'dibatalkan',
                        'pesanerror' => 'Kepala Sekolah tidak aktif, nomor belum terverifikasi, atau persetujuan WhatsApp tidak tersedia.',
                        'updatedat' => now(),
                    ]);

                return ['dibatalkan' => true];
            }

            $dokumen = DB::table('dokumensekolah')
                ->where('iddokumen', $notifikasi->iddokumen)
                ->where('idsekolah', $notifikasi->idsekolah)
                ->first();

            if (
                !$dokumen ||
                $dokumen->statusverifikasi !== 'terverifikasi' ||
                $dokumen->statusdokumen !== 'aktif'
            ) {
                DB::table('riwayatnotifikasi')
                    ->where('idnotifikasi', $id)
                    ->update([
                        'statuspengiriman' => 'dibatalkan',
                        'pesanerror' => 'Dokumen tidak lagi memenuhi syarat pengiriman.',
                        'updatedat' => now(),
                    ]);

                return ['dibatalkan' => true];
            }

            return [
                'dibatalkan' => false,
                'notifikasi' => $notifikasi,
                'nomor' => $this->formatNomor($kepala->whatsapp),
            ];
        });

        if ($hasil['dibatalkan']) {
            return back()->with(
                'warning',
                'Notifikasi dibatalkan karena data penerima atau dokumen tidak lagi memenuhi syarat.'
            );
        }

        if (!$hasil['nomor']) {
            $this->gagal($id, 'Format nomor WhatsApp tidak valid.');

            return back()->with(
                'error',
                'Format nomor WhatsApp tidak valid.'
            );
        }

        $token = config('services.whatsapp.token');
        $phoneId = config('services.whatsapp.phone_number_id');
        $version = config('services.whatsapp.api_version', 'v22.0');

        if (!$token || !$phoneId) {
            $this->gagal($id, 'Konfigurasi WhatsApp API belum lengkap.');

            return back()->with(
                'error',
                'Konfigurasi WhatsApp API belum lengkap. Periksa file .env dan config/services.php.'
            );
        }

        try {
            $response = Http::withToken($token)
                ->acceptJson()
                ->timeout(30)
                ->post(
                    "https://graph.facebook.com/{$version}/{$phoneId}/messages",
                    [
                        'messaging_product' => 'whatsapp',
                        'recipient_type' => 'individual',
                        'to' => $hasil['nomor'],
                        'type' => 'text',
                        'text' => [
                            'preview_url' => false,
                            'body' => $hasil['notifikasi']->isipesan,
                        ],
                    ]
                );

            if (!$response->successful()) {
                $pesanError = $response->json('error.message')
                    ?? 'WhatsApp API menolak permintaan pengiriman.';

                $this->gagal($id, $pesanError);

                return back()->with(
                    'error',
                    'Pengiriman gagal: ' . $pesanError
                );
            }

            $messageId = $response->json('messages.0.id');

            DB::table('riwayatnotifikasi')
                ->where('idnotifikasi', $id)
                ->where('statuspengiriman', 'menunggu')
                ->update([
                    'statuspengiriman' => 'terkirim',
                    'providermessageid' => $messageId,
                    'waktudikirim' => now(),
                    'pesanerror' => null,
                    'updatedat' => now(),
                ]);

            return back()->with(
                'success',
                'Permintaan pengiriman berhasil diterima oleh WhatsApp API.'
            );
        } catch (\Throwable $e) {
            Log::error('Pengiriman WhatsApp SIMASDIK gagal.', [
                'idnotifikasi' => $id,
                'error' => $e->getMessage(),
            ]);

            $this->gagal(
                $id,
                'Terjadi kesalahan saat menghubungi WhatsApp API.'
            );

            return back()->with(
                'error',
                'Terjadi kesalahan saat menghubungi WhatsApp API.'
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Pengiriman Pengingat Masa Berlaku (Petugas)
    |--------------------------------------------------------------------------
    */

    public function kirimMasaBerlaku(
        int $iddokumen,
        NotifikasiService $notifikasiService
    ) {
        $user = auth('web')->user();

        abort_unless(
            $user && $user->aktif && $user->role === 'petugas',
            403,
            'Akses hanya untuk Petugas aktif.'
        );

        // Ambil dokumen yang dibuat oleh Petugas yang sedang login.
        $dokumen = DB::table('dokumensekolah')
            ->join(
                'sekolah',
                'sekolah.idsekolah',
                '=',
                'dokumensekolah.idsekolah'
            )
            ->leftJoin(
                'jenisdokumen',
                'jenisdokumen.idjenisdokumen',
                '=',
                'dokumensekolah.idjenisdokumen'
            )
            ->where('dokumensekolah.iddokumen', $iddokumen)
            ->where('sekolah.dibuatoleh', $user->iduser)
            ->select(
                'dokumensekolah.*',
                'sekolah.idsekolah',
                'sekolah.namasekolah',
                'sekolah.npsn',
                'jenisdokumen.namadokumen'
            )
            ->first();

        abort_unless(
            $dokumen,
            404,
            'Dokumen tidak ditemukan atau bukan milik Petugas ini.'
        );

        if ($dokumen->statusverifikasi !== 'terverifikasi') {
            return back()->with(
                'error',
                'Dokumen belum terverifikasi sehingga belum dapat dikirimkan.'
            );
        }

        if (($dokumen->statusdokumen ?? null) !== 'aktif') {
            return back()->with(
                'error',
                'Dokumen tidak berstatus aktif sehingga tidak dapat dikirimkan.'
            );
        }

        // Hitung sisa masa berlaku.
        if (empty($dokumen->tanggalberakhir)) {
            return back()->with(
                'error',
                'Tanggal berakhir dokumen belum tersedia.'
            );
        }

        $tanggalBerakhir = Carbon::parse(
            $dokumen->tanggalberakhir
        )->startOfDay();

        $hariIni = today()->startOfDay();

        $sisaHari = (int) $hariIni->diffInDays(
            $tanggalBerakhir,
            false
        );

        $dokumen->sisahari = $sisaHari;

        if ($sisaHari < 0) {
            $dokumen->kodestatus = 'kedaluwarsa';
            $dokumen->statusmasaberlaku = 'Kedaluwarsa';
        } elseif ($sisaHari === 0) {
            $dokumen->kodestatus = 'berakhir_hari_ini';
            $dokumen->statusmasaberlaku = 'Berakhir Hari Ini';
        } elseif ($sisaHari <= 30) {
            $dokumen->kodestatus = 'segera_berakhir';
            $dokumen->statusmasaberlaku = 'Segera Berakhir';
        } else {
            $dokumen->kodestatus = 'berlaku';
            $dokumen->statusmasaberlaku = 'Berlaku';
        }

        // Hanya dokumen yang mendekati atau melewati masa berlaku.
        if (!in_array($dokumen->kodestatus, [
            'segera_berakhir',
            'berakhir_hari_ini',
            'kedaluwarsa',
        ], true)) {
            return back()->with(
                'warning',
                'Pengingat WhatsApp hanya dapat dikirim untuk dokumen yang segera berakhir, berakhir hari ini, atau kedaluwarsa.'
            );
        }

        $hasil = $notifikasiService->kirimPengingatMasaBerlaku(
            $dokumen,
            $user->iduser
        );

        if (empty($hasil['berhasil'])) {
            return back()->with(
                'error',
                $hasil['pesan'] ?? 'Notifikasi WhatsApp gagal dikirim.'
            );
        }

        return back()->with(
            'success',
            'Permintaan pengiriman WhatsApp berhasil diterima oleh WhatsApp API.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Memperbarui Status Gagal
    |--------------------------------------------------------------------------
    */

    private function gagal(int $id, string $pesan): void
    {
        DB::table('riwayatnotifikasi')
            ->where('idnotifikasi', $id)
            ->where('statuspengiriman', 'menunggu')
            ->update([
                'statuspengiriman' => 'gagal',
                'pesanerror' => mb_substr($pesan, 0, 1000),
                'updatedat' => now(),
            ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Format Nomor WhatsApp Indonesia
    |--------------------------------------------------------------------------
    */

    private function formatNomor(?string $nomor): ?string
    {
        if (!$nomor) {
            return null;
        }

        $nomor = preg_replace('/[^0-9]/', '', $nomor);

        if (str_starts_with($nomor, '0')) {
            $nomor = '62' . substr($nomor, 1);
        } elseif (str_starts_with($nomor, '8')) {
            $nomor = '62' . $nomor;
        }

        if (!preg_match('/^62[0-9]{8,13}$/', $nomor)) {
            return null;
        }

        return $nomor;
    }

    /*
    |--------------------------------------------------------------------------
    | Mengganti Variabel Template Pesan
    |--------------------------------------------------------------------------
    */

    private function buatPesan(string $template, array $data): string
    {
        foreach ($data as $kunci => $nilai) {
            $template = str_replace(
                '{{' . $kunci . '}}',
                (string) $nilai,
                $template
            );
        }

        return $template;
    }
}

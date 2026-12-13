<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class NotifikasiService
{
    public function __construct(
        private WhatsAppService $whatsappService,
        private MasaBerlakuService $masaBerlakuService
    ) {}

    public function kirimPengingatMasaBerlaku(object $dokumen, int $iduser): array
    {
        if (empty($dokumen->idsekolah) || empty($dokumen->iddokumen)) {
            return [
                'berhasil' => false,
                'pesan' => 'Data sekolah atau dokumen tidak lengkap.',
            ];
        }

        $tanggalHariIni = Carbon::today(config('app.timezone'));

        $awalHari = $tanggalHariIni->copy()->startOfDay();
        $awalBesok = $tanggalHariIni->copy()->addDay()->startOfDay();

        /*
        |--------------------------------------------------------------------------
        | Pemeriksaan Dokumen dan Pencegahan Pengiriman Ganda
        |--------------------------------------------------------------------------
        */

        $persiapan = DB::transaction(function () use (
            $dokumen,
            $iduser,
            $tanggalHariIni,
            $awalHari,
            $awalBesok
        ) {
            // Kunci baris dokumen agar dua permintaan tidak diproses bersamaan.
            $dokumenTerkunci = DB::table('dokumensekolah')
                ->where('iddokumen', $dokumen->iddokumen)
                ->where('idsekolah', $dokumen->idsekolah)
                ->lockForUpdate()
                ->first();

            if (!$dokumenTerkunci) {
                return [
                    'siap' => false,
                    'pesan' => 'Dokumen tidak ditemukan.',
                ];
            }

            if (
                $dokumenTerkunci->statusverifikasi !== 'terverifikasi' ||
                $dokumenTerkunci->statusdokumen !== 'aktif'
            ) {
                return [
                    'siap' => false,
                    'pesan' => 'Dokumen belum terverifikasi atau sudah tidak aktif.',
                ];
            }

            // Dokumen lama tidak boleh menerima pengingat jika sudah diperpanjang.
            $sudahDiperpanjang = DB::table('dokumensekolah')
                ->where('iddokumensebelumnya', $dokumen->iddokumen)
                ->exists();

            if ($sudahDiperpanjang) {
                return [
                    'siap' => false,
                    'pesan' => 'Dokumen sudah memiliki dokumen perpanjangan. Pengingat untuk dokumen lama dihentikan.',
                ];
            }

            // Maksimal satu pengiriman BERHASIL per dokumen per hari.
            $sudahTerkirimHariIni = DB::table('riwayatnotifikasi')
                ->where('iddokumen', $dokumen->iddokumen)
                ->where('statuspengiriman', 'terkirim')
                ->where('waktudikirim', '>=', $awalHari)
                ->where('waktudikirim', '<', $awalBesok)
                ->exists();

            if ($sudahTerkirimHariIni) {
                return [
                    'siap' => false,
                    'pesan' => 'Pengingat WhatsApp untuk dokumen ini sudah berhasil dikirim hari ini.',
                ];
            }

            // Pastikan sekolah masih memiliki Kepala Sekolah yang menyetujui WhatsApp.
            $kepala = DB::table('kepalasekolah')
                ->where('idsekolah', $dokumen->idsekolah)
                ->where('statusaktif', 1)
                ->where('persetujuanwhatsapp', 1)
                ->whereNotNull('whatsapp')
                ->whereNotNull('whatsappdiverifikasiat')
                ->first();

            if (!$kepala) {
                return [
                    'siap' => false,
                    'pesan' => 'Kepala Sekolah belum aktif, belum menyetujui WhatsApp, atau nomor WhatsApp belum diverifikasi.',
                ];
            }

            // Kunci unik berdasarkan dokumen dan tanggal.
            $kunci = hash('sha256', implode('|', [
                'pengingat-masa-berlaku',
                $dokumen->iddokumen,
                $tanggalHariIni->toDateString(),
            ]));

            $riwayat = DB::table('riwayatnotifikasi')
                ->where('kunciunik', $kunci)
                ->lockForUpdate()
                ->first();

            if ($riwayat && $riwayat->statuspengiriman === 'menunggu') {
                return [
                    'siap' => false,
                    'pesan' => 'Pengiriman WhatsApp untuk dokumen ini sedang diproses. Silakan tunggu.',
                ];
            }

            $pesan = $this->masaBerlakuService->buatPesan($dokumen);

            $sekarang = now();

            if ($riwayat) {
                // Riwayat gagal atau dibatalkan dapat dicoba kembali.
                DB::table('riwayatnotifikasi')
                    ->where('idnotifikasi', $riwayat->idnotifikasi)
                    ->update([
                        'idsekolah' => $dokumen->idsekolah,
                        'iddokumen' => $dokumen->iddokumen,
                        'idkepala' => $kepala->idkepala,
                        'idaturan' => null,
                        'nomortujuan' => $kepala->whatsapp,
                        'isipesan' => $pesan,
                        'providermessageid' => null,
                        'statuspengiriman' => 'menunggu',
                        'waktudijadwalkan' => null,
                        'waktudikirim' => null,
                        'pesanerror' => null,
                        'updatedat' => $sekarang,
                    ]);

                $idnotifikasi = $riwayat->idnotifikasi;
            } else {
                $idnotifikasi = DB::table('riwayatnotifikasi')
                    ->insertGetId([
                        'idsekolah' => $dokumen->idsekolah,
                        'iddokumen' => $dokumen->iddokumen,
                        'idkepala' => $kepala->idkepala,
                        'idaturan' => null,
                        'nomortujuan' => $kepala->whatsapp,
                        'isipesan' => $pesan,
                        'providermessageid' => null,
                        'statuspengiriman' => 'menunggu',
                        'waktudijadwalkan' => null,
                        'waktudikirim' => null,
                        'pesanerror' => null,
                        'kunciunik' => $kunci,
                        'createdat' => $sekarang,
                        'updatedat' => $sekarang,
                    ]);
            }

            return [
                'siap' => true,
                'idnotifikasi' => $idnotifikasi,
                'nomor' => $kepala->whatsapp,
                'pesan' => $pesan,
            ];
        });

        if (!$persiapan['siap']) {
            return [
                'berhasil' => false,
                'pesan' => $persiapan['pesan'],
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | Pengiriman WhatsApp
        |--------------------------------------------------------------------------
        */

        try {
            $hasil = $this->whatsappService->kirimPesan(
                $persiapan['nomor'],
                $persiapan['pesan']
            );

            $berhasil = ($hasil['berhasil'] ?? false) === true;

            DB::table('riwayatnotifikasi')
                ->where('idnotifikasi', $persiapan['idnotifikasi'])
                ->where('statuspengiriman', 'menunggu')
                ->update([
                    'providermessageid' => $hasil['message_id'] ?? null,
                    'statuspengiriman' => $berhasil ? 'terkirim' : 'gagal',
                    'waktudikirim' => $berhasil ? now() : null,
                    'pesanerror' => $berhasil
                        ? null
                        : ($hasil['pesan'] ?? 'Pengiriman gagal.'),
                    'updatedat' => now(),
                ]);

            return [
                'berhasil' => $berhasil,
                'idnotifikasi' => $persiapan['idnotifikasi'],
                'pesan' => $hasil['pesan'] ?? 'Proses pengiriman selesai.',
            ];
        } catch (\Throwable $e) {
            DB::table('riwayatnotifikasi')
                ->where('idnotifikasi', $persiapan['idnotifikasi'])
                ->where('statuspengiriman', 'menunggu')
                ->update([
                    'statuspengiriman' => 'gagal',
                    'waktudikirim' => null,
                    'pesanerror' => 'Terjadi kesalahan saat menghubungi layanan WhatsApp.',
                    'updatedat' => now(),
                ]);

            report($e);

            return [
                'berhasil' => false,
                'idnotifikasi' => $persiapan['idnotifikasi'],
                'pesan' => 'Terjadi kesalahan saat menghubungi layanan WhatsApp.',
            ];
        }
    }
}

<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class NotifikasiService
{
    public function __construct(
        private WhatsAppService $whatsappService,
        private MasaBerlakuService $masaBerlakuService
    ) {
    }

    public function kirimPengingatMasaBerlaku(object $dokumen, int $iduser): array
    {
        if (empty($dokumen->idsekolah) || empty($dokumen->iddokumen)) {
            return [
                'berhasil' => false,
                'pesan' => 'Data sekolah atau dokumen tidak lengkap.',
            ];
        }

        // Ambil Kepala Sekolah yang aktif dan telah menyetujui notifikasi.
        $kepala = DB::table('kepalasekolah')
            ->where('idsekolah', $dokumen->idsekolah)
            ->where('statusaktif', 1)
            ->where('persetujuanwhatsapp', 1)
            ->first();

        if (!$kepala) {
            return [
                'berhasil' => false,
                'pesan' => 'Kepala Sekolah belum terdaftar, belum aktif, atau belum menyetujui notifikasi WhatsApp.',
            ];
        }

        if (empty($kepala->whatsapp)) {
            return [
                'berhasil' => false,
                'pesan' => 'Nomor WhatsApp Kepala Sekolah belum diisi.',
            ];
        }

        $pesan = $this->masaBerlakuService->buatPesan($dokumen);

        $sekarang = now();

        // Simpan catatan sebelum mencoba mengirim pesan.
        $idnotifikasi = DB::table('riwayatnotifikasi')->insertGetId([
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
            'kunciunik' => (string) Str::uuid(),
            'createdat' => $sekarang,
            'updatedat' => $sekarang,
        ]);

        $hasil = $this->whatsappService->kirimPesan(
            $kepala->whatsapp,
            $pesan
        );

        $berhasil = $hasil['berhasil'] === true;

        DB::table('riwayatnotifikasi')
            ->where('idnotifikasi', $idnotifikasi)
            ->update([
                'providermessageid' => $hasil['message_id'] ?? null,
                'statuspengiriman' => $berhasil ? 'terkirim' : 'gagal',
                'waktudikirim' => $berhasil ? now() : null,
                'pesanerror' => $berhasil ? null : ($hasil['pesan'] ?? 'Pengiriman gagal.'),
                'updatedat' => now(),
            ]);

        return [
            'berhasil' => $berhasil,
            'idnotifikasi' => $idnotifikasi,
            'pesan' => $hasil['pesan'] ?? 'Proses pengiriman selesai.',
        ];
    }
}

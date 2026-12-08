<?php

namespace App\Services;

use Carbon\Carbon;

class MasaBerlakuService
{
    /**
     * Membuat isi pesan pengingat masa berlaku dokumen.
     */
    public function buatPesan($dokumen): string
    {
        $namaSekolah = $dokumen->namasekolah ?? '-';
        $npsn = $dokumen->npsn ?? '-';
        $namaDokumen = $dokumen->namadokumen ?? 'Dokumen Sekolah';
        $nomorDokumen = $dokumen->nomordokumen ?? '-';

        $tanggalBerakhir = !empty($dokumen->tanggalberakhir)
            ? Carbon::parse($dokumen->tanggalberakhir)
            ->translatedFormat('d F Y')
            : '-';

        $status = $dokumen->statusmasaberlaku
            ?? $dokumen->statusmasa
            ?? 'Tidak diketahui';

        $sisaHari = $dokumen->sisahari ?? null;

        $keterangan = match ($dokumen->kodestatus ?? $dokumen->kodemasa ?? '') {
            'segera_berakhir' =>
            "Dokumen akan berakhir dalam {$sisaHari} hari.",

            'berakhir_hari_ini' =>
            'Dokumen berakhir hari ini.',

            'kedaluwarsa' =>
            'Dokumen telah melewati tanggal masa berlaku.',

            default =>
            "Status masa berlaku dokumen: {$status}.",
        };

        return
            "PEMBERITAHUAN MASA BERLAKU DOKUMEN SIMASDIK\n\n" .
            "Yth. Kepala Sekolah {$namaSekolah},\n\n" .
            "Kami menyampaikan informasi mengenai masa berlaku dokumen sekolah Anda.\n\n" .
            "Nama Sekolah: {$namaSekolah}\n" .
            "NPSN: {$npsn}\n" .
            "Jenis Dokumen: {$namaDokumen}\n" .
            "Nomor Dokumen: {$nomorDokumen}\n" .
            "Tanggal Berakhir: {$tanggalBerakhir}\n" .
            "Status: {$status}\n\n" .
            "{$keterangan}\n\n" .
            "Mohon melakukan tindak lanjut pembaruan dokumen apabila diperlukan.\n\n" .
            "Terima kasih.\n" .
            "SIMASDIK - Sistem Informasi Masa Berlaku Satuan Pendidikan";
    }
}

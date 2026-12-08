<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class namaseederssimasdik extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $now = now();

            /*
            |--------------------------------------------------------------------------
            | HELPER: MENCARI DATA ATAU MEMBUAT DATA BARU
            |--------------------------------------------------------------------------
            */

            $buatJikaBelumAda = function (
                string $tabel,
                array $kondisi,
                array $data,
                string $primary
            ) use ($now) {
                $query = DB::table($tabel);

                foreach ($kondisi as $kolom => $nilai) {
                    if ($nilai === null) {
                        $query->whereNull($kolom);
                    } else {
                        $query->where($kolom, $nilai);
                    }
                }

                $id = $query->value($primary);

                if ($id !== null) {
                    return $id;
                }

                // Tambahkan timestamp hanya jika kolomnya memang tersedia.
                // Tabel riwayatstatusdokumen, riwayatpelayanan, dan
                // riwayataktivitas hanya memiliki createdat.
                $waktu = [];

                if (Schema::hasColumn($tabel, 'createdat')) {
                    $waktu['createdat'] = $now;
                }

                if (Schema::hasColumn($tabel, 'updatedat')) {
                    $waktu['updatedat'] = $now;
                }

                return DB::table($tabel)->insertGetId(
                    array_merge($kondisi, $data, $waktu)
                );
            };

            /*
            |--------------------------------------------------------------------------
            | 1. USER
            |--------------------------------------------------------------------------
            */

            $buatUser = function (
                string $username,
                string $nama,
                string $role,
                ?string $email = null,
                ?string $nohp = null
            ) use ($now) {
                // Semua akun demo menggunakan kredensial yang pasti:
                // username sesuai daftar akun dan password 123.
                $dataUser = [
                    'nama' => $nama,
                    'username' => $username,
                    'email' => $email,
                    'nohp' => $nohp,
                    'password' => Hash::make('123'),
                    'role' => $role,
                    'aktif' => true,
                    'updatedat' => $now,
                ];

                $user = DB::table('user')
                    ->where('username', $username)
                    ->first();

                if ($user) {
                    DB::table('user')
                        ->where('iduser', $user->iduser)
                        ->update($dataUser);

                    return $user->iduser;
                }

                $dataUser['createdat'] = $now;

                return DB::table('user')->insertGetId($dataUser);
            };

            $adminId = $buatUser(
                'admin',
                'Administrator SIMASDIK',
                'admin'
            );

            $petugasId = $buatUser(
                'petugas',
                'Petugas SIMASDIK',
                'petugas'
            );

            $petugas2Id = $buatUser(
                'petugas2',
                'Petugas SIMASDIK 2',
                'petugas'
            );

            /*
            |--------------------------------------------------------------------------
            | 2. JENIS SEKOLAH
            |--------------------------------------------------------------------------
            */

            $jenisSekolah = [
                ['PAUD', 'Pendidikan Anak Usia Dini'],
                ['TK', 'Taman Kanak-Kanak'],
                ['KB', 'Kelompok Bermain'],
                ['TPA', 'Taman Penitipan Anak'],
                ['SPS', 'Satuan PAUD Sejenis'],
                ['RA', 'Raudhatul Athfal'],
            ];

            foreach ($jenisSekolah as [$kode, $nama]) {
                $buatJikaBelumAda(
                    'jenissekolah',
                    ['kodejenis' => $kode],
                    [
                        'namajenis' => $nama,
                        'aktif' => true,
                    ],
                    'idjenis'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 3. KECAMATAN DAN DESA
            |--------------------------------------------------------------------------
            | Data wilayah berikut merupakan data contoh.
            | Sesuaikan dengan data wilayah resmi yang digunakan.
            |--------------------------------------------------------------------------
            */

            $kecamatanId = $buatJikaBelumAda(
                'kecamatan',
                ['namakecamatan' => 'Karang Baru'],
                [
                    'kodewilayah' => null,
                    'aktif' => true,
                ],
                'idkecamatan'
            );

            $desaBundarId = $buatJikaBelumAda(
                'desa',
                [
                    'idkecamatan' => $kecamatanId,
                    'namadesa' => 'Bundar',
                ],
                [
                    'kodewilayah' => null,
                    'aktif' => true,
                ],
                'iddesa'
            );

            $desaKarangBaruId = $buatJikaBelumAda(
                'desa',
                [
                    'idkecamatan' => $kecamatanId,
                    'namadesa' => 'Karang Baru',
                ],
                [
                    'kodewilayah' => null,
                    'aktif' => true,
                ],
                'iddesa'
            );

            /*
            |--------------------------------------------------------------------------
            | 4. SEKOLAH
            |--------------------------------------------------------------------------
            | NPSN berikut adalah NPSN DEMO untuk pengujian.
            |--------------------------------------------------------------------------
            */

            $daftarSekolah = [
                [
                    'npsn' => '69912345',
                    'nama' => 'PAUD Harapan Bangsa',
                    'kodejenis' => 'PAUD',
                    'iddesa' => $desaBundarId,
                ],
                [
                    'npsn' => '69912346',
                    'nama' => 'TK Melati Ceria',
                    'kodejenis' => 'TK',
                    'iddesa' => $desaKarangBaruId,
                ],
                [
                    'npsn' => '69912347',
                    'nama' => 'KB Bintang Kecil',
                    'kodejenis' => 'KB',
                    'iddesa' => $desaBundarId,
                ],
            ];

            $sekolahIds = [];

            foreach ($daftarSekolah as $data) {
                $idjenis = DB::table('jenissekolah')
                    ->where('kodejenis', $data['kodejenis'])
                    ->value('idjenis');

                $sekolahIds[] = $buatJikaBelumAda(
                    'sekolah',
                    ['npsn' => $data['npsn']],
                    [
                        'idjenis' => $idjenis,
                        'iddesa' => $data['iddesa'],
                        'dibuatoleh' => $petugasId,
                        'namasekolah' => $data['nama'],
                        'statussekolah' => 'swasta',
                        'tahunberdiri' => 2015,
                        'penyelenggara' => 'Yayasan Pendidikan',
                        'alamat' => 'Alamat contoh, Kabupaten Aceh Tamiang',
                        'rt' => '001',
                        'rw' => '001',
                        'kodepos' => null,
                        'latitude' => null,
                        'longitude' => null,
                        'placeid' => null,
                        'sumberlokasi' => null,
                        'fotosekolah' => null,
                        'statuspendataan' => 'terverifikasi',
                        'statusoperasional' => 'aktif',
                        'statuslokasi' => 'terverifikasi',
                    ],
                    'idsekolah'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 5. AKUN DAN DATA KEPALA SEKOLAH
            |--------------------------------------------------------------------------
            | Login Kepala Sekolah menggunakan NPSN sekolah.
            | Setiap akun kepala sekolah dihubungkan melalui iduser.
            |--------------------------------------------------------------------------
            */

            $daftarKepala = [
                [
                    'nama' => 'Kepala PAUD Harapan Bangsa',
                    'username' => 'kepala69912345',
                    'whatsapp' => '6281234567801',
                    'email' => 'kepala.pauddemo@example.test',
                ],
                [
                    'nama' => 'Kepala TK Melati Ceria',
                    'username' => 'kepala69912346',
                    'whatsapp' => '6281234567802',
                    'email' => 'kepala.tkdemo@example.test',
                ],
                [
                    'nama' => 'Kepala KB Bintang Kecil',
                    'username' => 'kepala69912347',
                    'whatsapp' => '6281234567803',
                    'email' => 'kepala.kbdemo@example.test',
                ],
            ];

            $kepalaIds = [];
            $kepalaUserIds = [];

            foreach ($daftarKepala as $i => $data) {
                $userId = $buatUser(
                    $data['username'],
                    $data['nama'],
                    'kepala_sekolah',
                    $data['email'],
                    $data['whatsapp']
                );

                $kepalaUserIds[] = $userId;

                $kepalaLama = DB::table('kepalasekolah')
                    ->where('idsekolah', $sekolahIds[$i])
                    ->where('statusaktif', true)
                    ->first();

                if ($kepalaLama) {
                    DB::table('kepalasekolah')
                        ->where('idkepala', $kepalaLama->idkepala)
                        ->update([
                            'iduser' => $userId,
                            'nama' => $data['nama'],
                            'whatsapp' => $data['whatsapp'],
                            'email' => $data['email'],
                            'persetujuanwhatsapp' => true,
                            'statusaktif' => true,
                            'updatedat' => $now,
                        ]);

                    $kepalaIds[] = $kepalaLama->idkepala;
                } else {
                    $kepalaIds[] = DB::table('kepalasekolah')->insertGetId([
                        'idsekolah' => $sekolahIds[$i],
                        'iduser' => $userId,
                        'nama' => $data['nama'],
                        'nik' => null,
                        'nohp' => $data['whatsapp'],
                        'whatsapp' => $data['whatsapp'],
                        'email' => $data['email'],
                        'tanggalmulai' => today()->subYear()->toDateString(),
                        'tanggalselesai' => null,
                        'persetujuanwhatsapp' => true,
                        'whatsappdiverifikasiat' => $now,
                        'statusaktif' => true,
                        'createdat' => $now,
                        'updatedat' => $now,
                    ]);
                }
            }

            /*
            |--------------------------------------------------------------------------
            | 6. VERIFIKASI LOKASI
            |--------------------------------------------------------------------------
            */

            foreach ($sekolahIds as $idsekolah) {
                $buatJikaBelumAda(
                    'verifikasilokasi',
                    [
                        'idsekolah' => $idsekolah,
                        'iduser' => $adminId,
                    ],
                    [
                        'alamatdicari' => 'Alamat contoh sekolah',
                        'latitudeditemukan' => null,
                        'longitudeditemukan' => null,
                        'sumberpeta' => 'Data contoh',
                        'placeid' => null,
                        'hasilverifikasi' => 'sesuai',
                        'catatan' => 'Data verifikasi contoh.',
                        'tanggalverifikasi' => $now,
                    ],
                    'idverifikasi'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 7. JENIS DOKUMEN
            |--------------------------------------------------------------------------
            */

            $jenisDokumen = [
                ['IZINOPERASIONAL', 'Izin Operasional', true],
                ['AKREDITASI', 'Sertifikat Akreditasi', false],
            ];

            foreach ($jenisDokumen as [$kode, $nama, $wajib]) {
                $buatJikaBelumAda(
                    'jenisdokumen',
                    ['kodedokumen' => $kode],
                    [
                        'namadokumen' => $nama,
                        'wajib' => $wajib,
                        'memilikimasaberlaku' => true,
                        'aktif' => true,
                    ],
                    'idjenisdokumen'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 8. DOKUMEN SEKOLAH
            |--------------------------------------------------------------------------
            */

            $dokumenIds = [];

            foreach ($sekolahIds as $i => $idsekolah) {
                $jenisIzin = DB::table('jenisdokumen')
                    ->where('kodedokumen', 'IZINOPERASIONAL')
                    ->value('idjenisdokumen');

                $jenisAkreditasi = DB::table('jenisdokumen')
                    ->where('kodedokumen', 'AKREDITASI')
                    ->value('idjenisdokumen');

                $dokumenIds[$i][] = $buatJikaBelumAda(
                    'dokumensekolah',
                    [
                        'idsekolah' => $idsekolah,
                        'idjenisdokumen' => $jenisIzin,
                        'nomordokumen' => 'IZIN-DEMO-' . ($i + 1),
                    ],
                    [
                        'iddokumensebelumnya' => null,
                        'diverifikasioleh' => $adminId,
                        'tanggalterbit' => today()->subYears(2)->toDateString(),
                        'mulaiberlaku' => today()->subYears(2)->toDateString(),
                        'tanggalberakhir' => today()->addDays(60)->toDateString(),
                        'filedokumen' => null,
                        'statusverifikasi' => 'terverifikasi',
                        'statusdokumen' => 'aktif',
                        'diverifikasipada' => $now,
                        'catatan' => 'Dokumen contoh untuk pengujian.',
                    ],
                    'iddokumen'
                );

                $dokumenIds[$i][] = $buatJikaBelumAda(
                    'dokumensekolah',
                    [
                        'idsekolah' => $idsekolah,
                        'idjenisdokumen' => $jenisAkreditasi,
                        'nomordokumen' => 'AKR-DEMO-' . ($i + 1),
                    ],
                    [
                        'iddokumensebelumnya' => null,
                        'diverifikasioleh' => $adminId,
                        'tanggalterbit' => today()->subYear()->toDateString(),
                        'mulaiberlaku' => today()->subYear()->toDateString(),
                        'tanggalberakhir' => today()->addDays(200)->toDateString(),
                        'filedokumen' => null,
                        'statusverifikasi' => 'terverifikasi',
                        'statusdokumen' => 'aktif',
                        'diverifikasipada' => $now,
                        'catatan' => 'Dokumen contoh untuk pengujian.',
                    ],
                    'iddokumen'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 9. RIWAYAT STATUS DOKUMEN
            |--------------------------------------------------------------------------
            */

            foreach ($dokumenIds as $daftar) {
                foreach ($daftar as $iddokumen) {
                    $buatJikaBelumAda(
                        'riwayatstatusdokumen',
                        [
                            'iddokumen' => $iddokumen,
                            'statusbaru' => 'terverifikasi',
                        ],
                        [
                            'iduser' => $adminId,
                            'statuslama' => 'menunggu',
                            'keterangan' => 'Dokumen telah diverifikasi.',
                        ],
                        'idriwayatstatus'
                    );
                }
            }

            /*
            |--------------------------------------------------------------------------
            | 10. JADWAL KERJA PETUGAS
            |--------------------------------------------------------------------------
            */

            foreach ([$petugasId, $petugas2Id] as $idpetugas) {
                foreach ([1, 2, 3, 4, 5] as $hari) {
                    $buatJikaBelumAda(
                        'jadwalkerjapetugas',
                        [
                            'iduser' => $idpetugas,
                            'hari' => $hari,
                            'jammulai' => '08:00:00',
                        ],
                        [
                            'jamselesai' => '16:00:00',
                            'aktif' => true,
                        ],
                        'idjadwal'
                    );
                }
            }

            /*
            |--------------------------------------------------------------------------
            | 11. STATUS PETUGAS
            |--------------------------------------------------------------------------
            */

            foreach ([$petugasId, $petugas2Id] as $idpetugas) {
                DB::table('statuspetugas')->updateOrInsert(
                    ['iduser' => $idpetugas],
                    [
                        'statusketersediaan' => 'sedang_melayani',
                        'mulaistatus' => $now,
                        'diperbaruipada' => $now,
                        'createdat' => $now,
                        'updatedat' => $now,
                    ]
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 12. PERMINTAAN PELAYANAN
            |--------------------------------------------------------------------------
            */

            $permintaan1 = $buatJikaBelumAda(
                'permintaanpelayanan',
                ['nomorpermintaan' => 'SIMASDIK-DEMO-001'],
                [
                    'idsekolah' => $sekolahIds[0],
                    'iduserpemohon' => $kepalaUserIds[0],
                    'jenispelayanan' => 'Perbaikan Data Sekolah',
                    'judul' => 'Permintaan pemeriksaan data sekolah',
                    'deskripsi' => 'Permintaan contoh untuk pengujian pelayanan.',
                    'prioritas' => 'normal',
                    'statuspermintaan' => 'sedang_dilayani',
                    'dibuatpada' => $now,
                    'selesaipada' => null,
                ],
                'idpermintaan'
            );

            $permintaan2 = $buatJikaBelumAda(
                'permintaanpelayanan',
                ['nomorpermintaan' => 'SIMASDIK-DEMO-002'],
                [
                    'idsekolah' => $sekolahIds[1],
                    'iduserpemohon' => $kepalaUserIds[1],
                    'jenispelayanan' => 'Konsultasi Dokumen',
                    'judul' => 'Konsultasi masa berlaku dokumen',
                    'deskripsi' => 'Permintaan contoh untuk pengujian pelayanan.',
                    'prioritas' => 'normal',
                    'statuspermintaan' => 'sedang_dilayani',
                    'dibuatpada' => $now,
                    'selesaipada' => null,
                ],
                'idpermintaan'
            );

            $permintaan3 = $buatJikaBelumAda(
                'permintaanpelayanan',
                ['nomorpermintaan' => 'SIMASDIK-DEMO-003'],
                [
                    'idsekolah' => $sekolahIds[2],
                    'iduserpemohon' => $kepalaUserIds[2],
                    'jenispelayanan' => 'Pemeriksaan Data',
                    'judul' => 'Pemeriksaan data sekolah selesai',
                    'deskripsi' => 'Permintaan contoh yang sudah selesai.',
                    'prioritas' => 'rendah',
                    'statuspermintaan' => 'selesai',
                    'dibuatpada' => now()->subDays(5),
                    'selesaipada' => now()->subDays(3),
                ],
                'idpermintaan'
            );

            /*
            |--------------------------------------------------------------------------
            | 13. TUGAS PETUGAS AKTIF
            |--------------------------------------------------------------------------
            */

            foreach (
                [
                    [$petugasId, $permintaan1],
                    [$petugas2Id, $permintaan2],
                ] as [$idpetugas, $idpermintaan]
            ) {
                DB::table('petugastugasaktif')->updateOrInsert(
                    ['iduser' => $idpetugas],
                    [
                        'idpermintaan' => $idpermintaan,
                        'diambilpada' => $now,
                    ]
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 14. PELAYANAN PETUGAS
            |--------------------------------------------------------------------------
            */

            $daftarPelayanan = [
                [$permintaan1, $petugasId, 'aktif', $now, null],
                [$permintaan2, $petugas2Id, 'aktif', $now, null],
                [$permintaan3, $petugasId, 'selesai', now()->subDays(5), now()->subDays(3)],
            ];

            foreach ($daftarPelayanan as [$idpermintaan, $idpetugas, $status, $diambil, $dilepaskan]) {
                $buatJikaBelumAda(
                    'pelayananpetugas',
                    [
                        'idpermintaan' => $idpermintaan,
                        'iduser' => $idpetugas,
                    ],
                    [
                        'diambilpada' => $diambil,
                        'dilepaskanpada' => $dilepaskan,
                        'statuspelayanan' => $status,
                        'alasanpelepasan' => null,
                    ],
                    'idpelayanan'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 15. RIWAYAT PELAYANAN
            |--------------------------------------------------------------------------
            */

            $riwayatPelayanan = [
                [$permintaan1, $petugasId, null, 'menunggu', 'Permintaan diterima.'],
                [$permintaan1, $petugasId, 'menunggu', 'sedang_dilayani', 'Petugas mengambil tugas.'],
                [$permintaan2, $petugas2Id, null, 'menunggu', 'Permintaan diterima.'],
                [$permintaan2, $petugas2Id, 'menunggu', 'sedang_dilayani', 'Petugas mengambil tugas.'],
                [$permintaan3, $petugasId, 'sedang_dilayani', 'selesai', 'Pelayanan telah selesai.'],
            ];

            foreach ($riwayatPelayanan as [$idpermintaan, $iduser, $lama, $baru, $keterangan]) {
                $buatJikaBelumAda(
                    'riwayatpelayanan',
                    [
                        'idpermintaan' => $idpermintaan,
                        'statusbaru' => $baru,
                        'keterangan' => $keterangan,
                    ],
                    [
                        'iduser' => $iduser,
                        'statuslama' => $lama,
                    ],
                    'idriwayat'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 16. ATURAN NOTIFIKASI
            |--------------------------------------------------------------------------
            */

            foreach ([90, 60, 30, 14, 7, 1, 0, -7] as $hari) {
                $label = $hari > 0
                    ? 'H-' . $hari
                    : ($hari === 0 ? 'Hari H' : 'H+' . abs($hari));

                $buatJikaBelumAda(
                    'aturannotifikasi',
                    [
                        'idjenisdokumen' => null,
                        'hari' => $hari,
                    ],
                    [
                        'namaaturan' => 'Pengingat ' . $label,
                        'templatepesan' => 'Yth. Kepala Sekolah {{namasekolah}}, dokumen {{namadokumen}} perlu diperhatikan. Mohon melakukan tindak lanjut.',
                        'aktif' => true,
                    ],
                    'idaturan'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 17. RIWAYAT NOTIFIKASI
            |--------------------------------------------------------------------------
            */

            $aturanH60 = DB::table('aturannotifikasi')
                ->where('hari', 60)
                ->whereNull('idjenisdokumen')
                ->value('idaturan');

            foreach (range(0, 2) as $i) {
                $buatJikaBelumAda(
                    'riwayatnotifikasi',
                    [
                        'kunciunik' => 'SIMASDIK-DEMO-NOTIF-' . ($i + 1),
                    ],
                    [
                        'idsekolah' => $sekolahIds[$i],
                        'iddokumen' => $dokumenIds[$i][0],
                        'idkepala' => $kepalaIds[$i],
                        'idaturan' => $aturanH60,
                        'nomortujuan' => $daftarKepala[$i]['whatsapp'],
                        'isipesan' => 'Pesan contoh pengingat masa berlaku dokumen sekolah.',
                        'providermessageid' => null,
                        'statuspengiriman' => $i === 0 ? 'terkirim' : 'menunggu',
                        'waktudijadwalkan' => $now,
                        'waktudikirim' => $i === 0 ? $now : null,
                        'pesanerror' => null,
                    ],
                    'idnotifikasi'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 18. PENGAJUAN PERUBAHAN SEKOLAH
            |--------------------------------------------------------------------------
            */

            $buatJikaBelumAda(
                'pengajuanperubahansekolah',
                [
                    'idsekolah' => $sekolahIds[0],
                    'jenisperubahan' => 'Perubahan alamat sekolah',
                ],
                [
                    'iduser' => $kepalaUserIds[0],
                    'datasebelum' => json_encode([
                        'alamat' => 'Alamat lama contoh',
                    ]),
                    'datausulan' => json_encode([
                        'alamat' => 'Alamat usulan contoh',
                    ]),
                    'statuspengajuan' => 'menunggu',
                    'diverifikasioleh' => null,
                    'catatan' => null,
                    'diverifikasipada' => null,
                ],
                'idpengajuan'
            );

            /*
            |--------------------------------------------------------------------------
            | 19. RIWAYAT AKTIVITAS
            |--------------------------------------------------------------------------
            */

            $aktivitas = [
                [$adminId, 'Menambahkan data sekolah', 'sekolah', $sekolahIds[0]],
                [$adminId, 'Memverifikasi lokasi sekolah', 'sekolah', $sekolahIds[0]],
                [$petugasId, 'Mengambil tugas pelayanan', 'permintaanpelayanan', $permintaan1],
                [$kepalaUserIds[0], 'Mengajukan perubahan sekolah', 'pengajuanperubahansekolah', null],
            ];

            foreach ($aktivitas as [$iduser, $teks, $tabel, $idreferensi]) {
                $buatJikaBelumAda(
                    'riwayataktivitas',
                    [
                        'iduser' => $iduser,
                        'aktivitas' => $teks,
                        'tabelreferensi' => $tabel,
                        'idreferensi' => $idreferensi,
                    ],
                    [
                        'datasebelum' => null,
                        'datasesudah' => null,
                        'ipaddress' => '127.0.0.1',
                        'useragent' => 'Seeder SIMASDIK',
                    ],
                    'idaktivitas'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 20. PENGATURAN APLIKASI
            |--------------------------------------------------------------------------
            */

            $pengaturan = [
                'namaaplikasi' => 'SIMASDIK',
                'namalengkap' => 'Sistem Informasi Masa Berlaku Satuan Pendidikan',
                'wilayahkabupaten' => 'Kabupaten Aceh Tamiang',
                'timezone' => 'Asia/Jakarta',
            ];

            foreach ($pengaturan as $kunci => $nilai) {
                DB::table('pengaturanaplikasi')->updateOrInsert(
                    ['kunci' => $kunci],
                    [
                        'nilai' => $nilai,
                        'keterangan' => 'Pengaturan aplikasi SIMASDIK',
                        'createdat' => $now,
                        'updatedat' => $now,
                    ]
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 21. STATUS PETUGAS DAN DATA PENDUKUNG
            |--------------------------------------------------------------------------
            | Tabel statuspetugas sudah diisi pada bagian 11.
            | Semua 21 tabel SIMASDIK telah mendapatkan data.
            |--------------------------------------------------------------------------
            */
        });
    }
}

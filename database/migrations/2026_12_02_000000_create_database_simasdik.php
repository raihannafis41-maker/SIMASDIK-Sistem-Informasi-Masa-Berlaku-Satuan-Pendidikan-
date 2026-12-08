<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private function waktu(Blueprint $table): void
    {
        $table->timestamp('createdat')->nullable();
        $table->timestamp('updatedat')->nullable();
    }

    public function up(): void
    {
        /*
         * SIMASDIK
         * Sistem Informasi Masa Berlaku Satuan Pendidikan
         * Seluruh nama tabel dan kolom menggunakan huruf kecil tanpa underscore.
         */

        Schema::create('user', function (Blueprint $table) {
            $table->id('iduser');
            $table->string('nama', 150);
            $table->string('username', 60)->unique();
            $table->string('email', 150)->nullable()->unique();
            $table->string('nohp', 20)->nullable();
            $table->string('password');
            $table->enum('role', ['admin', 'petugas', 'kepala_sekolah']);
            $table->boolean('aktif')->default(true);
            $table->string('remembertoken', 100)->nullable();
            $table->timestamp('emailverifiedat')->nullable();
            $this->waktu($table);
        });

        Schema::create('jenissekolah', function (Blueprint $table) {
            $table->id('idjenis');
            $table->string('kodejenis', 20)->unique();
            $table->string('namajenis', 80)->unique();
            $table->boolean('aktif')->default(true);
            $this->waktu($table);
        });

        Schema::create('kecamatan', function (Blueprint $table) {
            $table->id('idkecamatan');
            $table->string('namakecamatan', 100);
            $table->string('kodewilayah', 30)->nullable()->unique();
            $table->boolean('aktif')->default(true);
            $this->waktu($table);
        });

        Schema::create('desa', function (Blueprint $table) {
            $table->id('iddesa');
            $table->unsignedBigInteger('idkecamatan');
            $table->string('namadesa', 120);
            $table->string('kodewilayah', 30)->nullable()->unique();
            $table->boolean('aktif')->default(true);
            $this->waktu($table);
            $table->foreign('idkecamatan')->references('idkecamatan')->on('kecamatan')->cascadeOnUpdate()->restrictOnDelete();
            $table->index(['idkecamatan', 'namadesa']);
        });

        Schema::create('sekolah', function (Blueprint $table) {
            $table->id('idsekolah');
            $table->unsignedBigInteger('idjenis');
            $table->unsignedBigInteger('iddesa')->nullable();
            $table->unsignedBigInteger('dibuatoleh')->nullable();
            $table->string('npsn', 20)->nullable()->unique();
            $table->string('namasekolah', 180);
            $table->enum('statussekolah', ['negeri', 'swasta'])->default('swasta');
            $table->year('tahunberdiri')->nullable();
            $table->string('penyelenggara', 150)->nullable();
            $table->text('alamat');
            $table->string('rt', 5)->nullable();
            $table->string('rw', 5)->nullable();
            $table->string('kodepos', 10)->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('placeid', 191)->nullable();
            $table->string('sumberlokasi', 50)->nullable();
            $table->string('fotosekolah')->nullable();
            $table->enum('statuspendataan', ['belum_diverifikasi', 'terverifikasi', 'perlu_perbaikan'])->default('belum_diverifikasi');
            $table->enum('statusoperasional', ['aktif', 'tutup_sementara', 'tutup_permanen'])->default('aktif');
            $table->enum('statuslokasi', ['belum_diverifikasi', 'terverifikasi', 'perlu_perbaikan'])->default('belum_diverifikasi');
            $this->waktu($table);
            $table->foreign('idjenis')->references('idjenis')->on('jenissekolah')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreign('iddesa')->references('iddesa')->on('desa')->nullOnDelete();
            $table->foreign('dibuatoleh')->references('iduser')->on('user')->nullOnDelete();
            $table->index(['namasekolah', 'statusoperasional']);
        });

        Schema::create('kepalasekolah', function (Blueprint $table) {
            $table->id('idkepala');
            $table->unsignedBigInteger('idsekolah');
            $table->unsignedBigInteger('iduser')->nullable();
            $table->string('nama', 150);
            $table->string('nik', 30)->nullable();
            $table->string('nohp', 20)->nullable();
            $table->string('whatsapp', 20)->nullable();
            $table->string('email', 150)->nullable();
            $table->date('tanggalmulai')->nullable();
            $table->date('tanggalselesai')->nullable();
            $table->boolean('persetujuanwhatsapp')->default(false);
            $table->timestamp('whatsappdiverifikasiat')->nullable();
            $table->boolean('statusaktif')->default(true);
            $this->waktu($table);
            $table->foreign('idsekolah')->references('idsekolah')->on('sekolah')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('iduser')->references('iduser')->on('user')->nullOnDelete();
            $table->index(['idsekolah', 'statusaktif']);
        });

        Schema::create('verifikasilokasi', function (Blueprint $table) {
            $table->id('idverifikasi');
            $table->unsignedBigInteger('idsekolah');
            $table->unsignedBigInteger('iduser');
            $table->text('alamatdicari');
            $table->decimal('latitudeditemukan', 10, 7)->nullable();
            $table->decimal('longitudeditemukan', 10, 7)->nullable();
            $table->string('sumberpeta', 60)->nullable();
            $table->string('placeid', 191)->nullable();
            $table->enum('hasilverifikasi', ['sesuai', 'tidak_sesuai', 'perlu_pemeriksaan'])->default('perlu_pemeriksaan');
            $table->text('catatan')->nullable();
            $table->timestamp('tanggalverifikasi')->nullable();
            $this->waktu($table);
            $table->foreign('idsekolah')->references('idsekolah')->on('sekolah')->cascadeOnDelete();
            $table->foreign('iduser')->references('iduser')->on('user')->restrictOnDelete();
        });

        Schema::create('jenisdokumen', function (Blueprint $table) {
            $table->id('idjenisdokumen');
            $table->string('kodedokumen', 30)->unique();
            $table->string('namadokumen', 120);
            $table->boolean('wajib')->default(true);
            $table->boolean('memilikimasaberlaku')->default(true);
            $table->boolean('aktif')->default(true);
            $this->waktu($table);
        });

        Schema::create('dokumensekolah', function (Blueprint $table) {
            $table->id('iddokumen');
            $table->unsignedBigInteger('idsekolah');
            $table->unsignedBigInteger('idjenisdokumen');
            $table->unsignedBigInteger('iddokumensebelumnya')->nullable();
            $table->unsignedBigInteger('diverifikasioleh')->nullable();
            $table->string('nomordokumen', 120)->nullable();
            $table->date('tanggalterbit')->nullable();
            $table->date('mulaiberlaku')->nullable();
            $table->date('tanggalberakhir')->nullable();
            $table->string('filedokumen')->nullable();
            $table->enum('statusverifikasi', ['menunggu', 'terverifikasi', 'ditolak', 'perlu_perbaikan'])->default('menunggu');
            $table->enum('statusdokumen', ['aktif', 'digantikan', 'tidak_berlaku'])->default('aktif');
            $table->timestamp('diverifikasipada')->nullable();
            $table->text('catatan')->nullable();
            $this->waktu($table);
            $table->foreign('idsekolah')->references('idsekolah')->on('sekolah')->cascadeOnDelete();
            $table->foreign('idjenisdokumen')->references('idjenisdokumen')->on('jenisdokumen')->restrictOnDelete();
            $table->foreign('iddokumensebelumnya')->references('iddokumen')->on('dokumensekolah')->nullOnDelete();
            $table->foreign('diverifikasioleh')->references('iduser')->on('user')->nullOnDelete();
            $table->index(['idsekolah', 'idjenisdokumen', 'statusdokumen']);
            $table->index(['tanggalberakhir', 'statusverifikasi']);
        });

        Schema::create('riwayatstatusdokumen', function (Blueprint $table) {
            $table->id('idriwayatstatus');
            $table->unsignedBigInteger('iddokumen');
            $table->unsignedBigInteger('iduser')->nullable();
            $table->string('statuslama', 50)->nullable();
            $table->string('statusbaru', 50);
            $table->text('keterangan')->nullable();
            $table->timestamp('createdat')->nullable();
            $table->foreign('iddokumen')->references('iddokumen')->on('dokumensekolah')->cascadeOnDelete();
            $table->foreign('iduser')->references('iduser')->on('user')->nullOnDelete();
        });

        Schema::create('jadwalkerjapetugas', function (Blueprint $table) {
            $table->id('idjadwal');
            $table->unsignedBigInteger('iduser');
            $table->unsignedTinyInteger('hari');
            $table->time('jammulai');
            $table->time('jamselesai');
            $table->boolean('aktif')->default(true);
            $this->waktu($table);
            $table->foreign('iduser')->references('iduser')->on('user')->cascadeOnDelete();
            $table->unique(['iduser', 'hari', 'jammulai']);
        });

        Schema::create('statuspetugas', function (Blueprint $table) {
            $table->unsignedBigInteger('iduser')->primary();
            $table->enum('statusketersediaan', ['tersedia', 'sedang_melayani', 'istirahat', 'tidak_tersedia', 'selesai_bekerja'])->default('tidak_tersedia');
            $table->timestamp('mulaistatus')->nullable();
            $table->timestamp('diperbaruipada')->nullable();
            $this->waktu($table);
            $table->foreign('iduser')->references('iduser')->on('user')->cascadeOnDelete();
        });

        Schema::create('permintaanpelayanan', function (Blueprint $table) {
            $table->id('idpermintaan');
            $table->unsignedBigInteger('idsekolah');
            $table->unsignedBigInteger('iduserpemohon')->nullable();
            $table->string('nomorpermintaan', 40)->unique();
            $table->string('jenispelayanan', 100);
            $table->string('judul', 180);
            $table->text('deskripsi')->nullable();
            $table->enum('prioritas', ['rendah', 'normal', 'tinggi', 'mendesak'])->default('normal');
            $table->enum('statuspermintaan', ['menunggu', 'sedang_dilayani', 'ditunda', 'selesai', 'dibatalkan'])->default('menunggu');
            $table->timestamp('dibuatpada')->nullable();
            $table->timestamp('selesaipada')->nullable();
            $this->waktu($table);
            $table->foreign('idsekolah')->references('idsekolah')->on('sekolah')->cascadeOnDelete();
            $table->foreign('iduserpemohon')->references('iduser')->on('user')->nullOnDelete();
            $table->index(['statuspermintaan', 'prioritas']);
        });

        Schema::create('petugastugasaktif', function (Blueprint $table) {
            $table->unsignedBigInteger('iduser')->primary();
            $table->unsignedBigInteger('idpermintaan')->unique();
            $table->timestamp('diambilpada');
            $table->foreign('iduser')->references('iduser')->on('user')->cascadeOnDelete();
            $table->foreign('idpermintaan')->references('idpermintaan')->on('permintaanpelayanan')->cascadeOnDelete();
        });

        Schema::create('pelayananpetugas', function (Blueprint $table) {
            $table->id('idpelayanan');
            $table->unsignedBigInteger('idpermintaan');
            $table->unsignedBigInteger('iduser');
            $table->timestamp('diambilpada');
            $table->timestamp('dilepaskanpada')->nullable();
            $table->enum('statuspelayanan', ['aktif', 'dilepaskan', 'selesai'])->default('aktif');
            $table->text('alasanpelepasan')->nullable();
            $this->waktu($table);
            $table->foreign('idpermintaan')->references('idpermintaan')->on('permintaanpelayanan')->cascadeOnDelete();
            $table->foreign('iduser')->references('iduser')->on('user')->restrictOnDelete();
            $table->index(['idpermintaan', 'iduser', 'statuspelayanan']);
        });

        Schema::create('riwayatpelayanan', function (Blueprint $table) {
            $table->id('idriwayat');
            $table->unsignedBigInteger('idpermintaan');
            $table->unsignedBigInteger('iduser')->nullable();
            $table->string('statuslama', 50)->nullable();
            $table->string('statusbaru', 50);
            $table->text('keterangan')->nullable();
            $table->timestamp('createdat')->nullable();
            $table->foreign('idpermintaan')->references('idpermintaan')->on('permintaanpelayanan')->cascadeOnDelete();
            $table->foreign('iduser')->references('iduser')->on('user')->nullOnDelete();
        });

        Schema::create('aturannotifikasi', function (Blueprint $table) {
            $table->id('idaturan');
            $table->unsignedBigInteger('idjenisdokumen')->nullable();
            $table->integer('hari');
            $table->string('namaaturan', 100);
            $table->text('templatepesan');
            $table->boolean('aktif')->default(true);
            $this->waktu($table);
            $table->foreign('idjenisdokumen')->references('idjenisdokumen')->on('jenisdokumen')->nullOnDelete();
            $table->index(['idjenisdokumen', 'hari', 'aktif']);
        });

        Schema::create('riwayatnotifikasi', function (Blueprint $table) {
            $table->id('idnotifikasi');
            $table->unsignedBigInteger('idsekolah');
            $table->unsignedBigInteger('iddokumen');
            $table->unsignedBigInteger('idkepala')->nullable();
            $table->unsignedBigInteger('idaturan')->nullable();
            $table->string('nomortujuan', 20);
            $table->text('isipesan');
            $table->string('providermessageid', 191)->nullable();
            $table->enum('statuspengiriman', ['menunggu', 'terkirim', 'gagal', 'dibatalkan'])->default('menunggu');
            $table->timestamp('waktudijadwalkan')->nullable();
            $table->timestamp('waktudikirim')->nullable();
            $table->text('pesanerror')->nullable();
            $table->string('kunciunik', 191)->unique();
            $this->waktu($table);
            $table->foreign('idsekolah')->references('idsekolah')->on('sekolah')->cascadeOnDelete();
            $table->foreign('iddokumen')->references('iddokumen')->on('dokumensekolah')->cascadeOnDelete();
            $table->foreign('idkepala')->references('idkepala')->on('kepalasekolah')->nullOnDelete();
            $table->foreign('idaturan')->references('idaturan')->on('aturannotifikasi')->nullOnDelete();
            $table->index(['statuspengiriman', 'waktudijadwalkan']);
        });

        Schema::create('pengajuanperubahansekolah', function (Blueprint $table) {
            $table->id('idpengajuan');
            $table->unsignedBigInteger('idsekolah');
            $table->unsignedBigInteger('iduser');
            $table->string('jenisperubahan', 100);
            $table->json('datasebelum')->nullable();
            $table->json('datausulan');
            $table->enum('statuspengajuan', ['menunggu', 'disetujui', 'ditolak', 'perlu_perbaikan'])->default('menunggu');
            $table->unsignedBigInteger('diverifikasioleh')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamp('diverifikasipada')->nullable();
            $this->waktu($table);
            $table->foreign('idsekolah')->references('idsekolah')->on('sekolah')->cascadeOnDelete();
            $table->foreign('iduser')->references('iduser')->on('user')->restrictOnDelete();
            $table->foreign('diverifikasioleh')->references('iduser')->on('user')->nullOnDelete();
        });

        Schema::create('riwayataktivitas', function (Blueprint $table) {
            $table->id('idaktivitas');
            $table->unsignedBigInteger('iduser')->nullable();
            $table->string('aktivitas', 180);
            $table->string('tabelreferensi', 100)->nullable();
            $table->unsignedBigInteger('idreferensi')->nullable();
            $table->json('datasebelum')->nullable();
            $table->json('datasesudah')->nullable();
            $table->string('ipaddress', 45)->nullable();
            $table->text('useragent')->nullable();
            $table->timestamp('createdat')->nullable();
            $table->foreign('iduser')->references('iduser')->on('user')->nullOnDelete();
        });

        Schema::create('pengaturanaplikasi', function (Blueprint $table) {
            $table->id('idpengaturan');
            $table->string('kunci', 100)->unique();
            $table->text('nilai')->nullable();
            $table->text('keterangan')->nullable();
            $this->waktu($table);
        });

        // DATA MASTER AWAL SIMASDIK
        $sekarang = now();

        DB::table('jenissekolah')->insert([
            ['kodejenis' => 'PAUD', 'namajenis' => 'Pendidikan Anak Usia Dini', 'aktif' => true, 'createdat' => $sekarang, 'updatedat' => $sekarang],
            ['kodejenis' => 'TK', 'namajenis' => 'Taman Kanak-Kanak', 'aktif' => true, 'createdat' => $sekarang, 'updatedat' => $sekarang],
            ['kodejenis' => 'KB', 'namajenis' => 'Kelompok Bermain', 'aktif' => true, 'createdat' => $sekarang, 'updatedat' => $sekarang],
            ['kodejenis' => 'TPA', 'namajenis' => 'Taman Penitipan Anak', 'aktif' => true, 'createdat' => $sekarang, 'updatedat' => $sekarang],
            ['kodejenis' => 'SPS', 'namajenis' => 'Satuan PAUD Sejenis', 'aktif' => true, 'createdat' => $sekarang, 'updatedat' => $sekarang],
            ['kodejenis' => 'RA', 'namajenis' => 'Raudhatul Athfal', 'aktif' => true, 'createdat' => $sekarang, 'updatedat' => $sekarang],
        ]);

        DB::table('jenisdokumen')->insert([
            ['kodedokumen' => 'IZINOPERASIONAL', 'namadokumen' => 'Izin Operasional', 'wajib' => true, 'memilikimasaberlaku' => true, 'aktif' => true, 'createdat' => $sekarang, 'updatedat' => $sekarang],
            ['kodedokumen' => 'AKREDITASI', 'namadokumen' => 'Sertifikat Akreditasi', 'wajib' => false, 'memilikimasaberlaku' => true, 'aktif' => true, 'createdat' => $sekarang, 'updatedat' => $sekarang],
        ]);

        $aturan = [];
        foreach ([90, 60, 30, 14, 7, 1, 0, -7] as $hari) {
            $label = $hari > 0 ? 'H-' . $hari : ($hari === 0 ? 'Hari H' : 'H+' . abs($hari));
            $aturan[] = [
                'idjenisdokumen' => null,
                'hari' => $hari,
                'namaaturan' => 'Pengingat ' . $label,
                'templatepesan' => 'Yth. Kepala Sekolah {{namasekolah}}, dokumen {{namadokumen}} {{keteranganmasa}}. Mohon melakukan tindak lanjut melalui SIMASDIK.',
                'aktif' => true,
                'createdat' => $sekarang,
                'updatedat' => $sekarang,
            ];
        }
        DB::table('aturannotifikasi')->insert($aturan);

        DB::table('pengaturanaplikasi')->insert([
            ['kunci' => 'namaaplikasi', 'nilai' => 'SIMASDIK', 'keterangan' => 'Nama singkat aplikasi', 'createdat' => $sekarang, 'updatedat' => $sekarang],
            ['kunci' => 'namalengkap', 'nilai' => 'Sistem Informasi Masa Berlaku Satuan Pendidikan', 'keterangan' => 'Nama lengkap aplikasi', 'createdat' => $sekarang, 'updatedat' => $sekarang],
            ['kunci' => 'wilayahkabupaten', 'nilai' => 'Kabupaten Aceh Tamiang', 'keterangan' => 'Wilayah operasional aplikasi', 'createdat' => $sekarang, 'updatedat' => $sekarang],
            ['kunci' => 'timezone', 'nilai' => 'Asia/Jakarta', 'keterangan' => 'Zona waktu aplikasi', 'createdat' => $sekarang, 'updatedat' => $sekarang],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaturanaplikasi');
        Schema::dropIfExists('riwayataktivitas');
        Schema::dropIfExists('pengajuanperubahansekolah');
        Schema::dropIfExists('riwayatnotifikasi');
        Schema::dropIfExists('aturannotifikasi');
        Schema::dropIfExists('riwayatpelayanan');
        Schema::dropIfExists('pelayananpetugas');
        Schema::dropIfExists('petugastugasaktif');
        Schema::dropIfExists('permintaanpelayanan');
        Schema::dropIfExists('statuspetugas');
        Schema::dropIfExists('jadwalkerjapetugas');
        Schema::dropIfExists('riwayatstatusdokumen');
        Schema::dropIfExists('dokumensekolah');
        Schema::dropIfExists('jenisdokumen');
        Schema::dropIfExists('verifikasilokasi');
        Schema::dropIfExists('kepalasekolah');
        Schema::dropIfExists('sekolah');
        Schema::dropIfExists('desa');
        Schema::dropIfExists('kecamatan');
        Schema::dropIfExists('jenissekolah');
        Schema::dropIfExists('user');
    }
};

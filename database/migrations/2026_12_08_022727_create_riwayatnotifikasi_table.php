
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayatnotifikasi', function (Blueprint $table) {
            $table->bigIncrements('idnotifikasi');

            $table->unsignedBigInteger('idsekolah')->nullable();
            $table->unsignedBigInteger('iddokumen')->nullable();
            $table->unsignedBigInteger('iduser')->nullable();

            $table->string('nomortujuan', 20);
            $table->text('isipesan');

            $table->enum('statuspengiriman', [
                'berhasil',
                'gagal',
            ])->default('gagal');

            $table->string('messageid')->nullable();
            $table->json('responseapi')->nullable();

            $table->dateTime('createdat')->nullable();
            $table->dateTime('updatedat')->nullable();

            $table->index('idsekolah');
            $table->index('iddokumen');
            $table->index('iduser');
            $table->index('statuspengiriman');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayatnotifikasi');
    }
};

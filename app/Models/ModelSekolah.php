<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModelSekolah extends Model
{
    protected $table = 'sekolah';
    protected $primaryKey = 'idsekolah';

    public $timestamps = true;

    const CREATED_AT = 'createdat';
    const UPDATED_AT = 'updatedat';

    protected $fillable = [
        'idjenis',
        'iddesa',
        'dibuatoleh',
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
        'placeid',
        'sumberlokasi',
        'fotosekolah',
        'statuspendataan',
        'statusoperasional',
        'statuslokasi',
    ];

    protected function casts(): array
    {
        return [
            'idjenis' => 'integer',
            'iddesa' => 'integer',
            'dibuatoleh' => 'integer',
            'tahunberdiri' => 'integer',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
        ];
    }

    public function jenisSekolah()
    {
        return $this->belongsTo(
            ModelJenisSekolah::class,
            'idjenis',
            'idjenis'
        );
    }

    public function desa()
    {
        return $this->belongsTo(
            ModelDesa::class,
            'iddesa',
            'iddesa'
        );
    }

    public function petugasPembuat()
    {
        return $this->belongsTo(
            ModelUser::class,
            'dibuatoleh',
            'iduser'
        );
    }

    public function kepalaSekolah()
    {
        return $this->hasMany(
            ModelKepalaSekolah::class,
            'idsekolah',
            'idsekolah'
        );
    }

    public function kepalaSekolahAktif()
    {
        return $this->hasOne(
            ModelKepalaSekolah::class,
            'idsekolah',
            'idsekolah'
        )->where('statusaktif', true);
    }

    public function verifikasiLokasi()
    {
        return $this->hasMany(
            ModelVerifikasiLokasi::class,
            'idsekolah',
            'idsekolah'
        );
    }

    public function dokumen()
    {
        return $this->hasMany(
            ModelDokumenSekolah::class,
            'idsekolah',
            'idsekolah'
        );
    }

    public function permintaanPelayanan()
    {
        return $this->hasMany(
            ModelPermintaanPelayanan::class,
            'idsekolah',
            'idsekolah'
        );
    }

    public function pengajuanPerubahan()
    {
        return $this->hasMany(
            ModelPengajuanPerubahanSekolah::class,
            'idsekolah',
            'idsekolah'
        );
    }

    public function riwayatNotifikasi()
    {
        return $this->hasMany(
            ModelRiwayatNotifikasi::class,
            'idsekolah',
            'idsekolah'
        );
    }
}

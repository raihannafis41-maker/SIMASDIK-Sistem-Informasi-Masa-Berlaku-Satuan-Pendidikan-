<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModelPermintaanPelayanan extends Model
{
    protected $table = 'permintaanpelayanan';
    protected $primaryKey = 'idpermintaan';

    public $timestamps = true;

    const CREATED_AT = 'createdat';
    const UPDATED_AT = 'updatedat';

    protected $fillable = [
        'idsekolah',
        'iduserpemohon',
        'nomorpermintaan',
        'jenispelayanan',
        'judul',
        'deskripsi',
        'prioritas',
        'statuspermintaan',
        'dibuatpada',
        'selesaipada',
    ];

    protected function casts(): array
    {
        return [
            'idsekolah' => 'integer',
            'iduserpemohon' => 'integer',
            'dibuatpada' => 'datetime',
            'selesaipada' => 'datetime',
        ];
    }

    public function sekolah()
    {
        return $this->belongsTo(
            ModelSekolah::class,
            'idsekolah',
            'idsekolah'
        );
    }

    public function pemohon()
    {
        return $this->belongsTo(
            ModelUser::class,
            'iduserpemohon',
            'iduser'
        );
    }

    public function tugasAktif()
    {
        return $this->hasOne(
            ModelPetugasTugasAktif::class,
            'idpermintaan',
            'idpermintaan'
        );
    }

    public function pelayananPetugas()
    {
        return $this->hasMany(
            ModelPelayananPetugas::class,
            'idpermintaan',
            'idpermintaan'
        );
    }

    public function riwayatPelayanan()
    {
        return $this->hasMany(
            ModelRiwayatPelayanan::class,
            'idpermintaan',
            'idpermintaan'
        );
    }
}

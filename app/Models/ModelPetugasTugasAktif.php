<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModelPetugasTugasAktif extends Model
{
    protected $table = 'petugastugasaktif';
    protected $primaryKey = 'iduser';

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'iduser',
        'idpermintaan',
        'diambilpada',
    ];

    protected function casts(): array
    {
        return [
            'iduser' => 'integer',
            'idpermintaan' => 'integer',
            'diambilpada' => 'datetime',
        ];
    }

    public function petugas()
    {
        return $this->belongsTo(
            ModelUser::class,
            'iduser',
            'iduser'
        );
    }

    public function permintaan()
    {
        return $this->belongsTo(
            ModelPermintaanPelayanan::class,
            'idpermintaan',
            'idpermintaan'
        );
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModelPelayananPetugas extends Model
{
    protected $table = 'pelayananpetugas';
    protected $primaryKey = 'idpelayanan';

    public $timestamps = true;

    const CREATED_AT = 'createdat';
    const UPDATED_AT = 'updatedat';

    protected $fillable = [
        'idpermintaan',
        'iduser',
        'diambilpada',
        'dilepaskanpada',
        'statuspelayanan',
        'alasanpelepasan',
    ];

    protected function casts(): array
    {
        return [
            'idpermintaan' => 'integer',
            'iduser' => 'integer',
            'diambilpada' => 'datetime',
            'dilepaskanpada' => 'datetime',
        ];
    }

    public function permintaan()
    {
        return $this->belongsTo(
            ModelPermintaanPelayanan::class,
            'idpermintaan',
            'idpermintaan'
        );
    }

    public function petugas()
    {
        return $this->belongsTo(
            ModelUser::class,
            'iduser',
            'iduser'
        );
    }
}

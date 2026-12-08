<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModelJadwalKerjaPetugas extends Model
{
    protected $table = 'jadwalkerjapetugas';
    protected $primaryKey = 'idjadwal';

    public $timestamps = true;

    const CREATED_AT = 'createdat';
    const UPDATED_AT = 'updatedat';

    protected $fillable = [
        'iduser',
        'hari',
        'jammulai',
        'jamselesai',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'iduser' => 'integer',
            'hari' => 'integer',
            'aktif' => 'boolean',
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
}

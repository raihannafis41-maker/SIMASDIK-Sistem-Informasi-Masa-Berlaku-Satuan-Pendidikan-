<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModelRiwayatAktivitas extends Model
{
    protected $table = 'riwayataktivitas';
    protected $primaryKey = 'idaktivitas';

    public $timestamps = true;

    const CREATED_AT = 'createdat';
    const UPDATED_AT = null;

    protected $fillable = [
        'iduser',
        'aktivitas',
        'tabelreferensi',
        'idreferensi',
        'datasebelum',
        'datasesudah',
        'ipaddress',
        'useragent',
        'createdat',
    ];

    protected function casts(): array
    {
        return [
            'iduser' => 'integer',
            'idreferensi' => 'integer',
            'datasebelum' => 'array',
            'datasesudah' => 'array',
            'createdat' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(
            ModelUser::class,
            'iduser',
            'iduser'
        );
    }
}

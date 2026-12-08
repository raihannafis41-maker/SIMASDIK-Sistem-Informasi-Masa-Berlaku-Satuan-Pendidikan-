<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModelRiwayatStatusDokumen extends Model
{
    protected $table = 'riwayatstatusdokumen';
    protected $primaryKey = 'idriwayatstatus';

    public $timestamps = true;

    const CREATED_AT = 'createdat';
    const UPDATED_AT = null;

    protected $fillable = [
        'iddokumen',
        'iduser',
        'statuslama',
        'statusbaru',
        'keterangan',
        'createdat',
    ];

    protected function casts(): array
    {
        return [
            'iddokumen' => 'integer',
            'iduser' => 'integer',
            'createdat' => 'datetime',
        ];
    }

    public function dokumen()
    {
        return $this->belongsTo(
            ModelDokumenSekolah::class,
            'iddokumen',
            'iddokumen'
        );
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

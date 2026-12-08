<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModelStatusPetugas extends Model
{
    protected $table = 'statuspetugas';
    protected $primaryKey = 'iduser';

    public $incrementing = false;

    public $timestamps = true;

    const CREATED_AT = 'createdat';
    const UPDATED_AT = 'updatedat';

    protected $fillable = [
        'iduser',
        'statusketersediaan',
        'mulaistatus',
        'diperbaruipada',
    ];

    protected function casts(): array
    {
        return [
            'iduser' => 'integer',
            'mulaistatus' => 'datetime',
            'diperbaruipada' => 'datetime',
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

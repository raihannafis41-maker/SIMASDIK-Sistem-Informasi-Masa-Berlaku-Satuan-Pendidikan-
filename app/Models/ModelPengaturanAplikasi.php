<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModelPengaturanAplikasi extends Model
{
    protected $table = 'pengaturanaplikasi';
    protected $primaryKey = 'idpengaturan';

    public $timestamps = true;

    const CREATED_AT = 'createdat';
    const UPDATED_AT = 'updatedat';

    protected $fillable = [
        'kunci',
        'nilai',
        'keterangan',
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModelDesa extends Model
{
    protected $table = 'desa';
    protected $primaryKey = 'iddesa';

    public $timestamps = true;

    const CREATED_AT = 'createdat';
    const UPDATED_AT = 'updatedat';

    protected $fillable = [
        'idkecamatan',
        'namadesa',
        'kodewilayah',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'idkecamatan' => 'integer',
            'aktif' => 'boolean',
        ];
    }

    public function kecamatan()
    {
        return $this->belongsTo(
            ModelKecamatan::class,
            'idkecamatan',
            'idkecamatan'
        );
    }

    public function sekolah()
    {
        return $this->hasMany(ModelSekolah::class, 'iddesa', 'iddesa');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModelKecamatan extends Model
{
    protected $table = 'kecamatan';
    protected $primaryKey = 'idkecamatan';

    public $timestamps = true;

    const CREATED_AT = 'createdat';
    const UPDATED_AT = 'updatedat';

    protected $fillable = [
        'namakecamatan',
        'kodewilayah',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'aktif' => 'boolean',
        ];
    }

    public function desa()
    {
        return $this->hasMany(ModelDesa::class, 'idkecamatan', 'idkecamatan');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModelJenisSekolah extends Model
{
    protected $table = 'jenissekolah';
    protected $primaryKey = 'idjenis';

    public $timestamps = true;

    const CREATED_AT = 'createdat';
    const UPDATED_AT = 'updatedat';

    protected $fillable = [
        'kodejenis',
        'namajenis',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'aktif' => 'boolean',
        ];
    }

    public function sekolah()
    {
        return $this->hasMany(ModelSekolah::class, 'idjenis', 'idjenis');
    }
}

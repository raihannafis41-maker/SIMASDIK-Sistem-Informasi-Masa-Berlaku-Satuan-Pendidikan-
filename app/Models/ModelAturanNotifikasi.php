<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModelAturanNotifikasi extends Model
{
    protected $table = 'aturannotifikasi';
    protected $primaryKey = 'idaturan';

    public $timestamps = true;

    const CREATED_AT = 'createdat';
    const UPDATED_AT = 'updatedat';

    protected $fillable = [
        'idjenisdokumen',
        'hari',
        'namaaturan',
        'templatepesan',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'idjenisdokumen' => 'integer',
            'hari' => 'integer',
            'aktif' => 'boolean',
        ];
    }

    public function jenisDokumen()
    {
        return $this->belongsTo(
            ModelJenisDokumen::class,
            'idjenisdokumen',
            'idjenisdokumen'
        );
    }

    public function riwayatNotifikasi()
    {
        return $this->hasMany(
            ModelRiwayatNotifikasi::class,
            'idaturan',
            'idaturan'
        );
    }
}

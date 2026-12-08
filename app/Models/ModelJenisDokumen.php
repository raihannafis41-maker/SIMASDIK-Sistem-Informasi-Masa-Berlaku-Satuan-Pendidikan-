<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModelJenisDokumen extends Model
{
    protected $table = 'jenisdokumen';
    protected $primaryKey = 'idjenisdokumen';

    public $timestamps = true;

    const CREATED_AT = 'createdat';
    const UPDATED_AT = 'updatedat';

    protected $fillable = [
        'kodedokumen',
        'namadokumen',
        'wajib',
        'memilikimasaberlaku',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'wajib' => 'boolean',
            'memilikimasaberlaku' => 'boolean',
            'aktif' => 'boolean',
        ];
    }

    public function dokumen()
    {
        return $this->hasMany(
            ModelDokumenSekolah::class,
            'idjenisdokumen',
            'idjenisdokumen'
        );
    }

    public function aturanNotifikasi()
    {
        return $this->hasMany(
            ModelAturanNotifikasi::class,
            'idjenisdokumen',
            'idjenisdokumen'
        );
    }
}


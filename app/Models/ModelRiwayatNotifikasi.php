<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModelRiwayatNotifikasi extends Model
{
    protected $table = 'riwayatnotifikasi';
    protected $primaryKey = 'idnotifikasi';

    public $timestamps = true;

    const CREATED_AT = 'createdat';
    const UPDATED_AT = 'updatedat';

    protected $fillable = [
        'idsekolah',
        'iddokumen',
        'idkepala',
        'idaturan',
        'nomortujuan',
        'isipesan',
        'providermessageid',
        'statuspengiriman',
        'waktudijadwalkan',
        'waktudikirim',
        'pesanerror',
        'kunciunik',
    ];

    protected function casts(): array
    {
        return [
            'idsekolah' => 'integer',
            'iddokumen' => 'integer',
            'idkepala' => 'integer',
            'idaturan' => 'integer',
            'waktudijadwalkan' => 'datetime',
            'waktudikirim' => 'datetime',
        ];
    }

    public function sekolah()
    {
        return $this->belongsTo(
            ModelSekolah::class,
            'idsekolah',
            'idsekolah'
        );
    }

    public function dokumen()
    {
        return $this->belongsTo(
            ModelDokumenSekolah::class,
            'iddokumen',
            'iddokumen'
        );
    }

    public function kepalaSekolah()
    {
        return $this->belongsTo(
            ModelKepalaSekolah::class,
            'idkepala',
            'idkepala'
        );
    }

    public function aturan()
    {
        return $this->belongsTo(
            ModelAturanNotifikasi::class,
            'idaturan',
            'idaturan'
        );
    }
}

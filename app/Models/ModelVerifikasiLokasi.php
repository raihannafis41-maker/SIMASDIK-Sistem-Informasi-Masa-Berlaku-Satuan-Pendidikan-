<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModelVerifikasiLokasi extends Model
{
    protected $table = 'verifikasilokasi';
    protected $primaryKey = 'idverifikasi';

    public $timestamps = true;

    const CREATED_AT = 'createdat';
    const UPDATED_AT = 'updatedat';

    protected $fillable = [
        'idsekolah',
        'iduser',
        'alamatdicari',
        'latitudeditemukan',
        'longitudeditemukan',
        'sumberpeta',
        'placeid',
        'hasilverifikasi',
        'catatan',
        'tanggalverifikasi',
    ];

    protected function casts(): array
    {
        return [
            'idsekolah' => 'integer',
            'iduser' => 'integer',
            'latitudeditemukan' => 'decimal:7',
            'longitudeditemukan' => 'decimal:7',
            'tanggalverifikasi' => 'datetime',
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

    public function petugas()
    {
        return $this->belongsTo(
            ModelUser::class,
            'iduser',
            'iduser'
        );
    }
}

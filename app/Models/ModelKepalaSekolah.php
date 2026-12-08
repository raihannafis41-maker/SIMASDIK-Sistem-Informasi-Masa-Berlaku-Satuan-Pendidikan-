<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModelKepalaSekolah extends Model
{
    protected $table = 'kepalasekolah';
    protected $primaryKey = 'idkepala';

    public $timestamps = true;

    const CREATED_AT = 'createdat';
    const UPDATED_AT = 'updatedat';

    protected $fillable = [
        'idsekolah',
        'iduser',
        'nama',
        'nik',
        'nohp',
        'whatsapp',
        'email',
        'tanggalmulai',
        'tanggalselesai',
        'persetujuanwhatsapp',
        'whatsappdiverifikasiat',
        'statusaktif',
    ];

    protected function casts(): array
    {
        return [
            'idsekolah' => 'integer',
            'iduser' => 'integer',
            'tanggalmulai' => 'date',
            'tanggalselesai' => 'date',
            'persetujuanwhatsapp' => 'boolean',
            'whatsappdiverifikasiat' => 'datetime',
            'statusaktif' => 'boolean',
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

    public function user()
    {
        return $this->belongsTo(
            ModelUser::class,
            'iduser',
            'iduser'
        );
    }

    public function riwayatNotifikasi()
    {
        return $this->hasMany(
            ModelRiwayatNotifikasi::class,
            'idkepala',
            'idkepala'
        );
    }
}

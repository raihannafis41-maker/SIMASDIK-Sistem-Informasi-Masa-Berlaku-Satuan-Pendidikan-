<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModelPengajuanPerubahanSekolah extends Model
{
    protected $table = 'pengajuanperubahansekolah';
    protected $primaryKey = 'idpengajuan';

    public $timestamps = true;

    const CREATED_AT = 'createdat';
    const UPDATED_AT = 'updatedat';

    protected $fillable = [
        'idsekolah',
        'iduser',
        'jenisperubahan',
        'datasebelum',
        'datausulan',
        'statuspengajuan',
        'diverifikasioleh',
        'catatan',
        'diverifikasipada',
    ];

    protected function casts(): array
    {
        return [
            'idsekolah' => 'integer',
            'iduser' => 'integer',
            'diverifikasioleh' => 'integer',
            'datasebelum' => 'array',
            'datausulan' => 'array',
            'diverifikasipada' => 'datetime',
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

    public function pengaju()
    {
        return $this->belongsTo(
            ModelUser::class,
            'iduser',
            'iduser'
        );
    }

    public function verifikator()
    {
        return $this->belongsTo(
            ModelUser::class,
            'diverifikasioleh',
            'iduser'
        );
    }
}

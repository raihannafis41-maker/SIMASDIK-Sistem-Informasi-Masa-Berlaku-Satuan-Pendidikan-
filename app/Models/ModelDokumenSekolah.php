<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModelDokumenSekolah extends Model
{
    protected $table = 'dokumensekolah';
    protected $primaryKey = 'iddokumen';

    public $timestamps = true;

    const CREATED_AT = 'createdat';
    const UPDATED_AT = 'updatedat';

    protected $fillable = [
        'idsekolah',
        'idjenisdokumen',
        'iddokumensebelumnya',
        'diverifikasioleh',
        'nomordokumen',
        'tanggalterbit',
        'mulaiberlaku',
        'tanggalberakhir',
        'filedokumen',
        'statusverifikasi',
        'statusdokumen',
        'diverifikasipada',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'idsekolah' => 'integer',
            'idjenisdokumen' => 'integer',
            'iddokumensebelumnya' => 'integer',
            'diverifikasioleh' => 'integer',
            'tanggalterbit' => 'date',
            'mulaiberlaku' => 'date',
            'tanggalberakhir' => 'date',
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

    public function jenisDokumen()
    {
        return $this->belongsTo(
            ModelJenisDokumen::class,
            'idjenisdokumen',
            'idjenisdokumen'
        );
    }

    public function dokumenSebelumnya()
    {
        return $this->belongsTo(
            self::class,
            'iddokumensebelumnya',
            'iddokumen'
        );
    }

    public function dokumenBerikutnya()
    {
        return $this->hasMany(
            self::class,
            'iddokumensebelumnya',
            'iddokumen'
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

    public function riwayatStatus()
    {
        return $this->hasMany(
            ModelRiwayatStatusDokumen::class,
            'iddokumen',
            'iddokumen'
        );
    }

    public function riwayatNotifikasi()
    {
        return $this->hasMany(
            ModelRiwayatNotifikasi::class,
            'iddokumen',
            'iddokumen'
        );
    }
}

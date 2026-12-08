<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class ModelUser extends Authenticatable
{
    use Notifiable;

    protected $table = 'user';
    protected $primaryKey = 'iduser';

    public $timestamps = true;

    const CREATED_AT = 'createdat';
    const UPDATED_AT = 'updatedat';

    protected $fillable = [
        'nama',
        'username',
        'email',
        'nohp',
        'password',
        'role',
        'aktif',
        'remembertoken',
        'emailverifiedat',
    ];

    protected $hidden = [
        'password',
        'remembertoken',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'aktif' => 'boolean',
            'emailverifiedat' => 'datetime',
        ];
    }

    public function getRememberTokenName(): string
    {
        return 'remembertoken';
    }

    public function sekolahDibuat()
    {
        return $this->hasMany(ModelSekolah::class, 'dibuatoleh', 'iduser');
    }

    public function kepalaSekolah()
    {
        return $this->hasMany(ModelKepalaSekolah::class, 'iduser', 'iduser');
    }

    public function jadwalKerja()
    {
        return $this->hasMany(ModelJadwalKerjaPetugas::class, 'iduser', 'iduser');
    }

    public function statusPetugas()
    {
        return $this->hasOne(ModelStatusPetugas::class, 'iduser', 'iduser');
    }

    public function tugasAktif()
    {
        return $this->hasOne(ModelPetugasTugasAktif::class, 'iduser', 'iduser');
    }

    public function pelayanan()
    {
        return $this->hasMany(ModelPelayananPetugas::class, 'iduser', 'iduser');
    }

    public function riwayatAktivitas()
    {
        return $this->hasMany(ModelRiwayatAktivitas::class, 'iduser', 'iduser');
    }
}

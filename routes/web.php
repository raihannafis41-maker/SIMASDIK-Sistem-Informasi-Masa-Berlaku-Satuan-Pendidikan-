
<?php

use Illuminate\Support\Facades\Route;

// ==========================================================
// AUTHENTICATION
// ==========================================================

use App\Http\Controllers\Auth\ControllerAuthLogin;
use App\Http\Controllers\Auth\ControllerAuthLogout;
use App\Http\Controllers\Auth\ControllerAuthPassword;

// ==========================================================
// DASHBOARD
// ==========================================================

use App\Http\Controllers\Dashboard\ControllerDashboardAdmin;
use App\Http\Controllers\Dashboard\ControllerDashboardPetugas;
use App\Http\Controllers\Dashboard\ControllerDashboardKepala;

// ==========================================================
// MASTER DATA
// ==========================================================

use App\Http\Controllers\Master\ControllerUser;
use App\Http\Controllers\Master\ControllerJenisSekolah;
use App\Http\Controllers\Master\ControllerKecamatan;
use App\Http\Controllers\Master\ControllerDesa;
use App\Http\Controllers\Master\ControllerPengaturan;

// ==========================================================
// SEKOLAH DAN KEPALA SEKOLAH
// ==========================================================

use App\Http\Controllers\Sekolah\ControllerSekolah;
use App\Http\Controllers\Sekolah\ControllerSekolahAdmin;
use App\Http\Controllers\Sekolah\ControllerSekolahKepala;
use App\Http\Controllers\KepalaSekolah\ControllerKepalaSekolah;
use App\Http\Controllers\KepalaSekolah\ControllerKepalaSekolahAdmin;

// ==========================================================
// LOKASI
// ==========================================================

use App\Http\Controllers\Lokasi\ControllerLokasi;
use App\Http\Controllers\Lokasi\ControllerVerifikasiLokasi;

// ==========================================================
// DOKUMEN
// ==========================================================

use App\Http\Controllers\Dokumen\ControllerJenisDokumen;
use App\Http\Controllers\Dokumen\ControllerDokumenSekolah;
use App\Http\Controllers\Dokumen\ControllerVerifikasiDokumen;
use App\Http\Controllers\Dokumen\ControllerRiwayatDokumen;
use App\Http\Controllers\Dokumen\ControllerDokumenKepala;

// ==========================================================
// MASA BERLAKU
// ==========================================================

use App\Http\Controllers\MasaBerlaku\ControllerMasaBerlaku;

// ==========================================================
// PELAYANAN
// ==========================================================

use App\Http\Controllers\Pelayanan\ControllerPermintaanPelayanan;
use App\Http\Controllers\Pelayanan\ControllerAntrianPelayanan;
use App\Http\Controllers\Pelayanan\ControllerAmbilTugas;
use App\Http\Controllers\Pelayanan\ControllerStatusPetugas;
use App\Http\Controllers\Pelayanan\ControllerRiwayatPelayanan;

// ==========================================================
// NOTIFIKASI
// ==========================================================

use App\Http\Controllers\Notifikasi\ControllerNotifikasi;
use App\Http\Controllers\Notifikasi\ControllerAturanNotifikasi;
use App\Http\Controllers\Notifikasi\ControllerRiwayatNotifikasi;

// ==========================================================
// PENGAJUAN, LAPORAN, DAN RIWAYAT
// ==========================================================

use App\Http\Controllers\Pengajuan\ControllerPengajuanPerubahan;
use App\Http\Controllers\Laporan\ControllerLaporan;
use App\Http\Controllers\Riwayat\ControllerRiwayatAktivitas;


// ==========================================================
// LANDING PAGE
// ==========================================================

Route::get('/', function () {
    return view('landing.home');
})->name('landing.home');


// ==========================================================
// AUTHENTICATION
// ==========================================================

Route::middleware('guest')->group(function () {

    Route::get('/login', [ControllerAuthLogin::class, 'index'])
        ->name('login');

    Route::post('/login', [ControllerAuthLogin::class, 'login'])
        ->name('login.proses');
});

Route::middleware('auth')->group(function () {

    Route::post('/logout', [ControllerAuthLogout::class, 'logout'])
        ->name('logout');

    Route::get('/ganti-password', [ControllerAuthPassword::class, 'index'])
        ->name('password.index');

    Route::put('/ganti-password', [ControllerAuthPassword::class, 'update'])
        ->name('password.update');
});


// ==========================================================
// ADMINISTRATOR
// ==========================================================

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [ControllerDashboardAdmin::class, 'index'])
            ->name('dashboard');

        // Manajemen pengguna
        Route::resource('/user', ControllerUser::class)
            ->names('user');

        // Master jenis sekolah
        Route::resource('/jenis-sekolah', ControllerJenisSekolah::class)
            ->except(['show'])
            ->names('jenissekolah');

        // Wilayah kecamatan
        Route::resource('/kecamatan', ControllerKecamatan::class)
            ->names('kecamatan');

        // Wilayah desa
        Route::resource('/desa', ControllerDesa::class)
            ->names('desa');

        // Pengaturan aplikasi
        Route::get('/pengaturan', [ControllerPengaturan::class, 'index'])
            ->name('pengaturan.index');

        Route::put('/pengaturan', [ControllerPengaturan::class, 'update'])
            ->name('pengaturan.update');

        // Data sekolah
        Route::get('/sekolah', [ControllerSekolahAdmin::class, 'index'])
            ->name('sekolah.index');

        Route::get('/sekolah/{idsekolah}', [ControllerSekolahAdmin::class, 'show'])
            ->whereNumber('idsekolah')
            ->name('sekolah.show');
        Route::patch('/sekolah/{idsekolah}/verifikasi-data', [ControllerSekolahAdmin::class, 'verifikasiData'])
            ->whereNumber('idsekolah')
            ->name('sekolah.verifikasi-data');

        // Data kepala sekolah khusus Admin
        Route::resource('/kepala-sekolah', ControllerKepalaSekolahAdmin::class)
            ->names('kepala-sekolah');

        // Verifikasi lokasi
        Route::get('/verifikasi-lokasi', [ControllerVerifikasiLokasi::class, 'index'])
            ->name('lokasi.index');

        Route::get('/verifikasi-lokasi/{idverifikasi}', [ControllerVerifikasiLokasi::class, 'show'])
            ->whereNumber('idverifikasi')
            ->name('lokasi.show');

        Route::put('/verifikasi-lokasi/{idverifikasi}', [ControllerVerifikasiLokasi::class, 'update'])
            ->whereNumber('idverifikasi')
            ->name('lokasi.update');

        // Jenis dokumen
        Route::resource('/jenis-dokumen', ControllerJenisDokumen::class)
            ->names('jenis-dokumen');

        // Daftar seluruh dokumen sekolah
        Route::get('/dokumen', [ControllerVerifikasiDokumen::class, 'daftar'])
            ->name('dokumen.index');

        // Verifikasi dokumen
        Route::get('/verifikasi-dokumen', [ControllerVerifikasiDokumen::class, 'index'])
            ->name('dokumen.verifikasi.index');

        Route::get('/verifikasi-dokumen/{iddokumen}/download', [ControllerVerifikasiDokumen::class, 'download'])
            ->whereNumber('iddokumen')
            ->name('dokumen.verifikasi.download');

        Route::get('/verifikasi-dokumen/{iddokumen}', [ControllerVerifikasiDokumen::class, 'show'])
            ->whereNumber('iddokumen')
            ->name('dokumen.verifikasi.show');

        Route::put('/verifikasi-dokumen/{iddokumen}', [ControllerVerifikasiDokumen::class, 'update'])
            ->whereNumber('iddokumen')
            ->name('dokumen.verifikasi.update');

        // Monitoring masa berlaku
        Route::get('/masa-berlaku', [ControllerMasaBerlaku::class, 'index'])
            ->name('masa-berlaku.index');

        Route::get('/masa-berlaku/{iddokumen}', [ControllerMasaBerlaku::class, 'show'])
            ->whereNumber('iddokumen')
            ->name('masa-berlaku.show');

        // Permintaan pelayanan
        Route::get('/permintaan-pelayanan', [ControllerPermintaanPelayanan::class, 'index'])
            ->name('permintaan.index');

        Route::get('/permintaan-pelayanan/{idpermintaan}', [ControllerPermintaanPelayanan::class, 'show'])
            ->whereNumber('idpermintaan')
            ->name('permintaan.show');

        // Pengajuan perubahan sekolah
        Route::resource('/pengajuan-perubahan', ControllerPengajuanPerubahan::class)
            ->only(['index', 'show', 'update'])
            ->names('pengajuan');

        // Aturan notifikasi
        Route::resource('/aturan-notifikasi', ControllerAturanNotifikasi::class)
            ->names('aturan-notifikasi');

        // Notifikasi
        Route::get('/notifikasi', [ControllerNotifikasi::class, 'index'])
            ->name('notifikasi.index');

        Route::post('/notifikasi/jadwalkan', [ControllerNotifikasi::class, 'jadwalkan'])
            ->name('notifikasi.jadwalkan');

        Route::post('/notifikasi/{idnotifikasi}/kirim', [ControllerNotifikasi::class, 'kirim'])
            ->whereNumber('idnotifikasi')
            ->name('notifikasi.kirim');

        // Riwayat notifikasi
        Route::get('/riwayat-notifikasi', [ControllerRiwayatNotifikasi::class, 'index'])
            ->name('riwayat-notifikasi.index');

        Route::get('/riwayat-notifikasi/{idnotifikasi}', [ControllerRiwayatNotifikasi::class, 'show'])
            ->whereNumber('idnotifikasi')
            ->name('riwayat-notifikasi.show');

        // Riwayat dokumen
        Route::get('/riwayat-dokumen', [ControllerRiwayatDokumen::class, 'index'])
            ->name('riwayat-dokumen.index');

        Route::get('/riwayat-dokumen/{idriwayatstatus}', [ControllerRiwayatDokumen::class, 'show'])
            ->whereNumber('idriwayatstatus')
            ->name('riwayat-dokumen.show');

        // Riwayat aktivitas
        Route::get('/riwayat-aktivitas', [ControllerRiwayatAktivitas::class, 'index'])
            ->name('riwayat-aktivitas.index');

        Route::get('/riwayat-aktivitas/{idaktivitas}', [ControllerRiwayatAktivitas::class, 'show'])
            ->whereNumber('idaktivitas')
            ->name('riwayat-aktivitas.show');

        // Laporan
        Route::get('/laporan', [ControllerLaporan::class, 'index'])
            ->name('laporan.index');

        Route::get('/laporan/cetak', [ControllerLaporan::class, 'cetak'])
            ->name('laporan.cetak');
    });


// ==========================================================
// PETUGAS
// ==========================================================

Route::middleware(['auth', 'role:petugas'])
    ->prefix('petugas')
    ->name('petugas.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [ControllerDashboardPetugas::class, 'index'])
            ->name('dashboard');

        // Master wilayah (hanya melihat)
        Route::get('/kecamatan', [ControllerKecamatan::class, 'index'])
            ->name('kecamatan.index');

        Route::get('/desa', [ControllerDesa::class, 'index'])
            ->name('desa.index');

        // Data sekolah
        Route::get('/sekolah', [ControllerSekolah::class, 'index'])
            ->name('sekolah.index');

        Route::get('/sekolah/create', [ControllerSekolah::class, 'create'])
            ->name('sekolah.create');

        Route::post('/sekolah', [ControllerSekolah::class, 'store'])
            ->name('sekolah.store');

        Route::get('/sekolah/{idsekolah}', [ControllerSekolah::class, 'show'])
            ->whereNumber('idsekolah')
            ->name('sekolah.show');

        Route::get('/sekolah/{idsekolah}/edit', [ControllerSekolah::class, 'edit'])
            ->whereNumber('idsekolah')
            ->name('sekolah.edit');

        Route::put('/sekolah/{idsekolah}', [ControllerSekolah::class, 'update'])
            ->whereNumber('idsekolah')
            ->name('sekolah.update');

        // Data Kepala Sekolah
        Route::get('/kepala-sekolah', [ControllerKepalaSekolah::class, 'index'])
            ->name('kepalasekolah.index');

        Route::get('/kepala-sekolah/create', [ControllerKepalaSekolah::class, 'create'])
            ->name('kepalasekolah.create');

        Route::post('/kepala-sekolah', [ControllerKepalaSekolah::class, 'store'])
            ->name('kepalasekolah.store');

        Route::get('/kepala-sekolah/{id}', [ControllerKepalaSekolah::class, 'show'])
            ->whereNumber('id')
            ->name('kepalasekolah.show');

        Route::get('/kepala-sekolah/{id}/edit', [ControllerKepalaSekolah::class, 'edit'])
            ->whereNumber('id')
            ->name('kepalasekolah.edit');

        Route::put('/kepala-sekolah/{id}', [ControllerKepalaSekolah::class, 'update'])
            ->whereNumber('id')
            ->name('kepalasekolah.update');

        Route::delete('/kepala-sekolah/{id}', [ControllerKepalaSekolah::class, 'destroy'])
            ->whereNumber('id')
            ->name('kepalasekolah.destroy');

        // Lokasi sekolah
        Route::get('/lokasi/{id}', [ControllerLokasi::class, 'index'])
            ->whereNumber('id')
            ->name('lokasi.index');

        Route::post('/lokasi/{id}/cari', [ControllerLokasi::class, 'cari'])
            ->whereNumber('id')
            ->name('lokasi.cari');

        Route::post('/lokasi/{id}/konfirmasi', [ControllerLokasi::class, 'konfirmasi'])
            ->whereNumber('id')
            ->name('lokasi.konfirmasi');

        // Verifikasi lokasi oleh Petugas
        Route::get('/verifikasi-lokasi', [ControllerVerifikasiLokasi::class, 'indexPetugas'])
            ->name('verifikasi-lokasi.index');

        Route::get('/verifikasi-lokasi/{id}', [ControllerVerifikasiLokasi::class, 'showPetugas'])
            ->whereNumber('id')
            ->name('verifikasi-lokasi.show');

        Route::put('/verifikasi-lokasi/{id}', [ControllerVerifikasiLokasi::class, 'updatePetugas'])
            ->whereNumber('id')
            ->name('verifikasi-lokasi.update');

        // Dokumen sekolah
        Route::get('/dokumen', [ControllerDokumenSekolah::class, 'index'])
            ->name('dokumen.index');

        Route::get('/dokumen/create', [ControllerDokumenSekolah::class, 'create'])
            ->name('dokumen.create');

        Route::post('/dokumen', [ControllerDokumenSekolah::class, 'store'])
            ->name('dokumen.store');

        Route::get('/dokumen/{iddokumen}/download', [ControllerDokumenSekolah::class, 'download'])
            ->whereNumber('iddokumen')
            ->name('dokumen.download');
        // Verifikasi dokumen oleh Petugas
        Route::get('/verifikasi-dokumen', [ControllerVerifikasiDokumen::class, 'index'])
            ->name('dokumen.verifikasi.index');

        Route::get('/verifikasi-dokumen/{iddokumen}/download', [ControllerVerifikasiDokumen::class, 'download'])
            ->whereNumber('iddokumen')
            ->name('dokumen.verifikasi.download');

        Route::get('/verifikasi-dokumen/{iddokumen}', [ControllerVerifikasiDokumen::class, 'show'])
            ->whereNumber('iddokumen')
            ->name('dokumen.verifikasi.show');

        Route::put('/verifikasi-dokumen/{iddokumen}', [ControllerVerifikasiDokumen::class, 'update'])
            ->whereNumber('iddokumen')
            ->name('dokumen.verifikasi.update');
        // Verifikasi pendataan sekolah
        Route::post('/sekolah/{id}/verifikasi-pendataan', [ControllerSekolah::class, 'verifikasiPendataan'])
            ->whereNumber('id')
            ->name('sekolah.verifikasi-pendataan');

        // Riwayat dokumen
        Route::get('/riwayat-dokumen', [ControllerRiwayatDokumen::class, 'index'])
            ->name('riwayat-dokumen.index');

        Route::get('/riwayat-dokumen/{idriwayatstatus}', [ControllerRiwayatDokumen::class, 'show'])
            ->whereNumber('idriwayatstatus')
            ->name('riwayat-dokumen.show');

        // Monitoring masa berlaku
        Route::get('/masa-berlaku', [ControllerMasaBerlaku::class, 'index'])
            ->name('masa-berlaku.index');

        Route::get('/masa-berlaku/{iddokumen}', [ControllerMasaBerlaku::class, 'show'])
            ->whereNumber('iddokumen')
            ->name('masa-berlaku.show');
        /*
|--------------------------------------------------------------------------
| NOTIFIKASI WHATSAPP MASA BERLAKU
|--------------------------------------------------------------------------
*/

        Route::post(
            '/notifikasi/masa-berlaku/{iddokumen}',
            [ControllerNotifikasi::class, 'kirimMasaBerlaku']
        )
            ->whereNumber('iddokumen')
            ->name('notifikasi.masa-berlaku.kirim');
        // Antrian pelayanan
        Route::get('/antrian', [ControllerAntrianPelayanan::class, 'index'])
            ->name('antrian.index');

        Route::get('/antrian/{id}', [ControllerAntrianPelayanan::class, 'show'])
            ->whereNumber('id')
            ->name('antrian.show');

        // Ambil dan kelola tugas
        Route::post('/antrian/{idpermintaan}/ambil', [ControllerAmbilTugas::class, 'ambil'])
            ->whereNumber('idpermintaan')
            ->name('antrian.ambil');

        Route::post('/tugas/{idpermintaan}/lepaskan', [ControllerAmbilTugas::class, 'lepaskan'])
            ->whereNumber('idpermintaan')
            ->name('tugas.lepaskan');

        Route::post('/tugas/{idpermintaan}/selesai', [ControllerAmbilTugas::class, 'selesai'])
            ->whereNumber('idpermintaan')
            ->name('tugas.selesai');

        // Status ketersediaan Petugas
        Route::get('/status', [ControllerStatusPetugas::class, 'index'])
            ->name('status.index');

        Route::put('/status', [ControllerStatusPetugas::class, 'update'])
            ->name('status.update');

        // Riwayat pelayanan
        Route::get('/riwayat-pelayanan', [ControllerRiwayatPelayanan::class, 'index'])
            ->name('riwayat-pelayanan.index');

        Route::get('/riwayat-pelayanan/{idriwayat}', [ControllerRiwayatPelayanan::class, 'show'])
            ->whereNumber('idriwayat')
            ->name('riwayat-pelayanan.show');

        // Pengajuan perubahan sekolah
        Route::get('/pengajuan-perubahan', [ControllerPengajuanPerubahan::class, 'index'])
            ->name('pengajuan.index');

        Route::get('/pengajuan-perubahan/create', [ControllerPengajuanPerubahan::class, 'create'])
            ->name('pengajuan.create');

        Route::post('/pengajuan-perubahan', [ControllerPengajuanPerubahan::class, 'store'])
            ->name('pengajuan.store');

        Route::get('/pengajuan-perubahan/{idpengajuan}', [ControllerPengajuanPerubahan::class, 'show'])
            ->whereNumber('idpengajuan')
            ->name('pengajuan.show');

        // LAPORAN PETUGAS
        Route::get('/laporan', [ControllerLaporan::class, 'index'])
            ->name('laporan.index');

        Route::get('/laporan/cetak', [ControllerLaporan::class, 'cetak'])
            ->name('laporan.cetak');
    });


// ==========================================================
// KEPALA SEKOLAH
// ==========================================================

Route::middleware(['auth', 'role:kepala_sekolah'])
    ->prefix('kepala-sekolah')
    ->name('kepala.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [ControllerDashboardKepala::class, 'index'])
            ->name('dashboard');

        // Data sekolah sendiri
        Route::get('/sekolah', [ControllerSekolahKepala::class, 'index'])
            ->name('sekolah.index');

        Route::get('/sekolah/{idsekolah}', [ControllerSekolahKepala::class, 'show'])
            ->whereNumber('idsekolah')
            ->name('sekolah.show');

        // Permintaan pelayanan
        Route::get('/permintaan', [ControllerPermintaanPelayanan::class, 'index'])
            ->name('permintaan.index');

        Route::get('/permintaan/create', [ControllerPermintaanPelayanan::class, 'create'])
            ->name('permintaan.create');

        Route::post('/permintaan', [ControllerPermintaanPelayanan::class, 'store'])
            ->name('permintaan.store');

        Route::get('/permintaan/{idpermintaan}', [ControllerPermintaanPelayanan::class, 'show'])
            ->whereNumber('idpermintaan')
            ->name('permintaan.show');

        Route::post('/permintaan/{idpermintaan}/batalkan', [ControllerPermintaanPelayanan::class, 'batalkan'])
            ->whereNumber('idpermintaan')
            ->name('permintaan.batalkan');

        // Riwayat pelayanan
        Route::get('/riwayat-pelayanan', [ControllerRiwayatPelayanan::class, 'index'])
            ->name('riwayat-pelayanan.index');

        Route::get('/riwayat-pelayanan/{idriwayat}', [ControllerRiwayatPelayanan::class, 'show'])
            ->whereNumber('idriwayat')
            ->name('riwayat-pelayanan.show');

        // Pengajuan perubahan sekolah
        Route::get('/pengajuan-perubahan', [ControllerPengajuanPerubahan::class, 'index'])
            ->name('pengajuan.index');

        Route::get('/pengajuan-perubahan/create', [ControllerPengajuanPerubahan::class, 'create'])
            ->name('pengajuan.create');

        Route::post('/pengajuan-perubahan', [ControllerPengajuanPerubahan::class, 'store'])
            ->name('pengajuan.store');

        Route::get('/pengajuan-perubahan/{idpengajuan}', [ControllerPengajuanPerubahan::class, 'show'])
            ->whereNumber('idpengajuan')
            ->name('pengajuan.show');

        // Riwayat dokumen
        Route::get('/riwayat-dokumen', [ControllerRiwayatDokumen::class, 'index'])
            ->name('riwayat-dokumen.index');

        Route::get('/riwayat-dokumen/{idriwayatstatus}', [ControllerRiwayatDokumen::class, 'show'])
            ->whereNumber('idriwayatstatus')
            ->name('riwayat-dokumen.show');

        // Monitoring masa berlaku
        Route::get('/masa-berlaku', [ControllerMasaBerlaku::class, 'index'])
            ->name('masa-berlaku.index');

        Route::get('/masa-berlaku/{iddokumen}', [ControllerMasaBerlaku::class, 'show'])
            ->whereNumber('iddokumen')
            ->name('masa-berlaku.show');

        // Tambah dan perpanjang dokumen
        Route::get('/dokumen/create', [ControllerDokumenKepala::class, 'create'])
            ->name('dokumen.create');

        Route::post('/dokumen', [ControllerDokumenKepala::class, 'store'])
            ->name('dokumen.store');

        Route::get('/dokumen/{iddokumen}/download', [ControllerDokumenKepala::class, 'download'])
            ->whereNumber('iddokumen')
            ->name('dokumen.download');
    });

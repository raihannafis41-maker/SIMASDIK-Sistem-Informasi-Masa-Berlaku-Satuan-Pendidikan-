<?php

namespace App\Http\Controllers\KepalaSekolah;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ControllerKepalaSekolah extends Controller
{
    /**
     * Memastikan pengguna adalah Petugas aktif.
     */
    private function petugas()
    {
        $user = auth('web')->user();

        abort_unless(
            $user && $user->role === 'petugas' && $user->aktif,
            403,
            'Akses hanya untuk Petugas aktif.'
        );

        return $user;
    }

    /**
     * Memastikan sekolah merupakan milik Petugas.
     */
    private function sekolahPetugas(int $idsekolah)
    {
        return DB::table('sekolah')
            ->where('idsekolah', $idsekolah)
            ->where('dibuatoleh', $this->petugas()->iduser)
            ->first();
    }

    /**
     * Daftar Kepala Sekolah.
     */
    public function index(Request $request)
    {
        $user = $this->petugas();

        $query = DB::table('kepalasekolah')
            ->join(
                'sekolah',
                'kepalasekolah.idsekolah',
                '=',
                'sekolah.idsekolah'
            )
            ->leftJoin(
                'user',
                'kepalasekolah.iduser',
                '=',
                'user.iduser'
            )
            ->where('sekolah.dibuatoleh', $user->iduser)
            ->select(
                'kepalasekolah.*',
                'sekolah.namasekolah',
                'sekolah.npsn',
                'user.username'
            );

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('kepalasekolah.nama', 'like', "%{$cari}%")
                    ->orWhere('kepalasekolah.nik', 'like', "%{$cari}%")
                    ->orWhere('sekolah.namasekolah', 'like', "%{$cari}%");
            });
        }

        if ($request->filled('idsekolah')) {
            $query->where(
                'kepalasekolah.idsekolah',
                $request->idsekolah
            );
        }

        if ($request->filled('statusaktif')) {
            $query->where(
                'kepalasekolah.statusaktif',
                $request->statusaktif
            );
        }

        $kepalaSekolah = $query
            ->orderByDesc('kepalasekolah.idkepala')
            ->paginate(10)
            ->withQueryString();

        return view(
            'petugas.kepalasekolah.index',
            compact('kepalaSekolah')
        );
    }

    /**
     * Form tambah Kepala Sekolah.
     */
    public function create(Request $request)
    {
        $user = $this->petugas();

        $sekolah = DB::table('sekolah')
            ->where('dibuatoleh', $user->iduser)
            ->where('statuspendataan', 'terverifikasi')
            ->orderBy('namasekolah')
            ->get();

        $idsekolah = $request->integer('idsekolah');

        return view(
            'petugas.kepalasekolah.create',
            compact('sekolah', 'idsekolah')
        );
    }

    /**
     * Simpan data Kepala Sekolah.
     */
    public function store(Request $request)
    {
        $user = $this->petugas();

        $data = $request->validate([
            'idsekolah' => [
                'required',
                'integer',
                Rule::exists('sekolah', 'idsekolah')
                    ->where('dibuatoleh', $user->iduser)
                    ->where('statuspendataan', 'terverifikasi'),
            ],

            'nama' => ['required', 'string', 'max:150'],
            'nik' => ['nullable', 'digits:16'],
            'nohp' => ['nullable', 'string', 'max:20'],
            'whatsapp' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:150'],
            'tanggalmulai' => ['required', 'date'],

            'persetujuanwhatsapp' => [
                'required',
                'boolean',
            ],

            'iduser' => [
                'nullable',
                'integer',
                Rule::exists('user', 'iduser')
                    ->where('role', 'kepala_sekolah')
                    ->where('aktif', 1),
            ],

            'buatakun' => ['nullable', 'boolean'],

            'username' => [
                'required_if:buatakun,1',
                'nullable',
                'string',
                'max:60',
                'unique:user,username',
            ],

            'password' => [
                'required_if:buatakun,1',
                'nullable',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);

        if (!empty($data['iduser']) && !empty($data['buatakun'])) {
            throw ValidationException::withMessages([
                'iduser' => 'Pilih akun yang sudah ada atau buat akun baru, bukan keduanya.',
            ]);
        }

        if (
            !empty($data['persetujuanwhatsapp']) &&
            empty($data['whatsapp'])
        ) {
            throw ValidationException::withMessages([
                'whatsapp' => 'Nomor WhatsApp wajib diisi jika persetujuan notifikasi diberikan.',
            ]);
        }

        DB::transaction(function () use ($data, $user) {

            $tanggalMulai = $data['tanggalmulai'];

            // Periksa jabatan aktif pada sekolah milik Petugas.
            $sekolah = DB::table('sekolah')
                ->where('idsekolah', $data['idsekolah'])
                ->where('dibuatoleh', $user->iduser)
                ->lockForUpdate()
                ->first();

            abort_if(!$sekolah, 404, 'Data sekolah tidak ditemukan.');

            $jabatanAktif = DB::table('kepalasekolah')
                ->where('idsekolah', $data['idsekolah'])
                ->where('statusaktif', 1)
                ->lockForUpdate()
                ->first();

            if ($jabatanAktif) {
                if ($tanggalMulai <= $jabatanAktif->tanggalmulai) {
                    throw ValidationException::withMessages([
                        'tanggalmulai' => 'Tanggal mulai Kepala Sekolah baru harus setelah tanggal mulai jabatan sebelumnya.',
                    ]);
                }

                DB::table('kepalasekolah')
                    ->where('idkepala', $jabatanAktif->idkepala)
                    ->update([
                        'statusaktif' => 0,
                        'tanggalselesai' => date(
                            'Y-m-d',
                            strtotime($tanggalMulai . ' -1 day')
                        ),
                        'updatedat' => now(),
                    ]);
            }

            // Gunakan akun yang sudah ada.
            $iduser = $data['iduser'] ?? null;

            // Buat akun baru jika diminta.
            if (!empty($data['buatakun'])) {
                $iduser = DB::table('user')->insertGetId([
                    'nama' => $data['nama'],
                    'username' => $data['username'],
                    'email' => $data['email'] ?? null,
                    'nohp' => $data['nohp'] ?? null,
                    'password' => Hash::make($data['password']),
                    'role' => 'kepala_sekolah',
                    'aktif' => 1,
                    'createdat' => now(),
                    'updatedat' => now(),
                ]);
            }

            // Simpan riwayat jabatan Kepala Sekolah.
            DB::table('kepalasekolah')->insert([
                'idsekolah' => $data['idsekolah'],
                'iduser' => $iduser,
                'nama' => $data['nama'],
                'nik' => $data['nik'] ?? null,
                'nohp' => $data['nohp'] ?? null,
                'whatsapp' => $data['whatsapp'] ?? null,
                'email' => $data['email'] ?? null,
                'tanggalmulai' => $tanggalMulai,
                'tanggalselesai' => null,
                'persetujuanwhatsapp' => $data['persetujuanwhatsapp'],
                'whatsappdiverifikasiat' => null,
                'statusaktif' => 1,
                'createdat' => now(),
                'updatedat' => now(),
            ]);
        });

        return redirect()
            ->route('petugas.kepalasekolah.index')
            ->with('success', 'Data Kepala Sekolah berhasil ditambahkan.');
    }

    /**
     * Detail Kepala Sekolah.
     */
    public function show(int $id)
    {
        $user = $this->petugas();

        $kepala = DB::table('kepalasekolah')
            ->join(
                'sekolah',
                'kepalasekolah.idsekolah',
                '=',
                'sekolah.idsekolah'
            )
            ->leftJoin(
                'user',
                'kepalasekolah.iduser',
                '=',
                'user.iduser'
            )
            ->where('kepalasekolah.idkepala', $id)
            ->where('sekolah.dibuatoleh', $user->iduser)
            ->select(
                'kepalasekolah.*',
                'sekolah.namasekolah',
                'sekolah.npsn',
                'user.username'
            )
            ->first();

        abort_if(!$kepala, 404, 'Data Kepala Sekolah tidak ditemukan.');

        return view(
            'petugas.kepalasekolah.show',
            compact('kepala')
        );
    }

    /**
     * Form edit Kepala Sekolah.
     */
    public function edit(int $id)
    {
        $user = $this->petugas();

        $kepala = DB::table('kepalasekolah')
            ->join(
                'sekolah',
                'kepalasekolah.idsekolah',
                '=',
                'sekolah.idsekolah'
            )
            ->where('kepalasekolah.idkepala', $id)
            ->where('sekolah.dibuatoleh', $user->iduser)
            ->select('kepalasekolah.*')
            ->first();

        abort_if(!$kepala, 404, 'Data Kepala Sekolah tidak ditemukan.');

        $sekolah = DB::table('sekolah')
            ->where('dibuatoleh', $user->iduser)
            ->where(function ($query) use ($kepala) {
                $query->where('statuspendataan', 'terverifikasi')
                    ->orWhere('idsekolah', $kepala->idsekolah);
            })
            ->orderBy('namasekolah')
            ->get();

        return view(
            'petugas.kepalasekolah.edit',
            compact('kepala', 'sekolah')
        );
    }

    /**
     * Perbarui data Kepala Sekolah.
     */
    public function update(Request $request, int $id)
    {
        $user = $this->petugas();

        $kepala = DB::table('kepalasekolah')
            ->join(
                'sekolah',
                'kepalasekolah.idsekolah',
                '=',
                'sekolah.idsekolah'
            )
            ->where('kepalasekolah.idkepala', $id)
            ->where('sekolah.dibuatoleh', $user->iduser)
            ->select('kepalasekolah.*')
            ->first();

        abort_if(!$kepala, 404, 'Data Kepala Sekolah tidak ditemukan.');

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'nik' => ['nullable', 'digits:16'],
            'nohp' => ['nullable', 'string', 'max:20'],
            'whatsapp' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:150'],
            'persetujuanwhatsapp' => ['required', 'boolean'],
        ]);

        if (
            $data['persetujuanwhatsapp'] &&
            empty($data['whatsapp'])
        ) {
            throw ValidationException::withMessages([
                'whatsapp' => 'Nomor WhatsApp wajib diisi jika persetujuan notifikasi diberikan.',
            ]);
        }

        DB::transaction(function () use ($data, $kepala) {

            DB::table('kepalasekolah')
                ->where('idkepala', $kepala->idkepala)
                ->update([
                    'nama' => $data['nama'],
                    'nik' => $data['nik'] ?? null,
                    'nohp' => $data['nohp'] ?? null,
                    'whatsapp' => $data['whatsapp'] ?? null,
                    'email' => $data['email'] ?? null,
                    'persetujuanwhatsapp' => $data['persetujuanwhatsapp'],
                    'whatsappdiverifikasiat' => null,
                    'updatedat' => now(),
                ]);

            // Sinkronkan data akun jika Kepala Sekolah memiliki akun.
            if ($kepala->iduser) {
                DB::table('user')
                    ->where('iduser', $kepala->iduser)
                    ->update([
                        'nama' => $data['nama'],
                        'email' => $data['email'] ?? null,
                        'nohp' => $data['nohp'] ?? null,
                        'updatedat' => now(),
                    ]);
            }
        });

        return redirect()
            ->route('petugas.kepalasekolah.index')
            ->with('success', 'Data Kepala Sekolah berhasil diperbarui.');
    }

    /**
     * Mengakhiri masa jabatan Kepala Sekolah.
     * Riwayat tidak dihapus.
     */
    public function destroy(int $id)
    {
        $user = $this->petugas();

        $kepala = DB::table('kepalasekolah')
            ->join(
                'sekolah',
                'kepalasekolah.idsekolah',
                '=',
                'sekolah.idsekolah'
            )
            ->where('kepalasekolah.idkepala', $id)
            ->where('sekolah.dibuatoleh', $user->iduser)
            ->select('kepalasekolah.*')
            ->first();

        abort_if(!$kepala, 404, 'Data Kepala Sekolah tidak ditemukan.');

        if (!$kepala->statusaktif) {
            return back()->with(
                'error',
                'Masa jabatan Kepala Sekolah ini sudah berakhir.'
            );
        }

        DB::transaction(function () use ($kepala) {
            DB::table('kepalasekolah')
                ->where('idkepala', $kepala->idkepala)
                ->update([
                    'statusaktif' => 0,
                    'tanggalselesai' => now()->toDateString(),
                    'updatedat' => now(),
                ]);
        });

        return redirect()
            ->route('petugas.kepalasekolah.index')
            ->with(
                'success',
                'Masa jabatan Kepala Sekolah berhasil diakhiri. Riwayat tetap tersimpan.'
            );
    }
}

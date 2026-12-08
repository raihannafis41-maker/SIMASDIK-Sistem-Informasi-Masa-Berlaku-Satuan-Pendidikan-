<?php

namespace App\Http\Controllers\KepalaSekolah;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ControllerKepalaSekolahAdmin extends Controller
{
    private function admin()
    {
        $user = auth('web')->user();

        abort_unless(
            $user && $user->role === 'admin' && $user->aktif,
            403
        );

        return $user;
    }

    public function index(Request $request)
    {
        $this->admin();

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
                    ->orWhere('sekolah.namasekolah', 'like', "%{$cari}%")
                    ->orWhere('sekolah.npsn', 'like', "%{$cari}%");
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
            'admin.kepalasekolah.index',
            compact('kepalaSekolah')
        );
    }

    public function create(Request $request)
    {
        $this->admin();

        $sekolah = DB::table('sekolah')
            ->where('statuspendataan', 'terverifikasi')
            ->orderBy('namasekolah')
            ->get();

        $idsekolah = $request->integer('idsekolah');

        return view(
            'admin.kepalasekolah.create',
            compact('sekolah', 'idsekolah')
        );
    }

    public function store(Request $request)
    {
        $this->admin();

        $data = $request->validate([
            'idsekolah' => [
                'required',
                'integer',
                Rule::exists('sekolah', 'idsekolah')
                    ->where('statuspendataan', 'terverifikasi'),
            ],
            'nama' => ['required', 'string', 'max:150'],
            'nik' => ['nullable', 'digits:16'],
            'nohp' => ['nullable', 'string', 'max:20'],
            'whatsapp' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:150'],
            'tanggalmulai' => ['required', 'date'],
            'persetujuanwhatsapp' => ['required', 'boolean'],
            'iduser' => [
                'nullable',
                'integer',
                Rule::exists('user', 'iduser')
                    ->where('role', 'kepala_sekolah'),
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

        DB::transaction(function () use ($data) {
            $tanggalMulai = $data['tanggalmulai'];

            $jabatanAktif = DB::table('kepalasekolah')
                ->where('idsekolah', $data['idsekolah'])
                ->where('statusaktif', 1)
                ->lockForUpdate()
                ->first();

            if ($jabatanAktif) {
                if (
                    $jabatanAktif->tanggalmulai &&
                    $tanggalMulai <= $jabatanAktif->tanggalmulai
                ) {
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

            $iduser = $data['iduser'] ?? null;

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
            ->route('admin.kepala-sekolah.index')
            ->with('success', 'Data Kepala Sekolah berhasil ditambahkan.');
    }

    public function show(int $id)
    {
        $this->admin();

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
            ->select(
                'kepalasekolah.*',
                'sekolah.namasekolah',
                'sekolah.npsn',
                'user.username'
            )
            ->first();

        abort_if(!$kepala, 404, 'Data Kepala Sekolah tidak ditemukan.');

        return view(
            'admin.kepalasekolah.show',
            compact('kepala')
        );
    }

    public function edit(int $id)
    {
        $this->admin();

        $kepala = DB::table('kepalasekolah')
            ->where('idkepala', $id)
            ->first();

        abort_if(!$kepala, 404, 'Data Kepala Sekolah tidak ditemukan.');

        $sekolah = DB::table('sekolah')
            ->where('statuspendataan', 'terverifikasi')
            ->orWhere('idsekolah', $kepala->idsekolah)
            ->orderBy('namasekolah')
            ->get();

        return view(
            'admin.kepalasekolah.edit',
            compact('kepala', 'sekolah')
        );
    }

    public function update(Request $request, int $id)
    {
        $this->admin();

        $kepala = DB::table('kepalasekolah')
            ->where('idkepala', $id)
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
            ->route('admin.kepala-sekolah.index')
            ->with('success', 'Data Kepala Sekolah berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $this->admin();

        $kepala = DB::table('kepalasekolah')
            ->where('idkepala', $id)
            ->first();

        abort_if(!$kepala, 404, 'Data Kepala Sekolah tidak ditemukan.');

        if (!$kepala->statusaktif) {
            return back()->with(
                'error',
                'Masa jabatan Kepala Sekolah ini sudah berakhir.'
            );
        }

        DB::table('kepalasekolah')
            ->where('idkepala', $kepala->idkepala)
            ->update([
                'statusaktif' => 0,
                'tanggalselesai' => now()->toDateString(),
                'updatedat' => now(),
            ]);

        return redirect()
            ->route('admin.kepala-sekolah.index')
            ->with(
                'success',
                'Masa jabatan Kepala Sekolah berhasil diakhiri. Riwayat tetap tersimpan.'
            );
    }
}

<?php

namespace App\Http\Controllers\KepalaSekolah;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
     * Daftar Kepala Sekolah milik Petugas.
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
            ->where('sekolah.dibuatoleh', $user->iduser)
            ->select(
                'kepalasekolah.*',
                'sekolah.namasekolah',
                'sekolah.npsn',
                'sekolah.alamat'
            );

        // Pencarian nama, NIK, nama sekolah, atau NPSN.
        if ($request->filled('cari')) {
            $cari = trim($request->cari);

            $query->where(function ($q) use ($cari) {
                $q->where('kepalasekolah.nama', 'like', "%{$cari}%")
                    ->orWhere('kepalasekolah.nik', 'like', "%{$cari}%")
                    ->orWhere('sekolah.namasekolah', 'like', "%{$cari}%")
                    ->orWhere('sekolah.npsn', 'like', "%{$cari}%");
            });
        }

        // Filter berdasarkan sekolah jika parameter dikirim.
        if ($request->filled('idsekolah')) {
            $query->where(
                'kepalasekolah.idsekolah',
                $request->idsekolah
            );
        }

        // Filter status aktif atau tidak aktif.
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
            'nik' => ['required', 'digits:16'],
            'nohp' => ['required', 'string', 'max:20'],
            'whatsapp' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:150'],
            'tanggalmulai' => ['required', 'date'],
            'persetujuanwhatsapp' => ['required', 'boolean'],
        ]);

        if (
            (bool) $data['persetujuanwhatsapp'] &&
            empty($data['whatsapp'])
        ) {
            throw ValidationException::withMessages([
                'whatsapp' => 'Nomor WhatsApp wajib diisi jika Kepala Sekolah menyetujui notifikasi.',
            ]);
        }

        DB::transaction(function () use ($data, $user) {
            $tanggalMulai = $data['tanggalmulai'];

            // Pastikan sekolah masih terverifikasi dan milik Petugas.
            $sekolah = DB::table('sekolah')
                ->where('idsekolah', $data['idsekolah'])
                ->where('dibuatoleh', $user->iduser)
                ->where('statuspendataan', 'terverifikasi')
                ->lockForUpdate()
                ->first();

            abort_if(
                !$sekolah,
                404,
                'Sekolah tidak ditemukan atau belum terverifikasi.'
            );

            // Periksa Kepala Sekolah yang masih aktif.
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

                // Akhiri jabatan sebelumnya tanpa menghapus riwayat.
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

            // Simpan data Kepala Sekolah.
            // Login Kepala Sekolah menggunakan NPSN.
            DB::table('kepalasekolah')->insert([
                'idsekolah' => $data['idsekolah'],
                'iduser' => null,
                'nama' => $data['nama'],
                'nik' => $data['nik'],
                'nohp' => $data['nohp'],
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
            ->where('kepalasekolah.idkepala', $id)
            ->where('sekolah.dibuatoleh', $user->iduser)
            ->select(
                'kepalasekolah.*',
                'sekolah.namasekolah',
                'sekolah.npsn',
                'sekolah.alamat'
            )
            ->first();

        abort_if(
            !$kepala,
            404,
            'Data Kepala Sekolah tidak ditemukan.'
        );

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

        abort_if(
            !$kepala,
            404,
            'Data Kepala Sekolah tidak ditemukan.'
        );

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

        abort_if(
            !$kepala,
            404,
            'Data Kepala Sekolah tidak ditemukan.'
        );

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'nik' => ['required', 'digits:16'],
            'nohp' => ['required', 'string', 'max:20'],
            'whatsapp' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:150'],
            'persetujuanwhatsapp' => ['required', 'boolean'],
        ]);

        if (
            (bool) $data['persetujuanwhatsapp'] &&
            empty($data['whatsapp'])
        ) {
            throw ValidationException::withMessages([
                'whatsapp' => 'Nomor WhatsApp wajib diisi jika Kepala Sekolah menyetujui notifikasi.',
            ]);
        }

        // Reset verifikasi WhatsApp hanya jika nomor atau persetujuan berubah.
        $whatsappBerubah =
            $kepala->whatsapp !== ($data['whatsapp'] ?? null);

        $persetujuanBerubah =
            (int) $kepala->persetujuanwhatsapp !==
            (int) $data['persetujuanwhatsapp'];

        $whatsappDiverifikasiAt = (
            $whatsappBerubah || $persetujuanBerubah
        )
            ? null
            : $kepala->whatsappdiverifikasiat;

        DB::table('kepalasekolah')
            ->where('idkepala', $kepala->idkepala)
            ->update([
                'nama' => $data['nama'],
                'nik' => $data['nik'],
                'nohp' => $data['nohp'],
                'whatsapp' => $data['whatsapp'] ?? null,
                'email' => $data['email'] ?? null,
                'persetujuanwhatsapp' => $data['persetujuanwhatsapp'],
                'whatsappdiverifikasiat' => $whatsappDiverifikasiAt,
                'updatedat' => now(),
            ]);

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

        abort_if(
            !$kepala,
            404,
            'Data Kepala Sekolah tidak ditemukan.'
        );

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
            ->route('petugas.kepalasekolah.index')
            ->with(
                'success',
                'Masa jabatan Kepala Sekolah berhasil diakhiri. Riwayat tetap tersimpan.'
            );
    }
}

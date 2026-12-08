<?php

namespace App\Http\Controllers\Sekolah;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ControllerSekolah extends Controller
{
    private function petugas()
    {
        $user = auth('web')->user();

        abort_unless(
            $user && $user->role === 'petugas' && $user->aktif,
            403,
            'Akses hanya untuk petugas aktif.'
        );

        return $user;
    }

    private function sekolahById(int $id)
    {
        $this->petugas();

        return DB::table('sekolah')
            ->where('idsekolah', $id)
            ->first();
    }

    public function index(Request $request)
    {
        $this->petugas();

        // Petugas dapat melihat seluruh data sekolah.
        $query = DB::table('sekolah')
            ->join(
                'jenissekolah',
                'sekolah.idjenis',
                '=',
                'jenissekolah.idjenis'
            )
            ->leftJoin('desa', 'sekolah.iddesa', '=', 'desa.iddesa')
            ->leftJoin(
                'kecamatan',
                'desa.idkecamatan',
                '=',
                'kecamatan.idkecamatan'
            )
            ->select(
                'sekolah.*',
                'jenissekolah.namajenis',
                'desa.namadesa',
                'kecamatan.namakecamatan'
            );

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('sekolah.namasekolah', 'like', "%{$cari}%")
                    ->orWhere('sekolah.npsn', 'like', "%{$cari}%");
            });
        }

        if ($request->filled('statuspendataan')) {
            $query->where(
                'sekolah.statuspendataan',
                $request->statuspendataan
            );
        }

        $sekolah = $query
            ->orderByDesc('sekolah.idsekolah')
            ->paginate(10)
            ->withQueryString();

        return view('petugas.sekolah.index', compact('sekolah'));
    }

    public function create()
    {
        $this->petugas();

        $jenisSekolah = DB::table('jenissekolah')
            ->where('aktif', 1)
            ->orderBy('namajenis')
            ->get();

        $desa = DB::table('desa')
            ->join(
                'kecamatan',
                'desa.idkecamatan',
                '=',
                'kecamatan.idkecamatan'
            )
            ->where('desa.aktif', 1)
            ->where('kecamatan.aktif', 1)
            ->select(
                'desa.*',
                'kecamatan.namakecamatan'
            )
            ->orderBy('kecamatan.namakecamatan')
            ->orderBy('desa.namadesa')
            ->get();

        return view(
            'petugas.sekolah.create',
            compact('jenisSekolah', 'desa')
        );
    }

    public function store(Request $request)
    {
        $user = $this->petugas();

        $data = $request->validate([
            'idjenis' => [
                'required',
                'integer',
                Rule::exists('jenissekolah', 'idjenis')
                    ->where('aktif', 1),
            ],

            'iddesa' => [
                'required',
                'integer',
                Rule::exists('desa', 'iddesa')
                    ->where('aktif', 1),
            ],

            'npsn' => [
                'nullable',
                'digits:8',
                'unique:sekolah,npsn',
            ],

            'namasekolah' => [
                'required',
                'string',
                'max:180',
            ],

            'statussekolah' => [
                'required',
                Rule::in(['negeri', 'swasta']),
            ],

            'tahunberdiri' => [
                'nullable',
                'integer',
                'min:1800',
                'max:' . now()->year,
            ],

            'penyelenggara' => [
                'nullable',
                'string',
                'max:150',
            ],

            'alamat' => [
                'required',
                'string',
            ],

            'rt' => [
                'nullable',
                'string',
                'max:5',
            ],

            'rw' => [
                'nullable',
                'string',
                'max:5',
            ],

            'kodepos' => [
                'nullable',
                'string',
                'max:10',
            ],

            'latitude' => [
                'nullable',
                'numeric',
                'between:-90,90',
            ],

            'longitude' => [
                'nullable',
                'numeric',
                'between:-180,180',
            ],

            'placeid' => [
                'nullable',
                'string',
                'max:191',
            ],

            'sumberlokasi' => [
                'nullable',
                'string',
                'max:50',
            ],

            'fotosekolah' => [
                'nullable',
                'image',
                'max:2048',
            ],
        ]);

        // Petugas yang membuat sekolah tetap dicatat.
        $data['dibuatoleh'] = $user->iduser;

        // Status awal ditentukan oleh sistem.
        $data['statuspendataan'] = 'belum_diverifikasi';
        $data['statusoperasional'] = 'aktif';
        $data['statuslokasi'] = 'belum_diverifikasi';

        // Lokasi harus diproses melalui fitur pencarian lokasi.
        $data['latitude'] = null;
        $data['longitude'] = null;
        $data['placeid'] = null;
        $data['sumberlokasi'] = null;

        $data['createdat'] = now();
        $data['updatedat'] = now();

        if ($request->hasFile('fotosekolah')) {
            $data['fotosekolah'] = $request->file('fotosekolah')
                ->store('sekolah', 'public');
        }

        DB::table('sekolah')->insert($data);

        return redirect()
            ->route('petugas.sekolah.index')
            ->with(
                'success',
                'Data sekolah berhasil ditambahkan.'
            );
    }

    public function show(int $id)
    {
        $this->petugas();

        // Petugas dapat membuka detail sekolah mana pun.
        $sekolah = DB::table('sekolah')
            ->join(
                'jenissekolah',
                'sekolah.idjenis',
                '=',
                'jenissekolah.idjenis'
            )
            ->leftJoin('desa', 'sekolah.iddesa', '=', 'desa.iddesa')
            ->leftJoin(
                'kecamatan',
                'desa.idkecamatan',
                '=',
                'kecamatan.idkecamatan'
            )
            ->where('sekolah.idsekolah', $id)
            ->select(
                'sekolah.*',
                'jenissekolah.namajenis',
                'desa.namadesa',
                'kecamatan.namakecamatan'
            )
            ->first();

        abort_if(
            !$sekolah,
            404,
            'Data sekolah tidak ditemukan.'
        );

        $kepalaSekolah = DB::table('kepalasekolah')
            ->where('idsekolah', $id)
            ->orderByDesc('tanggalmulai')
            ->get();

        return view(
            'petugas.sekolah.show',
            compact('sekolah', 'kepalaSekolah')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Verifikasi Pendataan Sekolah
    |--------------------------------------------------------------------------
    */

    public function verifikasiPendataan(Request $request, int $id)
    {
        $user = $this->petugas();

        $sekolah = $this->sekolahById($id);

        abort_if(
            !$sekolah,
            404,
            'Data sekolah tidak ditemukan.'
        );

        $data = $request->validate([
            'statuspendataan' => [
                'required',
                Rule::in([
                    'terverifikasi',
                    'perlu_perbaikan',
                ]),
            ],

            'catatan' => [
                'required_if:statuspendataan,perlu_perbaikan',
                'nullable',
                'string',
                'max:2000',
            ],
        ], [
            'statuspendataan.required' =>
            'Status verifikasi wajib dipilih.',

            'statuspendataan.in' =>
            'Status verifikasi tidak valid.',

            'catatan.required_if' =>
            'Catatan wajib diisi jika data memerlukan perbaikan.',

            'catatan.max' =>
            'Catatan maksimal 2000 karakter.',
        ]);

        $statusLama = $sekolah->statuspendataan;
        $statusBaru = $data['statuspendataan'];
        $catatan = $data['catatan'] ?? null;

        DB::transaction(function () use (
            $id,
            $user,
            $statusLama,
            $statusBaru,
            $catatan,
            $request
        ) {
            // Perbarui status pendataan sekolah.
            DB::table('sekolah')
                ->where('idsekolah', $id)
                ->update([
                    'statuspendataan' => $statusBaru,
                    'updatedat' => now(),
                ]);

            // Simpan riwayat aktivitas verifikasi.
            DB::table('riwayataktivitas')->insert([
                'iduser' => $user->iduser,
                'aktivitas' => 'Verifikasi pendataan sekolah',
                'tabelreferensi' => 'sekolah',
                'idreferensi' => $id,

                'datasebelum' => json_encode([
                    'statuspendataan' => $statusLama,
                ], JSON_UNESCAPED_UNICODE),

                'datasesudah' => json_encode([
                    'statuspendataan' => $statusBaru,
                    'catatan' => $catatan,
                ], JSON_UNESCAPED_UNICODE),

                'ipaddress' => $request->ip(),
                'useragent' => $request->userAgent(),
                'createdat' => now(),
            ]);
        });

        $pesan = $statusBaru === 'terverifikasi'
            ? 'Data sekolah berhasil diverifikasi.'
            : 'Data sekolah ditandai perlu perbaikan. Catatan verifikasi berhasil disimpan.';

        return redirect()
            ->route('petugas.sekolah.show', $id)
            ->with('success', $pesan);
    }

    public function edit(int $id)
    {
        // Tidak membatasi berdasarkan pembuat atau status verifikasi.
        $sekolah = $this->sekolahById($id);

        abort_if(
            !$sekolah,
            404,
            'Data sekolah tidak ditemukan.'
        );

        $jenisSekolah = DB::table('jenissekolah')
            ->where('aktif', 1)
            ->orWhere('idjenis', $sekolah->idjenis)
            ->orderBy('namajenis')
            ->get();

        $desa = DB::table('desa')
            ->join(
                'kecamatan',
                'desa.idkecamatan',
                '=',
                'kecamatan.idkecamatan'
            )
            ->where(function ($query) use ($sekolah) {
                $query->where('desa.aktif', 1)
                    ->orWhere('desa.iddesa', $sekolah->iddesa);
            })
            ->select(
                'desa.*',
                'kecamatan.namakecamatan'
            )
            ->orderBy('kecamatan.namakecamatan')
            ->orderBy('desa.namadesa')
            ->get();

        return view(
            'petugas.sekolah.edit',
            compact('sekolah', 'jenisSekolah', 'desa')
        );
    }

    public function update(Request $request, int $id)
    {
        // Petugas aktif dapat mengedit seluruh sekolah.
        $sekolah = $this->sekolahById($id);

        abort_if(
            !$sekolah,
            404,
            'Data sekolah tidak ditemukan.'
        );

        $data = $request->validate([
            'idjenis' => [
                'required',
                'integer',
                Rule::exists('jenissekolah', 'idjenis'),
            ],

            'iddesa' => [
                'required',
                'integer',
                Rule::exists('desa', 'iddesa'),
            ],

            'npsn' => [
                'nullable',
                'digits:8',
                Rule::unique('sekolah', 'npsn')
                    ->ignore($id, 'idsekolah'),
            ],

            'namasekolah' => [
                'required',
                'string',
                'max:180',
            ],

            'statussekolah' => [
                'required',
                Rule::in(['negeri', 'swasta']),
            ],

            'tahunberdiri' => [
                'nullable',
                'integer',
                'min:1800',
                'max:' . now()->year,
            ],

            'penyelenggara' => [
                'nullable',
                'string',
                'max:150',
            ],

            'alamat' => [
                'required',
                'string',
            ],

            'rt' => [
                'nullable',
                'string',
                'max:5',
            ],

            'rw' => [
                'nullable',
                'string',
                'max:5',
            ],

            'kodepos' => [
                'nullable',
                'string',
                'max:10',
            ],

            'latitude' => [
                'nullable',
                'numeric',
                'between:-90,90',
            ],

            'longitude' => [
                'nullable',
                'numeric',
                'between:-180,180',
            ],

            'placeid' => [
                'nullable',
                'string',
                'max:191',
            ],

            'sumberlokasi' => [
                'nullable',
                'string',
                'max:50',
            ],

            'fotosekolah' => [
                'nullable',
                'image',
                'max:2048',
            ],
        ]);

        if ($request->hasFile('fotosekolah')) {
            if ($sekolah->fotosekolah) {
                Storage::disk('public')->delete(
                    $sekolah->fotosekolah
                );
            }

            $data['fotosekolah'] = $request->file('fotosekolah')
                ->store('sekolah', 'public');
        }

        // Pertahankan lokasi lama jika form tidak mengirim nilai baru.
        $data['latitude'] = $data['latitude'] ?? $sekolah->latitude;
        $data['longitude'] = $data['longitude'] ?? $sekolah->longitude;
        $data['placeid'] = $data['placeid'] ?? $sekolah->placeid;
        $data['sumberlokasi'] = $data['sumberlokasi'] ?? $sekolah->sumberlokasi;

        // Perubahan alamat atau identitas lokasi membutuhkan verifikasi ulang.
        if (
            $data['alamat'] !== $sekolah->alamat ||
            $data['latitude'] != $sekolah->latitude ||
            $data['longitude'] != $sekolah->longitude ||
            $data['placeid'] !== $sekolah->placeid
        ) {
            $data['statuslokasi'] = 'belum_diverifikasi';
        }

        $data['updatedat'] = now();

        DB::table('sekolah')
            ->where('idsekolah', $id)
            ->update($data);

        return redirect()
            ->route('petugas.sekolah.show', $id)
            ->with(
                'success',
                'Data sekolah berhasil diperbarui.'
            );
    }
}

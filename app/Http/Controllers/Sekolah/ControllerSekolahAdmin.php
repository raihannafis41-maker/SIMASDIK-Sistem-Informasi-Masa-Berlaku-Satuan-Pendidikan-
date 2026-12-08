<?php

namespace App\Http\Controllers\Sekolah;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ControllerSekolahAdmin extends Controller
{
    private function admin()
    {
        $user = auth('web')->user();

        abort_unless($user && $user->role === 'admin' && $user->aktif, 403);

        return $user;
    }

    public function index(Request $request)
    {
        $this->admin();

        $query = DB::table('sekolah')
            ->join('jenissekolah', 'sekolah.idjenis', '=', 'jenissekolah.idjenis')
            ->leftJoin('desa', 'sekolah.iddesa', '=', 'desa.iddesa')
            ->leftJoin('kecamatan', 'desa.idkecamatan', '=', 'kecamatan.idkecamatan')
            ->leftJoin('user', 'sekolah.dibuatoleh', '=', 'user.iduser')
            ->select(
                'sekolah.*',
                'jenissekolah.namajenis',
                'desa.namadesa',
                'kecamatan.namakecamatan',
                'user.nama as namapetugas'
            );

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('sekolah.namasekolah', 'like', "%{$cari}%")
                    ->orWhere('sekolah.npsn', 'like', "%{$cari}%")
                    ->orWhere('user.nama', 'like', "%{$cari}%");
            });
        }

        foreach (['statuspendataan', 'statuslokasi', 'statusoperasional'] as $filter) {
            if ($request->filled($filter)) {
                $query->where("sekolah.{$filter}", $request->input($filter));
            }
        }

        $sekolah = $query
            ->orderByDesc('sekolah.idsekolah')
            ->paginate(15)
            ->withQueryString();

        return view('admin.sekolah.index', compact('sekolah'));
    }

    public function show(int $id)
    {
        $this->admin();

        $sekolah = DB::table('sekolah')
            ->join('jenissekolah', 'sekolah.idjenis', '=', 'jenissekolah.idjenis')
            ->leftJoin('desa', 'sekolah.iddesa', '=', 'desa.iddesa')
            ->leftJoin('kecamatan', 'desa.idkecamatan', '=', 'kecamatan.idkecamatan')
            ->leftJoin('user', 'sekolah.dibuatoleh', '=', 'user.iduser')
            ->where('sekolah.idsekolah', $id)
            ->select(
                'sekolah.*',
                'jenissekolah.namajenis',
                'desa.namadesa',
                'kecamatan.namakecamatan',
                'user.nama as namapetugas'
            )
            ->first();

        abort_if(!$sekolah, 404, 'Data sekolah tidak ditemukan.');

        $kepalaSekolah = DB::table('kepalasekolah')
            ->where('idsekolah', $id)
            ->orderByDesc('tanggalmulai')
            ->get();

        $verifikasiLokasi = DB::table('verifikasilokasi')
            ->leftJoin('user', 'verifikasilokasi.iduser', '=', 'user.iduser')
            ->where('verifikasilokasi.idsekolah', $id)
            ->select('verifikasilokasi.*', 'user.nama as namaverifikator')
            ->orderByDesc('verifikasilokasi.idverifikasi')
            ->get();

        return view(
            'admin.sekolah.show',
            compact('sekolah', 'kepalaSekolah', 'verifikasiLokasi')
        );
    }

    public function edit(int $id)
    {
        $this->admin();

        $sekolah = DB::table('sekolah')
            ->where('idsekolah', $id)
            ->first();

        abort_if(!$sekolah, 404, 'Data sekolah tidak ditemukan.');

        $jenisSekolah = DB::table('jenissekolah')
            ->orderBy('namajenis')
            ->get();

        $desa = DB::table('desa')
            ->join('kecamatan', 'desa.idkecamatan', '=', 'kecamatan.idkecamatan')
            ->select('desa.*', 'kecamatan.namakecamatan')
            ->orderBy('kecamatan.namakecamatan')
            ->orderBy('desa.namadesa')
            ->get();

        return view('admin.sekolah.edit', compact('sekolah', 'jenisSekolah', 'desa'));
    }

    public function update(Request $request, int $id)
    {
        $admin = $this->admin();

        $sekolah = DB::table('sekolah')
            ->where('idsekolah', $id)
            ->first();

        abort_if(!$sekolah, 404, 'Data sekolah tidak ditemukan.');

        $data = $request->validate([
            'idjenis' => ['required', 'integer', Rule::exists('jenissekolah', 'idjenis')],
            'iddesa' => ['required', 'integer', Rule::exists('desa', 'iddesa')],
            'npsn' => [
                'nullable',
                'digits:8',
                Rule::unique('sekolah', 'npsn')->ignore($id, 'idsekolah'),
            ],
            'namasekolah' => ['required', 'string', 'max:150'],
            'statussekolah' => ['required', Rule::in(['negeri', 'swasta'])],
            'tahunberdiri' => ['nullable', 'integer', 'min:1800', 'max:' . now()->year],
            'penyelenggara' => ['nullable', 'string', 'max:150'],
            'alamat' => ['required', 'string', 'max:255'],
            'rt' => ['nullable', 'string', 'max:10'],
            'rw' => ['nullable', 'string', 'max:10'],
            'kodepos' => ['nullable', 'string', 'max:10'],
            'statusoperasional' => [
                'required',
                Rule::in(['aktif', 'tutup_sementara', 'tutup_permanen']),
            ],
        ]);

        $dataSebelum = [
            'namasekolah' => $sekolah->namasekolah,
            'npsn' => $sekolah->npsn,
            'alamat' => $sekolah->alamat,
            'statusoperasional' => $sekolah->statusoperasional,
        ];

        $dataSesudah = [
            'namasekolah' => $data['namasekolah'],
            'npsn' => $data['npsn'],
            'alamat' => $data['alamat'],
            'statusoperasional' => $data['statusoperasional'],
        ];

        if ($data['alamat'] !== $sekolah->alamat) {
            $data['statuslokasi'] = 'belum_diverifikasi';
        }

        $data['updatedat'] = now();

        DB::transaction(function () use (
            $id,
            $data,
            $admin,
            $dataSebelum,
            $dataSesudah,
            $request
        ) {
            DB::table('sekolah')
                ->where('idsekolah', $id)
                ->update($data);

            DB::table('riwayataktivitas')->insert([
                'iduser' => $admin->iduser,
                'aktivitas' => 'Memperbarui data sekolah',
                'tabelreferensi' => 'sekolah',
                'idreferensi' => $id,
                'datasebelum' => json_encode($dataSebelum),
                'datasesudah' => json_encode($dataSesudah),
                'ipaddress' => $request->ip(),
                'useragent' => substr((string) $request->userAgent(), 0, 255),
                'createdat' => now(),
            ]);
        });

        return redirect()
            ->route('admin.sekolah.show', $id)
            ->with('success', 'Data sekolah berhasil diperbarui.');
    }

    public function verifikasiData(Request $request, int $id)
    {
        $admin = $this->admin();

        $request->validate([
            'statuspendataan' => [
                'required',
                Rule::in(['terverifikasi', 'perlu_perbaikan']),
            ],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ]);

        $sekolah = DB::table('sekolah')
            ->where('idsekolah', $id)
            ->first();

        abort_if(!$sekolah, 404, 'Data sekolah tidak ditemukan.');

        if ($sekolah->statuspendataan === 'terverifikasi') {
            return back()->with('error', 'Data sekolah ini sudah terverifikasi.');
        }

        $statusBaru = $request->statuspendataan;

        DB::transaction(function () use ($admin, $request, $id, $sekolah, $statusBaru) {
            DB::table('sekolah')
                ->where('idsekolah', $id)
                ->update([
                    'statuspendataan' => $statusBaru,
                    'updatedat' => now(),
                ]);

            DB::table('riwayataktivitas')->insert([
                'iduser' => $admin->iduser,
                'aktivitas' => $statusBaru === 'terverifikasi'
                    ? 'Memverifikasi data sekolah'
                    : 'Meminta perbaikan data sekolah',
                'tabelreferensi' => 'sekolah',
                'idreferensi' => $id,
                'datasebelum' => json_encode([
                    'statuspendataan' => $sekolah->statuspendataan,
                ]),
                'datasesudah' => json_encode([
                    'statuspendataan' => $statusBaru,
                    'keterangan' => $request->keterangan,
                ]),
                'ipaddress' => $request->ip(),
                'useragent' => substr((string) $request->userAgent(), 0, 255),
                'createdat' => now(),
            ]);
        });

        return redirect()
            ->route('admin.sekolah.show', $id)
            ->with('success', 'Status pendataan sekolah berhasil diperbarui.');
    }
}

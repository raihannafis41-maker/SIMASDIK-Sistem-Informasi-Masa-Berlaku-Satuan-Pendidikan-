<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;

class ControllerKecamatan extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('kecamatan')
            ->leftJoin('desa', 'kecamatan.idkecamatan', '=', 'desa.idkecamatan')
            ->select(
                'kecamatan.*',
                DB::raw('COUNT(desa.iddesa) as jumlahdesa')
            )
            ->groupBy(
                'kecamatan.idkecamatan',
                'kecamatan.namakecamatan',
                'kecamatan.kodewilayah',
                'kecamatan.aktif',
                'kecamatan.createdat',
                'kecamatan.updatedat'
            );

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('kecamatan.namakecamatan', 'like', "%{$cari}%")
                    ->orWhere('kecamatan.kodewilayah', 'like', "%{$cari}%");
            });
        }

        $kecamatan = $query
            ->orderBy('kecamatan.namakecamatan')
            ->get();
        return view('admin.wilayah.kecamatan.index', compact('kecamatan'));
    }

    public function create()
    {
        return view('admin.wilayah.kecamatan.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'namakecamatan' => [
                'required',
                'string',
                'max:100',
                'unique:kecamatan,namakecamatan',
            ],
            'kodewilayah' => [
                'nullable',
                'string',
                'max:30',
                'unique:kecamatan,kodewilayah',
            ],
            'aktif' => ['required', 'boolean'],
        ], [
            'namakecamatan.required' => 'Nama kecamatan wajib diisi.',
            'namakecamatan.string' => 'Nama kecamatan harus berupa teks.',
            'namakecamatan.max' => 'Nama kecamatan maksimal 100 karakter.',
            'namakecamatan.unique' => 'Nama kecamatan tersebut sudah terdaftar.',

            'kodewilayah.string' => 'Kode wilayah harus berupa teks.',
            'kodewilayah.max' => 'Kode wilayah maksimal 30 karakter.',
            'kodewilayah.unique' => 'Kode wilayah tersebut sudah digunakan.',

            'aktif.required' => 'Status kecamatan wajib dipilih.',
            'aktif.boolean' => 'Status kecamatan tidak valid.',
        ]);

        $data['createdat'] = now();
        $data['updatedat'] = now();

        DB::table('kecamatan')->insert($data);

        return redirect()
            ->route('admin.kecamatan.index')
            ->with('success', 'Data kecamatan berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $dataKecamatan = DB::table('kecamatan')
            ->where('idkecamatan', $id)
            ->first();

        abort_if(!$dataKecamatan, 404, 'Kecamatan tidak ditemukan.');

        return view('admin.wilayah.kecamatan.edit', compact('dataKecamatan'));
    }

    public function update(Request $request, int $id)
    {
        $dataKecamatan = DB::table('kecamatan')
            ->where('idkecamatan', $id)
            ->first();

        abort_if(!$dataKecamatan, 404, 'Kecamatan tidak ditemukan.');

        $data = $request->validate([
            'namakecamatan' => [
                'required',
                'string',
                'max:100',
                Rule::unique('kecamatan', 'namakecamatan')
                    ->ignore($id, 'idkecamatan'),
            ],
            'kodewilayah' => [
                'nullable',
                'string',
                'max:30',
                Rule::unique('kecamatan', 'kodewilayah')
                    ->ignore($id, 'idkecamatan'),
            ],
            'aktif' => ['required', 'boolean'],
        ], [
            'namakecamatan.required' => 'Nama kecamatan wajib diisi.',
            'namakecamatan.string' => 'Nama kecamatan harus berupa teks.',
            'namakecamatan.max' => 'Nama kecamatan maksimal 100 karakter.',
            'namakecamatan.unique' => 'Nama kecamatan tersebut sudah terdaftar.',

            'kodewilayah.string' => 'Kode wilayah harus berupa teks.',
            'kodewilayah.max' => 'Kode wilayah maksimal 30 karakter.',
            'kodewilayah.unique' => 'Kode wilayah tersebut sudah digunakan.',

            'aktif.required' => 'Status kecamatan wajib dipilih.',
            'aktif.boolean' => 'Status kecamatan tidak valid.',
        ]);

        $data['updatedat'] = now();

        DB::table('kecamatan')
            ->where('idkecamatan', $id)
            ->update($data);

        return redirect()
            ->route('admin.kecamatan.index')
            ->with('success', 'Data kecamatan berhasil diperbarui.');
    }
    public function destroy(int $id)
    {
        $dataKecamatan = DB::table('kecamatan')
            ->where('idkecamatan', $id)
            ->first();

        abort_if(!$dataKecamatan, 404, 'Kecamatan tidak ditemukan.');

        try {
            DB::table('kecamatan')
                ->where('idkecamatan', $id)
                ->delete();
        } catch (QueryException $e) {
            return back()->with(
                'error',
                'Kecamatan tidak dapat dihapus karena masih memiliki data desa atau data sekolah yang terhubung.'
            );
        }

        return redirect()
            ->route('admin.kecamatan.index')
            ->with('success', 'Data kecamatan berhasil dihapus.');
    }
}

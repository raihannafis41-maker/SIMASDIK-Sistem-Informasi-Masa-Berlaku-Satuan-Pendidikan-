<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;

class ControllerDesa extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('desa')
            ->join('kecamatan', 'desa.idkecamatan', '=', 'kecamatan.idkecamatan')
            ->select('desa.*', 'kecamatan.namakecamatan');

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('desa.namadesa', 'like', "%{$cari}%")
                    ->orWhere('desa.kodewilayah', 'like', "%{$cari}%")
                    ->orWhere('kecamatan.namakecamatan', 'like', "%{$cari}%");
            });
        }

        if ($request->filled('idkecamatan')) {
            $query->where('desa.idkecamatan', $request->idkecamatan);
        }

        $desa = $query
            ->orderBy('kecamatan.namakecamatan')
            ->orderBy('desa.namadesa')
            ->paginate(10)
            ->withQueryString();

        $daftarKecamatan = DB::table('kecamatan')
            ->where('aktif', 1)
            ->orderBy('namakecamatan')
            ->get();

        return view('admin.wilayah.desa.index', compact('desa', 'daftarKecamatan'));
    }

    public function create()
    {
        $daftarKecamatan = DB::table('kecamatan')
            ->where('aktif', 1)
            ->orderBy('namakecamatan')
            ->get();

        return view('admin.wilayah.desa.create', compact('daftarKecamatan'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'idkecamatan' => [
                'required',
                'integer',
                Rule::exists('kecamatan', 'idkecamatan')->where('aktif', 1),
            ],
            'namadesa' => ['required', 'string', 'max:100'],
            'kodewilayah' => ['nullable', 'string', 'max:30'],
            'aktif' => ['required', 'boolean'],
        ]);

        $sudahAda = DB::table('desa')
            ->where('idkecamatan', $data['idkecamatan'])
            ->whereRaw('LOWER(namadesa) = ?', [mb_strtolower($data['namadesa'])])
            ->exists();

        if ($sudahAda) {
            return back()
                ->withInput()
                ->withErrors([
                    'namadesa' => 'Nama desa tersebut sudah terdaftar pada kecamatan yang dipilih.',
                ]);
        }

        $data['createdat'] = now();
        $data['updatedat'] = now();

        DB::table('desa')->insert($data);

        return redirect()
            ->route('admin.desa.index')
            ->with('success', 'Data desa berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $dataDesa = DB::table('desa')
            ->where('iddesa', $id)
            ->first();

        abort_if(!$dataDesa, 404, 'Desa tidak ditemukan.');

        $daftarKecamatan = DB::table('kecamatan')
            ->where(function ($query) use ($dataDesa) {
                $query->where('aktif', 1)
                    ->orWhere('idkecamatan', $dataDesa->idkecamatan);
            })
            ->orderBy('namakecamatan')
            ->get();

        return view('admin.wilayah.desa.edit', compact('dataDesa', 'daftarKecamatan'));
    }

    public function update(Request $request, int $id)
    {
        $dataDesa = DB::table('desa')
            ->where('iddesa', $id)
            ->first();

        abort_if(!$dataDesa, 404, 'Desa tidak ditemukan.');

        $data = $request->validate([
            'idkecamatan' => [
                'required',
                'integer',
                Rule::exists('kecamatan', 'idkecamatan')->where('aktif', 1),
            ],
            'namadesa' => ['required', 'string', 'max:100'],
            'kodewilayah' => ['nullable', 'string', 'max:30'],
            'aktif' => ['required', 'boolean'],
        ]);

        $sudahAda = DB::table('desa')
            ->where('idkecamatan', $data['idkecamatan'])
            ->where('iddesa', '!=', $id)
            ->whereRaw('LOWER(namadesa) = ?', [mb_strtolower($data['namadesa'])])
            ->exists();

        if ($sudahAda) {
            return back()
                ->withInput()
                ->withErrors([
                    'namadesa' => 'Nama desa tersebut sudah terdaftar pada kecamatan yang dipilih.',
                ]);
        }

        $data['updatedat'] = now();

        DB::table('desa')
            ->where('iddesa', $id)
            ->update($data);

        return redirect()
            ->route('admin.desa.index')
            ->with('success', 'Data desa berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $dataDesa = DB::table('desa')
            ->where('iddesa', $id)
            ->first();

        abort_if(!$dataDesa, 404, 'Desa tidak ditemukan.');

        try {
            DB::table('desa')->where('iddesa', $id)->delete();
        } catch (QueryException $e) {
            return back()->with(
                'error',
                'Desa tidak dapat dihapus karena masih digunakan oleh data sekolah.'
            );
        }

        return redirect()
            ->route('admin.desa.index')
            ->with('success', 'Data desa berhasil dihapus.');
    }
}

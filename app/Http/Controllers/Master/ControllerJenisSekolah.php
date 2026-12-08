<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;

class ControllerJenisSekolah extends Controller
{
    /**
     * Menampilkan daftar jenis sekolah.
     */
    public function index(Request $request)
    {
        $query = DB::table('jenissekolah');

        if ($request->filled('cari')) {
            $cari = trim($request->cari);

            $query->where(function ($q) use ($cari) {
                $q->where('kodejenis', 'like', "%{$cari}%")
                    ->orWhere('namajenis', 'like', "%{$cari}%");
            });
        }

        $jenisSekolah = $query
            ->orderBy('namajenis')
            ->paginate(10)
            ->withQueryString();

        return view('admin.jenissekolah.index', compact('jenisSekolah'));
    }

    /**
     * Menampilkan formulir tambah jenis sekolah.
     */
    public function create()
    {
        return view('admin.jenissekolah.create');
    }

    /**
     * Menyimpan jenis sekolah baru.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'kodejenis' => [
                'required',
                'string',
                'max:30',
                'unique:jenissekolah,kodejenis',
            ],
            'namajenis' => [
                'required',
                'string',
                'max:100',
            ],
            'aktif' => [
                'required',
                'boolean',
            ],
        ]);

        $data['createdat'] = now();
        $data['updatedat'] = now();

        DB::table('jenissekolah')->insert($data);

        return redirect()
            ->route('admin.jenissekolah.index')
            ->with('success', 'Jenis sekolah berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir edit jenis sekolah.
     */
    public function edit(int $id)
    {
        $jenisSekolah = DB::table('jenissekolah')
            ->where('idjenis', $id)
            ->first();

        abort_if(
            !$jenisSekolah,
            404,
            'Jenis sekolah tidak ditemukan.'
        );

        return view('admin.jenissekolah.edit', compact('jenisSekolah'));
    }

    /**
     * Memperbarui jenis sekolah.
     */
    public function update(Request $request, int $id)
    {
        $jenisSekolah = DB::table('jenissekolah')
            ->where('idjenis', $id)
            ->first();

        abort_if(
            !$jenisSekolah,
            404,
            'Jenis sekolah tidak ditemukan.'
        );

        $data = $request->validate([
            'kodejenis' => [
                'required',
                'string',
                'max:30',
                Rule::unique('jenissekolah', 'kodejenis')
                    ->ignore($id, 'idjenis'),
            ],
            'namajenis' => [
                'required',
                'string',
                'max:100',
            ],
            'aktif' => [
                'required',
                'boolean',
            ],
        ]);

        $data['updatedat'] = now();

        DB::table('jenissekolah')
            ->where('idjenis', $id)
            ->update($data);

        return redirect()
            ->route('admin.jenissekolah.index')
            ->with('success', 'Jenis sekolah berhasil diperbarui.');
    }

    /**
     * Menghapus jenis sekolah.
     */
    public function destroy(int $id)
    {
        $jenisSekolah = DB::table('jenissekolah')
            ->where('idjenis', $id)
            ->first();

        abort_if(
            !$jenisSekolah,
            404,
            'Jenis sekolah tidak ditemukan.'
        );

        try {
            DB::table('jenissekolah')
                ->where('idjenis', $id)
                ->delete();

        } catch (QueryException $e) {
            return back()->with(
                'error',
                'Jenis sekolah tidak dapat dihapus karena masih digunakan oleh data sekolah.'
            );
        }

        return redirect()
            ->route('admin.jenissekolah.index')
            ->with('success', 'Jenis sekolah berhasil dihapus.');
    }
}

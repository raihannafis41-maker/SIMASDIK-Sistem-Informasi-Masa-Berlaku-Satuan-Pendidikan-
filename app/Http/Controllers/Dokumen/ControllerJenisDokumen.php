<?php

namespace App\Http\Controllers\Dokumen;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ControllerJenisDokumen extends Controller
{
    private function admin()
    {
        $user = auth('web')->user();

        abort_unless(
            $user && $user->role === 'admin' && $user->aktif,
            403,
            'Akses hanya untuk Admin aktif.'
        );

        return $user;
    }

    // ======================================================
    // DAFTAR JENIS DOKUMEN
    // ======================================================

    public function index(Request $request)
    {
        $this->admin();

        $query = DB::table('jenisdokumen');

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('namadokumen', 'like', "%{$cari}%")
                    ->orWhere('kodedokumen', 'like', "%{$cari}%");
            });
        }

        $jenisDokumen = $query
            ->orderBy('namadokumen')
            ->paginate(15)
            ->withQueryString();

        return view(
            'admin.dokumen.jenis.index',
            compact('jenisDokumen')
        );
    }

    // ======================================================
    // FORM TAMBAH
    // ======================================================

    public function create()
    {
        $this->admin();

        return view('admin.dokumen.jenis.create');
    }

    // ======================================================
    // SIMPAN DATA
    // ======================================================

    public function store(Request $request)
    {
        $this->admin();

        $data = $request->validate([
            'kodedokumen' => [
                'required',
                'string',
                'max:50',
                'unique:jenisdokumen,kodedokumen',
            ],
            'namadokumen' => [
                'required',
                'string',
                'max:150',
            ],
            'wajib' => [
                'required',
                'boolean',
            ],
            'memilikimasaberlaku' => [
                'required',
                'boolean',
            ],
            'aktif' => [
                'required',
                'boolean',
            ],
        ]);

        DB::table('jenisdokumen')->insert([
            ...$data,
            'createdat' => now(),
            'updatedat' => now(),
        ]);

        return redirect()
            ->route('admin.jenis-dokumen.index')
            ->with('success', 'Jenis dokumen berhasil ditambahkan.');
    }

    // ======================================================
    // DETAIL JENIS DOKUMEN
    // ======================================================

    public function show($jenis_dokuman)
    {
        $this->admin();

        $jenisDokumen = DB::table('jenisdokumen')
            ->where('idjenisdokumen', $jenis_dokuman)
            ->first();

        abort_if(
            !$jenisDokumen,
            404,
            'Jenis dokumen tidak ditemukan.'
        );

        return view(
            'admin.dokumen.jenis.show',
            compact('jenisDokumen')
        );
    }

    // ======================================================
    // FORM EDIT
    // ======================================================

    public function edit($jenis_dokuman)
    {
        $this->admin();

        $jenisDokumen = DB::table('jenisdokumen')
            ->where('idjenisdokumen', $jenis_dokuman)
            ->first();

        abort_if(
            !$jenisDokumen,
            404,
            'Jenis dokumen tidak ditemukan.'
        );

        return view(
            'admin.dokumen.jenis.edit',
            compact('jenisDokumen')
        );
    }

    // ======================================================
    // PERBARUI DATA
    // ======================================================

    public function update(Request $request, $jenis_dokuman)
    {
        $this->admin();

        $jenisDokumen = DB::table('jenisdokumen')
            ->where('idjenisdokumen', $jenis_dokuman)
            ->first();

        abort_if(
            !$jenisDokumen,
            404,
            'Jenis dokumen tidak ditemukan.'
        );

        $data = $request->validate([
            'kodedokumen' => [
                'required',
                'string',
                'max:50',
                Rule::unique('jenisdokumen', 'kodedokumen')
                    ->ignore($jenis_dokuman, 'idjenisdokumen'),
            ],
            'namadokumen' => [
                'required',
                'string',
                'max:150',
            ],
            'wajib' => [
                'required',
                'boolean',
            ],
            'memilikimasaberlaku' => [
                'required',
                'boolean',
            ],
            'aktif' => [
                'required',
                'boolean',
            ],
        ]);

        $data['updatedat'] = now();

        DB::table('jenisdokumen')
            ->where('idjenisdokumen', $jenis_dokuman)
            ->update($data);

        return redirect()
            ->route('admin.jenis-dokumen.index')
            ->with('success', 'Jenis dokumen berhasil diperbarui.');
    }

    // ======================================================
    // HAPUS DATA
    // ======================================================

    public function destroy($jenis_dokuman)
    {
        $this->admin();

        $jenisDokumen = DB::table('jenisdokumen')
            ->where('idjenisdokumen', $jenis_dokuman)
            ->first();

        abort_if(
            !$jenisDokumen,
            404,
            'Jenis dokumen tidak ditemukan.'
        );

        $digunakan = DB::table('dokumensekolah')
            ->where('idjenisdokumen', $jenis_dokuman)
            ->exists();

        if ($digunakan) {
            return back()->with(
                'error',
                'Jenis dokumen sudah digunakan dan tidak dapat dihapus. Nonaktifkan saja.'
            );
        }

        DB::table('jenisdokumen')
            ->where('idjenisdokumen', $jenis_dokuman)
            ->delete();

        return redirect()
            ->route('admin.jenis-dokumen.index')
            ->with('success', 'Jenis dokumen berhasil dihapus.');
    }
}
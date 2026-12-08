<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ControllerPengaturan extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('pengaturanaplikasi');

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('kunci', 'like', "%{$cari}%")
                    ->orWhere('keterangan', 'like', "%{$cari}%");
            });
        }

        $pengaturan = $query
            ->orderBy('kunci')
            ->paginate(15)
            ->withQueryString();

        return view('admin.pengaturan.index', compact('pengaturan'));
    }

    public function create()
    {
        return view('admin.pengaturan.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kunci' => ['required', 'string', 'max:100', 'unique:pengaturanaplikasi,kunci'],
            'nilai' => ['nullable', 'string'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        $data['createdat'] = now();
        $data['updatedat'] = now();

        DB::table('pengaturanaplikasi')->insert($data);

        return redirect()
            ->route('admin.pengaturan.index')
            ->with('success', 'Pengaturan berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $dataPengaturan = DB::table('pengaturanaplikasi')
            ->where('idpengaturan', $id)
            ->first();

        abort_if(!$dataPengaturan, 404, 'Pengaturan tidak ditemukan.');

        return view('master.pengaturan.edit', compact('dataPengaturan'));
    }

    public function update(Request $request, int $id)
    {
        $dataPengaturan = DB::table('pengaturanaplikasi')
            ->where('idpengaturan', $id)
            ->first();

        abort_if(!$dataPengaturan, 404, 'Pengaturan tidak ditemukan.');

        $data = $request->validate([
            'kunci' => [
                'required',
                'string',
                'max:100',
                Rule::unique('pengaturanaplikasi', 'kunci')
                    ->ignore($id, 'idpengaturan'),
            ],
            'nilai' => ['nullable', 'string'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        $data['updatedat'] = now();

        DB::table('pengaturanaplikasi')
            ->where('idpengaturan', $id)
            ->update($data);

        return redirect()
            ->route('admin.pengaturan.index')
            ->with('success', 'Pengaturan berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $dataPengaturan = DB::table('pengaturanaplikasi')
            ->where('idpengaturan', $id)
            ->first();

        abort_if(!$dataPengaturan, 404, 'Pengaturan tidak ditemukan.');

        DB::table('pengaturanaplikasi')
            ->where('idpengaturan', $id)
            ->delete();

        return redirect()
            ->route('admin.pengaturan.index')
            ->with('success', 'Pengaturan berhasil dihapus.');
    }
}

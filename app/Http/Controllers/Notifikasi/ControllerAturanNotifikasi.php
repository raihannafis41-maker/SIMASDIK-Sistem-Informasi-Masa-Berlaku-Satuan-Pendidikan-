<?php

namespace App\Http\Controllers\Notifikasi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ControllerAturanNotifikasi extends Controller
{
    private function admin()
    {
        $user = auth('web')->user();

        abort_unless(
            $user && $user->aktif && $user->role === 'admin',
            403
        );

        return $user;
    }

    public function index()
    {
        $this->admin();

        $aturan = DB::table('aturannotifikasi')
            ->leftJoin(
                'jenisdokumen',
                'aturannotifikasi.idjenisdokumen',
                '=',
                'jenisdokumen.idjenisdokumen'
            )
            ->select(
                'aturannotifikasi.*',
                'jenisdokumen.namadokumen'
            )
            ->orderByDesc('aturannotifikasi.hari')
            ->paginate(15);

        return view('admin.notifikasi.aturan.index', compact('aturan'));
    }

    public function create()
    {
        $this->admin();

        $jenisDokumen = DB::table('jenisdokumen')
            ->where('aktif', 1)
            ->orderBy('namadokumen')
            ->get();

        return view('admin.notifikasi.aturan.create', compact('jenisDokumen'));
    }

    public function store(Request $request)
    {
        $this->admin();

        $data = $request->validate([
            'idjenisdokumen' => [
                'nullable',
                'integer',
                Rule::exists('jenisdokumen', 'idjenisdokumen')
                    ->where('aktif', 1),
            ],
            'hari' => ['required', 'integer', 'between:-365,365'],
            'namaaturan' => ['required', 'string', 'max:150'],
            'templatepesan' => ['required', 'string', 'max:5000'],
            'aktif' => ['required', 'boolean'],
        ]);

        DB::table('aturannotifikasi')->insert([
            'idjenisdokumen' => $data['idjenisdokumen'] ?? null,
            'hari' => $data['hari'],
            'namaaturan' => $data['namaaturan'],
            'templatepesan' => $data['templatepesan'],
            'aktif' => $data['aktif'],
        ]);

        return redirect()
            ->route('admin.notifikasi.aturan.index')
            ->with('success', 'Aturan notifikasi berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $this->admin();

        $aturan = DB::table('aturannotifikasi')
            ->where('idaturan', $id)
            ->first();

        abort_if(!$aturan, 404, 'Aturan notifikasi tidak ditemukan.');

        $jenisDokumen = DB::table('jenisdokumen')
            ->where('aktif', 1)
            ->orderBy('namadokumen')
            ->get();

        return view('admin.notifikasi.aturan.edit', compact(
            'aturan',
            'jenisDokumen'
        ));
    }

    public function update(Request $request, int $id)
    {
        $this->admin();

        $aturan = DB::table('aturannotifikasi')
            ->where('idaturan', $id)
            ->first();

        abort_if(!$aturan, 404, 'Aturan notifikasi tidak ditemukan.');

        $data = $request->validate([
            'idjenisdokumen' => [
                'nullable',
                'integer',
                Rule::exists('jenisdokumen', 'idjenisdokumen')
                    ->where('aktif', 1),
            ],
            'hari' => ['required', 'integer', 'between:-365,365'],
            'namaaturan' => ['required', 'string', 'max:150'],
            'templatepesan' => ['required', 'string', 'max:5000'],
            'aktif' => ['required', 'boolean'],
        ]);

        DB::table('aturannotifikasi')
            ->where('idaturan', $id)
            ->update([
                'idjenisdokumen' => $data['idjenisdokumen'] ?? null,
                'hari' => $data['hari'],
                'namaaturan' => $data['namaaturan'],
                'templatepesan' => $data['templatepesan'],
                'aktif' => $data['aktif'],
            ]);

        return redirect()
            ->route('admin.notifikasi.aturan.index')
            ->with('success', 'Aturan notifikasi berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $this->admin();

        $aturan = DB::table('aturannotifikasi')
            ->where('idaturan', $id)
            ->first();

        abort_if(!$aturan, 404, 'Aturan notifikasi tidak ditemukan.');

        $sudahDigunakan = DB::table('riwayatnotifikasi')
            ->where('idaturan', $id)
            ->exists();

        if ($sudahDigunakan) {
            return back()->with(
                'error',
                'Aturan sudah memiliki riwayat notifikasi. Nonaktifkan aturan ini, jangan menghapusnya.'
            );
        }

        DB::table('aturannotifikasi')
            ->where('idaturan', $id)
            ->delete();

        return redirect()
            ->route('admin.notifikasi.aturan.index')
            ->with('success', 'Aturan notifikasi berhasil dihapus.');
    }
}

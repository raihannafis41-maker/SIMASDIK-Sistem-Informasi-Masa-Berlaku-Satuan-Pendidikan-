<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;

class ControllerUser extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('user');

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('nama', 'like', "%{$cari}%")
                    ->orWhere('username', 'like', "%{$cari}%")
                    ->orWhere('email', 'like', "%{$cari}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('aktif')) {
            $query->where('aktif', $request->aktif);
        }

        $pengguna = $query
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('admin.user.index', compact('pengguna'));
    }

    public function create()
    {
        return view('admin.user.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'username' => ['required', 'string', 'max:60', 'unique:user,username'],
            'email' => ['nullable', 'email', 'max:150', 'unique:user,email'],
            'nohp' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(['admin', 'petugas', 'kepala_sekolah'])],
            'aktif' => ['required', 'boolean'],
        ]);

        unset($data['password_confirmation']);

        $data['password'] = Hash::make($data['password']);
        $data['createdat'] = now();
        $data['updatedat'] = now();

        DB::table('user')->insert($data);

        return redirect()
            ->route('admin.user.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function show(int $id)
    {
        $pengguna = DB::table('user')
            ->where('iduser', $id)
            ->first();

        abort_if(!$pengguna, 404, 'Pengguna tidak ditemukan.');

        return view('admin.user.show', compact('pengguna'));
    }

    public function edit(int $id)
    {
        $pengguna = DB::table('user')
            ->where('iduser', $id)
            ->first();

        abort_if(!$pengguna, 404, 'Pengguna tidak ditemukan.');

        return view('admin.user.edit', compact('pengguna'));
    }

    public function update(Request $request, int $id)
    {
        $pengguna = DB::table('user')
            ->where('iduser', $id)
            ->first();

        abort_if(!$pengguna, 404, 'Pengguna tidak ditemukan.');

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'username' => [
                'required',
                'string',
                'max:60',
                Rule::unique('user', 'username')->ignore($id, 'iduser'),
            ],
            'email' => [
                'nullable',
                'email',
                'max:150',
                Rule::unique('user', 'email')->ignore($id, 'iduser'),
            ],
            'nohp' => ['nullable', 'string', 'max:20'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(['admin', 'petugas', 'kepala_sekolah'])],
            'aktif' => ['required', 'boolean'],
        ]);

        $userLogin = $request->user('web');

        if (
            $userLogin &&
            (int) $userLogin->iduser === $id &&
            ($data['role'] !== $pengguna->role || (int) $data['aktif'] !== 1)
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'aktif' => 'Anda tidak dapat menonaktifkan atau mengganti role akun sendiri.'
                ]);
        }

        $akanMenjadiAdminAktif = (
            $pengguna->role === 'admin' &&
            (int) $pengguna->aktif === 1 &&
            ($data['role'] !== 'admin' || (int) $data['aktif'] !== 1)
        );

        if (
            $akanMenjadiAdminAktif &&
            DB::table('user')
            ->where('role', 'admin')
            ->where('aktif', 1)
            ->count() <= 1
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'role' => 'Tidak dapat menonaktifkan atau mengganti role satu-satunya Admin aktif.'
                ]);
        }

        unset($data['password_confirmation']);

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $data['updatedat'] = now();

        DB::table('user')
            ->where('iduser', $id)
            ->update($data);

        return redirect()
            ->route('admin.user.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(Request $request, int $id)
    {
        $pengguna = DB::table('user')
            ->where('iduser', $id)
            ->first();

        abort_if(!$pengguna, 404, 'Pengguna tidak ditemukan.');

        $userLogin = $request->user('web');

        if ($userLogin && (int) $userLogin->iduser === $id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        if (
            $pengguna->role === 'admin' &&
            (int) $pengguna->aktif === 1 &&
            DB::table('user')
            ->where('role', 'admin')
            ->where('aktif', 1)
            ->count() <= 1
        ) {
            return back()->with(
                'error',
                'Admin aktif terakhir tidak dapat dihapus.'
            );
        }

        try {
            DB::table('user')
                ->where('iduser', $id)
                ->delete();
        } catch (QueryException $e) {
            return back()->with(
                'error',
                'Pengguna tidak dapat dihapus karena masih memiliki data yang terhubung. Nonaktifkan akun jika tidak digunakan.'
            );
        }

        return redirect()
            ->route('admin.user.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }
}

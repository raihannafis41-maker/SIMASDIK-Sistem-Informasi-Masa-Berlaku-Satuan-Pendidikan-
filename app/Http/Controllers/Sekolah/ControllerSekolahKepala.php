<?php

namespace App\Http\Controllers\Sekolah;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ControllerSekolahKepala extends Controller
{
    private function kepalaAktif()
    {
        $user = auth('web')->user();

        abort_unless(
            $user && $user->role === 'kepala_sekolah' && $user->aktif,
            403
        );

        $kepala = DB::table('kepalasekolah')
            ->where('iduser', $user->iduser)
            ->where('statusaktif', 1)
            ->where(function ($query) {
                $query->whereNull('tanggalselesai')
                    ->orWhereDate('tanggalselesai', '>=', now()->toDateString());
            })
            ->orderByDesc('tanggalmulai')
            ->first();

        abort_if(
            !$kepala,
            403,
            'Akun Kepala Sekolah belum terhubung dengan sekolah aktif.'
        );

        return $kepala;
    }

    public function index()
    {
        $kepala = $this->kepalaAktif();

        $sekolah = DB::table('sekolah')
            ->join('jenissekolah', 'sekolah.idjenis', '=', 'jenissekolah.idjenis')
            ->leftJoin('desa', 'sekolah.iddesa', '=', 'desa.iddesa')
            ->leftJoin('kecamatan', 'desa.idkecamatan', '=', 'kecamatan.idkecamatan')
            ->where('sekolah.idsekolah', $kepala->idsekolah)
            ->select(
                'sekolah.*',
                'jenissekolah.namajenis',
                'desa.namadesa',
                'kecamatan.namakecamatan'
            )
            ->first();

        abort_if(!$sekolah, 404, 'Data sekolah tidak ditemukan.');

        $pengajuan = DB::table('pengajuanperubahansekolah')
            ->where('idsekolah', $kepala->idsekolah)
            ->where('iduser', auth('web')->id())
            ->orderByDesc('idpengajuan')
            ->paginate(10);

        return view('kepala.sekolah.index', compact('sekolah', 'pengajuan'));
    }

    public function show()
    {
        $kepala = $this->kepalaAktif();

        $sekolah = DB::table('sekolah')
            ->join('jenissekolah', 'sekolah.idjenis', '=', 'jenissekolah.idjenis')
            ->leftJoin('desa', 'sekolah.iddesa', '=', 'desa.iddesa')
            ->leftJoin('kecamatan', 'desa.idkecamatan', '=', 'kecamatan.idkecamatan')
            ->where('sekolah.idsekolah', $kepala->idsekolah)
            ->select(
                'sekolah.*',
                'jenissekolah.namajenis',
                'desa.namadesa',
                'kecamatan.namakecamatan'
            )
            ->first();

        abort_if(!$sekolah, 404, 'Data sekolah tidak ditemukan.');

        $dokumen = DB::table('dokumensekolah')
            ->join(
                'jenisdokumen',
                'dokumensekolah.idjenisdokumen',
                '=',
                'jenisdokumen.idjenisdokumen'
            )
            ->where('dokumensekolah.idsekolah', $kepala->idsekolah)
            ->select('dokumensekolah.*', 'jenisdokumen.namadokumen')
            ->orderByDesc('dokumensekolah.iddokumen')
            ->get();

        return view('kepala.sekolah.show', compact('sekolah', 'dokumen'));
    }

    public function createPengajuan()
    {
        $this->kepalaAktif();

        return view('kepala.sekolah.pengajuan');
    }

    public function storePengajuan(Request $request)
    {
        $kepala = $this->kepalaAktif();

        $data = $request->validate([
            'jenisperubahan' => [
                'required',
                Rule::in([
                    'identitas',
                    'alamat',
                    'kontak',
                    'operasional',
                    'lainnya',
                ]),
            ],
            'keterangan' => ['required', 'string', 'max:1000'],
            'namasekolah' => ['nullable', 'string', 'max:150'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'rt' => ['nullable', 'string', 'max:10'],
            'rw' => ['nullable', 'string', 'max:10'],
            'kodepos' => ['nullable', 'string', 'max:10'],
            'penyelenggara' => ['nullable', 'string', 'max:150'],
        ]);

        $sekolah = DB::table('sekolah')
            ->where('idsekolah', $kepala->idsekolah)
            ->first();

        abort_if(!$sekolah, 404, 'Data sekolah tidak ditemukan.');

        $dataUsulan = [];

        foreach (
            ['namasekolah', 'alamat', 'rt', 'rw', 'kodepos', 'penyelenggara']
            as $kolom
        ) {
            if (array_key_exists($kolom, $data) && $data[$kolom] !== null) {
                $dataUsulan[$kolom] = $data[$kolom];
            }
        }

        if (empty($dataUsulan)) {
            return back()
                ->withInput()
                ->withErrors([
                    'keterangan' => 'Isi minimal satu data sekolah yang ingin diubah.',
                ]);
        }

        $dataSebelum = [];

        foreach (array_keys($dataUsulan) as $kolom) {
            $dataSebelum[$kolom] = $sekolah->{$kolom};
        }

        DB::table('pengajuanperubahansekolah')->insert([
            'idsekolah' => $kepala->idsekolah,
            'iduser' => auth('web')->id(),
            'jenisperubahan' => $data['jenisperubahan'],
            'datasebelum' => json_encode($dataSebelum),
            'datausulan' => json_encode([
                'perubahan' => $dataUsulan,
                'keterangan' => $data['keterangan'],
            ]),
            'statuspengajuan' => 'menunggu',
            'createdat' => now(),
            'updatedat' => now(),
        ]);

        return redirect()
            ->route('kepala.sekolah.index')
            ->with('success', 'Pengajuan perubahan sekolah berhasil dikirim.');
    }

    public function showPengajuan(int $id)
    {
        $kepala = $this->kepalaAktif();

        $pengajuan = DB::table('pengajuanperubahansekolah')
            ->where('idpengajuan', $id)
            ->where('idsekolah', $kepala->idsekolah)
            ->where('iduser', auth('web')->id())
            ->first();

        abort_if(!$pengajuan, 404, 'Pengajuan tidak ditemukan.');

        return view('kepala.sekolah.pengajuan-show', compact('pengajuan'));
    }
}

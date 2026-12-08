@extends('layouts.appadmin')

@section('title', 'Detail Pengajuan Perubahan')

@section('content')
@php
$status = $pengajuan->statuspengajuan ?? 'menunggu';

$labelStatus = [
'menunggu' => 'Menunggu Verifikasi',
'disetujui' => 'Disetujui',
'ditolak' => 'Ditolak',
'perlu_perbaikan' => 'Perlu Perbaikan',
];

$warnaStatus = [
'menunggu' => 'warning',
'disetujui' => 'success',
'ditolak' => 'danger',
'perlu_perbaikan' => 'info',
];

$dataSebelum = $pengajuan->datasebelum ?? [];
$dataUsulan = $pengajuan->datausulan ?? [];

$namaKolom = [
'idjenis' => 'Jenis Sekolah',
'iddesa' => 'Desa',
'npsn' => 'NPSN',
'namasekolah' => 'Nama Sekolah',
'statussekolah' => 'Status Sekolah',
'tahunberdiri' => 'Tahun Berdiri',
'penyelenggara' => 'Penyelenggara',
'alamat' => 'Alamat',
'rt' => 'RT',
'rw' => 'RW',
'kodepos' => 'Kode Pos',
'latitude' => 'Latitude',
'longitude' => 'Longitude',
'statusoperasional' => 'Status Operasional',
];
@endphp

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1">Detail Pengajuan Perubahan</h4>
            <p class="text-muted mb-0">
                Informasi lengkap pengajuan perubahan data sekolah.
            </p>
        </div>

        <a href="{{ route('admin.pengajuan.index') }}"
            class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>
    </div>

    {{-- PESAN --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert-danger">
        <strong>Terjadi kesalahan:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- INFORMASI PENGAJUAN --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-file-earmark-text me-2 text-primary"></i>
                Informasi Pengajuan
            </h5>
        </div>

        <div class="card-body">
            <div class="row g-3">


                <div class="col-md-6">
                    <small class="text-muted">Status Pengajuan</small>
                    <div>
                        <span class="badge bg-{{ $warnaStatus[$status] ?? 'secondary' }}">
                            {{ $labelStatus[$status] ?? ucfirst($status) }}
                        </span>
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Nama Sekolah</small>
                    <div class="fw-semibold">
                        {{ $pengajuan->sekolah->namasekolah ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">NPSN</small>
                    <div class="fw-semibold">
                        {{ $pengajuan->sekolah->npsn ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Petugas Pengaju</small>
                    <div class="fw-semibold">
                        {{ $pengajuan->pengaju->nama ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Jenis Perubahan</small>
                    <div class="fw-semibold">
                        {{ $pengajuan->jenisperubahan ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Tanggal Pengajuan</small>
                    <div class="fw-semibold">
                        {{ $pengajuan->createdat
                            ? \Carbon\Carbon::parse($pengajuan->createdat)->format('d-m-Y H:i')
                            : '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Verifikator</small>
                    <div class="fw-semibold">
                        {{ $pengajuan->verifikator->nama ?? '-' }}
                    </div>
                </div>

                <div class="col-12">
                    <small class="text-muted">Catatan</small>
                    <div class="border rounded p-3 mt-1 bg-light">
                        {{ $pengajuan->catatan ?: 'Tidak ada catatan.' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- PERBANDINGAN DATA --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-arrow-left-right me-2 text-primary"></i>
                Perbandingan Data Sekolah
            </h5>
        </div>

        <div class="card-body">
            @if(count($dataUsulan))
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 22%">Kolom</th>
                            <th>Data Sebelum</th>
                            <th>Data Usulan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($dataUsulan as $kolom => $nilaiUsulan)
                        <tr>
                            <td class="fw-semibold">
                                {{ $namaKolom[$kolom] ?? ucfirst($kolom) }}
                            </td>

                            <td>
                                {{ is_array($dataSebelum)
                                            ? ($dataSebelum[$kolom] ?? '-')
                                            : '-' }}
                            </td>

                            <td class="fw-semibold text-primary">
                                {{ is_array($nilaiUsulan)
                                            ? json_encode($nilaiUsulan)
                                            : ($nilaiUsulan ?? '-') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center text-muted py-4">
                Tidak ada rincian perubahan data.
            </div>
            @endif
        </div>
    </div>

    {{-- FORM VERIFIKASI ADMIN --}}
    @if(auth('web')->user()->role === 'admin' && $status === 'menunggu')
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-clipboard-check me-2 text-primary"></i>
                Verifikasi Pengajuan
            </h5>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.pengajuan.update', $pengajuan->idpengajuan) }}"
                method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="statuspengajuan" class="form-label fw-semibold">
                        Keputusan Verifikasi
                    </label>

                    <select name="statuspengajuan"
                        id="statuspengajuan"
                        class="form-select"
                        required>
                        <option value="">-- Pilih Keputusan --</option>
                        <option value="disetujui">Setujui Pengajuan</option>
                        <option value="ditolak">Tolak Pengajuan</option>
                        <option value="perlu_perbaikan">Minta Perbaikan</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="catatan" class="form-label fw-semibold">
                        Catatan Verifikasi
                    </label>

                    <textarea name="catatan"
                        id="catatan"
                        class="form-control"
                        rows="4"
                        maxlength="2000"
                        placeholder="Tuliskan alasan atau catatan verifikasi...">{{ old('catatan') }}</textarea>
                </div>

                <button type="submit"
                    class="btn btn-primary"
                    onclick="return confirm('Apakah Anda yakin ingin memproses pengajuan ini?')">
                    <i class="bi bi-check-circle me-1"></i>
                    Proses Pengajuan
                </button>
            </form>
        </div>
    </div>
    @endif

</div>
@endsection
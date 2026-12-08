@extends(auth('web')->user()->role === 'petugas' ? 'layouts.appetugas' : 'layouts.appadmin')

@section('title', 'Detail Riwayat Dokumen')

@section('content')

@php
$routePrefix = auth('web')->user()->role === 'petugas'
? 'petugas'
: 'admin';

$statusLabel = [
'menunggu' => 'Menunggu',
'terverifikasi' => 'Terverifikasi',
'ditolak' => 'Ditolak',
'perlu_perbaikan' => 'Perlu Perbaikan',
'digantikan' => 'Digantikan',
];

$statusWarna = [
'menunggu' => 'warning',
'terverifikasi' => 'success',
'ditolak' => 'danger',
'perlu_perbaikan' => 'info',
'digantikan' => 'secondary',
];
@endphp

<div class="container-fluid py-3">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">
                <i class="bi bi-clock-history text-primary me-2"></i>
                Detail Riwayat Dokumen
            </h4>
            <p class="text-muted mb-0">
                Informasi perubahan status dokumen satuan pendidikan.
            </p>
        </div>

        <a href="{{ route($routePrefix . '.riwayat-dokumen.index') }}"
            class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>
    </div>

    {{-- INFORMASI SEKOLAH --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-white border-0 p-4">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-building text-primary me-2"></i>
                Informasi Satuan Pendidikan
            </h5>
        </div>

        <div class="card-body px-4 pb-4">
            <div class="row g-3">
                <div class="col-md-6">
                    <small class="text-muted">Nama Sekolah</small>
                    <div class="fw-semibold">
                        {{ $riwayat->namasekolah }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">NPSN</small>
                    <div class="fw-semibold">
                        {{ $riwayat->npsn ?: '-' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- INFORMASI DOKUMEN --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-white border-0 p-4">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-file-earmark-text text-primary me-2"></i>
                Informasi Dokumen
            </h5>
        </div>

        <div class="card-body px-4 pb-4">
            <div class="row g-4">

                <div class="col-md-6">
                    <small class="text-muted">Jenis Dokumen</small>
                    <div class="fw-semibold">
                        {{ $riwayat->namadokumen }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Nomor Dokumen</small>
                    <div class="fw-semibold">
                        {{ $riwayat->nomordokumen ?: '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Tanggal Terbit</small>
                    <div class="fw-semibold">
                        {{ $riwayat->tanggalterbit
                            ? \Carbon\Carbon::parse($riwayat->tanggalterbit)->format('d-m-Y')
                            : '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Mulai Berlaku</small>
                    <div class="fw-semibold">
                        {{ $riwayat->mulaiberlaku
                            ? \Carbon\Carbon::parse($riwayat->mulaiberlaku)->format('d-m-Y')
                            : '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Tanggal Berakhir</small>
                    <div class="fw-semibold">
                        {{ $riwayat->tanggalberakhir
                            ? \Carbon\Carbon::parse($riwayat->tanggalberakhir)->format('d-m-Y')
                            : 'Tidak memiliki masa berlaku' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Status Dokumen Saat Ini</small>
                    <div>
                        <span class="badge bg-secondary">
                            {{ ucfirst(str_replace('_', ' ', $riwayat->statusdokumen ?: '-')) }}
                        </span>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- INFORMASI PERUBAHAN STATUS --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-white border-0 p-4">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-arrow-left-right text-primary me-2"></i>
                Perubahan Status Dokumen
            </h5>
        </div>

        <div class="card-body p-4">

            <div class="row g-4 align-items-center">

                <div class="col-md-5">
                    <small class="text-muted">Status Sebelumnya</small>
                    <div class="mt-2">
                        @if ($riwayat->statuslama)
                        <span class="badge bg-secondary fs-6 px-3 py-2">
                            {{ $statusLabel[$riwayat->statuslama] ?? ucfirst(str_replace('_', ' ', $riwayat->statuslama)) }}
                        </span>
                        @else
                        <span class="badge bg-secondary fs-6 px-3 py-2">
                            Belum Ada
                        </span>
                        @endif
                    </div>
                </div>

                <div class="col-md-2 text-center">
                    <i class="bi bi-arrow-right fs-3 text-primary"></i>
                </div>

                <div class="col-md-5">
                    <small class="text-muted">Status Baru</small>
                    <div class="mt-2">
                        <span class="badge bg-{{ $statusWarna[$riwayat->statusbaru] ?? 'dark' }} fs-6 px-3 py-2">
                            {{ $statusLabel[$riwayat->statusbaru] ?? ucfirst(str_replace('_', ' ', $riwayat->statusbaru)) }}
                        </span>
                    </div>
                </div>

            </div>

            <hr class="my-4">

            <div class="row g-3">

                <div class="col-md-6">
                    <small class="text-muted">Dilakukan Oleh</small>
                    <div class="fw-semibold mt-1">
                        {{ $riwayat->namauser ?: 'Pengguna tidak ditemukan' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Tanggal Perubahan</small>
                    <div class="fw-semibold mt-1">
                        {{ $riwayat->createdat
                            ? \Carbon\Carbon::parse($riwayat->createdat)->format('d F Y, H:i')
                            : '-' }}
                    </div>
                </div>

                <div class="col-12">
                    <small class="text-muted">Keterangan Perubahan</small>
                    <div class="bg-light rounded-3 p-3 mt-2">
                        {{ $riwayat->keterangan ?: 'Tidak ada keterangan.' }}
                    </div>
                </div>

            </div>

        </div>
    </div>

    {{-- FOOTER ACTION --}}
    <div class="d-flex justify-content-end">
        <a href="{{ route($routePrefix . '.riwayat-dokumen.index') }}"
            class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Riwayat Dokumen
        </a>
    </div>

</div>

@endsection

@extends('layouts.appkepala')

@section('title', 'Detail Masa Berlaku Dokumen')
@section('page-heading', 'Detail Masa Berlaku Dokumen')

@section('content')
@php
$data = $dokumen ?? ($item ?? null);

$status = $data->statusmasaberlaku
?? $data->statusmasa
?? null;

$warnaStatus = match ($status) {
'berlaku' => 'success',
'segera_berakhir' => 'warning',
'berakhir_hari_ini' => 'danger',
'kedaluwarsa' => 'danger',
'menunggu_verifikasi' => 'info',
'digantikan' => 'secondary',
'tidak_berlaku' => 'dark',
default => 'secondary',
};

$statusVerifikasi = $data->statusverifikasi ?? null;

$warnaVerifikasi = match ($statusVerifikasi) {
'disetujui' => 'success',
'menunggu' => 'warning',
'ditolak' => 'danger',
default => 'secondary',
};
@endphp

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Detail Masa Berlaku Dokumen</h4>
            <p class="text-muted mb-0">
                Informasi lengkap dokumen sekolah dan status masa berlakunya.
            </p>
        </div>

        <a href="{{ route('kepala.masa-berlaku.index') }}"
            class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- STATUS UTAMA --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <div class="text-muted small mb-1">Status Masa Berlaku</div>
                    <h5 class="fw-bold mb-0">
                        {{ $data->namajenisdokumen ?? $data->jenis ?? 'Dokumen Sekolah' }}
                    </h5>
                </div>

                <span class="badge bg-{{ $warnaStatus }} fs-6 px-3 py-2">
                    {{ ucwords(str_replace('_', ' ', $status ?? 'Tidak diketahui')) }}
                </span>
            </div>
        </div>
    </div>

    {{-- INFORMASI SEKOLAH --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-building me-2 text-primary"></i>
                Informasi Sekolah
            </h5>
        </div>

        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="text-muted small">Nama Sekolah</div>
                    <div class="fw-semibold">
                        {{ $data->namasekolah ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="text-muted small">NPSN</div>
                    <div class="fw-semibold">
                        {{ $data->npsn ?? '-' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- INFORMASI DOKUMEN --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-file-earmark-text me-2 text-primary"></i>
                Informasi Dokumen
            </h5>
        </div>

        <div class="card-body">
            <div class="row g-4">

                <div class="col-md-6">
                    <div class="text-muted small">Jenis Dokumen</div>
                    <div class="fw-semibold">
                        {{ $data->namajenisdokumen ?? $data->jenis ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="text-muted small">Nomor Dokumen</div>
                    <div class="fw-semibold">
                        {{ $data->nomordokumen ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="text-muted small">Tanggal Terbit</div>
                    <div class="fw-semibold">
                        {{ $data->tanggalterbit
                            ? \Carbon\Carbon::parse($data->tanggalterbit)->format('d-m-Y')
                            : '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="text-muted small">Mulai Berlaku</div>
                    <div class="fw-semibold">
                        {{ $data->mulaiberlaku
                            ? \Carbon\Carbon::parse($data->mulaiberlaku)->format('d-m-Y')
                            : '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="text-muted small">Tanggal Berakhir</div>
                    <div class="fw-semibold">
                        {{ $data->tanggalberakhir
                            ? \Carbon\Carbon::parse($data->tanggalberakhir)->format('d-m-Y')
                            : 'Tidak memiliki batas masa berlaku' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="text-muted small">Sisa Masa Berlaku</div>

                    @if (isset($data->sisahari) && $data->sisahari !== null)
                    @if ($data->sisahari < 0)
                        <span class="text-danger fw-bold">
                        Terlambat {{ abs($data->sisahari) }} hari
                        </span>
                        @elseif ($data->sisahari == 0)
                        <span class="text-danger fw-bold">
                            Berakhir hari ini
                        </span>
                        @else
                        <span class="fw-bold">
                            {{ $data->sisahari }} hari lagi
                        </span>
                        @endif
                        @else
                        <span class="text-muted">-</span>
                        @endif
                </div>

                <div class="col-md-6">
                    <div class="text-muted small">Status Verifikasi</div>
                    <span class="badge bg-{{ $warnaVerifikasi }}">
                        {{ ucwords(str_replace('_', ' ', $statusVerifikasi ?? 'Belum diketahui')) }}
                    </span>
                </div>

                <div class="col-md-6">
                    <div class="text-muted small">Tanggal Verifikasi</div>
                    <div class="fw-semibold">
                        {{ $data->diverifikasipada
                            ? \Carbon\Carbon::parse($data->diverifikasipada)->format('d-m-Y H:i')
                            : 'Belum diverifikasi' }}
                    </div>
                </div>

                <div class="col-12">
                    <div class="text-muted small">Catatan Verifikasi</div>
                    <div class="fw-semibold">
                        {{ $data->catatan ?? 'Tidak ada catatan.' }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- FILE DOKUMEN --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-paperclip me-2 text-primary"></i>
                File Dokumen
            </h5>
        </div>

        <div class="card-body">
            @if (!empty($data->iddokumen) && !empty($data->filedokumen))
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <div class="fw-semibold">
                        <i class="bi bi-file-earmark-pdf text-danger me-1"></i>
                        File dokumen telah diunggah
                    </div>
                    <small class="text-muted">
                        Unduh file untuk melihat dokumen yang telah diajukan.
                    </small>
                </div>

                <a href="{{ route('kepala.dokumen.download', $data->iddokumen) }}"
                    class="btn btn-outline-primary">
                    <i class="bi bi-download me-1"></i>
                    Unduh Dokumen
                </a>
            </div>
            @else
            <p class="text-muted mb-0">
                File dokumen belum tersedia.
            </p>
            @endif
        </div>
    </div>

    {{-- INFORMASI PERPANJANGAN --}}
    @if (!empty($data->iddokumensebelumnya))
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-arrow-repeat me-2 text-primary"></i>
                Informasi Perpanjangan
            </h5>
        </div>

        <div class="card-body">
            <div class="text-muted small">ID Dokumen Sebelumnya</div>
            <div class="fw-semibold">
                {{ $data->iddokumensebelumnya }}
            </div>
        </div>
    </div>
    @endif

    {{-- TOMBOL KEMBALI --}}
    <div class="d-flex justify-content-end mb-4">
        <a href="{{ route('kepala.masa-berlaku.index') }}"
            class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Masa Berlaku
        </a>
    </div>

</div>
@endsection
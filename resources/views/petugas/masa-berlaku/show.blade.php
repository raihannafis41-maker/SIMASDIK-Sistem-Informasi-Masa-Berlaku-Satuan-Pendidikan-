@extends('layouts.appetugas')

@section('title', 'Detail Masa Berlaku')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Detail Masa Berlaku Dokumen</h4>
            <p class="text-muted mb-0">
                Informasi dokumen dan pemantauan masa berlaku sekolah.
            </p>
        </div>

        <a href="{{ route('petugas.masa-berlaku.index') }}"
            class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>
    </div>

    {{-- STATUS DOKUMEN --}}
    @php
    $warnaStatus = match ($masaBerlaku['kode']) {
    'berlaku' => 'success',
    'segera_berakhir' => 'warning',
    'berakhir_hari_ini' => 'danger',
    'kedaluwarsa' => 'danger',
    'menunggu_verifikasi' => 'secondary',
    'digantikan' => 'dark',
    'tidak_berlaku' => 'danger',
    default => 'secondary',
    };
    @endphp

    <div class="alert alert-{{ $warnaStatus }} border-0 shadow-sm mb-4">
        <div class="d-flex align-items-center gap-3">
            <i class="bi bi-calendar-check fs-3"></i>
            <div>
                <div class="fw-bold">
                    Status Masa Berlaku:
                    {{ $masaBerlaku['status'] }}
                </div>

                @if(!is_null($masaBerlaku['sisaHari']))
                @if($masaBerlaku['sisaHari'] > 0)
                <small>
                    Dokumen akan berakhir dalam
                    {{ $masaBerlaku['sisaHari'] }} hari.
                </small>
                @elseif($masaBerlaku['sisaHari'] === 0)
                <small>
                    Dokumen berakhir hari ini.
                </small>
                @else
                <small>
                    Dokumen telah kedaluwarsa
                    {{ abs($masaBerlaku['sisaHari']) }} hari yang lalu.
                </small>
                @endif
                @else
                <small>
                    Informasi status dokumen berdasarkan hasil verifikasi.
                </small>
                @endif
            </div>
        </div>
    </div>

    {{-- INFORMASI SEKOLAH --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-building me-2 text-primary"></i>
                Informasi Sekolah
            </h6>
        </div>

        <div class="card-body">
            <div class="row g-3">

                <div class="col-md-6">
                    <small class="text-muted d-block">Nama Sekolah</small>
                    <div class="fw-semibold">
                        {{ $dokumen->namasekolah }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block">NPSN</small>
                    <div class="fw-semibold">
                        {{ $dokumen->npsn ?: '-' }}
                    </div>
                </div>

                <div class="col-12">
                    <small class="text-muted d-block">Alamat Sekolah</small>
                    <div>
                        {{ $dokumen->alamat ?: '-' }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- INFORMASI DOKUMEN --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-file-earmark-text me-2 text-primary"></i>
                Informasi Dokumen
            </h6>
        </div>

        <div class="card-body">
            <div class="row g-4">

                <div class="col-md-6">
                    <small class="text-muted d-block">Jenis Dokumen</small>
                    <div class="fw-semibold">
                        {{ $dokumen->namadokumen }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block">Nomor Dokumen</small>
                    <div class="fw-semibold">
                        {{ $dokumen->nomordokumen ?: '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <small class="text-muted d-block">Tanggal Terbit</small>
                    <div>
                        {{ $dokumen->tanggalterbit
                            ? \Carbon\Carbon::parse($dokumen->tanggalterbit)->translatedFormat('d F Y')
                            : '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <small class="text-muted d-block">Mulai Berlaku</small>
                    <div>
                        {{ $dokumen->mulaiberlaku
                            ? \Carbon\Carbon::parse($dokumen->mulaiberlaku)->translatedFormat('d F Y')
                            : '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <small class="text-muted d-block">Tanggal Berakhir</small>
                    <div class="fw-semibold">
                        {{ $dokumen->tanggalberakhir
                            ? \Carbon\Carbon::parse($dokumen->tanggalberakhir)->translatedFormat('d F Y')
                            : 'Tidak ditentukan' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block">Status Verifikasi</small>

                    @php
                    $warnaVerifikasi = match ($dokumen->statusverifikasi) {
                    'terverifikasi' => 'success',
                    'menunggu' => 'warning',
                    'ditolak' => 'danger',
                    'perlu_perbaikan' => 'info',
                    default => 'secondary',
                    };
                    @endphp

                    <span class="badge bg-{{ $warnaVerifikasi }}">
                        {{ ucfirst(str_replace('_', ' ', $dokumen->statusverifikasi)) }}
                    </span>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block">Status Dokumen</small>

                    @php
                    $warnaDokumen = match ($dokumen->statusdokumen) {
                    'aktif' => 'success',
                    'digantikan' => 'secondary',
                    'tidak_berlaku' => 'danger',
                    default => 'secondary',
                    };
                    @endphp

                    <span class="badge bg-{{ $warnaDokumen }}">
                        {{ ucfirst(str_replace('_', ' ', $dokumen->statusdokumen)) }}
                    </span>
                </div>

                <div class="col-12">
                    <small class="text-muted d-block">Catatan Verifikasi</small>
                    <div class="border rounded p-3 bg-light">
                        {{ $dokumen->catatan ?: 'Tidak ada catatan.' }}
                    </div>
                </div>

                {{-- FILE DOKUMEN --}}
                <div class="col-12">
                    <small class="text-muted d-block mb-2">File Dokumen</small>

                    @if($dokumen->filedokumen)
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ asset('storage/' . $dokumen->filedokumen) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-file-earmark-pdf me-1"></i>
                            Lihat File Dokumen
                        </a>
                    </div>
                    @else
                    <span class="text-muted">
                        File dokumen belum tersedia.
                    </span>
                    @endif
                </div>

            </div>
        </div>
    </div>

    {{-- INFORMASI MASA BERLAKU --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-hourglass-split me-2 text-primary"></i>
                Informasi Masa Berlaku
            </h6>
        </div>

        <div class="card-body">
            <div class="row g-3">

                <div class="col-md-4">
                    <div class="border rounded p-3 h-100">
                        <small class="text-muted d-block mb-2">
                            Status Masa Berlaku
                        </small>

                        <span class="badge bg-{{ $warnaStatus }}">
                            {{ $masaBerlaku['status'] }}
                        </span>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="border rounded p-3 h-100">
                        <small class="text-muted d-block mb-2">
                            Sisa Masa Berlaku
                        </small>

                        <div class="fw-bold fs-5">
                            @if(is_null($masaBerlaku['sisaHari']))
                            -
                            @elseif($masaBerlaku['sisaHari'] > 0)
                            {{ $masaBerlaku['sisaHari'] }} Hari
                            @elseif($masaBerlaku['sisaHari'] === 0)
                            Hari Ini
                            @else
                            {{ abs($masaBerlaku['sisaHari']) }} Hari Lewat
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="border rounded p-3 h-100">
                        <small class="text-muted d-block mb-2">
                            Tanggal Berakhir
                        </small>

                        <div class="fw-bold">
                            {{ $dokumen->tanggalberakhir
                                ? \Carbon\Carbon::parse($dokumen->tanggalberakhir)->translatedFormat('d F Y')
                                : '-' }}
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- TOMBOL KEMBALI --}}
    <div class="d-flex justify-content-end mb-4">
        <a href="{{ route('petugas.masa-berlaku.index') }}"
            class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Daftar Masa Berlaku
        </a>
    </div>

</div>
@endsection
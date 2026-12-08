@extends('layouts.appadmin')

@section('title', 'Detail Jenis Dokumen')

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1">Detail Jenis Dokumen</h4>
            <p class="text-muted mb-0">
                Informasi lengkap jenis dokumen satuan pendidikan.
            </p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.jenis-dokumen.index') }}"
                class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>
                Kembali
            </a>

            <a href="{{ route('admin.jenis-dokumen.edit', $jenisDokumen->idjenisdokumen) }}"
                class="btn btn-warning">
                <i class="bi bi-pencil-square me-1"></i>
                Edit
            </a>
        </div>
    </div>

    {{-- Informasi Jenis Dokumen --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-file-earmark-text me-2"></i>
                Informasi Jenis Dokumen
            </h6>
        </div>

        <div class="card-body">

            <div class="row g-4">

                {{-- ID --}}
                <div class="col-md-6">
                    <label class="form-label text-muted">
                        ID Jenis Dokumen
                    </label>
                    <div class="fw-semibold">
                        {{ $jenisDokumen->idjenisdokumen }}
                    </div>
                </div>

                {{-- Kode --}}
                <div class="col-md-6">
                    <label class="form-label text-muted">
                        Kode Dokumen
                    </label>
                    <div>
                        <span class="badge bg-light text-dark border">
                            {{ $jenisDokumen->kodedokumen ?? '-' }}
                        </span>
                    </div>
                </div>

                {{-- Nama --}}
                <div class="col-md-6">
                    <label class="form-label text-muted">
                        Nama Dokumen
                    </label>
                    <div class="fw-semibold">
                        {{ $jenisDokumen->namadokumen }}
                    </div>
                </div>

                {{-- Dokumen Wajib --}}
                <div class="col-md-6">
                    <label class="form-label text-muted">
                        Dokumen Wajib
                    </label>
                    <div>
                        @if($jenisDokumen->wajib)
                            <span class="badge bg-info text-dark">Ya</span>
                        @else
                            <span class="badge bg-secondary">Tidak</span>
                        @endif
                    </div>
                </div>

                {{-- Masa Berlaku --}}
                <div class="col-md-6">
                    <label class="form-label text-muted">
                        Memiliki Masa Berlaku
                    </label>
                    <div>
                        @if($jenisDokumen->memilikimasaberlaku)
                            <span class="badge bg-warning text-dark">
                                Ya
                            </span>
                        @else
                            <span class="badge bg-secondary">
                                Tidak
                            </span>
                        @endif
                    </div>
                </div>

                {{-- Status --}}
                <div class="col-md-6">
                    <label class="form-label text-muted">
                        Status
                    </label>
                    <div>
                        @if($jenisDokumen->aktif)
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-secondary">Tidak Aktif</span>
                        @endif
                    </div>
                </div>

                {{-- Tanggal dibuat --}}
                <div class="col-md-6">
                    <label class="form-label text-muted">
                        Tanggal Dibuat
                    </label>
                    <div>
                        {{ $jenisDokumen->createdat
                            ? \Carbon\Carbon::parse($jenisDokumen->createdat)->translatedFormat('d F Y H:i')
                            : '-' }}
                    </div>
                </div>

                {{-- Tanggal diperbarui --}}
                <div class="col-md-6">
                    <label class="form-label text-muted">
                        Terakhir Diperbarui
                    </label>
                    <div>
                        {{ $jenisDokumen->updatedat
                            ? \Carbon\Carbon::parse($jenisDokumen->updatedat)->translatedFormat('d F Y H:i')
                            : '-' }}
                    </div>
                </div>

            </div>

        </div>

        <div class="card-footer bg-white">
            <a href="{{ route('admin.jenis-dokumen.index') }}"
                class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i>
                Kembali ke Daftar
            </a>
        </div>

    </div>

</div>
@endsection

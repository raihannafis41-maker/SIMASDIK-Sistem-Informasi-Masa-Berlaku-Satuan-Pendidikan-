@extends('layouts.appetugas')

@section('title', 'Detail Kepala Sekolah')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Detail Kepala Sekolah</h4>
            <p class="text-muted mb-0">
                Informasi lengkap Kepala Sekolah dan masa jabatannya.
            </p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('petugas.kepalasekolah.index') }}"
                class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>
                Kembali
            </a>

            <a href="{{ route('petugas.kepalasekolah.edit', $kepala->idkepala) }}"
                class="btn btn-warning">
                <i class="bi bi-pencil-square me-1"></i>
                Edit Data
            </a>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-circle me-2"></i>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- IDENTITAS KEPALA SEKOLAH --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex flex-wrap align-items-center gap-3">

                <div class="rounded-3 bg-success bg-opacity-10 text-success p-3">
                    <i class="bi bi-person-badge fs-1"></i>
                </div>

                <div class="flex-grow-1">
                    <h5 class="fw-bold mb-1">
                        {{ $kepala->nama }}
                    </h5>

                    <div class="text-muted">
                        <i class="bi bi-building me-1"></i>
                        {{ $kepala->namasekolah }}
                    </div>
                </div>

                <div>
                    @if($kepala->statusaktif == 1)
                    <span class="badge bg-success fs-6">
                        <i class="bi bi-check-circle me-1"></i>
                        Aktif
                    </span>
                    @else
                    <span class="badge bg-secondary fs-6">
                        <i class="bi bi-dash-circle me-1"></i>
                        Tidak Aktif
                    </span>
                    @endif
                </div>

            </div>
        </div>
    </div>

    <div class="row g-4">

        {{-- INFORMASI PRIBADI --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">

                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-person-vcard text-success me-2"></i>
                        Informasi Pribadi
                    </h6>
                </div>

                <div class="card-body">

                    <div class="mb-3">
                        <label class="text-muted small">Nama Lengkap</label>
                        <div class="fw-semibold">
                            {{ $kepala->nama }}
                        </div>
                    </div>

                    <hr>

                    <div class="mb-3">
                        <label class="text-muted small">NIK</label>
                        <div class="fw-semibold">
                            {{ $kepala->nik ?: '-' }}
                        </div>
                    </div>

                    <hr>

                    <div class="mb-3">
                        <label class="text-muted small">Nomor HP</label>
                        <div class="fw-semibold">
                            {{ $kepala->nohp ?: '-' }}
                        </div>
                    </div>

                    <hr>

                    <div class="mb-3">
                        <label class="text-muted small">Nomor WhatsApp</label>
                        <div class="fw-semibold">
                            {{ $kepala->whatsapp ?: '-' }}
                        </div>
                    </div>

                    <hr>

                    <div>
                        <label class="text-muted small">Email</label>
                        <div class="fw-semibold">
                            {{ $kepala->email ?: '-' }}
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- INFORMASI SATUAN PENDIDIKAN --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">

                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-building text-success me-2"></i>
                        Informasi Satuan Pendidikan
                    </h6>
                </div>

                <div class="card-body">

                    <div class="mb-3">
                        <label class="text-muted small">Nama Satuan Pendidikan</label>
                        <div class="fw-semibold">
                            {{ $kepala->namasekolah ?: '-' }}
                        </div>
                    </div>

                    <hr>

                    <div class="mb-3">
                        <label class="text-muted small">NPSN</label>
                        <div class="fw-semibold">
                            {{ $kepala->npsn ?: '-' }}
                        </div>
                    </div>

                    <hr>

                    <div>
                        <label class="text-muted small">Alamat Sekolah</label>
                        <div class="fw-semibold">
                            {{ $kepala->alamat ?: '-' }}
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- INFORMASI MASA JABATAN --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">

                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-calendar-range text-success me-2"></i>
                        Informasi Masa Jabatan
                    </h6>
                </div>

                <div class="card-body">

                    <div class="mb-3">
                        <label class="text-muted small">Tanggal Mulai Menjabat</label>
                        <div class="fw-semibold">
                            {{ $kepala->tanggalmulai
                                ? \Carbon\Carbon::parse($kepala->tanggalmulai)->translatedFormat('d F Y')
                                : '-' }}
                        </div>
                    </div>

                    <hr>

                    <div class="mb-3">
                        <label class="text-muted small">Tanggal Selesai Menjabat</label>
                        <div class="fw-semibold">
                            {{ $kepala->tanggalselesai
                                ? \Carbon\Carbon::parse($kepala->tanggalselesai)->translatedFormat('d F Y')
                                : '-' }}
                        </div>
                    </div>

                    <hr>

                    <div>
                        <label class="text-muted small">Status Masa Jabatan</label>
                        <div>
                            @if($kepala->statusaktif == 1)
                            <span class="badge bg-success">
                                Aktif Menjabat
                            </span>
                            @else
                            <span class="badge bg-secondary">
                                Masa Jabatan Berakhir
                            </span>
                            @endif
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- INFORMASI PERSETUJUAN WHATSAPP --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">

                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-whatsapp text-success me-2"></i>
                        Persetujuan Notifikasi WhatsApp
                    </h6>
                </div>

                <div class="card-body">

                    <div class="mb-3">
                        <label class="text-muted small">Persetujuan Notifikasi</label>
                        <div>
                            @if($kepala->persetujuanwhatsapp == 1)
                            <span class="badge bg-success">
                                <i class="bi bi-check-circle me-1"></i>
                                Menyetujui
                            </span>
                            @else
                            <span class="badge bg-secondary">
                                <i class="bi bi-x-circle me-1"></i>
                                Tidak Menyetujui
                            </span>
                            @endif
                        </div>
                    </div>

                    <hr>

                    <div>
                        <label class="text-muted small">Status Verifikasi WhatsApp</label>
                        <div>
                            @if($kepala->whatsappdiverifikasiat)
                            <span class="badge bg-success">
                                Terverifikasi
                            </span>

                            <div class="text-muted small mt-2">
                                {{ \Carbon\Carbon::parse($kepala->whatsappdiverifikasiat)->translatedFormat('d F Y H:i') }}
                            </div>
                            @else
                            <span class="badge bg-warning text-dark">
                                Belum Terverifikasi
                            </span>
                            @endif
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>

</div>
@endsection
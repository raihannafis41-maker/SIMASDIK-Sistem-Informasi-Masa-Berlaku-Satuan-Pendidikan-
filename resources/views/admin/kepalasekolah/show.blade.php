@extends('layouts.appadmin')

@section('title', 'Detail Kepala Sekolah')

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1">Detail Kepala Sekolah</h4>
            <p class="text-muted mb-0">
                Informasi lengkap data Kepala Sekolah.
            </p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.kepala-sekolah.edit', $kepalaSekolah->idkepala) }}"
                class="btn btn-primary">
                <i class="bi bi-pencil-square me-1"></i>
                Edit Data
            </a>

            <a href="{{ route('admin.kepala-sekolah.index') }}"
                class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>
                Kembali
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="row g-4">

        {{-- Identitas --}}
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-person-badge me-2"></i>
                        Identitas Kepala Sekolah
                    </h6>
                </div>

                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Nama Lengkap</div>
                        <div class="col-sm-8 fw-semibold">
                            {{ $kepalaSekolah->nama }}
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">NIK</div>
                        <div class="col-sm-8">
                            {{ $kepalaSekolah->nik ?: '-' }}
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Nomor HP</div>
                        <div class="col-sm-8">
                            {{ $kepalaSekolah->nohp ?: '-' }}
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">WhatsApp</div>
                        <div class="col-sm-8">
                            {{ $kepalaSekolah->whatsapp ?: '-' }}
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-sm-4 text-muted">Email</div>
                        <div class="col-sm-8">
                            {{ $kepalaSekolah->email ?: '-' }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- Satuan Pendidikan --}}
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-building me-2"></i>
                        Satuan Pendidikan
                    </h6>
                </div>

                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Nama Sekolah</div>
                        <div class="col-sm-8 fw-semibold">
                            {{ $kepalaSekolah->namasekolah ?? '-' }}
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">NPSN</div>
                        <div class="col-sm-8">
                            {{ $kepalaSekolah->npsn ?: '-' }}
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-sm-4 text-muted">Alamat</div>
                        <div class="col-sm-8">
                            {{ $kepalaSekolah->alamat ?: '-' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Masa jabatan dan akun --}}
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-calendar-range me-2"></i>
                        Masa Jabatan
                    </h6>
                </div>

                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">
                            Tanggal Mulai
                        </small>
                        <strong>
                            {{ $kepalaSekolah->tanggalmulai
                                ? \Carbon\Carbon::parse($kepalaSekolah->tanggalmulai)->format('d-m-Y')
                                : '-' }}
                        </strong>
                    </div>

                    <hr>

                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">
                            Tanggal Selesai
                        </small>
                        <strong>
                            {{ $kepalaSekolah->tanggalselesai
                                ? \Carbon\Carbon::parse($kepalaSekolah->tanggalselesai)->format('d-m-Y')
                                : '-' }}
                        </strong>
                    </div>

                    <hr>

                    <div>
                        <small class="text-muted d-block mb-2">
                            Status Jabatan
                        </small>

                        @if($kepalaSekolah->statusaktif)
                        <span class="badge bg-success">
                            <i class="bi bi-check-circle me-1"></i>
                            Aktif
                        </span>
                        @else
                        <span class="badge bg-secondary">
                            Tidak Aktif
                        </span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- WhatsApp --}}
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-whatsapp me-2"></i>
                        Notifikasi WhatsApp
                    </h6>
                </div>

                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">
                            Persetujuan WhatsApp
                        </small>

                        @if($kepalaSekolah->persetujuanwhatsapp)
                        <span class="badge bg-success">Disetujui</span>
                        @else
                        <span class="badge bg-secondary">Belum Disetujui</span>
                        @endif
                    </div>

                    <hr>

                    <div>
                        <small class="text-muted d-block mb-1">
                            Verifikasi WhatsApp
                        </small>

                        @if($kepalaSekolah->whatsappdiverifikasiat)
                        <span class="text-success">
                            <i class="bi bi-check-circle me-1"></i>
                            Terverifikasi
                        </span>
                        <div class="small text-muted mt-1">
                            {{ \Carbon\Carbon::parse($kepalaSekolah->whatsappdiverifikasiat)->format('d-m-Y H:i') }}
                        </div>
                        @else
                        <span class="text-muted">Belum diverifikasi</span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Akun --}}
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-person-lock me-2"></i>
                        Akun Login
                    </h6>
                </div>

                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">Username</small>
                        <strong>{{ $kepalaSekolah->username ?: '-' }}</strong>
                    </div>

                    <hr>

                    <div>
                        <small class="text-muted d-block mb-1">Status Akun</small>

                        @if($kepalaSekolah->iduser)
                        @if($kepalaSekolah->aktif)
                        <span class="badge bg-success">Aktif</span>
                        @else
                        <span class="badge bg-secondary">Tidak Aktif</span>
                        @endif
                        @else
                        <span class="badge bg-light text-dark">
                            Belum Memiliki Akun
                        </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
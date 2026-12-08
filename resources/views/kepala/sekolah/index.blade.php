@extends('layouts.appkepala')

@section('title', 'Data Sekolah')
@section('page-heading', 'Data Sekolah')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1">Data Sekolah</h4>
            <p class="text-muted mb-0">
                Informasi identitas dan profil satuan pendidikan Anda.
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('kepala.pengajuan.create') }}"
                class="btn btn-primary">
                <i class="bi bi-pencil-square me-1"></i>
                Ajukan Perubahan
            </a>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- IDENTITAS SEKOLAH --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white py-3">
            <div class="d-flex align-items-center gap-2">
                <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-2">
                    <i class="bi bi-mortarboard-fill fs-5"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0">Identitas Sekolah</h5>
                    <small class="text-muted">
                        Informasi dasar satuan pendidikan
                    </small>
                </div>
            </div>
        </div>

        <div class="card-body">
            <div class="row g-4">

                <div class="col-md-6">
                    <small class="text-muted d-block mb-1">Nama Sekolah</small>
                    <div class="fw-semibold">
                        {{ $sekolah->namasekolah ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block mb-1">NPSN</small>
                    <div class="fw-semibold">
                        {{ $sekolah->npsn ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block mb-1">Jenis Satuan Pendidikan</small>
                    <div class="fw-semibold">
                        {{ $sekolah->namajenis ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block mb-1">Penyelenggara</small>
                    <div class="fw-semibold">
                        {{ $sekolah->penyelenggara ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block mb-1">Tahun Berdiri</small>
                    <div class="fw-semibold">
                        {{ $sekolah->tahunberdiri ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block mb-1">Status Sekolah</small>
                    <div class="fw-semibold">
                        {{ $sekolah->statussekolah ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block mb-1">Status Operasional</small>
                    <div>
                        @if(($sekolah->statusoperasional ?? '') === 'aktif')
                        <span class="badge bg-success">Aktif</span>
                        @elseif(($sekolah->statusoperasional ?? '') === 'tidak_aktif')
                        <span class="badge bg-secondary">Tidak Aktif</span>
                        @else
                        <span class="badge bg-light text-dark">
                            {{ $sekolah->statusoperasional ?? '-' }}
                        </span>
                        @endif
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block mb-1">Status Pendataan</small>
                    <div>
                        @if(($sekolah->statuspendataan ?? '') === 'terverifikasi')
                        <span class="badge bg-success">Terverifikasi</span>
                        @elseif(($sekolah->statuspendataan ?? '') === 'belum_diverifikasi')
                        <span class="badge bg-warning text-dark">Belum Diverifikasi</span>
                        @else
                        <span class="badge bg-light text-dark">
                            {{ $sekolah->statuspendataan ?? '-' }}
                        </span>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- ALAMAT SEKOLAH --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white py-3">
            <div class="d-flex align-items-center gap-2">
                <div class="bg-success bg-opacity-10 text-success rounded-3 p-2">
                    <i class="bi bi-geo-alt-fill fs-5"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0">Alamat Sekolah</h5>
                    <small class="text-muted">
                        Informasi lokasi satuan pendidikan
                    </small>
                </div>
            </div>
        </div>

        <div class="card-body">
            <div class="row g-4">

                <div class="col-12">
                    <small class="text-muted d-block mb-1">Alamat Lengkap</small>
                    <div class="fw-semibold">
                        {{ $sekolah->alamat ?? '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <small class="text-muted d-block mb-1">RT</small>
                    <div class="fw-semibold">{{ $sekolah->rt ?? '-' }}</div>
                </div>

                <div class="col-md-4">
                    <small class="text-muted d-block mb-1">RW</small>
                    <div class="fw-semibold">{{ $sekolah->rw ?? '-' }}</div>
                </div>

                <div class="col-md-4">
                    <small class="text-muted d-block mb-1">Kode Pos</small>
                    <div class="fw-semibold">{{ $sekolah->kodepos ?? '-' }}</div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block mb-1">Desa</small>
                    <div class="fw-semibold">{{ $sekolah->namadesa ?? '-' }}</div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block mb-1">Kecamatan</small>
                    <div class="fw-semibold">{{ $sekolah->namakecamatan ?? '-' }}</div>
                </div>

            </div>
        </div>
    </div>

    {{-- AKSI --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h6 class="fw-bold mb-1">Informasi Lengkap Sekolah</h6>
                <p class="text-muted mb-0">
                    Lihat rincian profil dan dokumen sekolah.
                </p>
            </div>

            <a href="{{ route('kepala.sekolah.show', $sekolah->idsekolah) }}"
                class="btn btn-outline-primary">
                <i class="bi bi-eye me-1"></i>
                Lihat Detail Sekolah
            </a>
        </div>
    </div>

</div>
@endsection
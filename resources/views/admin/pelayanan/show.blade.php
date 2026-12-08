@extends('layouts.appadmin')

@section('title', 'Detail Permintaan Pelayanan')

@section('content')
@php
$statusLabel = [
'menunggu' => 'Menunggu',
'sedang_dilayani' => 'Sedang Dilayani',
'ditunda' => 'Ditunda',
'selesai' => 'Selesai',
'dibatalkan' => 'Dibatalkan',
];

$statusWarna = [
'menunggu' => 'warning',
'sedang_dilayani' => 'primary',
'ditunda' => 'secondary',
'selesai' => 'success',
'dibatalkan' => 'danger',
];

$prioritasLabel = [
'rendah' => 'Rendah',
'normal' => 'Normal',
'tinggi' => 'Tinggi',
'mendesak' => 'Mendesak',
];

$prioritasWarna = [
'rendah' => 'secondary',
'normal' => 'info',
'tinggi' => 'warning',
'mendesak' => 'danger',
];

$status = $permintaan->statuspermintaan;
$petugasAktif = $pelayananAktif ?? null;
@endphp

<div class="container-fluid py-3">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">
                <i class="bi bi-clipboard-data text-primary me-2"></i>
                Detail Permintaan Pelayanan
            </h4>
            <p class="text-muted mb-0">
                Informasi lengkap permintaan dan proses pelayanan sekolah.
            </p>
        </div>

        <a href="{{ route('admin.permintaan.index') }}"
            class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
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

    <div class="row g-4">

        {{-- INFORMASI PERMINTAAN --}}
        <div class="col-lg-8">

            <div class="card border-0 shadow-sm rounded-4 mb-4">

                <div class="card-header bg-white border-0 p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <h5 class="fw-bold mb-1">Informasi Permintaan</h5>
                            <small class="text-muted">
                                Nomor: {{ $permintaan->nomorpermintaan }}
                            </small>
                        </div>

                        <span class="badge bg-{{ $statusWarna[$status] ?? 'secondary' }} px-3 py-2">
                            {{ $statusLabel[$status] ?? $status }}
                        </span>
                    </div>
                </div>

                <div class="card-body p-4">

                    <div class="row g-4">

                        <div class="col-md-6">
                            <small class="text-muted">Judul Permintaan</small>
                            <div class="fw-semibold">
                                {{ $permintaan->judul }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Jenis Pelayanan</small>
                            <div class="fw-semibold">
                                {{ $permintaan->jenispelayanan }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Prioritas</small>
                            <div>
                                <span class="badge bg-{{ $prioritasWarna[$permintaan->prioritas] ?? 'secondary' }}">
                                    {{ $prioritasLabel[$permintaan->prioritas] ?? $permintaan->prioritas }}
                                </span>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Tanggal Pengajuan</small>
                            <div class="fw-semibold">
                                {{ $permintaan->dibuatpada
                                    ? \Carbon\Carbon::parse($permintaan->dibuatpada)->format('d F Y H:i')
                                    : '-' }}
                            </div>
                        </div>

                        <div class="col-12">
                            <small class="text-muted">Deskripsi Permintaan</small>
                            <div class="bg-light rounded-3 p-3 mt-2"
                                style="white-space: pre-line;">
                                {{ $permintaan->deskripsi ?: 'Tidak ada deskripsi.' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Tanggal Selesai</small>
                            <div class="fw-semibold">
                                {{ $permintaan->selesaipada
                                    ? \Carbon\Carbon::parse($permintaan->selesaipada)->format('d F Y H:i')
                                    : 'Belum selesai' }}
                            </div>
                        </div>

                    </div>

                </div>
            </div>

            {{-- INFORMASI SEKOLAH --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4">

                <div class="card-header bg-white border-0 p-4">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-building text-primary me-2"></i>
                        Informasi Sekolah
                    </h5>
                </div>

                <div class="card-body p-4">

                    <div class="row g-3">

                        <div class="col-md-6">
                            <small class="text-muted">Nama Sekolah</small>
                            <div class="fw-semibold">
                                {{ $permintaan->namasekolah ?? '-' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">NPSN</small>
                            <div class="fw-semibold">
                                {{ $permintaan->npsn ?? '-' }}
                            </div>
                        </div>

                        <div class="col-12">
                            <small class="text-muted">Alamat Sekolah</small>
                            <div class="fw-semibold">
                                {{ $permintaan->alamat ?? '-' }}
                            </div>
                        </div>

                    </div>

                </div>
            </div>

            {{-- RIWAYAT PELAYANAN --}}
            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-header bg-white border-0 p-4">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-clock-history text-primary me-2"></i>
                        Riwayat Penanganan
                    </h5>
                </div>

                <div class="card-body p-4">

                    @forelse($riwayat as $item)

                    <div class="d-flex gap-3 mb-4">

                        <div>
                            <span class="d-flex align-items-center justify-content-center rounded-circle bg-primary-subtle text-primary"
                                style="width: 40px; height: 40px;">
                                <i class="bi bi-arrow-repeat"></i>
                            </span>
                        </div>

                        <div class="flex-grow-1">

                            <div class="fw-semibold">
                                {{ ucfirst(str_replace('_', ' ', $item->statusbaru)) }}
                            </div>

                            <small class="text-muted">
                                {{ $item->createdat
                                        ? \Carbon\Carbon::parse($item->createdat)->format('d F Y H:i')
                                        : '-' }}
                            </small>

                            @if($item->nama)
                            <div class="small mt-1">
                                Petugas: {{ $item->nama }}
                            </div>
                            @endif

                            @if($item->keterangan)
                            <div class="bg-light rounded-3 p-2 mt-2 small">
                                {{ $item->keterangan }}
                            </div>
                            @endif

                        </div>

                    </div>

                    @empty

                    <div class="text-center py-4">
                        <i class="bi bi-clock-history display-5 text-muted"></i>
                        <p class="text-muted mt-3 mb-0">
                            Belum ada riwayat penanganan.
                        </p>
                    </div>

                    @endforelse

                </div>

            </div>

        </div>

        {{-- PANEL PETUGAS --}}
        <div class="col-lg-4">

            <div class="card border-0 shadow-sm rounded-4 mb-4">

                <div class="card-header bg-white border-0 p-4">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-person-workspace text-primary me-2"></i>
                        Petugas Penanganan
                    </h5>
                </div>

                <div class="card-body p-4">

                    @if($petugasAktif)

                    <div class="text-center mb-3">
                        <div class="rounded-circle bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center"
                            style="width: 65px; height: 65px;">
                            <i class="bi bi-person-fill fs-2"></i>
                        </div>
                    </div>

                    <h6 class="fw-bold text-center mb-1">
                        {{ $petugasAktif->nama }}
                    </h6>

                    <p class="text-muted text-center small mb-3">
                        Petugas yang sedang menangani permintaan.
                    </p>

                    <hr>

                    <small class="text-muted">Waktu Pengambilan Tugas</small>
                    <div class="fw-semibold mb-3">
                        {{ $petugasAktif->diambilpada
                                ? \Carbon\Carbon::parse($petugasAktif->diambilpada)->format('d F Y H:i')
                                : '-' }}
                    </div>

                    <span class="badge bg-success">
                        <i class="bi bi-person-check me-1"></i>
                        Sedang Menangani
                    </span>

                    @else

                    <div class="text-center py-4">
                        <i class="bi bi-person-dash display-4 text-muted"></i>

                        <h6 class="fw-bold mt-3">
                            Belum Ada Petugas
                        </h6>

                        <p class="text-muted small mb-0">
                            Permintaan masih menunggu Petugas mengambil tugas melalui antrean.
                        </p>
                    </div>

                    @endif

                </div>

            </div>

            {{-- INFORMASI SISTEM --}}
            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-body p-4">

                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-info-circle text-primary me-2"></i>
                        Informasi Monitoring
                    </h6>

                    <p class="small text-muted mb-2">
                        Admin memiliki akses untuk memantau status dan riwayat pelayanan.
                    </p>

                    <p class="small text-muted mb-0">
                        Pengambilan dan pelepasan tugas dilakukan oleh Petugas melalui sistem antrean.
                    </p>

                </div>

            </div>

        </div>

    </div>

</div>
@endsection
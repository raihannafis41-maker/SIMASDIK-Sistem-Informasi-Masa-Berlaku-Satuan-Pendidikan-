@extends('layouts.appetugas')

@section('title', 'Detail Riwayat Pelayanan')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Detail Riwayat Pelayanan</h4>
            <p class="text-muted mb-0">
                Informasi lengkap tugas pelayanan yang pernah kamu tangani.
            </p>
        </div>

        <a href="{{ route('petugas.riwayat-pelayanan.index') }}"
            class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>
    </div>

    {{-- IDENTITAS PERMINTAAN --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-clipboard-check me-2 text-success"></i>
                Informasi Permintaan
            </h6>
        </div>

        <div class="card-body">
            <div class="row g-3">

                <div class="col-md-6">
                    <small class="text-muted d-block">Nomor Permintaan</small>
                    <div class="fw-semibold">
                        {{ $riwayat->nomorpermintaan }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block">Judul Permintaan</small>
                    <div class="fw-semibold">
                        {{ $riwayat->judul }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block">Jenis Pelayanan</small>
                    <div>{{ $riwayat->jenispelayanan }}</div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block">Prioritas</small>
                    @php
                    $warnaPrioritas = [
                    'rendah' => 'secondary',
                    'normal' => 'info',
                    'tinggi' => 'warning',
                    'mendesak' => 'danger',
                    ];
                    @endphp

                    <span class="badge bg-{{ $warnaPrioritas[$riwayat->prioritas] ?? 'secondary' }}">
                        {{ ucfirst($riwayat->prioritas) }}
                    </span>
                </div>

                <div class="col-12">
                    <small class="text-muted d-block">Deskripsi Permintaan</small>
                    <div>
                        {{ $riwayat->deskripsi ?: 'Tidak ada deskripsi.' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block">Status Permintaan</small>
                    @php
                    $warnaStatusPermintaan = [
                    'menunggu' => 'warning',
                    'sedang_dilayani' => 'primary',
                    'ditunda' => 'secondary',
                    'selesai' => 'success',
                    'dibatalkan' => 'danger',
                    ];
                    @endphp

                    <span class="badge bg-{{ $warnaStatusPermintaan[$riwayat->statuspermintaan] ?? 'secondary' }}">
                        {{ ucfirst(str_replace('_', ' ', $riwayat->statuspermintaan)) }}
                    </span>
                </div>

            </div>
        </div>
    </div>

    {{-- INFORMASI SEKOLAH --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-building me-2 text-success"></i>
                Informasi Sekolah
            </h6>
        </div>

        <div class="card-body">
            <div class="row g-3">

                <div class="col-md-6">
                    <small class="text-muted d-block">Nama Sekolah</small>
                    <div class="fw-semibold">
                        {{ $riwayat->namasekolah }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block">NPSN</small>
                    <div>{{ $riwayat->npsn ?: '-' }}</div>
                </div>

                <div class="col-12">
                    <small class="text-muted d-block">Alamat</small>
                    <div>
                        {{ $riwayat->alamat ?: '-' }}
                        @if($riwayat->rt || $riwayat->rw)
                        , RT {{ $riwayat->rt ?: '-' }}
                        / RW {{ $riwayat->rw ?: '-' }}
                        @endif
                        @if($riwayat->kodepos)
                        , {{ $riwayat->kodepos }}
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- INFORMASI PENUGASAN --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-person-workspace me-2 text-success"></i>
                Informasi Penugasan Petugas
            </h6>
        </div>

        <div class="card-body">
            <div class="row g-3">

                <div class="col-md-4">
                    <small class="text-muted d-block">Status Pelayanan</small>

                    @if($riwayat->statuspelayanan === 'aktif')
                    <span class="badge bg-primary">Aktif</span>
                    @elseif($riwayat->statuspelayanan === 'dilepaskan')
                    <span class="badge bg-warning text-dark">Dilepaskan</span>
                    @elseif($riwayat->statuspelayanan === 'selesai')
                    <span class="badge bg-success">Selesai</span>
                    @else
                    <span class="badge bg-secondary">
                        {{ ucfirst($riwayat->statuspelayanan) }}
                    </span>
                    @endif
                </div>

                <div class="col-md-4">
                    <small class="text-muted d-block">Tanggal Diambil</small>
                    <div class="fw-semibold">
                        {{ $riwayat->diambilpada
                            ? \Carbon\Carbon::parse($riwayat->diambilpada)->format('d-m-Y H:i')
                            : '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <small class="text-muted d-block">Tanggal Dilepaskan</small>
                    <div class="fw-semibold">
                        {{ $riwayat->dilepaskanpada
                            ? \Carbon\Carbon::parse($riwayat->dilepaskanpada)->format('d-m-Y H:i')
                            : '-' }}
                    </div>
                </div>

                @if($riwayat->statuspelayanan === 'dilepaskan')
                <div class="col-12">
                    <small class="text-muted d-block">Alasan Pelepasan Tugas</small>
                    <div class="alert alert-warning mb-0">
                        {{ $riwayat->alasanpelepasan ?: 'Tidak ada keterangan alasan pelepasan.' }}
                    </div>
                </div>
                @endif

            </div>
        </div>
    </div>

    {{-- RIWAYAT PERUBAHAN STATUS --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-clock-history me-2 text-success"></i>
                Riwayat Perubahan Status
            </h6>
        </div>

        <div class="card-body">

            @forelse($riwayatStatus as $status)
            <div class="d-flex gap-3 pb-4">

                <div class="text-success pt-1">
                    <i class="bi bi-record-circle-fill"></i>
                </div>

                <div class="flex-grow-1">
                    <div class="fw-semibold">
                        {{ ucfirst(str_replace('_', ' ', $status->statusbaru)) }}
                    </div>

                    @if($status->statuslama)
                    <div class="small text-muted">
                        Status sebelumnya:
                        {{ ucfirst(str_replace('_', ' ', $status->statuslama)) }}
                    </div>
                    @endif

                    @if($status->keterangan)
                    <div class="mt-1">
                        {{ $status->keterangan }}
                    </div>
                    @endif

                    <div class="small text-muted mt-1">
                        {{ $status->createdat
                                ? \Carbon\Carbon::parse($status->createdat)->format('d-m-Y H:i')
                                : '-' }}

                        @if($status->namauser)
                        · Oleh {{ $status->namauser }}
                        @endif
                    </div>
                </div>

            </div>
            @empty
            <div class="text-center py-4">
                <i class="bi bi-clock-history fs-2 text-muted"></i>
                <p class="text-muted mt-2 mb-0">
                    Belum ada catatan perubahan status.
                </p>
            </div>
            @endforelse

        </div>
    </div>

    {{-- TOMBOL KEMBALI --}}
    <div class="mb-4">
        <a href="{{ route('petugas.riwayat-pelayanan.index') }}"
            class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Riwayat Pelayanan
        </a>
    </div>

</div>
@endsection
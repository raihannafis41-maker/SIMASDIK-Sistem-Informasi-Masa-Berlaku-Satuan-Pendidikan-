@extends('layouts.appadmin')

@section('title', 'Detail Permintaan Pelayanan')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Detail Permintaan Pelayanan</h4>
            <p class="text-muted mb-0">
                Informasi lengkap permintaan pelayanan dari satuan pendidikan.
            </p>
        </div>

        <a href="{{ route('admin.permintaan.index') }}"
            class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle me-1"></i>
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

    @php
    $status = $permintaan->statuspermintaan ?? 'menunggu';

    $badgeStatus = match($status) {
    'menunggu' => 'warning',
    'diproses' => 'primary',
    'selesai' => 'success',
    'ditolak', 'dibatalkan' => 'danger',
    default => 'secondary',
    };

    $labelStatus = match($status) {
    'menunggu' => 'Menunggu',
    'diproses' => 'Sedang Diproses',
    'selesai' => 'Selesai',
    'ditolak' => 'Ditolak',
    'dibatalkan' => 'Dibatalkan',
    default => ucfirst(str_replace('_', ' ', $status)),
    };

    $prioritas = $permintaan->prioritas ?? 'normal';

    $badgePrioritas = match($prioritas) {
    'rendah' => 'secondary',
    'normal' => 'info',
    'tinggi' => 'warning',
    'mendesak' => 'danger',
    default => 'secondary',
    };

    $labelPrioritas = match($prioritas) {
    'rendah' => 'Rendah',
    'normal' => 'Normal',
    'tinggi' => 'Tinggi',
    'mendesak' => 'Mendesak',
    default => ucfirst($prioritas),
    };
    @endphp

    <div class="row g-4">

        {{-- INFORMASI PERMINTAAN --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-clipboard-check me-2 text-primary"></i>
                        Informasi Permintaan
                    </h5>
                </div>

                <div class="card-body">

                    <div class="mb-4">
                        <small class="text-muted d-block mb-1">
                            Nomor Permintaan
                        </small>
                        <h5 class="fw-bold text-primary mb-0">
                            {{ $permintaan->nomorpermintaan ?? '-' }}
                        </h5>
                    </div>

                    <hr>

                    <div class="mb-4">
                        <small class="text-muted d-block mb-1">
                            Judul Permintaan
                        </small>
                        <h5 class="fw-semibold mb-0">
                            {{ $permintaan->judul ?? '-' }}
                        </h5>
                    </div>

                    <div class="row g-3 mb-4">

                        <div class="col-md-6">
                            <small class="text-muted d-block mb-1">
                                Jenis Pelayanan
                            </small>
                            <div class="fw-semibold">
                                {{ $permintaan->jenispelayanan ?? '-' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block mb-1">
                                Prioritas
                            </small>
                            <span class="badge bg-{{ $badgePrioritas }}">
                                {{ $labelPrioritas }}
                            </span>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block mb-1">
                                Status Permintaan
                            </small>
                            <span class="badge bg-{{ $badgeStatus }}">
                                {{ $labelStatus }}
                            </span>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block mb-1">
                                Tanggal Pengajuan
                            </small>
                            <div class="fw-semibold">
                                {{ $permintaan->dibuatpada
                                    ? \Carbon\Carbon::parse($permintaan->dibuatpada)->translatedFormat('d F Y H:i')
                                    : '-' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block mb-1">
                                Tanggal Selesai
                            </small>
                            <div class="fw-semibold">
                                {{ $permintaan->selesaipada
                                    ? \Carbon\Carbon::parse($permintaan->selesaipada)->translatedFormat('d F Y H:i')
                                    : '-' }}
                            </div>
                        </div>

                    </div>

                    <hr>

                    <div>
                        <h6 class="fw-bold mb-2">Deskripsi Permintaan</h6>

                        <div class="bg-light rounded-3 p-3">
                            <p class="mb-0" style="white-space: pre-line;">{{ $permintaan->deskripsi ?? '-' }}</p>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- INFORMASI SEKOLAH DAN PEMOHON --}}
        <div class="col-lg-4">

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-building me-2 text-primary"></i>
                        Data Sekolah
                    </h5>
                </div>

                <div class="card-body">

                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">
                            Nama Sekolah
                        </small>
                        <div class="fw-semibold">
                            {{ $permintaan->namasekolah ?? '-' }}
                        </div>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">
                            NPSN
                        </small>
                        <div class="fw-semibold">
                            {{ $permintaan->npsn ?? '-' }}
                        </div>
                    </div>

                    <hr>

                    <div>
                        <small class="text-muted d-block mb-1">
                            Nama Pemohon
                        </small>
                        <div class="fw-semibold">
                            <i class="bi bi-person-circle me-1"></i>
                            {{ $permintaan->namapemohon ?? '-' }}
                        </div>
                    </div>

                </div>
            </div>

            {{-- RINGKASAN --}}
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-info-circle me-2 text-primary"></i>
                        Ringkasan
                    </h6>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Nomor</span>
                        <span class="fw-semibold">
                            {{ $permintaan->nomorpermintaan ?? '-' }}
                        </span>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Prioritas</span>
                        <span class="fw-semibold">
                            {{ $labelPrioritas }}
                        </span>
                    </div>

                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Status</span>
                        <span class="badge bg-{{ $badgeStatus }}">
                            {{ $labelStatus }}
                        </span>
                    </div>
                </div>
            </div>

        </div>

        {{-- RIWAYAT PELAYANAN --}}
        <div class="col-12">
            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-clock-history me-2 text-primary"></i>
                        Riwayat Permintaan Pelayanan
                    </h5>
                </div>

                <div class="card-body">

                    @forelse($riwayat as $item)
                    @php
                    $statusLama = $item->statuslama ?? null;
                    $statusBaru = $item->statusbaru ?? '-';

                    $badgeRiwayat = match($statusBaru) {
                    'menunggu' => 'warning',
                    'diproses' => 'primary',
                    'selesai' => 'success',
                    'ditolak', 'dibatalkan' => 'danger',
                    default => 'secondary',
                    };

                    $labelRiwayat = match($statusBaru) {
                    'menunggu' => 'Menunggu',
                    'diproses' => 'Sedang Diproses',
                    'selesai' => 'Selesai',
                    'ditolak' => 'Ditolak',
                    'dibatalkan' => 'Dibatalkan',
                    default => ucfirst(str_replace('_', ' ', $statusBaru)),
                    };
                    @endphp

                    <div class="d-flex gap-3 mb-4">

                        <div class="flex-shrink-0">
                            <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center"
                                style="width: 42px; height: 42px;">
                                <i class="bi bi-arrow-repeat fs-5"></i>
                            </div>
                        </div>

                        <div class="flex-grow-1 border-bottom pb-3">

                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                                <span class="badge bg-{{ $badgeRiwayat }}">
                                    {{ $labelRiwayat }}
                                </span>

                                <small class="text-muted">
                                    {{ $item->createdat
                                            ? \Carbon\Carbon::parse($item->createdat)->translatedFormat('d F Y H:i')
                                            : '-' }}
                                </small>
                            </div>

                            @if($statusLama)
                            <p class="small text-muted mb-2">
                                Perubahan status:
                                {{ ucfirst(str_replace('_', ' ', $statusLama)) }}
                                <i class="bi bi-arrow-right mx-1"></i>
                                {{ $labelRiwayat }}
                            </p>
                            @endif

                            <p class="mb-2">
                                {{ $item->keterangan ?? 'Tidak ada keterangan.' }}
                            </p>

                            <small class="text-muted">
                                <i class="bi bi-person me-1"></i>
                                {{ $item->namauser ?? 'Pengguna tidak diketahui' }}
                            </small>

                        </div>
                    </div>

                    @empty
                    <div class="text-center py-4">
                        <i class="bi bi-clock-history fs-1 text-muted"></i>
                        <p class="text-muted mt-2 mb-0">
                            Belum ada riwayat pelayanan.
                        </p>
                    </div>
                    @endforelse

                </div>
            </div>
        </div>

    </div>

    {{-- TOMBOL KEMBALI --}}
    <div class="mt-4 mb-3">
        <a href="{{ route('admin.permintaan.index') }}"
            class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Daftar Permintaan
        </a>
    </div>

</div>
@endsection
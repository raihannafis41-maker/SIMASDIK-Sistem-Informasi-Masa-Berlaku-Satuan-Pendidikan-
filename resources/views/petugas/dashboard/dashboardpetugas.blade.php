@extends('layouts.appetugas')

@section('title', 'Dashboard Petugas')
@section('page-heading', 'Dashboard Petugas')

@section('content')

{{-- HEADER DASHBOARD --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
    
    </div>

    <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill">
        <i class="bi bi-person-check-fill me-1"></i>
        Akun Petugas Aktif
    </span>
</div>

{{-- STATUS PETUGAS --}}
<div class="content-card p-4 mb-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="bg-success bg-opacity-10 text-success rounded-3 p-3">
                <i class="bi bi-person-workspace fs-3"></i>
            </div>

            <div>
                <h6 class="fw-bold mb-1">Status Ketersediaan Petugas</h6>
                <small class="text-secondary">
                    Status ketersediaan untuk mengambil tugas pelayanan.
                </small>
            </div>
        </div>

        @php
        $status = $statusPetugas ?? 'tidak_tersedia';

        $statusLabel = $status === 'tersedia'
        ? 'Tersedia'
        : 'Tidak Tersedia';

        $statusClass = $status === 'tersedia'
        ? 'bg-success'
        : 'bg-secondary';
        @endphp

        <span class="badge {{ $statusClass }} px-3 py-2 rounded-pill">
            <i class="bi bi-circle-fill me-1"></i>
            {{ $statusLabel }}
        </span>
    </div>
</div>

{{-- RINGKASAN PENDATAAN SEKOLAH --}}
<div class="mb-3">
    <h6 class="fw-bold text-dark">
        <i class="bi bi-building me-2 text-success"></i>
        Ringkasan Pendataan Sekolah
    </h6>
    <small class="text-secondary">
        Informasi status pendataan seluruh sekolah.
    </small>
</div>

<div class="row g-3 mb-4">

    {{-- TOTAL SEKOLAH --}}
    <div class="col-12 col-sm-6 col-xl-3">
        <a href="{{ route('petugas.sekolah.index') }}"
            class="text-decoration-none text-dark">
            <div class="content-card p-4 h-100 dashboard-link-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <small class="text-secondary">Total Sekolah</small>
                        <h3 class="fw-bold mt-2 mb-0">
                            {{ number_format($totalSekolah ?? 0) }}
                        </h3>
                    </div>
                    <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3">
                        <i class="bi bi-buildings fs-4"></i>
                    </div>
                </div>
                <small class="text-success d-block mt-3">
                    Lihat data sekolah <i class="bi bi-arrow-right"></i>
                </small>
            </div>
        </a>
    </div>

    {{-- SEKOLAH TERVERIFIKASI --}}
    <div class="col-12 col-sm-6 col-xl-3">
        <a href="{{ route('petugas.sekolah.index') }}"
            class="text-decoration-none text-dark">
            <div class="content-card p-4 h-100 dashboard-link-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <small class="text-secondary">Pendataan Terverifikasi</small>
                        <h3 class="fw-bold text-success mt-2 mb-0">
                            {{ number_format($sekolahTerverifikasi ?? 0) }}
                        </h3>
                    </div>
                    <div class="bg-success bg-opacity-10 text-success rounded-3 p-3">
                        <i class="bi bi-patch-check-fill fs-4"></i>
                    </div>
                </div>
                <small class="text-success d-block mt-3">
                    Lihat data sekolah <i class="bi bi-arrow-right"></i>
                </small>
            </div>
        </a>
    </div>

    {{-- BELUM DIVERIFIKASI --}}
    <div class="col-12 col-sm-6 col-xl-3">
        <a href="{{ route('petugas.sekolah.index') }}"
            class="text-decoration-none text-dark">
            <div class="content-card p-4 h-100 dashboard-link-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <small class="text-secondary">Belum Diverifikasi</small>
                        <h3 class="fw-bold text-warning mt-2 mb-0">
                            {{ number_format($sekolahBelumVerifikasi ?? 0) }}
                        </h3>
                    </div>
                    <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-3">
                        <i class="bi bi-hourglass-split fs-4"></i>
                    </div>
                </div>
                <small class="text-success d-block mt-3">
                    Periksa pendataan <i class="bi bi-arrow-right"></i>
                </small>
            </div>
        </a>
    </div>

    {{-- PERLU PERBAIKAN --}}
    <div class="col-12 col-sm-6 col-xl-3">
        <a href="{{ route('petugas.sekolah.index') }}"
            class="text-decoration-none text-dark">
            <div class="content-card p-4 h-100 dashboard-link-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <small class="text-secondary">Perlu Perbaikan</small>
                        <h3 class="fw-bold text-danger mt-2 mb-0">
                            {{ number_format($sekolahPerluPerbaikan ?? 0) }}
                        </h3>
                    </div>
                    <div class="bg-danger bg-opacity-10 text-danger rounded-3 p-3">
                        <i class="bi bi-exclamation-circle-fill fs-4"></i>
                    </div>
                </div>
                <small class="text-success d-block mt-3">
                    Periksa data sekolah <i class="bi bi-arrow-right"></i>
                </small>
            </div>
        </a>
    </div>

</div>

{{-- STATUS LOKASI --}}
<div class="content-card p-4 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-3">
                <i class="bi bi-geo-alt-fill fs-3"></i>
            </div>

            <div>
                <h6 class="fw-bold mb-1">Lokasi Belum Diverifikasi</h6>
                <small class="text-secondary">
                    Jumlah sekolah yang lokasi geografisnya belum diverifikasi.
                </small>
            </div>
        </div>

        <div class="text-end">
            <h3 class="fw-bold text-warning mb-0">
                {{ number_format($lokasiBelumVerifikasi ?? 0) }}
            </h3>
            <small class="text-secondary">Sekolah</small>
        </div>
    </div>

    <a href="{{ route('petugas.sekolah.index') }}"
        class="btn btn-outline-success btn-sm mt-3">
        Lihat Data Sekolah
        <i class="bi bi-arrow-right ms-1"></i>
    </a>
</div>

{{-- RINGKASAN DOKUMEN --}}
<div class="mb-3">
    <h6 class="fw-bold text-dark">
        <i class="bi bi-folder2-open me-2 text-success"></i>
        Ringkasan Dokumen Sekolah
    </h6>
    <small class="text-secondary">
        Informasi dokumen dan masa berlaku dokumen sekolah.
    </small>
</div>

<div class="row g-3 mb-4">

    {{-- TOTAL DOKUMEN --}}
    <div class="col-12 col-sm-6 col-xl-3">
        <a href="{{ route('petugas.dokumen.index') }}"
            class="text-decoration-none text-dark">
            <div class="content-card p-4 h-100 dashboard-link-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <small class="text-secondary">Total Dokumen</small>
                        <h3 class="fw-bold mt-2 mb-0">
                            {{ number_format($totalDokumen ?? 0) }}
                        </h3>
                    </div>
                    <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3">
                        <i class="bi bi-file-earmark-text fs-4"></i>
                    </div>
                </div>
                <small class="text-success d-block mt-3">
                    Lihat dokumen <i class="bi bi-arrow-right"></i>
                </small>
            </div>
        </a>
    </div>

    {{-- DOKUMEN MENUNGGU --}}
    <div class="col-12 col-sm-6 col-xl-3">
        <a href="{{ route('petugas.dokumen.index') }}"
            class="text-decoration-none text-dark">
            <div class="content-card p-4 h-100 dashboard-link-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <small class="text-secondary">Dokumen Menunggu</small>
                        <h3 class="fw-bold text-warning mt-2 mb-0">
                            {{ number_format($dokumenMenunggu ?? 0) }}
                        </h3>
                    </div>
                    <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-3">
                        <i class="bi bi-hourglass-split fs-4"></i>
                    </div>
                </div>
                <small class="text-success d-block mt-3">
                    Periksa dokumen <i class="bi bi-arrow-right"></i>
                </small>
            </div>
        </a>
    </div>

    {{-- SEGERA BERAKHIR --}}
    <div class="col-12 col-sm-6 col-xl-3">
        <a href="{{ route('petugas.masa-berlaku.index') }}"
            class="text-decoration-none text-dark">
            <div class="content-card p-4 h-100 dashboard-link-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <small class="text-secondary">Segera Berakhir</small>
                        <h3 class="fw-bold text-warning mt-2 mb-0">
                            {{ number_format($dokumenSegeraBerakhir ?? 0) }}
                        </h3>
                    </div>
                    <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-3">
                        <i class="bi bi-calendar-event fs-4"></i>
                    </div>
                </div>
                <small class="text-success d-block mt-3">
                    Periksa masa berlaku <i class="bi bi-arrow-right"></i>
                </small>
            </div>
        </a>
    </div>

    {{-- KEDALUWARSA --}}
    <div class="col-12 col-sm-6 col-xl-3">
        <a href="{{ route('petugas.masa-berlaku.index') }}"
            class="text-decoration-none text-dark">
            <div class="content-card p-4 h-100 dashboard-link-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <small class="text-secondary">Kedaluwarsa</small>
                        <h3 class="fw-bold text-danger mt-2 mb-0">
                            {{ number_format($dokumenKedaluwarsa ?? 0) }}
                        </h3>
                    </div>
                    <div class="bg-danger bg-opacity-10 text-danger rounded-3 p-3">
                        <i class="bi bi-calendar-x fs-4"></i>
                    </div>
                </div>
                <small class="text-success d-block mt-3">
                    Periksa dokumen <i class="bi bi-arrow-right"></i>
                </small>
            </div>
        </a>
    </div>

</div>

{{-- RINGKASAN PENGAJUAN DAN PELAYANAN --}}
<div class="mb-3">
    <h6 class="fw-bold text-dark">
        <i class="bi bi-clipboard-check me-2 text-success"></i>
        Ringkasan Pengajuan dan Pelayanan
    </h6>
</div>

<div class="row g-3 mb-4">

    {{-- TOTAL PENGAJUAN --}}
    <div class="col-12 col-sm-6 col-xl-4">
        <a href="{{ route('petugas.pengajuan.index') }}"
            class="text-decoration-none text-dark">
            <div class="content-card p-4 h-100 dashboard-link-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <small class="text-secondary">Total Pengajuan Perubahan</small>
                        <h3 class="fw-bold mt-2 mb-0">
                            {{ number_format($totalPengajuan ?? 0) }}
                        </h3>
                    </div>
                    <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3">
                        <i class="bi bi-pencil-square fs-4"></i>
                    </div>
                </div>
                <small class="text-success d-block mt-3">
                    Lihat pengajuan <i class="bi bi-arrow-right"></i>
                </small>
            </div>
        </a>
    </div>

    {{-- PENGAJUAN MENUNGGU --}}
    <div class="col-12 col-sm-6 col-xl-4">
        <a href="{{ route('petugas.pengajuan.index') }}"
            class="text-decoration-none text-dark">
            <div class="content-card p-4 h-100 dashboard-link-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <small class="text-secondary">Pengajuan Menunggu</small>
                        <h3 class="fw-bold text-warning mt-2 mb-0">
                            {{ number_format($pengajuanMenunggu ?? 0) }}
                        </h3>
                    </div>
                    <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-3">
                        <i class="bi bi-clock-history fs-4"></i>
                    </div>
                </div>
                <small class="text-success d-block mt-3">
                    Lihat pengajuan <i class="bi bi-arrow-right"></i>
                </small>
            </div>
        </a>
    </div>

    {{-- PELAYANAN SELESAI --}}
    <div class="col-12 col-sm-6 col-xl-4">
        <a href="{{ route('petugas.riwayat-pelayanan.index') }}"
            class="text-decoration-none text-dark">
            <div class="content-card p-4 h-100 dashboard-link-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <small class="text-secondary">Pelayanan Selesai</small>
                        <h3 class="fw-bold text-success mt-2 mb-0">
                            {{ number_format($totalPelayananSelesai ?? 0) }}
                        </h3>
                    </div>
                    <div class="bg-success bg-opacity-10 text-success rounded-3 p-3">
                        <i class="bi bi-check2-circle fs-4"></i>
                    </div>
                </div>
                <small class="text-success d-block mt-3">
                    Lihat riwayat pelayanan <i class="bi bi-arrow-right"></i>
                </small>
            </div>
        </a>
    </div>

</div>

{{-- TUGAS AKTIF --}}
<div class="content-card p-4 mb-4">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h6 class="fw-bold mb-1">
                <i class="bi bi-briefcase me-2 text-success"></i>
                Tugas Pelayanan Aktif
            </h6>
            <small class="text-secondary">
                Informasi tugas pelayanan yang sedang kamu tangani.
            </small>
        </div>

        <a href="{{ route('petugas.antrian.index') }}"
            class="btn btn-outline-success btn-sm">
            Lihat Antrian
            <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>

    @if($tugasAktif)
    <div class="bg-light rounded-3 p-3">
        <div class="row g-3">

            <div class="col-md-6">
                <small class="text-secondary d-block">Nomor Permintaan</small>
                <strong>{{ $tugasAktif->nomorpermintaan ?? '-' }}</strong>
            </div>

            <div class="col-md-6">
                <small class="text-secondary d-block">Nama Sekolah</small>
                <strong>{{ $tugasAktif->namasekolah ?? '-' }}</strong>
            </div>

            <div class="col-md-6">
                <small class="text-secondary d-block">Judul Permintaan</small>
                <strong>{{ $tugasAktif->judul ?? '-' }}</strong>
            </div>

            <div class="col-md-6">
                <small class="text-secondary d-block">Waktu Diambil</small>
                <strong>
                    {{ $tugasAktif->diambilpada
                            ? \Carbon\Carbon::parse($tugasAktif->diambilpada)->format('d-m-Y H:i')
                            : '-' }}
                </strong>
            </div>

        </div>
    </div>
    @else
    <div class="text-center py-4">
        <i class="bi bi-inbox text-secondary fs-1"></i>
        <p class="fw-semibold mt-2 mb-1">Belum Ada Tugas Aktif</p>
        <small class="text-secondary">
            Kamu belum mengambil tugas pelayanan.
        </small>
    </div>
    @endif

</div>

{{-- RIWAYAT PELAYANAN --}}
<div class="content-card mb-4">

    <div class="p-4 border-bottom">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h6 class="fw-bold mb-1">
                    <i class="bi bi-clock-history me-2 text-success"></i>
                    Riwayat Pelayanan Terbaru
                </h6>
                <small class="text-secondary">
                    Lima aktivitas pelayanan terakhir.
                </small>
            </div>

            <a href="{{ route('petugas.riwayat-pelayanan.index') }}"
                class="btn btn-outline-success btn-sm">
                Lihat Semua
                <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">

            <thead>
                <tr>
                    <th class="ps-4">No.</th>
                    <th>Nomor Permintaan</th>
                    <th>Judul Pelayanan</th>
                    <th>Nama Sekolah</th>
                </tr>
            </thead>

            <tbody>
                @forelse($riwayatPelayanan as $index => $riwayat)
                <tr>
                    <td class="ps-4">{{ $index + 1 }}</td>
                    <td>
                        <span class="fw-semibold text-success">
                            {{ $riwayat->nomorpermintaan ?? '-' }}
                        </span>
                    </td>
                    <td>{{ $riwayat->judul ?? '-' }}</td>
                    <td>{{ $riwayat->namasekolah ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-5">
                        <i class="bi bi-journal-x fs-2 text-secondary"></i>
                        <p class="fw-semibold mt-2 mb-1">
                            Belum Ada Riwayat Pelayanan
                        </p>
                        <small class="text-secondary">
                            Riwayat pelayanan akan ditampilkan setelah ada aktivitas.
                        </small>
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>

@endsection

@push('styles')
<style>
    .dashboard-link-card {
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .dashboard-link-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(15, 23, 42, .09);
    }
</style>
@endpush
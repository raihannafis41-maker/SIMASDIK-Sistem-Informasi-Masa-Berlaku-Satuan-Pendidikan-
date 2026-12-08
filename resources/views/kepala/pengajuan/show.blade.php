@extends('layouts.appkepala')

@section('title', 'Detail Pengajuan')
@section('page-heading', 'Detail Pengajuan')

@section('content')
<div class="container-fluid">

    @php
    $status = $pengajuan->statuspengajuan ?? 'menunggu';

    $badge = match($status) {
    'disetujui' => 'success',
    'ditolak' => 'danger',
    'perlu_perbaikan' => 'info',
    default => 'warning',
    };

    $label = match($status) {
    'disetujui' => 'Disetujui',
    'ditolak' => 'Ditolak',
    'perlu_perbaikan' => 'Perlu Perbaikan',
    default => 'Menunggu Verifikasi',
    };

    $dataSebelum = is_array($pengajuan->datasebelum)
    ? $pengajuan->datasebelum
    : (json_decode($pengajuan->datasebelum ?? '{}', true) ?? []);

    $dataUsulan = is_array($pengajuan->datausulan)
    ? $pengajuan->datausulan
    : (json_decode($pengajuan->datausulan ?? '{}', true) ?? []);

    $namaKolom = [
    'idjenis' => 'Jenis Sekolah',
    'iddesa' => 'Desa',
    'npsn' => 'NPSN',
    'namasekolah' => 'Nama Sekolah',
    'statussekolah' => 'Status Sekolah',
    'tahunberdiri' => 'Tahun Berdiri',
    'penyelenggara' => 'Penyelenggara',
    'alamat' => 'Alamat',
    'rt' => 'RT',
    'rw' => 'RW',
    'kodepos' => 'Kode Pos',
    'latitude' => 'Latitude',
    'longitude' => 'Longitude',
    'statusoperasional' => 'Status Operasional',
    ];
    @endphp

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

        <div>
            <a href="{{ route('kepala.pengajuan.index') }}"
                class="text-decoration-none text-muted small">
                <i class="bi bi-arrow-left me-1"></i>
                Kembali ke Pengajuan
            </a>

            <h4 class="fw-bold mt-2 mb-1">Detail Pengajuan Perubahan</h4>

            <p class="text-muted mb-0">
                Informasi lengkap pengajuan perubahan data sekolah.
            </p>
        </div>

        <span class="badge bg-{{ $badge }}-subtle text-{{ $badge }} px-3 py-2 fs-6">
            {{ $label }}
        </span>

    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- INFORMASI PENGAJUAN --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-file-earmark-text me-2"></i>
                Informasi Pengajuan
            </h6>
        </div>

        <div class="card-body">
            <div class="row g-4">

                <div class="col-md-6">
                    <label class="text-muted small">Nomor Pengajuan</label>
                    <div class="fw-semibold">
                        #{{ $pengajuan->idpengajuan }}
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Nama Sekolah</label>
                    <div class="fw-semibold">
                        {{ $pengajuan->sekolah->namasekolah ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Jenis Perubahan</label>
                    <div class="fw-semibold">
                        {{ $pengajuan->jenisperubahan ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Tanggal Pengajuan</label>
                    <div class="fw-semibold">
                        {{ $pengajuan->createdat
                            ? \Carbon\Carbon::parse($pengajuan->createdat)->translatedFormat('d F Y H:i')
                            : '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Status Pengajuan</label>
                    <div>
                        <span class="badge bg-{{ $badge }}-subtle text-{{ $badge }} px-3 py-2">
                            {{ $label }}
                        </span>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Tanggal Pemeriksaan</label>
                    <div class="fw-semibold">
                        {{ $pengajuan->diverifikasipada
                            ? \Carbon\Carbon::parse($pengajuan->diverifikasipada)->translatedFormat('d F Y H:i')
                            : 'Belum diperiksa' }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- DATA SEBELUM PERUBAHAN --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-database me-2"></i>
                Data Sekolah Sebelum Perubahan
            </h6>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th style="width: 35%;">Nama Data</th>
                            <th>Data Sebelum</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($namaKolom as $kolom => $labelKolom)
                        @if(array_key_exists($kolom, $dataSebelum))
                        <tr>
                            <td class="fw-semibold">{{ $labelKolom }}</td>
                            <td>{{ $dataSebelum[$kolom] ?? '-' }}</td>
                        </tr>
                        @endif
                        @empty
                        <tr>
                            <td colspan="2" class="text-center text-muted py-3">
                                Tidak ada data.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

    {{-- DATA USULAN --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-pencil-square me-2"></i>
                Data yang Diusulkan
            </h6>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th style="width: 35%;">Nama Data</th>
                            <th>Data Sebelumnya</th>
                            <th>Data Usulan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($dataUsulan as $kolom => $nilai)
                        <tr>
                            <td class="fw-semibold">
                                {{ $namaKolom[$kolom] ?? ucfirst($kolom) }}
                            </td>

                            <td>
                                {{ $dataSebelum[$kolom] ?? '-' }}
                            </td>

                            <td>
                                <span class="fw-semibold text-primary">
                                    {{ $nilai !== null && $nilai !== '' ? $nilai : '-' }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted py-3">
                                Tidak ada data usulan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

    {{-- CATATAN --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-chat-left-text me-2"></i>
                Catatan dan Hasil Pemeriksaan
            </h6>
        </div>

        <div class="card-body">

            <label class="text-muted small">Catatan Pengajuan / Admin</label>

            <div class="p-3 bg-light rounded">
                {{ $pengajuan->catatan ?: 'Belum ada catatan dari Admin.' }}
            </div>

            @if($status === 'menunggu')
            <div class="alert alert-warning mt-3 mb-0">
                <i class="bi bi-hourglass-split me-2"></i>
                Pengajuan Anda sedang menunggu pemeriksaan Admin.
            </div>
            @elseif($status === 'disetujui')
            <div class="alert alert-success mt-3 mb-0">
                <i class="bi bi-check-circle me-2"></i>
                Pengajuan perubahan Anda telah disetujui Admin.
            </div>
            @elseif($status === 'ditolak')
            <div class="alert alert-danger mt-3 mb-0">
                <i class="bi bi-x-circle me-2"></i>
                Pengajuan perubahan Anda ditolak. Silakan perhatikan catatan Admin.
            </div>
            @elseif($status === 'perlu_perbaikan')
            <div class="alert alert-info mt-3 mb-0">
                <i class="bi bi-info-circle me-2"></i>
                Pengajuan perlu diperbaiki sesuai catatan Admin.
            </div>
            @endif

        </div>
    </div>

    {{-- TOMBOL KEMBALI --}}
    <div class="d-flex justify-content-end mb-4">
        <a href="{{ route('kepala.pengajuan.index') }}"
            class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>
    </div>

</div>
@endsection
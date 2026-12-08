
@extends('layouts.appkepala')

@section('title', 'Dashboard Kepala Sekolah')

@section('content')

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
    <div>
        <h4 class="page-title mb-1">Dashboard Kepala Sekolah</h4>
        <p class="text-muted mb-0">
            Selamat datang di Portal Kepala Sekolah SIMASDIK.
        </p>
    </div>

    <span class="badge bg-primary-subtle text-primary px-3 py-2">
        <i class="bi bi-calendar3 me-1"></i>
        {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
    </span>
</div>

{{-- Informasi Sekolah --}}
<div class="content-card p-4 mb-4">
    <div class="d-flex flex-column flex-md-row align-items-md-center gap-3">
        <div class="rounded-3 bg-primary-subtle text-primary p-3">
            <i class="bi bi-building-fill fs-1"></i>
        </div>

        <div class="flex-grow-1">
            <small class="text-muted">Sekolah Anda</small>
            <h4 class="fw-bold mb-1">{{ $sekolah->namasekolah }}</h4>

            <div class="d-flex flex-wrap gap-2 align-items-center">
                <span class="badge bg-light text-dark border">
                    NPSN: {{ $sekolah->npsn ?: 'Belum tersedia' }}
                </span>

                <span class="badge bg-{{ $sekolah->statuspendataan === 'terverifikasi' ? 'success' : 'warning' }}-subtle text-{{ $sekolah->statuspendataan === 'terverifikasi' ? 'success' : 'warning' }}">
                    {{ $sekolah->statuspendataan === 'terverifikasi' ? 'Terverifikasi' : ucfirst(str_replace('_', ' ', $sekolah->statuspendataan)) }}
                </span>
            </div>
        </div>

        <a href="{{ route('kepala.sekolah.index') }}"
           class="btn btn-outline-primary">
            <i class="bi bi-eye me-1"></i>
            Lihat Data Sekolah
        </a>
    </div>

    <hr>

    <div class="row g-3">
        <div class="col-12 col-md-6">
            <small class="text-muted">Alamat Sekolah</small>
            <p class="fw-semibold mb-0">
                {{ $sekolah->alamat ?: 'Alamat belum tersedia' }}
            </p>
        </div>

        <div class="col-12 col-md-3">
            <small class="text-muted">Status Sekolah</small>
            <p class="fw-semibold mb-0">
                {{ ucfirst($sekolah->statussekolah) }}
            </p>
        </div>

        <div class="col-12 col-md-3">
            <small class="text-muted">Tahun Berdiri</small>
            <p class="fw-semibold mb-0">
                {{ $sekolah->tahunberdiri ?: '-' }}
            </p>
        </div>
    </div>
</div>

{{-- Statistik Dokumen --}}
<div class="mb-3">
    <h6 class="fw-bold">Ringkasan Dokumen Sekolah</h6>
    <p class="text-muted small mb-0">
        Informasi dokumen yang tercatat pada sekolah Anda.
    </p>
</div>

<div class="row g-3 mb-4">

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="content-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted small mb-2">Total Dokumen</p>
                    <h3 class="fw-bold mb-0">{{ number_format($totalDokumen) }}</h3>
                </div>
                <div class="rounded-3 bg-primary-subtle text-primary p-3">
                    <i class="bi bi-file-earmark-text fs-3"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="content-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted small mb-2">Menunggu Verifikasi</p>
                    <h3 class="fw-bold text-warning mb-0">
                        {{ number_format($dokumenMenunggu) }}
                    </h3>
                </div>
                <div class="rounded-3 bg-warning-subtle text-warning p-3">
                    <i class="bi bi-hourglass-split fs-3"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="content-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted small mb-2">Dokumen Aktif</p>
                    <h3 class="fw-bold text-success mb-0">
                        {{ number_format($dokumenTerverifikasi) }}
                    </h3>
                </div>
                <div class="rounded-3 bg-success-subtle text-success p-3">
                    <i class="bi bi-patch-check-fill fs-3"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="content-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted small mb-2">Kedaluwarsa</p>
                    <h3 class="fw-bold text-danger mb-0">
                        {{ number_format($dokumenKedaluwarsa) }}
                    </h3>
                </div>
                <div class="rounded-3 bg-danger-subtle text-danger p-3">
                    <i class="bi bi-calendar-x fs-3"></i>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- Statistik Pelayanan --}}
<div class="content-card p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h6 class="fw-bold mb-1">Status Permintaan Pelayanan</h6>
            <small class="text-muted">Ringkasan pelayanan sekolah Anda.</small>
        </div>
        <i class="bi bi-headset fs-4 text-primary"></i>
    </div>

    <div class="row g-3">
        <div class="col-12 col-md-4">
            <div class="p-3 rounded-3 bg-warning-subtle">
                <small class="text-warning-emphasis">Menunggu</small>
                <h3 class="fw-bold text-warning-emphasis mb-0">
                    {{ number_format($permintaanMenunggu) }}
                </h3>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="p-3 rounded-3 bg-primary-subtle">
                <small class="text-primary">Sedang Dilayani</small>
                <h3 class="fw-bold text-primary mb-0">
                    {{ number_format($permintaanDiproses) }}
                </h3>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="p-3 rounded-3 bg-success-subtle">
                <small class="text-success">Selesai</small>
                <h3 class="fw-bold text-success mb-0">
                    {{ number_format($permintaanSelesai) }}
                </h3>
            </div>
        </div>
    </div>

    <a href="{{ route('kepala.permintaan.index') }}"
       class="btn btn-outline-primary btn-sm mt-3">
        Lihat Permintaan Pelayanan
        <i class="bi bi-arrow-right ms-1"></i>
    </a>
</div>

{{-- Dokumen Terbaru --}}
<div class="content-card mb-4">
    <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
        <div>
            <h6 class="fw-bold mb-1">Dokumen Terbaru</h6>
            <small class="text-muted">Lima dokumen terakhir sekolah Anda.</small>
        </div>
        <i class="bi bi-folder2-open fs-4 text-primary"></i>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="px-3">No.</th>
                    <th>Jenis Dokumen</th>
                    <th>Nomor Dokumen</th>
                    <th>Tanggal Terbit</th>
                    <th>Tanggal Berakhir</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($dokumenTerbaru as $index => $dokumen)
                    <tr>
                        <td class="px-3">{{ $index + 1 }}</td>
                        <td class="fw-semibold">{{ $dokumen->namadokumen }}</td>
                        <td>{{ $dokumen->nomordokumen ?: '-' }}</td>

                        <td>
                            {{ $dokumen->tanggalterbit
                                ? \Carbon\Carbon::parse($dokumen->tanggalterbit)->translatedFormat('d M Y')
                                : '-' }}
                        </td>

                        <td>
                            {{ $dokumen->tanggalberakhir
                                ? \Carbon\Carbon::parse($dokumen->tanggalberakhir)->translatedFormat('d M Y')
                                : 'Tidak ditentukan' }}
                        </td>

                        <td>
                            @php
                                $warnaDokumen = match($dokumen->statusverifikasi) {
                                    'terverifikasi' => 'success',
                                    'menunggu' => 'warning',
                                    'ditolak' => 'danger',
                                    'perlu_perbaikan' => 'info',
                                    default => 'secondary',
                                };

                                $labelDokumen = match($dokumen->statusverifikasi) {
                                    'terverifikasi' => 'Terverifikasi',
                                    'menunggu' => 'Menunggu',
                                    'ditolak' => 'Ditolak',
                                    'perlu_perbaikan' => 'Perlu Perbaikan',
                                    default => ucfirst($dokumen->statusverifikasi),
                                };
                            @endphp

                            <span class="badge bg-{{ $warnaDokumen }}-subtle text-{{ $warnaDokumen }}">
                                {{ $labelDokumen }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                            Belum ada dokumen sekolah.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-3 border-top">
        <a href="{{ route('kepala.riwayat-dokumen.index') }}"
           class="btn btn-outline-primary btn-sm">
            Lihat Seluruh Dokumen
            <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>
</div>

{{-- Permintaan Terbaru --}}
<div class="content-card">
    <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
        <div>
            <h6 class="fw-bold mb-1">Permintaan Pelayanan Terbaru</h6>
            <small class="text-muted">Lima permintaan terakhir sekolah Anda.</small>
        </div>
        <i class="bi bi-clipboard-check fs-4 text-primary"></i>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="px-3">No.</th>
                    <th>Nomor Permintaan</th>
                    <th>Judul</th>
                    <th>Jenis Pelayanan</th>
                    <th>Prioritas</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($permintaanTerbaru as $index => $permintaan)
                    <tr>
                        <td class="px-3">{{ $index + 1 }}</td>

                        <td class="fw-semibold">
                            {{ $permintaan->nomorpermintaan }}
                        </td>

                        <td>{{ $permintaan->judul }}</td>
                        <td>{{ $permintaan->jenispelayanan }}</td>

                        <td>
                            @php
                                $warnaPrioritas = match($permintaan->prioritas) {
                                    'rendah' => 'secondary',
                                    'normal' => 'primary',
                                    'tinggi' => 'warning',
                                    'mendesak' => 'danger',
                                    default => 'secondary',
                                };
                            @endphp

                            <span class="badge bg-{{ $warnaPrioritas }}-subtle text-{{ $warnaPrioritas }}">
                                {{ ucfirst($permintaan->prioritas) }}
                            </span>
                        </td>

                        <td>
                            @php
                                $warnaStatus = match($permintaan->statuspermintaan) {
                                    'menunggu' => 'warning',
                                    'sedang_dilayani' => 'primary',
                                    'selesai' => 'success',
                                    'ditunda' => 'secondary',
                                    'dibatalkan' => 'danger',
                                    default => 'secondary',
                                };

                                $labelStatus = match($permintaan->statuspermintaan) {
                                    'menunggu' => 'Menunggu',
                                    'sedang_dilayani' => 'Sedang Dilayani',
                                    'selesai' => 'Selesai',
                                    'ditunda' => 'Ditunda',
                                    'dibatalkan' => 'Dibatalkan',
                                    default => ucfirst($permintaan->statuspermintaan),
                                };
                            @endphp

                            <span class="badge bg-{{ $warnaStatus }}-subtle text-{{ $warnaStatus }}">
                                {{ $labelStatus }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                            Belum ada permintaan pelayanan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-3 border-top">
        <a href="{{ route('kepala.permintaan.index') }}"
           class="btn btn-outline-primary btn-sm">
            Lihat Seluruh Permintaan
            <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>
</div>

@endsection

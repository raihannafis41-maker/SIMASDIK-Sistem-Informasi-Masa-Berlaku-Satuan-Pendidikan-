@extends('layouts.appadmin')

@section('title', 'Dashboard Administrator')

@push('styles')
<style>
    .dashboard-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 25px;
    }

    .dashboard-stat {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        height: 100%;
        box-shadow: 0 2px 8px rgba(15, 23, 42, .04);
    }

    .dashboard-stat-label {
        color: #64748b;
        font-size: 13px;
        margin-bottom: 8px;
    }

    .dashboard-stat-number {
        color: #0f172a;
        font-size: 28px;
        font-weight: 800;
        margin: 0 0 5px;
    }

    .dashboard-stat-icon {
        width: 55px;
        height: 55px;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 13px;
        font-size: 25px;
        flex-shrink: 0;
    }

    .stat-blue {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .stat-green {
        background: #dcfce7;
        color: #15803d;
    }

    .stat-cyan {
        background: #cffafe;
        color: #0891b2;
    }

    .stat-orange {
        background: #fef3c7;
        color: #d97706;
    }

    .dashboard-panel {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 22px;
        height: 100%;
        box-shadow: 0 2px 8px rgba(15, 23, 42, .04);
    }

    .dashboard-panel-title {
        font-size: 15px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 18px;
    }

    .dashboard-table {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        margin-bottom: 22px;
    }

    .dashboard-table-header {
        padding: 17px 20px;
        border-bottom: 1px solid #e2e8f0;
    }

    .dashboard-table .table {
        margin-bottom: 0;
    }

    .dashboard-table .table th {
        background: #f8fafc;
        color: #475569;
        font-size: 11px;
        text-transform: uppercase;
        white-space: nowrap;
        padding: 14px 16px;
    }

    .dashboard-table .table td {
        padding: 14px 16px;
        vertical-align: middle;
        font-size: 13px;
    }

    .dashboard-progress {
        height: 9px;
        background: #e2e8f0;
        border-radius: 20px;
        overflow: hidden;
    }

    .dashboard-progress-bar {
        height: 100%;
        background: #16a34a;
        border-radius: 20px;
    }

    .dashboard-number-box {
        padding: 14px;
        border-radius: 10px;
        height: 100%;
    }

    .dashboard-number-box small {
        display: block;
        font-size: 12px;
        margin-bottom: 6px;
    }

    .dashboard-number-box h4 {
        font-weight: 800;
        margin: 0;
    }

    .dashboard-badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .badge-blue {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .badge-green {
        background: #dcfce7;
        color: #15803d;
    }

    .badge-yellow {
        background: #fef3c7;
        color: #92400e;
    }

    .badge-red {
        background: #fee2e2;
        color: #b91c1c;
    }

    .badge-cyan {
        background: #cffafe;
        color: #0e7490;
    }

    .badge-gray {
        background: #f1f5f9;
        color: #475569;
    }

    .dashboard-empty {
        padding: 35px 15px !important;
        text-align: center;
        color: #94a3b8;
    }

    .dashboard-link {
        display: inline-block;
        padding: 8px 13px;
        border: 1px solid #1d4ed8;
        border-radius: 7px;
        color: #1d4ed8;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
        margin-top: 15px;
    }

    .dashboard-link:hover {
        background: #1d4ed8;
        color: #fff;
    }

    @media(max-width: 575px) {
        .dashboard-stat-number {
            font-size: 23px;
        }

        .dashboard-panel {
            padding: 16px;
        }

        .dashboard-table-header {
            padding: 14px;
        }
    }
</style>
@endpush

@section('content')

@php
$persentaseSekolah = $totalSekolah > 0
? ($sekolahTerverifikasi / $totalSekolah) * 100
: 0;

$warnaDokumen = [
'terverifikasi' => ['green', 'Terverifikasi'],
'menunggu' => ['yellow', 'Menunggu'],
'ditolak' => ['red', 'Ditolak'],
'perlu_perbaikan' => ['cyan', 'Perlu Perbaikan'],
];

$warnaPrioritas = [
'rendah' => ['gray', 'Rendah'],
'normal' => ['blue', 'Normal'],
'tinggi' => ['yellow', 'Tinggi'],
'mendesak' => ['red', 'Mendesak'],
];

$warnaPermintaan = [
'menunggu' => ['yellow', 'Menunggu'],
'sedang_dilayani' => ['blue', 'Sedang Dilayani'],
'selesai' => ['green', 'Selesai'],
'ditunda' => ['gray', 'Ditunda'],
'dibatalkan' => ['red', 'Dibatalkan'],
];
@endphp

{{-- HEADER --}}
<div class="dashboard-header">
    <div>
        <h4 class="page-title mb-1">Dashboard Administrator</h4>
        <p class="text-muted mb-0">
            Ringkasan informasi dan aktivitas sistem SIMASDIK.
        </p>
    </div>

    <div class="dashboard-badge badge-blue">
        <i class="bi bi-calendar3 me-1"></i>
        {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }}
    </div>
</div>

{{-- STATISTIK UTAMA --}}
<div class="row g-3 mb-4">

    @php
    $statistik = [
    [
    'label' => 'Total Pengguna',
    'nilai' => $totalUser,
    'keterangan' => 'Seluruh akun sistem',
    'ikon' => 'bi-people-fill',
    'warna' => 'stat-blue',
    ],
    [
    'label' => 'Petugas Aktif',
    'nilai' => $totalPetugas,
    'keterangan' => number_format($petugasTersedia) . ' tersedia',
    'ikon' => 'bi-person-badge-fill',
    'warna' => 'stat-green',
    ],
    [
    'label' => 'Kepala Sekolah',
    'nilai' => $totalKepalaSekolah,
    'keterangan' => 'Akun aktif',
    'ikon' => 'bi-mortarboard-fill',
    'warna' => 'stat-cyan',
    ],
    [
    'label' => 'Total Sekolah',
    'nilai' => $totalSekolah,
    'keterangan' => 'Terdaftar di SIMASDIK',
    'ikon' => 'bi-building-fill',
    'warna' => 'stat-orange',
    ],
    ];
    @endphp

    @foreach($statistik as $item)
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="dashboard-stat">
            <div class="d-flex justify-content-between align-items-center gap-2">
                <div>
                    <p class="dashboard-stat-label">{{ $item['label'] }}</p>
                    <h3 class="dashboard-stat-number">
                        {{ number_format($item['nilai']) }}
                    </h3>
                    <small class="text-muted">{{ $item['keterangan'] }}</small>
                </div>

                <div class="dashboard-stat-icon {{ $item['warna'] }}">
                    <i class="bi {{ $item['ikon'] }}"></i>
                </div>
            </div>
        </div>
    </div>
    @endforeach

</div>

{{-- STATUS SEKOLAH DAN DOKUMEN --}}
<div class="row g-3 mb-4">

    <div class="col-12 col-lg-6">
        <div class="dashboard-panel">
            <h6 class="dashboard-panel-title">
                <i class="bi bi-building text-primary me-2"></i>
                Status Pendataan Sekolah
            </h6>

            <div class="row g-3">
                <div class="col-6">
                    <div class="dashboard-number-box" style="background:#dcfce7;">
                        <small style="color:#15803d;">Terverifikasi</small>
                        <h4 style="color:#15803d;">
                            {{ number_format($sekolahTerverifikasi) }}
                        </h4>
                    </div>
                </div>

                <div class="col-6">
                    <div class="dashboard-number-box" style="background:#fef3c7;">
                        <small style="color:#92400e;">Belum Diverifikasi</small>
                        <h4 style="color:#92400e;">
                            {{ number_format($sekolahBelumVerifikasi) }}
                        </h4>
                    </div>
                </div>
            </div>

            <div class="dashboard-progress mt-3">
                <div class="dashboard-progress-bar"
                    style="width:{{ min(100, max(0, $persentaseSekolah)) }}%">
                </div>
            </div>

            <small class="text-muted">
                {{ number_format($persentaseSekolah, 1) }}% sekolah telah terverifikasi
            </small>
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="dashboard-panel">
            <h6 class="dashboard-panel-title">
                <i class="bi bi-file-earmark-text text-primary me-2"></i>
                Status Dokumen
            </h6>

            <div class="row g-2">
                <div class="col-4">
                    <div class="dashboard-number-box" style="background:#dbeafe;">
                        <small style="color:#1d4ed8;">Total</small>
                        <h4 style="color:#1d4ed8;">
                            {{ number_format($totalDokumen) }}
                        </h4>
                    </div>
                </div>

                <div class="col-4">
                    <div class="dashboard-number-box" style="background:#fef3c7;">
                        <small style="color:#92400e;">Menunggu</small>
                        <h4 style="color:#92400e;">
                            {{ number_format($dokumenMenunggu) }}
                        </h4>
                    </div>
                </div>

                <div class="col-4">
                    <div class="dashboard-number-box" style="background:#dcfce7;">
                        <small style="color:#15803d;">Terverifikasi</small>
                        <h4 style="color:#15803d;">
                            {{ number_format($dokumenTerverifikasi) }}
                        </h4>
                    </div>
                </div>
            </div>

            <a href="{{ route('admin.dokumen.verifikasi.index') }}"
                class="dashboard-link">
                Lihat Verifikasi Dokumen
                <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>

</div>

{{-- PELAYANAN DAN PENGAJUAN --}}
<div class="row g-3 mb-4">

    <div class="col-12 col-lg-6">
        <div class="dashboard-panel">
            <h6 class="dashboard-panel-title">
                <i class="bi bi-headset text-primary me-2"></i>
                Permintaan Pelayanan
            </h6>

            <div class="row g-3">
                <div class="col-6 col-md-3">
                    <small class="text-muted">Total</small>
                    <h4 class="fw-bold">{{ number_format($totalPermintaan) }}</h4>
                </div>

                <div class="col-6 col-md-3">
                    <small class="text-muted">Menunggu</small>
                    <h4 class="fw-bold text-warning">
                        {{ number_format($permintaanMenunggu) }}
                    </h4>
                </div>

                <div class="col-6 col-md-3">
                    <small class="text-muted">Diproses</small>
                    <h4 class="fw-bold text-primary">
                        {{ number_format($permintaanDiproses) }}
                    </h4>
                </div>

                <div class="col-6 col-md-3">
                    <small class="text-muted">Selesai</small>
                    <h4 class="fw-bold text-success">
                        {{ number_format($permintaanSelesai) }}
                    </h4>
                </div>
            </div>

            <a href="{{ route('admin.permintaan.index') }}"
                class="dashboard-link">
                Lihat Permintaan
                <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="dashboard-panel">
            <h6 class="dashboard-panel-title">
                <i class="bi bi-pencil-square text-primary me-2"></i>
                Pengajuan Perubahan Data
            </h6>

            <div class="d-flex align-items-center gap-4 flex-wrap">
                <div>
                    <small class="text-muted">Total Pengajuan</small>
                    <h2 class="fw-bold mb-0">
                        {{ number_format($totalPengajuan) }}
                    </h2>
                </div>

                <div class="border-start ps-4">
                    <small class="text-muted">Menunggu Pemeriksaan</small>
                    <h2 class="fw-bold text-warning mb-0">
                        {{ number_format($pengajuanMenunggu) }}
                    </h2>
                </div>
            </div>

            <a href="{{ route('admin.pengajuan.index') }}"
                class="dashboard-link">
                Lihat Pengajuan
                <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>

</div>

{{-- DOKUMEN TERBARU --}}
<div class="dashboard-table">

    <div class="dashboard-table-header d-flex justify-content-between align-items-center">
        <div>
            <h6 class="fw-bold mb-1">Dokumen Terbaru</h6>
            <small class="text-muted">Lima dokumen terakhir yang tercatat.</small>
        </div>
        <i class="bi bi-file-earmark-text fs-4 text-primary"></i>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Sekolah</th>
                    <th>Jenis Dokumen</th>
                    <th>Nomor Dokumen</th>
                    <th>Tanggal Berakhir</th>
                    <th>Status Verifikasi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($dokumenTerbaru as $index => $dokumen)
                @php
                $status = $warnaDokumen[$dokumen->statusverifikasi]
                ?? ['gray', ucfirst($dokumen->statusverifikasi)];
                @endphp

                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="fw-semibold">{{ $dokumen->namasekolah }}</td>
                    <td>{{ $dokumen->namadokumen }}</td>
                    <td>{{ $dokumen->nomordokumen ?: '-' }}</td>
                    <td>
                        {{ $dokumen->tanggalberakhir
                                ? \Carbon\Carbon::parse($dokumen->tanggalberakhir)->locale('id')->translatedFormat('d M Y')
                                : 'Tidak ditentukan' }}
                    </td>
                    <td>
                        <span class="dashboard-badge badge-{{ $status[0] }}">
                            {{ $status[1] }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="dashboard-empty">
                        <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                        Belum ada data dokumen.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- PERMINTAAN TERBARU --}}
<div class="dashboard-table">

    <div class="dashboard-table-header d-flex justify-content-between align-items-center">
        <div>
            <h6 class="fw-bold mb-1">Permintaan Pelayanan Terbaru</h6>
            <small class="text-muted">Lima permintaan pelayanan terakhir.</small>
        </div>
        <i class="bi bi-headset fs-4 text-primary"></i>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nomor Permintaan</th>
                    <th>Nama Sekolah</th>
                    <th>Jenis Pelayanan</th>
                    <th>Prioritas</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($permintaanTerbaru as $index => $permintaan)
                @php
                $prioritas = $warnaPrioritas[$permintaan->prioritas]
                ?? ['gray', ucfirst($permintaan->prioritas)];

                $status = $warnaPermintaan[$permintaan->statuspermintaan]
                ?? ['gray', ucfirst($permintaan->statuspermintaan)];
                @endphp

                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="fw-semibold">{{ $permintaan->nomorpermintaan }}</td>
                    <td>{{ $permintaan->namasekolah }}</td>
                    <td>{{ $permintaan->jenispelayanan }}</td>
                    <td>
                        <span class="dashboard-badge badge-{{ $prioritas[0] }}">
                            {{ $prioritas[1] }}
                        </span>
                    </td>
                    <td>
                        <span class="dashboard-badge badge-{{ $status[0] }}">
                            {{ $status[1] }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="dashboard-empty">
                        <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                        Belum ada permintaan pelayanan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
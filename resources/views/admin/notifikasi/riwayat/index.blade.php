@extends('layouts.appadmin')

@section('title', 'Riwayat Notifikasi')

@section('content')

@php
    $statusLabel = [
        'menunggu' => 'Menunggu',
        'terkirim' => 'Terkirim',
        'gagal' => 'Gagal',
        'dibatalkan' => 'Dibatalkan',
    ];

    $statusWarna = [
        'menunggu' => 'warning',
        'terkirim' => 'success',
        'gagal' => 'danger',
        'dibatalkan' => 'secondary',
    ];
@endphp

<div class="container-fluid py-3">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">
                <i class="bi bi-clock-history text-primary me-2"></i>
                Riwayat Notifikasi
            </h4>
            <p class="text-muted mb-0">
                Pantau seluruh aktivitas pengiriman pengingat masa berlaku dokumen sekolah.
            </p>
        </div>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- RINGKASAN --}}
    <div class="row g-3 mb-4">

        @foreach([
            [
                'label' => 'Total Riwayat',
                'value' => $riwayat->total(),
                'icon' => 'bi-bell',
                'color' => 'primary'
            ],
            [
                'label' => 'Menunggu',
                'value' => $riwayat->getCollection()->where('statuspengiriman', 'menunggu')->count(),
                'icon' => 'bi-hourglass-split',
                'color' => 'warning'
            ],
            [
                'label' => 'Terkirim',
                'value' => $riwayat->getCollection()->where('statuspengiriman', 'terkirim')->count(),
                'icon' => 'bi-check-circle',
                'color' => 'success'
            ],
            [
                'label' => 'Gagal',
                'value' => $riwayat->getCollection()->where('statuspengiriman', 'gagal')->count(),
                'icon' => 'bi-x-circle',
                'color' => 'danger'
            ],
        ] as $item)

            <div class="col-md-3">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted">{{ $item['label'] }}</small>
                                <h3 class="fw-bold text-{{ $item['color'] }} mb-0">
                                    {{ $item['value'] }}
                                </h3>
                            </div>

                            <i class="bi {{ $item['icon'] }} fs-2 text-{{ $item['color'] }}"></i>
                        </div>
                    </div>
                </div>
            </div>

        @endforeach

    </div>

    {{-- FILTER --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">

            <form method="GET" action="{{ route('admin.riwayat-notifikasi.index') }}">

                <div class="row g-2">

                    <div class="col-lg-5">
                        <input
                            type="text"
                            name="cari"
                            class="form-control"
                            placeholder="Cari sekolah, kepala sekolah, nomor tujuan, atau dokumen..."
                            value="{{ request('cari') }}">
                    </div>

                    <div class="col-lg-3">
                        <select name="status" class="form-select">
                            <option value="">Semua Status</option>

                            @foreach($statusLabel as $kode => $label)
                                <option value="{{ $kode }}"
                                    @selected(request('status') === $kode)>
                                    {{ $label }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="col-lg-2">
                        <input
                            type="date"
                            name="tanggal"
                            class="form-control"
                            value="{{ request('tanggal') }}">
                    </div>

                    <div class="col-lg-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-fill">
                            <i class="bi bi-search me-1"></i>
                            Cari
                        </button>

                        <a
                            href="{{ route('admin.riwayat-notifikasi.index') }}"
                            class="btn btn-outline-secondary"
                            title="Reset Filter">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>

                </div>

            </form>

        </div>
    </div>

    {{-- TABEL --}}
    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-header bg-white border-0 p-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h5 class="fw-bold mb-1">Daftar Riwayat Pengiriman</h5>
                    <small class="text-muted">
                        Catatan seluruh notifikasi pengingat masa berlaku dokumen.
                    </small>
                </div>

                <span class="badge bg-primary px-3 py-2">
                    {{ $riwayat->total() }} Data
                </span>
            </div>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="px-4">No.</th>
                            <th>Sekolah</th>
                            <th>Dokumen</th>
                            <th>Aturan Notifikasi</th>
                            <th>Nomor WhatsApp</th>
                            <th>Waktu Pencatatan</th>
                            <th>Status</th>
                            <th class="text-center">Detail</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($riwayat as $item)

                            <tr>

                                <td class="px-4">
                                    {{ $riwayat->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $item->namasekolah ?? '-' }}
                                    </div>
                                    <small class="text-muted">
                                        {{ $item->namakepala ?? 'Kepala sekolah tidak tersedia' }}
                                    </small>
                                </td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $item->nomordokumen ?? '-' }}
                                    </div>
                                </td>

                                <td>
                                    {{ $item->namaaturan ?? '-' }}
                                </td>

                                <td>
                                    {{ $item->nomortujuan ?? '-' }}
                                </td>

                                <td>
                                    {{ $item->createdat
                                        ? \Carbon\Carbon::parse($item->createdat)->format('d/m/Y H:i')
                                        : '-' }}
                                </td>

                                <td>
                                    <span class="badge bg-{{ $statusWarna[$item->statuspengiriman] ?? 'secondary' }}">
                                        {{ $statusLabel[$item->statuspengiriman] ?? $item->statuspengiriman }}
                                    </span>
                                </td>

                                <td class="text-center">
                                    <a
                                        href="{{ route('admin.riwayat-notifikasi.show', $item->idnotifikasi) }}"
                                        class="btn btn-sm btn-outline-primary"
                                        title="Lihat Detail">
                                        <i class="bi bi-eye"></i>
                                        Detail
                                    </a>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <i class="bi bi-bell-slash display-4 text-muted"></i>

                                    <h6 class="fw-bold mt-3">
                                        Belum Ada Riwayat Notifikasi
                                    </h6>

                                    <p class="text-muted mb-0">
                                        Riwayat pengiriman notifikasi belum tersedia.
                                    </p>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

        </div>

        {{-- PAGINATION --}}
        @if($riwayat->hasPages())
            <div class="card-footer bg-white border-0 p-4">
                {{ $riwayat->withQueryString()->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
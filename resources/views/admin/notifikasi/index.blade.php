@extends('layouts.appadmin')

@section('title', 'Notifikasi WhatsApp')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Notifikasi WhatsApp</h4>
            <p class="text-muted mb-0">
                Kelola jadwal dan riwayat pengiriman notifikasi kepada Kepala Sekolah.
            </p>
        </div>

        <form
            action="{{ route('admin.notifikasi.jadwalkan') }}"
            method="POST"
            onsubmit="return confirm('Jadwalkan notifikasi berdasarkan aturan yang aktif?')"
        >
            @csrf
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-calendar-check me-1"></i>
                Jadwalkan Notifikasi
            </button>
        </form>
    </div>

    {{-- PESAN --}}
    @foreach (['success' => 'success', 'error' => 'danger', 'warning' => 'warning'] as $key => $class)
        @if(session($key))
            <div class="alert alert-{{ $class }} alert-dismissible fade show">
                {{ session($key) }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    @endforeach

    {{-- RINGKASAN --}}
    <div class="row g-3 mb-4">

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Menunggu</p>
                            <h3 class="fw-bold mb-0">
                                {{ number_format($ringkasan['menunggu'] ?? 0) }}
                            </h3>
                        </div>
                        <div class="rounded-circle bg-warning-subtle text-warning p-3">
                            <i class="bi bi-clock-history fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Terkirim</p>
                            <h3 class="fw-bold mb-0">
                                {{ number_format($ringkasan['terkirim'] ?? 0) }}
                            </h3>
                        </div>
                        <div class="rounded-circle bg-success-subtle text-success p-3">
                            <i class="bi bi-check-circle fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Gagal</p>
                            <h3 class="fw-bold mb-0">
                                {{ number_format($ringkasan['gagal'] ?? 0) }}
                            </h3>
                        </div>
                        <div class="rounded-circle bg-danger-subtle text-danger p-3">
                            <i class="bi bi-x-circle fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Dibatalkan</p>
                            <h3 class="fw-bold mb-0">
                                {{ number_format($ringkasan['dibatalkan'] ?? 0) }}
                            </h3>
                        </div>
                        <div class="rounded-circle bg-secondary-subtle text-secondary p-3">
                            <i class="bi bi-slash-circle fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- DAFTAR NOTIFIKASI --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="mb-3">
                <h5 class="fw-bold mb-1">Riwayat Pengiriman</h5>
                <p class="text-muted small mb-0">
                    Daftar notifikasi yang dijadwalkan dan dikirim melalui WhatsApp.
                </p>
            </div>

            {{-- FILTER --}}
            <form method="GET" action="{{ url()->current() }}" class="row g-3 mb-4">

                <div class="col-lg-5 col-md-6">
                    <label class="form-label">Pencarian</label>
                    <input
                        type="text"
                        name="cari"
                        class="form-control"
                        placeholder="Nama sekolah, nomor WhatsApp, atau nomor dokumen..."
                        value="{{ request('cari') }}"
                    >
                </div>

                <div class="col-lg-4 col-md-4">
                    <label class="form-label">Status Pengiriman</label>
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="menunggu" @selected(request('status') === 'menunggu')>
                            Menunggu
                        </option>
                        <option value="terkirim" @selected(request('status') === 'terkirim')>
                            Terkirim
                        </option>
                        <option value="gagal" @selected(request('status') === 'gagal')>
                            Gagal
                        </option>
                        <option value="dibatalkan" @selected(request('status') === 'dibatalkan')>
                            Dibatalkan
                        </option>
                    </select>
                </div>

                <div class="col-lg-3 col-md-2 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>

                    <a href="{{ url()->current() }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-clockwise me-1"></i> Reset
                    </a>
                </div>

            </form>

            {{-- TABEL --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Sekolah</th>
                            <th>Kepala Sekolah</th>
                            <th>Nomor Dokumen</th>
                            <th>Nomor Tujuan</th>
                            <th>Waktu Dijadwalkan</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($notifikasi as $item)

                            @php
                                $status = $item->statuspengiriman;

                                $badge = match($status) {
                                    'menunggu' => 'warning',
                                    'terkirim' => 'success',
                                    'gagal' => 'danger',
                                    'dibatalkan' => 'secondary',
                                    default => 'info',
                                };

                                $labelStatus = match($status) {
                                    'menunggu' => 'Menunggu',
                                    'terkirim' => 'Terkirim',
                                    'gagal' => 'Gagal',
                                    'dibatalkan' => 'Dibatalkan',
                                    default => ucfirst($status ?? '-'),
                                };
                            @endphp

                            <tr>
                                <td>
                                    {{ $notifikasi->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $item->namasekolah ?? '-' }}
                                    </div>
                                </td>

                                <td>
                                    {{ $item->namakepala ?? '-' }}
                                </td>

                                <td>
                                    {{ $item->nomordokumen ?? '-' }}
                                </td>

                                <td>
                                    {{ $item->nomortujuan ?? '-' }}
                                </td>

                                <td>
                                    {{ $item->waktudijadwalkan
                                        ? \Carbon\Carbon::parse($item->waktudijadwalkan)->format('d-m-Y H:i')
                                        : '-' }}
                                </td>

                                <td>
                                    <span class="badge bg-{{ $badge }}">
                                        {{ $labelStatus }}
                                    </span>

                                    @if($status === 'gagal' && $item->pesanerror)
                                        <div class="small text-danger mt-1">
                                            {{ $item->pesanerror }}
                                        </div>
                                    @endif
                                </td>

                                <td class="text-center">
                                    @if($status === 'menunggu')
                                        <form
                                            action="{{ route('admin.notifikasi.kirim', $item->idnotifikasi) }}"
                                            method="POST"
                                            onsubmit="return confirm('Kirim notifikasi WhatsApp ini sekarang?')"
                                        >
                                            @csrf

                                            <button type="submit" class="btn btn-sm btn-success">
                                                <i class="bi bi-whatsapp me-1"></i>
                                                Kirim
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <i class="bi bi-bell-slash fs-1 text-muted"></i>
                                    <p class="text-muted mt-2 mb-0">
                                        Belum ada riwayat notifikasi.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="mt-3">
                {{ $notifikasi->links() }}
            </div>

        </div>
    </div>

</div>
@endsection

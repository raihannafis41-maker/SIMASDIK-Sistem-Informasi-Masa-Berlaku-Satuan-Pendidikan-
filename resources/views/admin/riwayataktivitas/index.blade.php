@extends('layouts.appadmin')

@section('title', 'Riwayat Aktivitas')

@section('content')

@php
    $aktivitasWarna = [
        'tambah' => 'success',
        'simpan' => 'success',
        'buat' => 'success',
        'ubah' => 'warning',
        'update' => 'warning',
        'hapus' => 'danger',
        'delete' => 'danger',
        'verifikasi' => 'primary',
        'login' => 'info',
        'logout' => 'secondary',
    ];
@endphp

<div class="container-fluid py-3">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">
                <i class="bi bi-clock-history text-primary me-2"></i>
                Riwayat Aktivitas
            </h4>

            <p class="text-muted mb-0">
                Pantau catatan aktivitas pengguna dalam aplikasi SIMASDIK.
            </p>
        </div>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}

            <button type="button"
                class="btn-close"
                data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}

            <button type="button"
                class="btn-close"
                data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- RINGKASAN --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted">Total Aktivitas</small>
                            <h3 class="fw-bold text-primary mb-0">
                                {{ $riwayat->total() }}
                            </h3>
                        </div>
                        <i class="bi bi-journal-text fs-2 text-primary"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted">Aktivitas Halaman Ini</small>
                            <h3 class="fw-bold text-success mb-0">
                                {{ $riwayat->count() }}
                            </h3>
                        </div>
                        <i class="bi bi-list-check fs-2 text-success"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted">Halaman</small>
                            <h3 class="fw-bold text-info mb-0">
                                {{ $riwayat->currentPage() }}
                            </h3>
                        </div>
                        <i class="bi bi-file-earmark-text fs-2 text-info"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- FILTER --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">

            <form method="GET"
                action="{{ route('admin.riwayat-aktivitas.index') }}">

                <div class="row g-3">

                    <div class="col-lg-4">
                        <label class="form-label fw-semibold">
                            Pencarian
                        </label>

                        <input
                            type="text"
                            name="cari"
                            class="form-control"
                            placeholder="Cari aktivitas, modul, ID, atau pengguna..."
                            value="{{ request('cari') }}">
                    </div>

                    <div class="col-lg-3">
                        <label class="form-label fw-semibold">
                            Tanggal Mulai
                        </label>

                        <input
                            type="date"
                            name="tanggalmulai"
                            class="form-control"
                            value="{{ request('tanggalmulai') }}">
                    </div>

                    <div class="col-lg-3">
                        <label class="form-label fw-semibold">
                            Tanggal Akhir
                        </label>

                        <input
                            type="date"
                            name="tanggalakhir"
                            class="form-control"
                            value="{{ request('tanggalakhir') }}">
                    </div>

                    <div class="col-lg-2 d-flex align-items-end gap-2">
                        <button type="submit"
                            class="btn btn-primary flex-fill">
                            <i class="bi bi-search me-1"></i>
                            Cari
                        </button>

                        <a href="{{ route('admin.riwayat-aktivitas.index') }}"
                            class="btn btn-outline-secondary"
                            title="Reset Filter">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>

                </div>

            </form>

        </div>
    </div>

    {{-- DAFTAR AKTIVITAS --}}
    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-header bg-white border-0 p-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                <div>
                    <h5 class="fw-bold mb-1">
                        Catatan Aktivitas Pengguna
                    </h5>

                    <small class="text-muted">
                        Daftar aktivitas yang tercatat dalam sistem.
                    </small>
                </div>

                <span class="badge bg-primary px-3 py-2">
                    {{ $riwayat->total() }} Aktivitas
                </span>

            </div>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="px-4">No.</th>
                            <th>Pengguna</th>
                            <th>Aktivitas</th>
                            <th>Modul</th>
                            <th>ID Referensi</th>
                            <th>Alamat IP</th>
                            <th>Waktu</th>
                            <th class="text-center">Detail</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($riwayat as $item)

                            @php
                                $teksAktivitas = strtolower($item->aktivitas ?? '');
                                $warna = 'secondary';

                                foreach ($aktivitasWarna as $kata => $kelas) {
                                    if (str_contains($teksAktivitas, $kata)) {
                                        $warna = $kelas;
                                        break;
                                    }
                                }
                            @endphp

                            <tr>

                                <td class="px-4">
                                    {{ $riwayat->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $item->user->nama ?? 'Pengguna tidak tersedia' }}
                                    </div>

                                    <small class="text-muted">
                                        {{ $item->user->role ?? '-' }}
                                    </small>
                                </td>

                                <td>
                                    <span class="badge bg-{{ $warna }}">
                                        {{ $item->aktivitas ?? '-' }}
                                    </span>
                                </td>

                                <td>
                                    {{ $item->tabelreferensi
                                        ? ucfirst(str_replace('_', ' ', $item->tabelreferensi))
                                        : '-' }}
                                </td>

                                <td>
                                    {{ $item->idreferensi ?? '-' }}
                                </td>

                                <td>
                                    <small class="text-muted">
                                        {{ $item->ipaddress ?? '-' }}
                                    </small>
                                </td>

                                <td>
                                    {{ $item->createdat
                                        ? \Carbon\Carbon::parse($item->createdat)->format('d/m/Y H:i:s')
                                        : '-' }}
                                </td>

                                <td class="text-center">
                                    <a
                                        href="{{ route('admin.riwayat-aktivitas.show', $item->idaktivitas) }}"
                                        class="btn btn-sm btn-outline-primary"
                                        title="Detail Aktivitas">
                                        <i class="bi bi-eye"></i>
                                        Detail
                                    </a>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="text-center py-5">

                                    <i class="bi bi-journal-x display-4 text-muted"></i>

                                    <h6 class="fw-bold mt-3">
                                        Belum Ada Riwayat Aktivitas
                                    </h6>

                                    <p class="text-muted mb-0">
                                        Belum terdapat aktivitas yang tercatat dalam sistem.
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

    {{-- INFORMASI --}}
    <div class="alert alert-info border-0 rounded-4 mt-4">
        <div class="d-flex gap-2">

            <i class="bi bi-shield-check fs-5"></i>

            <div>
                <strong>Informasi Keamanan</strong>

                <p class="small mb-0">
                    Riwayat aktivitas digunakan sebagai catatan audit untuk membantu
                    administrator memantau perubahan dan tindakan pengguna.
                    Data riwayat aktivitas sebaiknya tidak dapat diubah atau dihapus
                    melalui halaman ini.
                </p>
            </div>

        </div>
    </div>

</div>

@endsection
@extends('layouts.appadmin')

@section('title', 'Verifikasi Dokumen')

@section('content')
<div class="container-fluid py-3">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">
                <i class="bi bi-clipboard-check text-primary me-2"></i>
                Verifikasi Dokumen
            </h4>
            <p class="text-muted mb-0">
                Periksa dan tentukan hasil verifikasi dokumen sekolah.
            </p>
        </div>

        <a href="{{ route('admin.dokumen.index') }}"
            class="btn btn-outline-secondary">
            <i class="bi bi-folder2-open me-1"></i>
            Semua Dokumen
        </a>
    </div>

    {{-- NOTIFIKASI --}}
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

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted">Menunggu Verifikasi</small>
                            <h3 class="fw-bold text-warning mb-0">
                                {{ $dokumen->total() }}
                            </h3>
                        </div>
                        <i class="bi bi-hourglass-split fs-2 text-warning"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted">Halaman Saat Ini</small>
                            <h3 class="fw-bold text-primary mb-0">
                                {{ $dokumen->currentPage() }}
                            </h3>
                        </div>
                        <i class="bi bi-file-earmark-text fs-2 text-primary"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted">Total Halaman</small>
                            <h3 class="fw-bold text-success mb-0">
                                {{ $dokumen->lastPage() }}
                            </h3>
                        </div>
                        <i class="bi bi-layers fs-2 text-success"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- FILTER PENCARIAN --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">

            <form method="GET"
                action="{{ route('admin.dokumen.verifikasi.index') }}">

                <div class="row g-2">

                    <div class="col-md-8">
                        <input
                            type="text"
                            name="cari"
                            class="form-control"
                            placeholder="Cari nama sekolah, NPSN, atau nomor dokumen..."
                            value="{{ request('cari') }}">
                    </div>

                    <div class="col-md-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-fill">
                            <i class="bi bi-search me-1"></i>
                            Cari
                        </button>

                        <a href="{{ route('admin.dokumen.verifikasi.index') }}"
                            class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>

                </div>

            </form>

        </div>
    </div>

    {{-- TABEL VERIFIKASI --}}
    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-header bg-white border-0 p-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h5 class="fw-bold mb-1">Daftar Dokumen Menunggu Verifikasi</h5>
                    <small class="text-muted">
                        Dokumen yang belum mendapatkan keputusan Admin.
                    </small>
                </div>

                <span class="badge bg-warning text-dark px-3 py-2">
                    {{ $dokumen->total() }} Dokumen
                </span>
            </div>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="px-4">No.</th>
                            <th>Nama Sekolah</th>
                            <th>Jenis Dokumen</th>
                            <th>Nomor Dokumen</th>
                            <th>Tanggal Terbit</th>
                            <th>Tanggal Berakhir</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($dokumen as $item)

                        <tr>

                            <td class="px-4">
                                {{ $dokumen->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <div class="fw-semibold">
                                    {{ $item->namasekolah }}
                                </div>

                                <small class="text-muted">
                                    NPSN: {{ $item->npsn ?: '-' }}
                                </small>
                            </td>

                            <td>
                                {{ $item->namadokumen }}
                            </td>

                            <td>
                                {{ $item->nomordokumen }}
                            </td>

                            <td>
                                {{ $item->tanggalterbit
                                        ? \Carbon\Carbon::parse($item->tanggalterbit)->format('d/m/Y')
                                        : '-' }}
                            </td>

                            <td>
                                {{ $item->tanggalberakhir
                                        ? \Carbon\Carbon::parse($item->tanggalberakhir)->format('d/m/Y')
                                        : 'Tidak terbatas' }}
                            </td>

                            <td>
                                <span class="badge bg-warning text-dark">
                                    <i class="bi bi-clock me-1"></i>
                                    Menunggu
                                </span>
                            </td>

                            <td class="text-center">
                                <a href="{{ route('admin.dokumen.verifikasi.show', $item->iddokumen) }}"
                                    class="btn btn-sm btn-primary">
                                    <i class="bi bi-eye me-1"></i>
                                    Periksa
                                </a>
                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="8" class="text-center py-5">

                                <i class="bi bi-clipboard-check display-4 text-success"></i>

                                <h6 class="fw-bold mt-3">
                                    Tidak Ada Dokumen Menunggu Verifikasi
                                </h6>

                                <p class="text-muted mb-0">
                                    Saat ini belum ada dokumen yang perlu diperiksa.
                                </p>

                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        @if($dokumen->hasPages())
        <div class="card-footer bg-white border-0 p-4">
            {{ $dokumen->links() }}
        </div>
        @endif

    </div>

</div>
@endsection
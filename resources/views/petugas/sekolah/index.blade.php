
@extends('layouts.appetugas')

@section('title', 'Data Sekolah')
@section('page-heading', 'Data Sekolah')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Data Sekolah</h4>
            <p class="text-muted mb-0">
                Kelola dan periksa data satuan pendidikan.
            </p>
        </div>

        <a href="{{ route('petugas.sekolah.create') }}" class="btn btn-success">
            <i class="bi bi-plus-circle me-1"></i>
            Tambah Sekolah
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- RINGKASAN --}}
    <div class="row g-3 mb-4">

        <div class="col-12 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-3 p-3 bg-success bg-opacity-10 text-success">
                        <i class="bi bi-buildings fs-3"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Total Data Sekolah</div>
                        <h4 class="fw-bold mb-0">{{ $sekolah->total() }}</h4>
                        <small class="text-muted">
                            Total data sesuai pencarian dan filter
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-3 p-3 bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-hourglass-split fs-3"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Belum Diverifikasi</div>
                        <h4 class="fw-bold mb-0">
                            {{ $sekolah->getCollection()->where('statuspendataan', 'belum_diverifikasi')->count() }}
                        </h4>
                        <small class="text-muted">
                            Pada halaman yang sedang ditampilkan
                        </small>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- PENCARIAN DAN FILTER --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-funnel text-success me-2"></i>
                Pencarian dan Filter
            </h6>
        </div>

        <div class="card-body">
            <form action="{{ route('petugas.sekolah.index') }}" method="GET">
                <div class="row g-3 align-items-end">

                    <div class="col-12 col-md-6">
                        <label for="cari" class="form-label fw-semibold">
                            Cari Sekolah
                        </label>
                        <input
                            type="text"
                            name="cari"
                            id="cari"
                            class="form-control"
                            value="{{ request('cari') }}"
                            placeholder="Masukkan nama sekolah atau NPSN...">
                    </div>

                    <div class="col-12 col-md-4">
                        <label for="statuspendataan" class="form-label fw-semibold">
                            Status Pendataan
                        </label>
                        <select name="statuspendataan" id="statuspendataan" class="form-select">

                            <option value="">Semua Status</option>

                            <option value="belum_diverifikasi"
                                @selected(request('statuspendataan') === 'belum_diverifikasi')>
                                Belum Diverifikasi
                            </option>

                            <option value="terverifikasi"
                                @selected(request('statuspendataan') === 'terverifikasi')>
                                Terverifikasi
                            </option>

                            <option value="perlu_perbaikan"
                                @selected(request('statuspendataan') === 'perlu_perbaikan')>
                                Perlu Perbaikan
                            </option>

                        </select>
                    </div>

                    <div class="col-12 col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-success flex-grow-1">
                            <i class="bi bi-search me-1"></i>
                            Cari
                        </button>

                        <a href="{{ route('petugas.sekolah.index') }}"
                            class="btn btn-outline-secondary"
                            title="Reset pencarian">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- TABEL DATA SEKOLAH --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-table text-success me-2"></i>
                    Daftar Sekolah
                </h6>

                <span class="text-muted small">
                    Menampilkan {{ $sekolah->count() }} dari {{ $sekolah->total() }} data
                </span>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">No.</th>
                            <th>NPSN</th>
                            <th>Nama Sekolah</th>
                            <th>Jenis Sekolah</th>
                            <th>Wilayah</th>
                            <th>Status Pendataan</th>
                            <th>Status Lokasi</th>
                            <th>Status Operasional</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($sekolah as $item)
                            <tr>

                                <td class="ps-3">
                                    {{ $sekolah->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    {{ $item->npsn ?: '-' }}
                                </td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $item->namasekolah }}
                                    </div>
                                    <small class="text-muted">
                                        {{ ucfirst($item->statussekolah ?? '-') }}
                                    </small>
                                </td>

                                <td>
                                    {{ $item->namajenis ?? '-' }}
                                </td>

                                <td>
                                    <div>{{ $item->namadesa ?? '-' }}</div>
                                    <small class="text-muted">
                                        {{ $item->namakecamatan ?? '-' }}
                                    </small>
                                </td>

                                {{-- STATUS PENDATAAN --}}
                                <td>
                                    @if ($item->statuspendataan === 'terverifikasi')
                                        <span class="badge bg-success">
                                            Terverifikasi
                                        </span>
                                    @elseif ($item->statuspendataan === 'perlu_perbaikan')
                                        <span class="badge bg-warning text-dark">
                                            Perlu Perbaikan
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            Belum Diverifikasi
                                        </span>
                                    @endif
                                </td>

                                {{-- STATUS LOKASI --}}
                                <td>
                                    @if ($item->statuslokasi === 'terverifikasi')
                                        <span class="badge bg-success">
                                            <i class="bi bi-geo-alt-fill me-1"></i>
                                            Terverifikasi
                                        </span>
                                    @elseif ($item->statuslokasi === 'belum_diverifikasi')
                                        <span class="badge bg-warning text-dark">
                                            <i class="bi bi-geo-alt me-1"></i>
                                            Belum Diverifikasi
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            Belum Ada Lokasi
                                        </span>
                                    @endif
                                </td>

                                {{-- STATUS OPERASIONAL --}}
                                <td>
                                    @if ($item->statusoperasional === 'aktif')
                                        <span class="badge bg-success">
                                            Aktif
                                        </span>
                                    @elseif ($item->statusoperasional === 'tutup_sementara')
                                        <span class="badge bg-warning text-dark">
                                            Tutup Sementara
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            Tutup Permanen
                                        </span>
                                    @endif
                                </td>

                                {{-- AKSI --}}
                                <td>
                                    <div class="d-flex justify-content-center flex-wrap gap-1">

                                        <a href="{{ route('petugas.sekolah.show', $item->idsekolah) }}"
                                            class="btn btn-sm btn-outline-primary"
                                            title="Lihat detail">
                                            <i class="bi bi-eye me-1"></i>
                                            Detail
                                        </a>

                                        <a href="{{ route('petugas.sekolah.edit', $item->idsekolah) }}"
                                            class="btn btn-sm btn-outline-warning"
                                            title="Edit data sekolah">
                                            <i class="bi bi-pencil-square me-1"></i>
                                            Edit
                                        </a>

                                    </div>
                                </td>

                            </tr>

                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5">
                                    <i class="bi bi-inbox fs-1 text-muted"></i>

                                    <h6 class="fw-bold mt-3">
                                        Data Sekolah Tidak Ditemukan
                                    </h6>

                                    <p class="text-muted mb-3">
                                        Belum ada data sekolah yang sesuai dengan pencarian atau filter.
                                    </p>

                                    <a href="{{ route('petugas.sekolah.create') }}"
                                        class="btn btn-success btn-sm">
                                        <i class="bi bi-plus-circle me-1"></i>
                                        Tambah Sekolah
                                    </a>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>
        </div>

        {{-- PAGINATION --}}
        @if ($sekolah->hasPages())
            <div class="card-footer bg-white">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">

                    <small class="text-muted">
                        Halaman {{ $sekolah->currentPage() }}
                        dari {{ $sekolah->lastPage() }}
                    </small>

                    {{ $sekolah->withQueryString()->links() }}

                </div>
            </div>
        @endif

    </div>

</div>
@endsection

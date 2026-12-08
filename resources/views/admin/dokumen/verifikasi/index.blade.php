 @extends('layouts.appadmin')

@section('title', 'Verifikasi Dokumen')

@section('content')
<div class="container-fluid py-3">

    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Verifikasi Dokumen</h4>
            <p class="text-muted mb-0">
                Periksa dan verifikasi dokumen milik satuan pendidikan.
            </p>
        </div>

        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-warning-subtle text-warning-emphasis px-3 py-2">
                <i class="bi bi-hourglass-split me-1"></i>
                Menunggu Verifikasi
            </span>
        </div>
    </div>

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Informasi --}}
    <div class="alert alert-info border-0 shadow-sm mb-4">
        <i class="bi bi-info-circle-fill me-2"></i>
        Secara default, halaman ini menampilkan dokumen yang masih menunggu verifikasi.
        Pilih filter status untuk melihat dokumen dengan status lainnya.
    </div>

    {{-- Pencarian dan Filter --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('admin.dokumen.verifikasi.index') }}" method="GET">
                <div class="row g-3 align-items-end">

                    <div class="col-md-6">
                        <label for="cari" class="form-label fw-semibold">
                            Cari Dokumen
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">
                                <i class="bi bi-search"></i>
                            </span>
                            <input
                                type="text"
                                name="cari"
                                id="cari"
                                class="form-control"
                                placeholder="Nama sekolah, nomor dokumen, atau jenis dokumen..."
                                value="{{ request('cari') }}"
                            >
                        </div>
                    </div>

                    <div class="col-md-3">
                        <label for="statusverifikasi" class="form-label fw-semibold">
                            Status Verifikasi
                        </label>
                        <select
                            name="statusverifikasi"
                            id="statusverifikasi"
                            class="form-select"
                        >
                            <option value="">Menunggu Verifikasi</option>
                            <option value="menunggu" @selected(request('statusverifikasi') === 'menunggu')>
                                Menunggu
                            </option>
                            <option value="terverifikasi" @selected(request('statusverifikasi') === 'terverifikasi')>
                                Terverifikasi
                            </option>
                            <option value="ditolak" @selected(request('statusverifikasi') === 'ditolak')>
                                Ditolak
                            </option>
                            <option value="perlu_perbaikan" @selected(request('statusverifikasi') === 'perlu_perbaikan')>
                                Perlu Perbaikan
                            </option>
                        </select>
                    </div>

                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1">
                            <i class="bi bi-search me-1"></i>
                            Cari
                        </button>

                        <a
                            href="{{ route('admin.dokumen.verifikasi.index') }}"
                            class="btn btn-outline-secondary"
                            title="Reset pencarian"
                        >
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Dokumen --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 py-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-file-earmark-check text-primary me-2"></i>
                    Daftar Dokumen
                </h5>

                <span class="text-muted small">
                    Total: {{ $dokumen->total() }} dokumen
                </span>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" style="width: 65px;">No.</th>
                            <th>Satuan Pendidikan</th>
                            <th>Jenis Dokumen</th>
                            <th>Nomor Dokumen</th>
                            <th class="text-center">Status Verifikasi</th>
                            <th class="text-center" style="width: 120px;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($dokumen as $item)
                            <tr>
                                <td class="text-center">
                                    {{ $dokumen->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <div class="fw-semibold text-dark">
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
                                    {{ $item->nomordokumen ?: '-' }}
                                </td>

                                <td class="text-center">
                                    @if ($item->statusverifikasi === 'menunggu')
                                        <span class="badge bg-warning-subtle text-warning-emphasis">
                                            <i class="bi bi-hourglass-split me-1"></i>
                                            Menunggu
                                        </span>
                                    @elseif ($item->statusverifikasi === 'terverifikasi')
                                        <span class="badge bg-success-subtle text-success">
                                            <i class="bi bi-check-circle me-1"></i>
                                            Terverifikasi
                                        </span>
                                    @elseif ($item->statusverifikasi === 'ditolak')
                                        <span class="badge bg-danger-subtle text-danger">
                                            <i class="bi bi-x-circle me-1"></i>
                                            Ditolak
                                        </span>
                                    @elseif ($item->statusverifikasi === 'perlu_perbaikan')
                                        <span class="badge bg-info-subtle text-info-emphasis">
                                            <i class="bi bi-arrow-repeat me-1"></i>
                                            Perlu Perbaikan
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            {{ $item->statusverifikasi ?? '-' }}
                                        </span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <a
                                        href="{{ route('admin.dokumen.verifikasi.show', $item->iddokumen) }}"
                                        class="btn btn-sm btn-outline-primary"
                                        title="Lihat detail dokumen"
                                    >
                                        <i class="bi bi-eye me-1"></i>
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="bi bi-folder2-open display-5 d-block mb-3"></i>
                                        <h6 class="fw-semibold">Dokumen tidak ditemukan</h6>
                                        <p class="small mb-0">
                                            Belum ada dokumen yang sesuai dengan pencarian atau filter.
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pagination --}}
        @if ($dokumen->hasPages())
            <div class="card-footer bg-white border-0 py-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <small class="text-muted">
                        Menampilkan {{ $dokumen->firstItem() ?? 0 }}
                        sampai {{ $dokumen->lastItem() ?? 0 }}
                        dari {{ $dokumen->total() }} dokumen
                    </small>

                    {{ $dokumen->links() }}
                </div>
            </div>
        @endif
    </div>

</div>
@endsection
@extends('layouts.appetugas')

@section('title', 'Riwayat Pelayanan')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Riwayat Pelayanan</h4>
        <p class="text-muted mb-0">
            Lihat seluruh riwayat tugas pelayanan yang pernah kamu tangani.
        </p>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- FILTER DAN PENCARIAN --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('petugas.riwayat-pelayanan.index') }}"
                  method="GET">

                <div class="row g-3 align-items-end">

                    <div class="col-md-6">
                        <label for="cari" class="form-label fw-semibold">
                            Cari Riwayat
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-white">
                                <i class="bi bi-search"></i>
                            </span>
                            <input
                                type="text"
                                name="cari"
                                id="cari"
                                class="form-control"
                                placeholder="Nomor permintaan, sekolah, atau NPSN..."
                                value="{{ request('cari') }}"
                            >
                        </div>
                    </div>

                    <div class="col-md-3">
                        <label for="status" class="form-label fw-semibold">
                            Status Pelayanan
                        </label>
                        <select name="status" id="status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="aktif" @selected(request('status') === 'aktif')>
                                Aktif
                            </option>
                            <option value="dilepaskan" @selected(request('status') === 'dilepaskan')>
                                Dilepaskan
                            </option>
                            <option value="selesai" @selected(request('status') === 'selesai')>
                                Selesai
                            </option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-success flex-fill">
                                <i class="bi bi-search me-1"></i>
                                Cari
                            </button>

                            <a href="{{ route('petugas.riwayat-pelayanan.index') }}"
                               class="btn btn-outline-secondary"
                               title="Reset filter">
                                <i class="bi bi-arrow-counterclockwise"></i>
                            </a>
                        </div>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- TABEL RIWAYAT --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-clock-history me-2 text-success"></i>
                    Daftar Riwayat Pelayanan
                </h6>

                <span class="badge bg-light text-dark border">
                    {{ $riwayat->total() }} Riwayat
                </span>
            </div>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">No.</th>
                            <th>Nomor Permintaan</th>
                            <th>Sekolah</th>
                            <th>Jenis Pelayanan</th>
                            <th>Prioritas</th>
                            <th>Status Pelayanan</th>
                            <th>Waktu Diambil</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($riwayat as $item)
                            <tr>
                                <td class="ps-3">
                                    {{ $riwayat->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <span class="fw-semibold">
                                        {{ $item->nomorpermintaan }}
                                    </span>
                                    <div class="small text-muted">
                                        {{ $item->judul }}
                                    </div>
                                </td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $item->namasekolah }}
                                    </div>
                                    <div class="small text-muted">
                                        NPSN: {{ $item->npsn ?: '-' }}
                                    </div>
                                </td>

                                <td>
                                    {{ $item->jenispelayanan }}
                                </td>

                                <td>
                                    @php
                                        $warnaPrioritas = [
                                            'rendah' => 'secondary',
                                            'normal' => 'info',
                                            'tinggi' => 'warning',
                                            'mendesak' => 'danger',
                                        ];
                                    @endphp

                                    <span class="badge bg-{{ $warnaPrioritas[$item->prioritas] ?? 'secondary' }}">
                                        {{ ucfirst($item->prioritas) }}
                                    </span>
                                </td>

                                <td>
                                    @if($item->statuspelayanan === 'aktif')
                                        <span class="badge bg-primary">
                                            Aktif
                                        </span>
                                    @elseif($item->statuspelayanan === 'dilepaskan')
                                        <span class="badge bg-warning text-dark">
                                            Dilepaskan
                                        </span>
                                    @elseif($item->statuspelayanan === 'selesai')
                                        <span class="badge bg-success">
                                            Selesai
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            {{ ucfirst($item->statuspelayanan) }}
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    {{ $item->diambilpada
                                        ? \Carbon\Carbon::parse($item->diambilpada)->format('d-m-Y H:i')
                                        : '-' }}
                                </td>

                                <td class="text-center">
                                    <a href="{{ route('petugas.riwayat-pelayanan.show', $item->idpelayanan) }}"
                                       class="btn btn-sm btn-outline-success">
                                        <i class="bi bi-eye me-1"></i>
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <i class="bi bi-clock-history fs-1 text-muted"></i>
                                    <h6 class="fw-semibold mt-3">
                                        Belum Ada Riwayat Pelayanan
                                    </h6>
                                    <p class="text-muted mb-0">
                                        Riwayat tugas pelayanan akan muncul setelah kamu mengambil tugas.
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
            <div class="card-footer bg-white">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <small class="text-muted">
                        Menampilkan {{ $riwayat->firstItem() ?? 0 }}
                        sampai {{ $riwayat->lastItem() ?? 0 }}
                        dari {{ $riwayat->total() }} data
                    </small>

                    {{ $riwayat->links() }}
                </div>
            </div>
        @endif

    </div>

</div>
@endsection
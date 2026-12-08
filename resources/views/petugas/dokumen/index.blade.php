 
@extends('layouts.appetugas')

@section('title', 'Dokumen Sekolah')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Dokumen Sekolah</h4>
            <p class="text-muted mb-0">
                Lihat dan unggah dokumen izin operasional serta akreditasi sekolah.
            </p>
        </div>

        <a href="{{ route('petugas.dokumen.create') }}" class="btn btn-success">
            <i class="bi bi-cloud-arrow-up me-1"></i>
            Unggah Dokumen
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- FILTER --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('petugas.dokumen.index') }}" method="GET">
                <div class="row g-3 align-items-end">

                    <div class="col-md-6">
                        <label for="cari" class="form-label fw-semibold">
                            Cari Dokumen
                        </label>
                        <input
                            type="text"
                            name="cari"
                            id="cari"
                            class="form-control"
                            placeholder="Nama sekolah, NPSN, nomor dokumen..."
                            value="{{ request('cari') }}"
                        >
                    </div>

                    <div class="col-md-4">
                        <label for="statusverifikasi" class="form-label fw-semibold">
                            Status Verifikasi
                        </label>
                        <select name="statusverifikasi" id="statusverifikasi" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="menunggu" {{ request('statusverifikasi') === 'menunggu' ? 'selected' : '' }}>
                                Menunggu Verifikasi
                            </option>
                            <option value="terverifikasi" {{ request('statusverifikasi') === 'terverifikasi' ? 'selected' : '' }}>
                                Terverifikasi
                            </option>
                            <option value="ditolak" {{ request('statusverifikasi') === 'ditolak' ? 'selected' : '' }}>
                                Ditolak
                            </option>
                            <option value="perlu_perbaikan" {{ request('statusverifikasi') === 'perlu_perbaikan' ? 'selected' : '' }}>
                                Perlu Perbaikan
                            </option>
                        </select>
                    </div>

                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-success flex-fill">
                            <i class="bi bi-search me-1"></i> Cari
                        </button>

                        <a href="{{ route('petugas.dokumen.index') }}"
                           class="btn btn-outline-secondary"
                           title="Reset pencarian">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- DAFTAR DOKUMEN --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0">Daftar Dokumen Sekolah</h6>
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
                            <th class="px-3">No.</th>
                            <th>Sekolah</th>
                            <th>Jenis Dokumen</th>
                            <th>Nomor Dokumen</th>
                            <th>Masa Berlaku</th>
                            <th>Verifikasi</th>
                            <th>Status Dokumen</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($dokumen as $item)
                            @php
                                $statusVerifikasi = [
                                    'menunggu' => ['Menunggu', 'warning'],
                                    'terverifikasi' => ['Terverifikasi', 'success'],
                                    'ditolak' => ['Ditolak', 'danger'],
                                    'perlu_perbaikan' => ['Perlu Perbaikan', 'info'],
                                ];

                                $status = $statusVerifikasi[$item->statusverifikasi]
                                    ?? [
                                        ucfirst(str_replace('_', ' ', $item->statusverifikasi)),
                                        'secondary'
                                    ];

                                $statusDokumen = $item->statusdokumen === 'aktif'
                                    ? ['Aktif', 'success']
                                    : (
                                        $item->statusdokumen === 'digantikan'
                                            ? ['Digantikan', 'secondary']
                                            : [
                                                ucfirst(str_replace('_', ' ', $item->statusdokumen)),
                                                'secondary'
                                            ]
                                    );
                            @endphp

                            <tr>
                                <td class="px-3">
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

                                <td>{{ $item->namadokumen }}</td>

                                <td>{{ $item->nomordokumen }}</td>

                                <td>
                                    <div>
                                        <small class="text-muted">Mulai:</small>
                                        {{ $item->mulaiberlaku
                                            ? \Carbon\Carbon::parse($item->mulaiberlaku)->format('d-m-Y')
                                            : '-' }}
                                    </div>

                                    <div>
                                        <small class="text-muted">Berakhir:</small>
                                        {{ $item->tanggalberakhir
                                            ? \Carbon\Carbon::parse($item->tanggalberakhir)->format('d-m-Y')
                                            : 'Tidak dibatasi' }}
                                    </div>
                                </td>

                                <td>
                                    <span class="badge bg-{{ $status[1] }}">
                                        {{ $status[0] }}
                                    </span>
                                </td>

                                <td>
                                    <span class="badge bg-{{ $statusDokumen[1] }}">
                                        {{ $statusDokumen[0] }}
                                    </span>
                                </td>

                                <td class="text-center">
                                    <a
                                        href="{{ route('petugas.dokumen.download', $item->iddokumen) }}"
                                        class="btn btn-sm btn-outline-success"
                                        title="Unduh dokumen"
                                    >
                                        <i class="bi bi-download me-1"></i>
                                        Unduh
                                    </a>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <i class="bi bi-folder2-open fs-1 text-muted"></i>
                                    <p class="fw-semibold mt-2 mb-1">
                                        Belum Ada Dokumen
                                    </p>
                                    <p class="text-muted small mb-0">
                                        Silakan unggah dokumen sekolah melalui tombol Unggah Dokumen.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- PAGINATION --}}
        @if ($dokumen->hasPages())
            <div class="card-footer bg-white">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <small class="text-muted">
                        Menampilkan {{ $dokumen->firstItem() }}–{{ $dokumen->lastItem() }}
                        dari {{ $dokumen->total() }} dokumen
                    </small>

                    {{ $dokumen->links() }}
                </div>
            </div>
        @endif
    </div>

</div>
@endsection
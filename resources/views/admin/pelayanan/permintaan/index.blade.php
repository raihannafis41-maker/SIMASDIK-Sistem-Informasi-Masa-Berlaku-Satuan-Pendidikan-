@extends('layouts.appadmin')

@section('title', 'Permintaan Pelayanan')

@section('content')
<div class="container-fluid">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Permintaan Pelayanan</h4>
            <p class="text-muted mb-0">
                Kelola permintaan pelayanan satuan pendidikan.
            </p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form method="GET" action="{{ url()->current() }}" class="row g-3 mb-4">

                <div class="col-md-5">
                    <label class="form-label">Pencarian</label>
                    <input
                        type="text"
                        name="cari"
                        class="form-control"
                        placeholder="Cari nama sekolah..."
                        value="{{ request('cari') }}"
                    >
                </div>

                <div class="col-md-4">
                    <label class="form-label">Status Permintaan</label>
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="menunggu" @selected(request('status') === 'menunggu')>
                            Menunggu
                        </option>
                        <option value="diproses" @selected(request('status') === 'diproses')>
                            Diproses
                        </option>
                        <option value="selesai" @selected(request('status') === 'selesai')>
                            Selesai
                        </option>
                        <option value="ditolak" @selected(request('status') === 'ditolak')>
                            Ditolak
                        </option>
                    </select>
                </div>

                <div class="col-md-3 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>

                    <a href="{{ url()->current() }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-clockwise me-1"></i> Reset
                    </a>
                </div>

            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Sekolah</th>
                            <th>Jenis Pelayanan</th>
                            <th>Tanggal Permintaan</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($permintaan as $item)
                            <tr>
                                <td>
                                    {{ $permintaan->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $item->namasekolah ?? '-' }}
                                    </div>
                                    <small class="text-muted">
                                        NPSN: {{ $item->npsn ?? '-' }}
                                    </small>
                                </td>

                                <td>
                                    {{ $item->jenispermintaan ?? $item->jenislayanan ?? '-' }}
                                </td>

                                <td>
                                    {{ !empty($item->createdat)
                                        ? \Carbon\Carbon::parse($item->createdat)->format('d-m-Y H:i')
                                        : '-' }}
                                </td>

                                <td>
                                    @php
                                        $status = $item->statuspermintaan ?? 'menunggu';

                                        $badge = match($status) {
                                            'selesai' => 'success',
                                            'ditolak' => 'danger',
                                            'diproses' => 'primary',
                                            default => 'warning',
                                        };
                                    @endphp

                                    <span class="badge bg-{{ $badge }}">
                                        {{ ucfirst(str_replace('_', ' ', $status)) }}
                                    </span>
                                </td>

                                <td class="text-center">
                                    <a
                                        href="{{ url('/admin/permintaan-pelayanan/' . $item->idpermintaan) }}"
                                        class="btn btn-sm btn-outline-primary"
                                    >
                                        <i class="bi bi-eye me-1"></i> Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <i class="bi bi-inbox fs-1 text-muted"></i>
                                    <p class="text-muted mt-2 mb-0">
                                        Belum ada permintaan pelayanan.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $permintaan->links() }}
            </div>

        </div>
    </div>
</div>
@endsection

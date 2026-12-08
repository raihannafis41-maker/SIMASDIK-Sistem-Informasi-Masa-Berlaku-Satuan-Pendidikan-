@extends('layouts.appkepala')

@section('title', 'Riwayat Pelayanan')
@section('page-heading', 'Riwayat Pelayanan')

@section('content')
<div class="container-fluid">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h4 class="fw-bold mb-1">Riwayat Pelayanan</h4>
            <p class="text-muted mb-0">
                Daftar pelayanan yang pernah ditangani untuk sekolah Anda.
            </p>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- FILTER --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET"
                action="{{ route('kepala.riwayat-pelayanan.index') }}"
                class="row g-3">

                <div class="col-md-5">
                    <label for="cari" class="form-label fw-semibold">
                        Cari Riwayat
                    </label>
                    <input
                        type="text"
                        name="cari"
                        id="cari"
                        class="form-control"
                        placeholder="Nomor, judul, atau nama sekolah"
                        value="{{ request('cari') }}">
                </div>

                <div class="col-md-4">
                    <label for="status" class="form-label fw-semibold">
                        Status Pelayanan
                    </label>
                    <select name="status" id="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>
                            Aktif
                        </option>
                        <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>
                            Selesai
                        </option>
                        <option value="dilepaskan" {{ request('status') === 'dilepaskan' ? 'selected' : '' }}>
                            Dilepaskan
                        </option>
                    </select>
                </div>

                <div class="col-md-3 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary flex-fill">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>

                    <a href="{{ route('kepala.riwayat-pelayanan.index') }}"
                        class="btn btn-outline-secondary"
                        title="Reset filter">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- TABEL RIWAYAT --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">Daftar Riwayat</h5>
                <span class="badge bg-primary">
                    {{ $riwayat->total() }} Data
                </span>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" style="width: 55px;">No.</th>
                            <th>Nomor Permintaan</th>
                            <th>Judul Pelayanan</th>
                            <th>Jenis Pelayanan</th>
                            <th>Petugas Mulai</th>
                            <th>Status Pelayanan</th>
                            <th class="text-center" style="width: 100px;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($riwayat as $item)
                        <tr>
                            <td class="text-center">
                                {{ $riwayat->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <span class="fw-semibold">
                                    {{ $item->nomorpermintaan ?? '-' }}
                                </span>
                            </td>

                            <td>
                                {{ $item->judul ?? '-' }}
                            </td>

                            <td>
                                {{ $item->jenispelayanan ?? '-' }}
                            </td>

                            <td>
                                {{ $item->diambilpada
                                        ? \Carbon\Carbon::parse($item->diambilpada)->format('d-m-Y H:i')
                                        : '-' }}
                            </td>

                            <td>
                                @if($item->statuspelayanan === 'aktif')
                                <span class="badge bg-primary">Aktif</span>
                                @elseif($item->statuspelayanan === 'selesai')
                                <span class="badge bg-success">Selesai</span>
                                @elseif($item->statuspelayanan === 'dilepaskan')
                                <span class="badge bg-secondary">Dilepaskan</span>
                                @else
                                <span class="badge bg-light text-dark">
                                    {{ $item->statuspelayanan ?? '-' }}
                                </span>
                                @endif
                            </td>

                            <td class="text-center">
                                <a href="{{ route('kepala.riwayat-pelayanan.show', $item->idpelayanan) }}"
                                    class="btn btn-sm btn-outline-primary"
                                    title="Lihat detail">
                                    <i class="bi bi-eye"></i>
                                    Detail
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
                                <h6 class="fw-semibold">Belum Ada Riwayat Pelayanan</h6>
                                <p class="text-muted mb-0">
                                    Riwayat pelayanan untuk sekolah Anda akan tampil di sini.
                                </p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($riwayat->hasPages())
        <div class="card-footer bg-white">
            {{ $riwayat->links() }}
        </div>
        @endif
    </div>

</div>
@endsection
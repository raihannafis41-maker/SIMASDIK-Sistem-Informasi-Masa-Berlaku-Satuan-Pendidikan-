@extends('layouts.appetugas')

@section('title', 'Data Kepala Sekolah')

@section('content')
<div class="container-fluid">

    {{-- HEADER HALAMAN --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Data Kepala Sekolah</h4>
            <p class="text-muted mb-0">
                Kelola data Kepala Sekolah pada satuan pendidikan yang menjadi tanggung jawab Anda.
            </p>
        </div>

        <a href="{{ route('petugas.kepalasekolah.create') }}"
            class="btn btn-success">
            <i class="bi bi-plus-circle me-1"></i>
            Tambah Kepala Sekolah
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-circle me-2"></i>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- RINGKASAN --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded-3 bg-success bg-opacity-10 text-success p-3 me-3">
                        <i class="bi bi-people fs-3"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Total Data</div>
                        <h4 class="fw-bold mb-0">
                            {{ $kepalaSekolah->total() }}
                        </h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded-3 bg-primary bg-opacity-10 text-primary p-3 me-3">
                        <i class="bi bi-person-check fs-3"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Kepala Sekolah Aktif</div>
                        <h4 class="fw-bold mb-0">
                            {{ $kepalaSekolah->getCollection()->where('statusaktif', 1)->count() }}
                        </h4>
                        <small class="text-muted">Pada halaman ini</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="rounded-3 bg-secondary bg-opacity-10 text-secondary p-3 me-3">
                        <i class="bi bi-person-dash fs-3"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Tidak Aktif</div>
                        <h4 class="fw-bold mb-0">
                            {{ $kepalaSekolah->getCollection()->where('statusaktif', 0)->count() }}
                        </h4>
                        <small class="text-muted">Pada halaman ini</small>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- FILTER DAN PENCARIAN --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('petugas.kepalasekolah.index') }}" method="GET">

                <div class="row g-3 align-items-end">

                    <div class="col-md-7">
                        <label for="cari" class="form-label fw-semibold">
                            Cari Kepala Sekolah
                        </label>

                        <div class="input-group">
                            <span class="input-group-text bg-light">
                                <i class="bi bi-search"></i>
                            </span>

                            <input type="text"
                                name="cari"
                                id="cari"
                                class="form-control"
                                value="{{ request('cari') }}"
                                placeholder="Nama, NIK, nama sekolah, atau NPSN...">
                        </div>
                    </div>

                    <div class="col-md-3">
                        <label for="statusaktif" class="form-label fw-semibold">
                            Status Kepala Sekolah
                        </label>

                        <select name="statusaktif" id="statusaktif" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="1" {{ request('statusaktif') === '1' ? 'selected' : '' }}>
                                Aktif
                            </option>
                            <option value="0" {{ request('statusaktif') === '0' ? 'selected' : '' }}>
                                Tidak Aktif
                            </option>
                        </select>
                    </div>

                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-success flex-grow-1">
                            <i class="bi bi-search me-1"></i>
                            Cari
                        </button>

                        <a href="{{ route('petugas.kepalasekolah.index') }}"
                            class="btn btn-outline-secondary"
                            title="Reset pencarian">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- TABEL DATA --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-table me-2 text-success"></i>
                    Daftar Kepala Sekolah
                </h6>

                <span class="text-muted small">
                    {{ $kepalaSekolah->total() }} data ditemukan
                </span>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="text-center" width="60">No.</th>
                            <th>Nama Kepala Sekolah</th>
                            <th>NIK</th>
                            <th>Satuan Pendidikan</th>
                            <th>Nomor HP</th>
                            <th class="text-center">Status</th>
                            <th class="text-center" width="120">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($kepalaSekolah as $index => $kepala)
                        <tr>

                            <td class="text-center">
                                {{ $kepalaSekolah->firstItem() + $index }}
                            </td>

                            <td>
                                <div class="fw-semibold">
                                    {{ $kepala->nama }}
                                </div>

                                <small class="text-muted">
                                    {{ $kepala->email ?: 'Email belum tersedia' }}
                                </small>
                            </td>

                            <td>
                                {{ $kepala->nik ?: '-' }}
                            </td>

                            <td>
                                <div class="fw-semibold">
                                    {{ $kepala->namasekolah ?? '-' }}
                                </div>

                                <small class="text-muted">
                                    {{ $kepala->alamat ?? '' }}
                                </small>
                            </td>

                            <td>
                                {{ $kepala->nohp ?: '-' }}
                            </td>

                            <td class="text-center">
                                @if($kepala->statusaktif == 1)
                                <span class="badge bg-success">
                                    <i class="bi bi-check-circle me-1"></i>
                                    Aktif
                                </span>
                                @else
                                <span class="badge bg-secondary">
                                    <i class="bi bi-dash-circle me-1"></i>
                                    Tidak Aktif
                                </span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex justify-content-center gap-1">

                                    <a href="{{ route('petugas.kepalasekolah.show', $kepala->idkepala) }}"
                                        class="btn btn-sm btn-outline-primary"
                                        title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <a href="{{ route('petugas.kepalasekolah.edit', $kepala->idkepala) }}"
                                        class="btn btn-sm btn-outline-warning"
                                        title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                </div>
                            </td>

                        </tr>
                        @empty

                        <tr>
                            <td colspan="7" class="text-center py-5">

                                <i class="bi bi-person-x text-muted"
                                    style="font-size: 3rem;"></i>

                                <h6 class="fw-bold mt-3">
                                    Data Kepala Sekolah Belum Tersedia
                                </h6>

                                <p class="text-muted mb-3">
                                    Belum ada data Kepala Sekolah atau data tidak ditemukan.
                                </p>

                                <a href="{{ route('petugas.kepalasekolah.create') }}"
                                    class="btn btn-success btn-sm">
                                    <i class="bi bi-plus-circle me-1"></i>
                                    Tambah Kepala Sekolah
                                </a>

                            </td>
                        </tr>

                        @endforelse
                    </tbody>

                </table>
            </div>
        </div>

        {{-- PAGINATION --}}
        @if($kepalaSekolah->hasPages())
        <div class="card-footer bg-white">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">

                <small class="text-muted">
                    Menampilkan {{ $kepalaSekolah->firstItem() ?? 0 }}
                    sampai {{ $kepalaSekolah->lastItem() ?? 0 }}
                    dari {{ $kepalaSekolah->total() }} data
                </small>

                {{ $kepalaSekolah->withQueryString()->links() }}

            </div>
        </div>
        @endif

    </div>

</div>
@endsection
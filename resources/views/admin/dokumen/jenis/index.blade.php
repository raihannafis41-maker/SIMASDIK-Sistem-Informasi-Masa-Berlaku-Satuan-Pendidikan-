@extends('layouts.appadmin')

@section('title', 'Jenis Dokumen')

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1">Jenis Dokumen</h4>
            <p class="text-muted mb-0">
                Kelola jenis dokumen yang digunakan oleh satuan pendidikan.
            </p>
        </div>

        <a href="{{ route('admin.jenis-dokumen.create') }}"
            class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Tambah Jenis Dokumen
        </a>
    </div>

    {{-- Notifikasi --}}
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

    {{-- Pencarian --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('admin.jenis-dokumen.index') }}" method="GET">
                <div class="row g-3 align-items-end">
                    <div class="col-md-8">
                        <label for="cari" class="form-label fw-semibold">
                            Cari Jenis Dokumen
                        </label>

                        <input type="text"
                            name="cari"
                            id="cari"
                            class="form-control"
                            value="{{ request('cari') }}"
                            placeholder="Masukkan nama atau kode dokumen">
                    </div>

                    <div class="col-md-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-fill">
                            <i class="bi bi-search me-1"></i>
                            Cari
                        </button>

                        <a href="{{ route('admin.jenis-dokumen.index') }}"
                            class="btn btn-outline-secondary"
                            title="Reset pencarian">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-file-earmark-text me-2"></i>
                    Daftar Jenis Dokumen
                </h6>

                <span class="badge bg-primary">
                    {{ $jenisDokumen->total() }} Data
                </span>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="ps-3" width="60">No.</th>
                            <th>Kode Dokumen</th>
                            <th>Nama Dokumen</th>
                            <th>Dokumen Wajib</th>
                            <th>Masa Berlaku</th>
                            <th>Status</th>
                            <th class="text-center" width="160">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($jenisDokumen as $index => $dokumen)
                            <tr>
                                <td class="ps-3">
                                    {{ $jenisDokumen->firstItem() + $index }}
                                </td>

                                <td>
                                    <span class="badge bg-light text-dark border">
                                        {{ $dokumen->kodedokumen ?? '-' }}
                                    </span>
                                </td>

                                <td class="fw-semibold">
                                    {{ $dokumen->namadokumen }}
                                </td>

                                <td>
                                    @if($dokumen->wajib)
                                        <span class="badge bg-info text-dark">Ya</span>
                                    @else
                                        <span class="badge bg-secondary">Tidak</span>
                                    @endif
                                </td>

                                <td>
                                    @if($dokumen->memilikimasaberlaku)
                                        <span class="badge bg-warning text-dark">
                                            Memiliki masa berlaku
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            Tidak terbatas
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @if($dokumen->aktif)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Tidak Aktif</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex justify-content-center gap-1">

                                        {{-- Detail --}}
                                        <a href="{{ route('admin.jenis-dokumen.show', $dokumen->idjenisdokumen) }}"
                                            class="btn btn-sm btn-outline-info"
                                            title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>

                                        {{-- Edit --}}
                                        <a href="{{ route('admin.jenis-dokumen.edit', $dokumen->idjenisdokumen) }}"
                                            class="btn btn-sm btn-outline-warning"
                                            title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        {{-- Hapus --}}
                                        <form action="{{ route('admin.jenis-dokumen.destroy', $dokumen->idjenisdokumen) }}"
                                            method="POST"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus jenis dokumen ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="btn btn-sm btn-outline-danger"
                                                title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="bi bi-folder-x fs-1 text-muted"></i>

                                    <p class="fw-semibold mt-2 mb-1">
                                        Belum Ada Data Jenis Dokumen
                                    </p>

                                    <small class="text-muted">
                                        Data jenis dokumen belum tersedia.
                                    </small>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </div>

        {{-- Pagination --}}
        @if($jenisDokumen->hasPages())
            <div class="card-footer bg-white">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">

                    <small class="text-muted">
                        Menampilkan {{ $jenisDokumen->firstItem() }}
                        sampai {{ $jenisDokumen->lastItem() }}
                        dari {{ $jenisDokumen->total() }} data
                    </small>

                    {{ $jenisDokumen->links() }}

                </div>
            </div>
        @endif

    </div>

</div>
@endsection

@extends('layouts.appadmin')

@section('title', 'Manajemen Pengguna')

@push('styles')
<style>
    .user-page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 24px;
    }

    .user-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, .04);
    }

    .user-filter {
        padding: 20px;
        margin-bottom: 20px;
    }

    .user-table {
        overflow: hidden;
    }

    .user-table .table {
        margin-bottom: 0;
    }

    .user-table th {
        background: #f8fafc;
        color: #475569;
        font-size: 11px;
        text-transform: uppercase;
        white-space: nowrap;
        padding: 15px;
    }

    .user-table td {
        padding: 15px;
        vertical-align: middle;
        font-size: 13px;
    }

    .user-avatar {
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: #dbeafe;
        color: #1d4ed8;
        font-weight: 800;
        flex-shrink: 0;
    }

    .user-badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .role-admin {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .role-petugas {
        background: #cffafe;
        color: #0e7490;
    }

    .role-kepala {
        background: #f3e8ff;
        color: #7e22ce;
    }

    .status-aktif {
        background: #dcfce7;
        color: #15803d;
    }

    .status-nonaktif {
        background: #fee2e2;
        color: #b91c1c;
    }

    .user-action {
        display: flex;
        justify-content: center;
        gap: 5px;
    }

    .user-empty {
        padding: 45px 15px !important;
        text-align: center;
        color: #94a3b8;
    }

    .user-pagination {
        padding: 18px 20px;
        border-top: 1px solid #e2e8f0;
    }

    @media(max-width: 575px) {
        .user-filter {
            padding: 15px;
        }
    }
</style>
@endpush

@section('content')

{{-- HEADER --}}
<div class="user-page-header">
    <div>
        <h4 class="page-title mb-1">Manajemen Pengguna</h4>
        <p class="text-muted mb-0">
            Kelola akun Administrator, Petugas, dan Kepala Sekolah.
        </p>
    </div>

    <a href="{{ route('admin.user.create') }}" class="btn btn-primary">
        <i class="bi bi-person-plus-fill me-2"></i>
        Tambah Pengguna
    </a>
</div>

{{-- INFORMASI JUMLAH --}}
<div class="row g-3 mb-4">
    <div class="col-12 col-md-4">
        <div class="user-card p-3">
            <small class="text-muted">Total Pengguna</small>
            <h3 class="fw-bold mb-0 mt-1">
                {{ number_format($pengguna->total()) }}
            </h3>
        </div>
    </div>

    <div class="col-12 col-md-4">
        <div class="user-card p-3">
            <small class="text-muted">Data Ditampilkan</small>
            <h3 class="fw-bold mb-0 mt-1">
                {{ $pengguna->count() }}
            </h3>
        </div>
    </div>

    <div class="col-12 col-md-4">
        <div class="user-card p-3">
            <small class="text-muted">Halaman</small>
            <h3 class="fw-bold mb-0 mt-1">
                {{ $pengguna->currentPage() }}
                <small class="text-muted fs-6">
                    / {{ $pengguna->lastPage() }}
                </small>
            </h3>
        </div>
    </div>
</div>

{{-- FILTER --}}
<div class="user-card user-filter">
    <form action="{{ route('admin.user.index') }}" method="GET">
        <div class="row g-3 align-items-end">

            <div class="col-12 col-lg-5">
                <label class="form-label fw-semibold">
                    Cari Pengguna
                </label>

                <div class="input-group">
                    <span class="input-group-text bg-white">
                        <i class="bi bi-search"></i>
                    </span>

                    <input
                        type="text"
                        name="cari"
                        class="form-control"
                        placeholder="Nama, username, atau email..."
                        value="{{ request('cari') }}">
                </div>
            </div>

            <div class="col-12 col-md-4 col-lg-3">
                <label class="form-label fw-semibold">
                    Role Pengguna
                </label>

                <select name="role" class="form-select">
                    <option value="">Semua Role</option>
                    <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>
                        Administrator
                    </option>
                    <option value="petugas" {{ request('role') === 'petugas' ? 'selected' : '' }}>
                        Petugas
                    </option>
                    <option value="kepala_sekolah" {{ request('role') === 'kepala_sekolah' ? 'selected' : '' }}>
                        Kepala Sekolah
                    </option>
                </select>
            </div>

            <div class="col-12 col-md-4 col-lg-2">
                <label class="form-label fw-semibold">
                    Status Akun
                </label>

                <select name="aktif" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="1" {{ request('aktif') === '1' ? 'selected' : '' }}>
                        Aktif
                    </option>
                    <option value="0" {{ request('aktif') === '0' ? 'selected' : '' }}>
                        Nonaktif
                    </option>
                </select>
            </div>

            <div class="col-12 col-md-4 col-lg-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1">
                    <i class="bi bi-funnel me-1"></i>
                    Filter
                </button>

                <a href="{{ route('admin.user.index') }}"
                    class="btn btn-outline-secondary"
                    title="Reset filter">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            </div>

        </div>
    </form>
</div>

{{-- TABEL PENGGUNA --}}
<div class="user-card user-table">

    <div class="p-3 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h6 class="fw-bold mb-1">Daftar Pengguna</h6>
            <small class="text-muted">
                Informasi akun yang terdaftar dalam SIMASDIK.
            </small>
        </div>

        <span class="badge bg-primary">
            {{ number_format($pengguna->total()) }} Pengguna
        </span>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">

            <thead>
                <tr>
                    <th width="55">No.</th>
                    <th>Nama Pengguna</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>No. HP</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($pengguna as $index => $item)

                @php
                $role = [
                'admin' => ['role-admin', 'Administrator'],
                'petugas' => ['role-petugas', 'Petugas'],
                'kepala_sekolah' => ['role-kepala', 'Kepala Sekolah'],
                ];

                $dataRole = $role[$item->role]
                ?? ['role-admin', ucfirst($item->role)];

                $inisial = strtoupper(
                substr(trim($item->nama), 0, 1)
                );
                @endphp

                <tr>
                    <td>
                        {{ $pengguna->firstItem() + $index }}
                    </td>

                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="user-avatar">
                                {{ $inisial }}
                            </div>

                            <div>
                                <div class="fw-semibold">
                                    {{ $item->nama }}
                                </div>

                                <small class="text-muted">
                                    ID: {{ $item->iduser }}
                                </small>
                            </div>
                        </div>
                    </td>

                    <td>{{ $item->username }}</td>

                    <td>{{ $item->email ?: '-' }}</td>

                    <td>{{ $item->nohp ?: '-' }}</td>

                    <td>
                        <span class="user-badge {{ $dataRole[0] }}">
                            {{ $dataRole[1] }}
                        </span>
                    </td>

                    <td>
                        @if((int) $item->aktif === 1)
                        <span class="user-badge status-aktif">
                            <i class="bi bi-check-circle me-1"></i>
                            Aktif
                        </span>
                        @else
                        <span class="user-badge status-nonaktif">
                            <i class="bi bi-x-circle me-1"></i>
                            Nonaktif
                        </span>
                        @endif
                    </td>

                    <td>
                        <div class="user-action">

                            <a href="{{ route('admin.user.show', $item->iduser) }}"
                                class="btn btn-sm btn-outline-info"
                                title="Detail">
                                <i class="bi bi-eye"></i>
                            </a>

                            <a href="{{ route('admin.user.edit', $item->iduser) }}"
                                class="btn btn-sm btn-outline-primary"
                                title="Edit">
                                <i class="bi bi-pencil-square"></i>
                            </a>

                            <form
                                action="{{ route('admin.user.destroy', $item->iduser) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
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
                    <td colspan="8" class="user-empty">
                        <i class="bi bi-people fs-1 d-block mb-2"></i>

                        <h6 class="fw-bold text-secondary">
                            Data Pengguna Belum Tersedia
                        </h6>

                        <p class="mb-0">
                            Belum ada pengguna yang sesuai dengan pencarian.
                        </p>

                        <a href="{{ route('admin.user.create') }}"
                            class="btn btn-sm btn-primary mt-3">
                            <i class="bi bi-plus-circle me-1"></i>
                            Tambah Pengguna
                        </a>
                    </td>
                </tr>

                @endforelse

            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    @if($pengguna->hasPages())
    <div class="user-pagination">
        {{ $pengguna->links() }}
    </div>
    @endif

</div>

@endsection
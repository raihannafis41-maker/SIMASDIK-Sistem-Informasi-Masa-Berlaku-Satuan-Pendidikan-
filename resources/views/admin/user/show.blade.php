@extends('layouts.appadmin')

@section('title', 'Detail Pengguna')

@push('styles')
<style>
    .user-detail-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 24px;
    }

    .user-detail-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 25px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, .04);
    }

    .user-profile {
        display: flex;
        align-items: center;
        gap: 18px;
        padding-bottom: 22px;
        margin-bottom: 22px;
        border-bottom: 1px solid #e2e8f0;
    }

    .user-avatar {
        width: 75px;
        height: 75px;
        border-radius: 16px;
        background: #dbeafe;
        color: #1d4ed8;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 30px;
        font-weight: 800;
        flex-shrink: 0;
    }

    .user-profile h5 {
        color: #1e293b;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .user-profile p {
        color: #64748b;
        font-size: 13px;
        margin-bottom: 8px;
    }

    .detail-section-title {
        font-weight: 700;
        font-size: 15px;
        color: #1e293b;
        margin-bottom: 18px;
    }

    .detail-section-title i {
        color: #2563eb;
        margin-right: 7px;
    }

    .detail-item {
        padding: 14px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .detail-item:last-child {
        border-bottom: none;
    }

    .detail-label {
        display: block;
        color: #64748b;
        font-size: 12px;
        margin-bottom: 5px;
    }

    .detail-value {
        color: #1e293b;
        font-size: 14px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .user-badge {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 700;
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

    .user-detail-actions {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 10px;
        padding-top: 20px;
        margin-top: 20px;
        border-top: 1px solid #e2e8f0;
    }

    @media(max-width: 575px) {
        .user-detail-card {
            padding: 18px;
        }

        .user-profile {
            align-items: flex-start;
        }
    }
</style>
@endpush

@section('content')

@php
$roleInfo = [
'admin' => ['role-admin', 'Administrator'],
'petugas' => ['role-petugas', 'Petugas'],
'kepala_sekolah' => ['role-kepala', 'Kepala Sekolah'],
];

$dataRole = $roleInfo[$pengguna->role]
?? ['role-admin', ucfirst($pengguna->role)];

$inisial = strtoupper(substr(trim($pengguna->nama), 0, 1));
@endphp

{{-- HEADER --}}
<div class="user-detail-header">
    <div>
        <h4 class="page-title mb-1">Detail Pengguna</h4>
        <p class="text-muted mb-0">
            Informasi lengkap akun pengguna SIMASDIK.
        </p>
    </div>

    <a href="{{ route('admin.user.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>
        Kembali
    </a>
</div>

{{-- PESAN --}}
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show">
    <i class="bi bi-check-circle me-2"></i>
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="user-detail-card">

    {{-- PROFIL --}}
    <div class="user-profile">
        <div class="user-avatar">
            {{ $inisial }}
        </div>

        <div>
            <h5>{{ $pengguna->nama }}</h5>

            <p class="mb-2">
                <i class="bi bi-person me-1"></i>
                {{ '@' . $pengguna->username }}
            </p>

            <div class="d-flex flex-wrap gap-2">
                <span class="user-badge {{ $dataRole[0] }}">
                    {{ $dataRole[1] }}
                </span>

                @if((int) $pengguna->aktif === 1)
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
            </div>
        </div>
    </div>

    {{-- INFORMASI IDENTITAS --}}
    <div class="mb-4">
        <h6 class="detail-section-title">
            <i class="bi bi-person-vcard"></i>
            Informasi Identitas
        </h6>

        <div class="row">

            <div class="col-12 col-md-6">
                <div class="detail-item">
                    <span class="detail-label">ID Pengguna</span>
                    <div class="detail-value">
                        {{ $pengguna->iduser }}
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6">
                <div class="detail-item">
                    <span class="detail-label">Nama Lengkap</span>
                    <div class="detail-value">
                        {{ $pengguna->nama }}
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6">
                <div class="detail-item">
                    <span class="detail-label">Username</span>
                    <div class="detail-value">
                        {{ $pengguna->username }}
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6">
                <div class="detail-item">
                    <span class="detail-label">Email</span>
                    <div class="detail-value">
                        {{ $pengguna->email ?: '-' }}
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6">
                <div class="detail-item">
                    <span class="detail-label">Nomor HP</span>
                    <div class="detail-value">
                        {{ $pengguna->nohp ?: '-' }}
                    </div>
                </div>
            </div>

        </div>
    </div>

    <hr class="my-4">

    {{-- INFORMASI AKUN --}}
    <div>
        <h6 class="detail-section-title">
            <i class="bi bi-shield-lock"></i>
            Informasi Akun
        </h6>

        <div class="row">

            <div class="col-12 col-md-6">
                <div class="detail-item">
                    <span class="detail-label">Hak Akses</span>
                    <div class="detail-value">
                        {{ $dataRole[1] }}
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6">
                <div class="detail-item">
                    <span class="detail-label">Status Akun</span>
                    <div class="detail-value">
                        @if((int) $pengguna->aktif === 1)
                        <span class="user-badge status-aktif">Aktif</span>
                        @else
                        <span class="user-badge status-nonaktif">Nonaktif</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6">
                <div class="detail-item">
                    <span class="detail-label">Tanggal Dibuat</span>
                    <div class="detail-value">
                        {{ $pengguna->createdat
                            ? \Carbon\Carbon::parse($pengguna->createdat)->format('d-m-Y H:i')
                            : '-' }}
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6">
                <div class="detail-item">
                    <span class="detail-label">Terakhir Diperbarui</span>
                    <div class="detail-value">
                        {{ $pengguna->updatedat
                            ? \Carbon\Carbon::parse($pengguna->updatedat)->format('d-m-Y H:i')
                            : '-' }}
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- TOMBOL AKSI --}}
    <div class="user-detail-actions">

        <a href="{{ route('admin.user.index') }}"
            class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>

        <a href="{{ route('admin.user.edit', $pengguna->iduser) }}"
            class="btn btn-primary">
            <i class="bi bi-pencil-square me-1"></i>
            Edit Pengguna
        </a>

    </div>

</div>

@endsection
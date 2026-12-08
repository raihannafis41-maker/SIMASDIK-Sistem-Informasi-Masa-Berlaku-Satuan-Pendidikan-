@extends('layouts.appadmin')

@section('title', 'Tambah Pengguna')

@push('styles')
<style>
    .user-form-header {
        margin-bottom: 24px;
    }

    .user-form-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 25px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, .04);
    }

    .user-form-title {
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 5px;
    }

    .user-form-description {
        font-size: 13px;
        color: #64748b;
    }

    .user-form-card .form-label {
        font-weight: 600;
        color: #334155;
        font-size: 13px;
    }

    .user-form-card .form-control,
    .user-form-card .form-select {
        min-height: 43px;
        border-color: #cbd5e1;
        border-radius: 8px;
    }

    .user-form-card .form-control:focus,
    .user-form-card .form-select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 .2rem rgba(59, 130, 246, .12);
    }

    .required-mark {
        color: #dc2626;
    }

    .form-section {
        font-weight: 700;
        color: #1e293b;
        font-size: 15px;
        margin-bottom: 18px;
    }

    .form-section i {
        color: #2563eb;
        margin-right: 7px;
    }

    .user-form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid #e2e8f0;
    }
</style>
@endpush

@section('content')

{{-- HEADER --}}
<div class="user-form-header d-flex justify-content-between align-items-center flex-wrap gap-3">
    <div>
        <h4 class="page-title mb-1">Tambah Pengguna</h4>
        <p class="text-muted mb-0">
            Tambahkan akun pengguna baru ke dalam sistem SIMASDIK.
        </p>
    </div>

    <a href="{{ route('admin.user.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>
        Kembali
    </a>
</div>

{{-- VALIDASI ERROR --}}
@if($errors->any())
<div class="alert alert-danger alert-dismissible fade show">
    <div class="fw-bold mb-2">
        <i class="bi bi-exclamation-triangle me-2"></i>
        Terdapat kesalahan pada pengisian formulir:
    </div>

    <ul class="mb-0">
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>

    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

{{-- FORM --}}
<div class="user-form-card">

    <div class="mb-4">
        <h6 class="form-section">
            <i class="bi bi-person-vcard"></i>
            Informasi Pengguna
        </h6>

        <p class="user-form-description mb-0">
            Lengkapi informasi identitas pengguna yang akan didaftarkan.
        </p>
    </div>

    <form action="{{ route('admin.user.store') }}" method="POST">
        @csrf

        <div class="row g-3">

            {{-- NAMA --}}
            <div class="col-12 col-md-6">
                <label for="nama" class="form-label">
                    Nama Lengkap <span class="required-mark">*</span>
                </label>

                <input
                    type="text"
                    name="nama"
                    id="nama"
                    class="form-control @error('nama') is-invalid @enderror"
                    value="{{ old('nama') }}"
                    placeholder="Masukkan nama lengkap"
                    required
                    maxlength="100">

                @error('nama')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- USERNAME --}}
            <div class="col-12 col-md-6">
                <label for="username" class="form-label">
                    Username <span class="required-mark">*</span>
                </label>

                <input
                    type="text"
                    name="username"
                    id="username"
                    class="form-control @error('username') is-invalid @enderror"
                    value="{{ old('username') }}"
                    placeholder="Masukkan username"
                    required
                    maxlength="50"
                    autocomplete="username">

                @error('username')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- EMAIL --}}
            <div class="col-12 col-md-6">
                <label for="email" class="form-label">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    id="email"
                    class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email') }}"
                    placeholder="contoh@email.com"
                    maxlength="100">

                @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- NO HP --}}
            <div class="col-12 col-md-6">
                <label for="nohp" class="form-label">
                    Nomor HP
                </label>

                <input
                    type="text"
                    name="nohp"
                    id="nohp"
                    class="form-control @error('nohp') is-invalid @enderror"
                    value="{{ old('nohp') }}"
                    placeholder="Contoh: 081234567890"
                    maxlength="20">

                @error('nohp')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

        </div>

        <hr class="my-4">

        {{-- INFORMASI AKUN --}}
        <div class="mb-4">
            <h6 class="form-section">
                <i class="bi bi-shield-lock"></i>
                Informasi Akun
            </h6>

            <p class="user-form-description mb-0">
                Tentukan hak akses dan kata sandi untuk pengguna.
            </p>
        </div>

        <div class="row g-3">

            {{-- ROLE --}}
            <div class="col-12 col-md-6">
                <label for="role" class="form-label">
                    Role Pengguna <span class="required-mark">*</span>
                </label>

                <select
                    name="role"
                    id="role"
                    class="form-select @error('role') is-invalid @enderror"
                    required>

                    <option value="">-- Pilih Role --</option>

                    <option value="admin" @selected(old('role')==='admin' )>
                        Administrator
                    </option>

                    <option value="petugas" @selected(old('role')==='petugas' )>
                        Petugas
                    </option>

                    <option value="kepala_sekolah" @selected(old('role')==='kepala_sekolah' )>
                        Kepala Sekolah
                    </option>
                </select>

                @error('role')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- STATUS --}}
            <div class="col-12 col-md-6">
                <label for="aktif" class="form-label">
                    Status Akun <span class="required-mark">*</span>
                </label>

                <select
                    name="aktif"
                    id="aktif"
                    class="form-select @error('aktif') is-invalid @enderror"
                    required>

                    <option value="1" @selected(old('aktif', '1' )=='1' )>
                        Aktif
                    </option>

                    <option value="0" @selected(old('aktif')==='0' )>
                        Nonaktif
                    </option>
                </select>

                @error('aktif')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- PASSWORD --}}
            <div class="col-12 col-md-6">
                <label for="password" class="form-label">
                    Password <span class="required-mark">*</span>
                </label>

                <input
                    type="password"
                    name="password"
                    id="password"
                    class="form-control @error('password') is-invalid @enderror"
                    placeholder="Masukkan password"
                    required
                    minlength="8"
                    autocomplete="new-password">

                @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                <small class="text-muted">
                    Minimal 8 karakter.
                </small>
            </div>

            {{-- KONFIRMASI PASSWORD --}}
            <div class="col-12 col-md-6">
                <label for="password_confirmation" class="form-label">
                    Konfirmasi Password <span class="required-mark">*</span>
                </label>

                <input
                    type="password"
                    name="password_confirmation"
                    id="password_confirmation"
                    class="form-control"
                    placeholder="Ulangi password"
                    required
                    minlength="8"
                    autocomplete="new-password">
            </div>

        </div>

        {{-- TOMBOL --}}
        <div class="user-form-actions">

            <a href="{{ route('admin.user.index') }}"
                class="btn btn-outline-secondary">
                Batal
            </a>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-1"></i>
                Simpan Pengguna
            </button>

        </div>

    </form>
</div>

@endsection
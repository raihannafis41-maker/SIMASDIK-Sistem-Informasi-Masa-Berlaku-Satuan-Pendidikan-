@extends('layouts.appetugas')

@section('title', 'Edit Kepala Sekolah')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Edit Kepala Sekolah</h4>
            <p class="text-muted mb-0">
                Perbarui informasi Kepala Sekolah pada satuan pendidikan.
            </p>
        </div>

        <a href="{{ route('petugas.kepalasekolah.show', $kepala->idkepala) }}"
            class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>
    </div>

    {{-- NOTIFIKASI VALIDASI --}}
    @if($errors->any())
    <div class="alert alert-danger">
        <div class="fw-semibold mb-2">
            <i class="bi bi-exclamation-circle me-1"></i>
            Periksa kembali data yang dimasukkan.
        </div>

        <ul class="mb-0 ps-3">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- INFORMASI SEKOLAH --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 bg-success bg-opacity-10 text-success p-3">
                    <i class="bi bi-building fs-3"></i>
                </div>

                <div>
                    <div class="text-muted small">Satuan Pendidikan</div>
                    <h6 class="fw-bold mb-1">
                        {{ $sekolah->firstWhere('idsekolah', $kepala->idsekolah)->namasekolah ?? '-' }}
                    </h6>
                    <small class="text-muted">
                        NPSN:
                        {{ $sekolah->firstWhere('idsekolah', $kepala->idsekolah)->npsn ?? '-' }}
                    </small>
                </div>
            </div>
        </div>
    </div>

    {{-- FORM EDIT --}}
    <form action="{{ route('petugas.kepalasekolah.update', $kepala->idkepala) }}"
        method="POST">

        @csrf
        @method('PUT')

        <div class="row g-4">

            {{-- DATA PRIBADI --}}
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm h-100">

                    <div class="card-header bg-white py-3">
                        <h6 class="fw-bold mb-0">
                            <i class="bi bi-person-vcard text-success me-2"></i>
                            Informasi Pribadi
                        </h6>
                    </div>

                    <div class="card-body">

                        <div class="mb-3">
                            <label for="nama" class="form-label fw-semibold">
                                Nama Lengkap <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                name="nama"
                                id="nama"
                                class="form-control @error('nama') is-invalid @enderror"
                                value="{{ old('nama', $kepala->nama) }}"
                                maxlength="150"
                                required>

                            @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="nik" class="form-label fw-semibold">
                                NIK <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                name="nik"
                                id="nik"
                                class="form-control @error('nik') is-invalid @enderror"
                                value="{{ old('nik', $kepala->nik) }}"
                                minlength="16"
                                maxlength="16"
                                inputmode="numeric"
                                pattern="[0-9]{16}"
                                required>

                            <small class="text-muted">
                                NIK harus terdiri dari 16 digit angka.
                            </small>

                            @error('nik')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="nohp" class="form-label fw-semibold">
                                Nomor HP <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                name="nohp"
                                id="nohp"
                                class="form-control @error('nohp') is-invalid @enderror"
                                value="{{ old('nohp', $kepala->nohp) }}"
                                maxlength="20"
                                inputmode="tel"
                                required>

                            @error('nohp')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="whatsapp" class="form-label fw-semibold">
                                Nomor WhatsApp
                            </label>

                            <input type="text"
                                name="whatsapp"
                                id="whatsapp"
                                class="form-control @error('whatsapp') is-invalid @enderror"
                                value="{{ old('whatsapp', $kepala->whatsapp) }}"
                                maxlength="20"
                                inputmode="tel"
                                placeholder="Contoh: 628123456789">

                            <small class="text-muted">
                                Isi jika nomor WhatsApp berbeda dari nomor HP.
                            </small>

                            @error('whatsapp')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">
                                Email
                            </label>

                            <input type="email"
                                name="email"
                                id="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email', $kepala->email) }}"
                                maxlength="150"
                                placeholder="nama@email.com">

                            @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                </div>
            </div>

            {{-- PERSETUJUAN WHATSAPP --}}
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm h-100">

                    <div class="card-header bg-white py-3">
                        <h6 class="fw-bold mb-0">
                            <i class="bi bi-whatsapp text-success me-2"></i>
                            Persetujuan Notifikasi
                        </h6>
                    </div>

                    <div class="card-body">

                        <p class="text-muted small">
                            Tentukan apakah Kepala Sekolah menyetujui penerimaan
                            pengingat masa berlaku dokumen melalui WhatsApp.
                        </p>

                        <label class="form-label fw-semibold">
                            Persetujuan WhatsApp
                            <span class="text-danger">*</span>
                        </label>

                        <div class="border rounded-3 p-3 mb-3">
                            <div class="form-check mb-2">
                                <input type="radio"
                                    name="persetujuanwhatsapp"
                                    id="setuju"
                                    class="form-check-input"
                                    value="1"
                                    {{ old('persetujuanwhatsapp', $kepala->persetujuanwhatsapp) == '1' ? 'checked' : '' }}
                                    required>

                                <label class="form-check-label" for="setuju">
                                    <span class="fw-semibold text-success">
                                        Setuju
                                    </span>
                                    <div class="small text-muted">
                                        Bersedia menerima pengingat melalui WhatsApp.
                                    </div>
                                </label>
                            </div>

                            <hr>

                            <div class="form-check">
                                <input type="radio"
                                    name="persetujuanwhatsapp"
                                    id="tidaksetuju"
                                    class="form-check-input"
                                    value="0"
                                    {{ old('persetujuanwhatsapp', $kepala->persetujuanwhatsapp) == '0' ? 'checked' : '' }}
                                    required>

                                <label class="form-check-label" for="tidaksetuju">
                                    <span class="fw-semibold">
                                        Tidak Setuju
                                    </span>
                                    <div class="small text-muted">
                                        Tidak bersedia menerima pengingat melalui WhatsApp.
                                    </div>
                                </label>
                            </div>
                        </div>

                        @error('persetujuanwhatsapp')
                        <div class="text-danger small mb-3">{{ $message }}</div>
                        @enderror

                        <div class="alert alert-info small mb-0">
                            <i class="bi bi-info-circle me-1"></i>
                            Jika menyetujui notifikasi, nomor WhatsApp wajib diisi.
                            Perubahan nomor atau persetujuan dapat menyebabkan
                            verifikasi WhatsApp perlu dilakukan kembali.
                        </div>

                    </div>
                </div>
            </div>

        </div>

        {{-- TOMBOL --}}
        <div class="d-flex flex-wrap justify-content-end gap-2 mt-4 mb-4">

            <a href="{{ route('petugas.kepalasekolah.show', $kepala->idkepala) }}"
                class="btn btn-outline-secondary">
                Batal
            </a>

            <button type="submit" class="btn btn-success">
                <i class="bi bi-save me-1"></i>
                Simpan Perubahan
            </button>

        </div>

    </form>

</div>
@endsection
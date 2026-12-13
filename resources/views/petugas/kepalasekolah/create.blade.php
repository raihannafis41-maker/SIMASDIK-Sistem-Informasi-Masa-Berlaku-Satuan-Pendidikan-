@extends('layouts.appetugas')

@section('title', 'Tambah Kepala Sekolah')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Tambah Kepala Sekolah</h4>
            <p class="text-muted mb-0">
                Tambahkan data Kepala Sekolah pada satuan pendidikan terverifikasi.
            </p>
        </div>

        <a href="{{ route('petugas.kepalasekolah.index') }}"
            class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>
    </div>

    {{-- NOTIFIKASI VALIDASI --}}
    @if($errors->any())
    <div class="alert alert-danger">
        <div class="fw-semibold mb-2">
            <i class="bi bi-exclamation-triangle me-2"></i>
            Periksa kembali data yang dimasukkan.
        </div>
        <ul class="mb-0 ps-4">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('petugas.kepalasekolah.store') }}" method="POST">
        @csrf

        {{-- DATA KEPALA SEKOLAH --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-person-vcard text-success me-2"></i>
                    Informasi Kepala Sekolah
                </h6>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    {{-- SATUAN PENDIDIKAN --}}
                    <div class="col-md-12">
                        <label for="idsekolah" class="form-label fw-semibold">
                            Satuan Pendidikan
                            <span class="text-danger">*</span>
                        </label>

                        <select name="idsekolah"
                            id="idsekolah"
                            class="form-select @error('idsekolah') is-invalid @enderror"
                            required>
                            <option value="">-- Pilih Satuan Pendidikan --</option>

                            @foreach($sekolah as $item)
                            <option value="{{ $item->idsekolah }}"
                                {{ (string) old('idsekolah', $idsekolah) === (string) $item->idsekolah ? 'selected' : '' }}>
                                {{ $item->namasekolah }}
                            </option>
                            @endforeach
                        </select>

                        @error('idsekolah')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="text-muted">
                            Hanya sekolah milik Petugas yang sudah terverifikasi yang dapat dipilih.
                        </small>
                    </div>

                    {{-- NAMA --}}
                    <div class="col-md-6">
                        <label for="nama" class="form-label fw-semibold">
                            Nama Lengkap
                            <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                            name="nama"
                            id="nama"
                            class="form-control @error('nama') is-invalid @enderror"
                            value="{{ old('nama') }}"
                            placeholder="Masukkan nama lengkap"
                            maxlength="150"
                            required>

                        @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- NIK --}}
                    <div class="col-md-6">
                        <label for="nik" class="form-label fw-semibold">
                            NIK
                            <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                            name="nik"
                            id="nik"
                            class="form-control @error('nik') is-invalid @enderror"
                            value="{{ old('nik') }}"
                            placeholder="Masukkan 16 digit NIK"
                            maxlength="16"
                            minlength="16"
                            inputmode="numeric"
                            pattern="[0-9]{16}"
                            required>

                        @error('nik')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- NOMOR HP --}}
                    <div class="col-md-6">
                        <label for="nohp" class="form-label fw-semibold">
                            Nomor HP
                            <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                            name="nohp"
                            id="nohp"
                            class="form-control @error('nohp') is-invalid @enderror"
                            value="{{ old('nohp') }}"
                            placeholder="Contoh: 081234567890"
                            maxlength="20"
                            inputmode="tel"
                            required>

                        @error('nohp')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- WHATSAPP --}}
                    <div class="col-md-6">
                        <label for="whatsapp" class="form-label fw-semibold">
                            Nomor WhatsApp
                        </label>

                        <input type="text"
                            name="whatsapp"
                            id="whatsapp"
                            class="form-control @error('whatsapp') is-invalid @enderror"
                            value="{{ old('whatsapp') }}"
                            placeholder="Contoh: 6281234567890"
                            maxlength="20"
                            inputmode="tel">

                        @error('whatsapp')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="text-muted">
                            Wajib diisi apabila menyetujui notifikasi WhatsApp.
                        </small>
                    </div>

                    {{-- EMAIL --}}
                    <div class="col-md-6">
                        <label for="email" class="form-label fw-semibold">
                            Email
                        </label>

                        <input type="email"
                            name="email"
                            id="email"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email') }}"
                            placeholder="Contoh: kepala sekolah@email.com"
                            maxlength="150">

                        @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- TANGGAL MULAI --}}
                    <div class="col-md-6">
                        <label for="tanggalmulai" class="form-label fw-semibold">
                            Tanggal Mulai Menjabat
                            <span class="text-danger">*</span>
                        </label>

                        <input type="date"
                            name="tanggalmulai"
                            id="tanggalmulai"
                            class="form-control @error('tanggalmulai') is-invalid @enderror"
                            value="{{ old('tanggalmulai', date('Y-m-d')) }}"
                            required>

                        @error('tanggalmulai')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- PERSETUJUAN WHATSAPP --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-whatsapp text-success me-2"></i>
                    Persetujuan Notifikasi WhatsApp
                </h6>
            </div>

            <div class="card-body">
                <label class="form-label fw-semibold">
                    Apakah Kepala Sekolah menyetujui penerimaan notifikasi WhatsApp?
                    <span class="text-danger">*</span>
                </label>

                <div class="d-flex flex-wrap gap-4">
                    <div class="form-check">
                        <input class="form-check-input"
                            type="radio"
                            name="persetujuanwhatsapp"
                            id="whatsapp_setuju"
                            value="1"
                            {{ old('persetujuanwhatsapp', '0') == '1' ? 'checked' : '' }}
                            required>

                        <label class="form-check-label" for="whatsapp_setuju">
                            Ya, menyetujui
                        </label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input"
                            type="radio"
                            name="persetujuanwhatsapp"
                            id="whatsapp_tidak"
                            value="0"
                            {{ old('persetujuanwhatsapp', '0') == '0' ? 'checked' : '' }}>

                        <label class="form-check-label" for="whatsapp_tidak">
                            Tidak menyetujui
                        </label>
                    </div>
                </div>

                @error('persetujuanwhatsapp')
                <div class="text-danger small mt-2">{{ $message }}</div>
                @enderror

                <div class="alert alert-info mt-3 mb-0 small">
                    <i class="bi bi-info-circle me-1"></i>
                    Notifikasi WhatsApp hanya digunakan apabila Kepala Sekolah memberikan persetujuan.
                </div>
            </div>
        </div>

        {{-- INFORMASI LOGIN --}}
        <div class="alert alert-light border mb-4">
            <div class="d-flex gap-2">
                <i class="bi bi-info-circle text-primary mt-1"></i>
                <div>
                    <div class="fw-semibold">Informasi Login Kepala Sekolah</div>
                    <small class="text-muted">
                        Kepala Sekolah menggunakan NPSN satuan pendidikan sebagai identitas login.
                        Username dan password tidak dibuat melalui formulir ini.
                    </small>
                </div>
            </div>
        </div>

        {{-- TOMBOL --}}
        <div class="d-flex flex-wrap justify-content-end gap-2 mb-4">
            <a href="{{ route('petugas.kepalasekolah.index') }}"
                class="btn btn-outline-secondary">
                Batal
            </a>

            <button type="submit" class="btn btn-success">
                <i class="bi bi-save me-1"></i>
                Simpan Data Kepala Sekolah
            </button>
        </div>

    </form>
</div>
@endsection
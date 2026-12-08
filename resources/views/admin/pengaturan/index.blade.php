
@extends('layouts.appadmin')

@section('title', 'Pengaturan Sistem')

@section('content')
<div class="container-fluid py-3">

    {{-- HEADER --}}
    <div class="mb-4">
        <h4 class="fw-bold text-dark mb-1">
            <i class="bi bi-gear-fill text-primary me-2"></i>
            Pengaturan Sistem
        </h4>

        <p class="text-muted mb-0">
            Kelola identitas dan konfigurasi dasar aplikasi SIMASDIK.
        </p>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <strong>Periksa kembali data berikut:</strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">

        {{-- FORM PENGATURAN --}}
        <div class="col-lg-8">

            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-header bg-white border-0 p-4">
                    <h5 class="fw-bold mb-1">
                        Identitas Aplikasi
                    </h5>

                    <small class="text-muted">
                        Perbarui informasi utama aplikasi SIMASDIK.
                    </small>
                </div>

                <div class="card-body p-4">

                    <form action="{{ route('admin.pengaturan.update') }}"
                          method="POST">

                        @csrf
                        @method('PUT')

                        {{-- NAMA APLIKASI --}}
                        <div class="mb-4">
                            <label for="namaaplikasi"
                                   class="form-label fw-semibold">
                                Nama Aplikasi
                            </label>

                            <input type="text"
                                   id="namaaplikasi"
                                   name="namaaplikasi"
                                   class="form-control @error('namaaplikasi') is-invalid @enderror"
                                   value="{{ old('namaaplikasi', $pengaturan['namaaplikasi'] ?? 'SIMASDIK') }}"
                                   maxlength="150"
                                   required>

                            @error('namaaplikasi')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- NAMA LENGKAP --}}
                        <div class="mb-4">
                            <label for="namalengkap"
                                   class="form-label fw-semibold">
                                Nama Lengkap Sistem
                            </label>

                            <input type="text"
                                   id="namalengkap"
                                   name="namalengkap"
                                   class="form-control @error('namalengkap') is-invalid @enderror"
                                   value="{{ old('namalengkap', $pengaturan['namalengkap'] ?? '') }}"
                                   maxlength="255"
                                   required>

                            @error('namalengkap')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- WILAYAH --}}
                        <div class="mb-4">
                            <label for="wilayahkabupaten"
                                   class="form-label fw-semibold">
                                Wilayah Kabupaten
                            </label>

                            <input type="text"
                                   id="wilayahkabupaten"
                                   name="wilayahkabupaten"
                                   class="form-control @error('wilayahkabupaten') is-invalid @enderror"
                                   value="{{ old('wilayahkabupaten', $pengaturan['wilayahkabupaten'] ?? 'Kabupaten Aceh Tamiang') }}"
                                   maxlength="150"
                                   required>

                            @error('wilayahkabupaten')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- TIMEZONE --}}
                        <div class="mb-4">
                            <label for="timezone"
                                   class="form-label fw-semibold">
                                Zona Waktu
                            </label>

                            <select name="timezone"
                                    id="timezone"
                                    class="form-select @error('timezone') is-invalid @enderror">

                                <option value="Asia/Jakarta"
                                    @selected(old('timezone', $pengaturan['timezone'] ?? 'Asia/Jakarta') === 'Asia/Jakarta')>
                                    WIB - Asia/Jakarta
                                </option>

                                <option value="Asia/Makassar"
                                    @selected(old('timezone', $pengaturan['timezone'] ?? '') === 'Asia/Makassar')>
                                    WITA - Asia/Makassar
                                </option>

                                <option value="Asia/Jayapura"
                                    @selected(old('timezone', $pengaturan['timezone'] ?? '') === 'Asia/Jayapura')>
                                    WIT - Asia/Jayapura
                                </option>

                            </select>

                            @error('timezone')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <hr>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-1"></i>
                                Simpan Pengaturan
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>

        {{-- INFORMASI --}}
        <div class="col-lg-4">

            <div class="card border-0 shadow-sm rounded-4 mb-4">

                <div class="card-body p-4">

                    <div class="text-center mb-3">
                        <div class="rounded-circle bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center"
                             style="width: 70px; height: 70px;">
                            <i class="bi bi-mortarboard-fill fs-2"></i>
                        </div>
                    </div>

                    <h5 class="fw-bold text-center">
                        SIMASDIK
                    </h5>

                    <p class="text-muted small text-center mb-0">
                        Sistem Informasi Masa Berlaku Satuan Pendidikan.
                    </p>

                    <hr>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Wilayah</span>
                        <strong class="small text-end">
                            {{ $pengaturan['wilayahkabupaten'] ?? 'Kabupaten Aceh Tamiang' }}
                        </strong>
                    </div>

                    <div class="d-flex justify-content-between">
                        <span class="text-muted small">Zona Waktu</span>
                        <strong class="small">
                            {{ $pengaturan['timezone'] ?? 'Asia/Jakarta' }}
                        </strong>
                    </div>

                </div>
            </div>

            <div class="alert alert-info border-0 rounded-4">
                <div class="d-flex gap-2">
                    <i class="bi bi-info-circle-fill fs-5"></i>

                    <div>
                        <strong>Informasi</strong>

                        <p class="small mb-0 mt-1">
                            Pengaturan ini digunakan sebagai identitas dasar aplikasi.
                            Perubahan zona waktu pada halaman ini perlu diselaraskan
                            dengan konfigurasi waktu Laravel agar seluruh jadwal
                            dan tanggal sistem tetap konsisten.
                        </p>
                    </div>
                </div>
            </div>

        </div>

    </div>

</div>
@endsection

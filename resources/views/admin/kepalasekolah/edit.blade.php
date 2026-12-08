@extends('layouts.appadmin')

@section('title', 'Edit Kepala Sekolah')

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1">Edit Kepala Sekolah</h4>
            <p class="text-muted mb-0">
                Perbarui informasi Kepala Sekolah.
            </p>
        </div>

        <a href="{{ route('admin.kepala-sekolah.show', $kepalaSekolah->idkepala) }}"
            class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>
    </div>

    {{-- Error validasi --}}
    @if($errors->any())
    <div class="alert alert-danger">
        <strong>Periksa kembali data yang dimasukkan.</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('admin.kepala-sekolah.update', $kepalaSekolah->idkepala) }}"
        method="POST">
        @csrf
        @method('PUT')

        <div class="row g-4">

            {{-- Data utama --}}
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h6 class="fw-bold mb-0">
                            <i class="bi bi-person-badge me-2"></i>
                            Informasi Kepala Sekolah
                        </h6>
                    </div>

                    <div class="card-body">

                        <div class="mb-3">
                            <label for="idsekolah" class="form-label fw-semibold">
                                Satuan Pendidikan <span class="text-danger">*</span>
                            </label>

                            <select name="idsekolah"
                                id="idsekolah"
                                class="form-select @error('idsekolah') is-invalid @enderror"
                                required>
                                <option value="">-- Pilih Satuan Pendidikan --</option>

                                @foreach($sekolah as $item)
                                <option value="{{ $item->idsekolah }}"
                                    @selected((string) old('idsekolah', $kepalaSekolah->idsekolah) === (string) $item->idsekolah)>
                                    {{ $item->namasekolah }}
                                    {{ $item->npsn ? ' - NPSN: '.$item->npsn : '' }}
                                </option>
                                @endforeach
                            </select>

                            @error('idsekolah')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="nama" class="form-label fw-semibold">
                                Nama Kepala Sekolah <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                name="nama"
                                id="nama"
                                class="form-control @error('nama') is-invalid @enderror"
                                value="{{ old('nama', $kepalaSekolah->nama) }}"
                                maxlength="150"
                                required>

                            @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nik" class="form-label fw-semibold">NIK</label>

                                <input type="text"
                                    name="nik"
                                    id="nik"
                                    class="form-control @error('nik') is-invalid @enderror"
                                    value="{{ old('nik', $kepalaSekolah->nik) }}"
                                    maxlength="30">

                                @error('nik')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label fw-semibold">Email</label>

                                <input type="email"
                                    name="email"
                                    id="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email', $kepalaSekolah->email) }}"
                                    maxlength="150">

                                @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="nohp" class="form-label fw-semibold">Nomor HP</label>

                                <input type="text"
                                    name="nohp"
                                    id="nohp"
                                    class="form-control @error('nohp') is-invalid @enderror"
                                    value="{{ old('nohp', $kepalaSekolah->nohp) }}"
                                    maxlength="20">

                                @error('nohp')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="whatsapp" class="form-label fw-semibold">
                                    Nomor WhatsApp
                                </label>

                                <input type="text"
                                    name="whatsapp"
                                    id="whatsapp"
                                    class="form-control @error('whatsapp') is-invalid @enderror"
                                    value="{{ old('whatsapp', $kepalaSekolah->whatsapp) }}"
                                    maxlength="20">

                                @error('whatsapp')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                    </div>
                </div>

                {{-- Masa jabatan --}}
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-header bg-white py-3">
                        <h6 class="fw-bold mb-0">
                            <i class="bi bi-calendar-range me-2"></i>
                            Masa Jabatan
                        </h6>
                    </div>

                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="tanggalmulai" class="form-label fw-semibold">
                                    Tanggal Mulai
                                </label>

                                <input type="date"
                                    name="tanggalmulai"
                                    id="tanggalmulai"
                                    class="form-control @error('tanggalmulai') is-invalid @enderror"
                                    value="{{ old('tanggalmulai', $kepalaSekolah->tanggalmulai) }}">

                                @error('tanggalmulai')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="tanggalselesai" class="form-label fw-semibold">
                                    Tanggal Selesai
                                </label>

                                <input type="date"
                                    name="tanggalselesai"
                                    id="tanggalselesai"
                                    class="form-control @error('tanggalselesai') is-invalid @enderror"
                                    value="{{ old('tanggalselesai', $kepalaSekolah->tanggalselesai) }}">

                                @error('tanggalselesai')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <small class="text-muted d-block mt-2">
                            Kosongkan tanggal selesai jika belum diketahui.
                        </small>
                    </div>
                </div>

                {{-- Persetujuan WhatsApp --}}
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-header bg-white py-3">
                        <h6 class="fw-bold mb-0">
                            <i class="bi bi-whatsapp me-2"></i>
                            Persetujuan Notifikasi WhatsApp
                        </h6>
                    </div>

                    <div class="card-body">
                        <input type="hidden" name="persetujuanwhatsapp" value="0">

                        <div class="form-check">
                            <input class="form-check-input"
                                type="checkbox"
                                name="persetujuanwhatsapp"
                                id="persetujuanwhatsapp"
                                value="1"
                                @checked(old('persetujuanwhatsapp', $kepalaSekolah->persetujuanwhatsapp) == '1')>

                            <label class="form-check-label" for="persetujuanwhatsapp">
                                Kepala Sekolah menyetujui penerimaan notifikasi
                                melalui WhatsApp.
                            </label>
                        </div>

                        @if($kepalaSekolah->whatsappdiverifikasiat)
                        <small class="text-success d-block mt-2">
                            <i class="bi bi-check-circle me-1"></i>
                            Nomor WhatsApp pernah diverifikasi pada
                            {{ \Carbon\Carbon::parse($kepalaSekolah->whatsappdiverifikasiat)->format('d-m-Y H:i') }}.
                        </small>
                        @else
                        <small class="text-muted d-block mt-2">
                            Nomor WhatsApp belum diverifikasi.
                        </small>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Informasi akun --}}
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h6 class="fw-bold mb-0">
                            <i class="bi bi-person-lock me-2"></i>
                            Informasi Akun Login
                        </h6>
                    </div>

                    <div class="card-body">
                        @if($kepalaSekolah->iduser)
                        <div class="mb-3">
                            <small class="text-muted d-block mb-1">
                                Username
                            </small>
                            <strong>{{ $kepalaSekolah->username ?: '-' }}</strong>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted d-block mb-1">
                                Status Akun
                            </small>

                            @if($kepalaSekolah->aktif)
                            <span class="badge bg-success">Aktif</span>
                            @else
                            <span class="badge bg-secondary">Tidak Aktif</span>
                            @endif
                        </div>

                        <div class="alert alert-info small mb-0">
                            Akun login sudah terhubung. Perubahan nama,
                            email, dan nomor HP akan disesuaikan oleh sistem.
                        </div>
                        @else
                        <div class="alert alert-warning small mb-0">
                            Kepala Sekolah ini belum memiliki akun login.
                            Pembuatan akun dapat dilakukan melalui pengelolaan
                            pengguna.
                        </div>
                        @endif
                    </div>
                </div>

                <div class="alert alert-info mt-4">
                    <i class="bi bi-info-circle me-1"></i>
                    <small>
                        Perubahan data tidak menghapus riwayat masa jabatan
                        Kepala Sekolah.
                    </small>
                </div>

                <div class="d-grid gap-2 mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('admin.kepala-sekolah.show', $kepalaSekolah->idkepala) }}"
                        class="btn btn-light border">
                        Batal
                    </a>
                </div>
            </div>

        </div>
    </form>

</div>
@endsection
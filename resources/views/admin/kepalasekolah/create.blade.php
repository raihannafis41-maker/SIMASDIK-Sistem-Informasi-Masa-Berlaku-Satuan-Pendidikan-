@extends('layouts.appadmin')

@section('title', 'Tambah Kepala Sekolah')

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1">Tambah Kepala Sekolah</h4>
            <p class="text-muted mb-0">
                Masukkan informasi Kepala Sekolah dan masa jabatannya.
            </p>
        </div>

        <a href="{{ route('admin.kepala-sekolah.index') }}"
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

    <form action="{{ route('admin.kepala-sekolah.store') }}"
        method="POST">
        @csrf

        <div class="row g-4">

            {{-- Informasi utama --}}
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
                                    @selected((string) old('idsekolah', $idsekolah ?? '' )===(string) $item->idsekolah)>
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
                                value="{{ old('nama') }}"
                                placeholder="Masukkan nama lengkap"
                                maxlength="150"
                                required>

                            @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nik" class="form-label fw-semibold">
                                    NIK
                                </label>

                                <input type="text"
                                    name="nik"
                                    id="nik"
                                    class="form-control @error('nik') is-invalid @enderror"
                                    value="{{ old('nik') }}"
                                    placeholder="Masukkan NIK"
                                    maxlength="30">

                                @error('nik')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label fw-semibold">
                                    Email
                                </label>

                                <input type="email"
                                    name="email"
                                    id="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email') }}"
                                    placeholder="contoh@email.com"
                                    maxlength="150">

                                @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="nohp" class="form-label fw-semibold">
                                    Nomor HP
                                </label>

                                <input type="text"
                                    name="nohp"
                                    id="nohp"
                                    class="form-control @error('nohp') is-invalid @enderror"
                                    value="{{ old('nohp') }}"
                                    placeholder="08xxxxxxxxxx"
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
                                    value="{{ old('whatsapp') }}"
                                    placeholder="08xxxxxxxxxx"
                                    maxlength="20">

                                @error('whatsapp')
                                <div class="invalid-feedback">{{ $message }}</div>
                            </div>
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
                                value="{{ old('tanggalmulai') }}">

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
                                value="{{ old('tanggalselesai') }}">

                            @error('tanggalselesai')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-text mt-2">
                        Jika tanggal selesai belum diketahui, biarkan kosong.
                    </div>
                </div>
            </div>

            {{-- WhatsApp --}}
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
                            @checked(old('persetujuanwhatsapp')=='1' )>

                        <label class="form-check-label" for="persetujuanwhatsapp">
                            Kepala Sekolah menyetujui penerimaan notifikasi
                            melalui WhatsApp.
                        </label>
                    </div>

                    <small class="text-muted d-block mt-2">
                        Persetujuan ini diperlukan sebelum sistem mengirimkan
                        pengingat melalui WhatsApp.
                    </small>
                </div>
            </div>
        </div>

        {{-- Akun pengguna --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-person-lock me-2"></i>
                        Akun Login
                    </h6>
                </div>

                <div class="card-body">
                    <input type="hidden" name="buatakun" value="0">

                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input"
                            type="checkbox"
                            role="switch"
                            name="buatakun"
                            id="buatakun"
                            value="1"
                            @checked(old('buatakun')=='1' )>

                        <label class="form-check-label fw-semibold"
                            for="buatakun">
                            Buat akun Kepala Sekolah
                        </label>
                    </div>

                    <p class="text-muted small">
                        Aktifkan jika Kepala Sekolah membutuhkan akun untuk
                        masuk ke aplikasi SIMASDIK.
                    </p>

                    <div id="formAkun"
                        class="{{ old('buatakun') == '1' ? '' : 'd-none' }}">

                        <hr>

                        <div class="mb-3">
                            <label for="username" class="form-label fw-semibold">
                                Username <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                name="username"
                                id="username"
                                class="form-control @error('username') is-invalid @enderror"
                                value="{{ old('username') }}"
                                placeholder="Masukkan username">

                            @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold">
                                Password <span class="text-danger">*</span>
                            </label>

                            <input type="password"
                                name="password"
                                id="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Minimal 8 karakter">

                            @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password_confirmation"
                                class="form-label fw-semibold">
                                Konfirmasi Password
                                <span class="text-danger">*</span>
                            </label>

                            <input type="password"
                                name="password_confirmation"
                                id="password_confirmation"
                                class="form-control"
                                placeholder="Ulangi password">
                        </div>
                    </div>
                </div>
            </div>

            <div class="alert alert-info mt-4">
                <i class="bi bi-info-circle me-1"></i>
                <small>
                    Data Kepala Sekolah sebelumnya tetap disimpan sebagai
                    riwayat apabila terjadi pergantian jabatan.
                </small>
            </div>

            <div class="d-grid gap-2 mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>
                    Simpan Data
                </button>

                <a href="{{ route('admin.kepala-sekolah.index') }}"
                    class="btn btn-light border">
                    Batal
                </a>
            </div>
        </div>

</div>
</form>

</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const checkbox = document.getElementById('buatakun');
        const formAkun = document.getElementById('formAkun');

        function aturFormAkun() {
            formAkun.classList.toggle('d-none', !checkbox.checked);
        }

        checkbox.addEventListener('change', aturFormAkun);
        aturFormAkun();
    });
</script>
@endpush
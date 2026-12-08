@extends('layouts.appetugas')

@section('title', 'Edit Sekolah')
@section('page-heading', 'Edit Data Sekolah')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Edit Data Sekolah</h4>
            <p class="text-muted mb-0">Perbarui informasi satuan pendidikan.</p>
        </div>

        <a href="{{ route('petugas.sekolah.show', $sekolah->idsekolah) }}"
            class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    {{-- PESAN VALIDASI --}}
    @if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show">
        <strong>Periksa kembali data yang dimasukkan.</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <form action="{{ route('petugas.sekolah.update', $sekolah->idsekolah) }}"
        method="POST"
        enctype="multipart/form-data">

        @csrf
        @method('PUT')

        {{-- IDENTITAS SEKOLAH --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-building text-success me-2"></i>
                    Identitas Sekolah
                </h6>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label for="namasekolah" class="form-label fw-semibold">
                            Nama Sekolah <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                            name="namasekolah"
                            id="namasekolah"
                            class="form-control @error('namasekolah') is-invalid @enderror"
                            value="{{ old('namasekolah', $sekolah->namasekolah) }}"
                            required>
                        @error('namasekolah')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="npsn" class="form-label fw-semibold">NPSN</label>
                        <input type="text"
                            name="npsn"
                            id="npsn"
                            class="form-control @error('npsn') is-invalid @enderror"
                            value="{{ old('npsn', $sekolah->npsn) }}"
                            maxlength="8"
                            inputmode="numeric">
                        @error('npsn')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="idjenis" class="form-label fw-semibold">
                            Jenis Sekolah <span class="text-danger">*</span>
                        </label>
                        <select name="idjenis"
                            id="idjenis"
                            class="form-select @error('idjenis') is-invalid @enderror"
                            required>
                            <option value="">-- Pilih Jenis Sekolah --</option>

                            @foreach ($jenisSekolah as $jenis)
                            <option value="{{ $jenis->idjenis }}"
                                {{ old('idjenis', $sekolah->idjenis) == $jenis->idjenis ? 'selected' : '' }}>
                                {{ $jenis->namajenis }}
                            </option>
                            @endforeach
                        </select>
                        @error('idjenis')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="statussekolah" class="form-label fw-semibold">
                            Status Sekolah <span class="text-danger">*</span>
                        </label>
                        <select name="statussekolah"
                            id="statussekolah"
                            class="form-select @error('statussekolah') is-invalid @enderror"
                            required>
                            <option value="">-- Pilih Status --</option>

                            <option value="negeri"
                                {{ old('statussekolah', $sekolah->statussekolah) === 'negeri' ? 'selected' : '' }}>
                                Negeri
                            </option>

                            <option value="swasta"
                                {{ old('statussekolah', $sekolah->statussekolah) === 'swasta' ? 'selected' : '' }}>
                                Swasta
                            </option>
                        </select>
                        @error('statussekolah')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="tahunberdiri" class="form-label fw-semibold">
                            Tahun Berdiri
                        </label>
                        <input type="number"
                            name="tahunberdiri"
                            id="tahunberdiri"
                            class="form-control @error('tahunberdiri') is-invalid @enderror"
                            value="{{ old('tahunberdiri', $sekolah->tahunberdiri) }}"
                            min="1900"
                            max="{{ date('Y') }}">
                        @error('tahunberdiri')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="penyelenggara" class="form-label fw-semibold">
                            Penyelenggara
                        </label>
                        <input type="text"
                            name="penyelenggara"
                            id="penyelenggara"
                            class="form-control @error('penyelenggara') is-invalid @enderror"
                            value="{{ old('penyelenggara', $sekolah->penyelenggara) }}">
                        @error('penyelenggara')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- ALAMAT DAN WILAYAH --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-geo-alt text-success me-2"></i>
                    Alamat dan Wilayah
                </h6>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-12">
                        <label for="alamat" class="form-label fw-semibold">
                            Alamat Lengkap <span class="text-danger">*</span>
                        </label>
                        <textarea name="alamat"
                            id="alamat"
                            rows="3"
                            class="form-control @error('alamat') is-invalid @enderror"
                            required>{{ old('alamat', $sekolah->alamat) }}</textarea>
                        @error('alamat')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="iddesa" class="form-label fw-semibold">
                            Desa / Kelurahan <span class="text-danger">*</span>
                        </label>
                        <select name="iddesa"
                            id="iddesa"
                            class="form-select @error('iddesa') is-invalid @enderror"
                            required>
                            <option value="">-- Pilih Desa --</option>

                            @foreach ($desa as $item)
                            <option value="{{ $item->iddesa }}"
                                {{ old('iddesa', $sekolah->iddesa) == $item->iddesa ? 'selected' : '' }}>
                                {{ $item->namadesa }} — {{ $item->namakecamatan }}
                            </option>
                            @endforeach
                        </select>
                        @error('iddesa')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-2">
                        <label for="rt" class="form-label fw-semibold">RT</label>
                        <input type="text"
                            name="rt"
                            id="rt"
                            class="form-control @error('rt') is-invalid @enderror"
                            value="{{ old('rt', $sekolah->rt) }}">
                        @error('rt')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-2">
                        <label for="rw" class="form-label fw-semibold">RW</label>
                        <input type="text"
                            name="rw"
                            id="rw"
                            class="form-control @error('rw') is-invalid @enderror"
                            value="{{ old('rw', $sekolah->rw) }}">
                        @error('rw')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-2">
                        <label for="kodepos" class="form-label fw-semibold">
                            Kode Pos
                        </label>
                        <input type="text"
                            name="kodepos"
                            id="kodepos"
                            class="form-control @error('kodepos') is-invalid @enderror"
                            value="{{ old('kodepos', $sekolah->kodepos) }}"
                            maxlength="10">
                        @error('kodepos')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- INFORMASI LOKASI --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-pin-map text-success me-2"></i>
                    Informasi Lokasi
                </h6>
            </div>

            <div class="card-body">

                <div class="alert alert-info small mb-3">
                    Koordinat lokasi tidak diubah melalui halaman ini.
                    Jika alamat sekolah berubah, Petugas harus melakukan
                    pencarian dan konfirmasi ulang melalui fitur Lokasi.
                </div>

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Status Lokasi</label>
                        <input type="text"
                            class="form-control"
                            value="{{ $sekolah->statuslokasi === 'terverifikasi' ? 'Terverifikasi' : 'Belum Diverifikasi' }}"
                            readonly>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Koordinat Saat Ini
                        </label>
                        <input type="text"
                            class="form-control"
                            value="{{ $sekolah->latitude !== null && $sekolah->longitude !== null ? $sekolah->latitude . ', ' . $sekolah->longitude : 'Belum tersedia' }}"
                            readonly>
                    </div>

                </div>
            </div>
        </div>

        {{-- FOTO SEKOLAH --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-camera text-success me-2"></i>
                    Foto Sekolah
                </h6>
            </div>

            <div class="card-body">

                @if ($sekolah->fotosekolah)
                <div class="mb-3">
                    <p class="form-label fw-semibold">Foto Saat Ini</p>
                    <img src="{{ asset('storage/' . $sekolah->fotosekolah) }}"
                        alt="Foto {{ $sekolah->namasekolah }}"
                        class="img-thumbnail"
                        style="max-width: 220px; max-height: 180px; object-fit: cover;">
                </div>
                @endif

                <label for="fotosekolah" class="form-label fw-semibold">
                    Ganti Foto Sekolah
                </label>
                <input type="file"
                    name="fotosekolah"
                    id="fotosekolah"
                    class="form-control @error('fotosekolah') is-invalid @enderror"
                    accept="image/*">

                <div class="form-text">
                    Kosongkan jika tidak ingin mengganti foto. Maksimal 2 MB.
                </div>

                @error('fotosekolah')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror

            </div>
        </div>

        {{-- TOMBOL --}}
        <div class="d-flex justify-content-end flex-wrap gap-2 mb-4">

            <a href="{{ route('petugas.sekolah.show', $sekolah->idsekolah) }}"
                class="btn btn-light border">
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
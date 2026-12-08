
@extends('layouts.appadmin')

@section('title', 'Edit Data Sekolah')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1">Edit Data Sekolah</h4>
            <p class="text-muted mb-0">Perbarui informasi satuan pendidikan.</p>
        </div>

        <a href="{{ route('admin.sekolah.show', $sekolah->idsekolah) }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <div class="fw-semibold mb-2">Periksa kembali data yang dimasukkan:</div>
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.sekolah.update', $sekolah->idsekolah) }}"
          method="POST">
        @csrf
        @method('PUT')

        <div class="row g-4">

            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h6 class="fw-bold mb-0">
                            <i class="bi bi-building me-2 text-primary"></i>
                            Informasi Sekolah
                        </h6>
                    </div>

                    <div class="card-body">
                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Nama Sekolah <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       name="namasekolah"
                                       class="form-control @error('namasekolah') is-invalid @enderror"
                                       value="{{ old('namasekolah', $sekolah->namasekolah) }}"
                                       maxlength="150"
                                       required>
                                @error('namasekolah')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">NPSN</label>
                                <input type="text"
                                       name="npsn"
                                       class="form-control @error('npsn') is-invalid @enderror"
                                       value="{{ old('npsn', $sekolah->npsn) }}"
                                       maxlength="8"
                                       minlength="8"
                                       inputmode="numeric">
                                <small class="text-muted">NPSN terdiri dari 8 digit angka.</small>
                                @error('npsn')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Jenis Sekolah <span class="text-danger">*</span>
                                </label>
                                <select name="idjenis"
                                        class="form-select @error('idjenis') is-invalid @enderror"
                                        required>
                                    <option value="">Pilih Jenis Sekolah</option>
                                    @foreach($jenisSekolah as $jenis)
                                        <option value="{{ $jenis->idjenis }}"
                                            @selected((string) old('idjenis', $sekolah->idjenis) === (string) $jenis->idjenis)>
                                            {{ $jenis->namajenis }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('idjenis')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Status Sekolah <span class="text-danger">*</span>
                                </label>
                                <select name="statussekolah"
                                        class="form-select @error('statussekolah') is-invalid @enderror"
                                        required>
                                    <option value="">Pilih Status</option>
                                    <option value="negeri"
                                        @selected(old('statussekolah', $sekolah->statussekolah) === 'negeri')>
                                        Negeri
                                    </option>
                                    <option value="swasta"
                                        @selected(old('statussekolah', $sekolah->statussekolah) === 'swasta')>
                                        Swasta
                                    </option>
                                </select>
                                @error('statussekolah')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Tahun Berdiri</label>
                                <input type="number"
                                       name="tahunberdiri"
                                       class="form-control @error('tahunberdiri') is-invalid @enderror"
                                       value="{{ old('tahunberdiri', $sekolah->tahunberdiri) }}"
                                       min="1800"
                                       max="{{ now()->year }}">
                                @error('tahunberdiri')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Penyelenggara</label>
                                <input type="text"
                                       name="penyelenggara"
                                       class="form-control @error('penyelenggara') is-invalid @enderror"
                                       value="{{ old('penyelenggara', $sekolah->penyelenggara) }}"
                                       maxlength="150">
                                @error('penyelenggara')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">
                                    Alamat Sekolah <span class="text-danger">*</span>
                                </label>
                                <textarea name="alamat"
                                          rows="3"
                                          class="form-control @error('alamat') is-invalid @enderror"
                                          maxlength="255"
                                          required>{{ old('alamat', $sekolah->alamat) }}</textarea>
                                @error('alamat')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">
                                    Perubahan alamat akan membuat status lokasi kembali menjadi belum diverifikasi.
                                </small>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">RT</label>
                                <input type="text"
                                       name="rt"
                                       class="form-control @error('rt') is-invalid @enderror"
                                       value="{{ old('rt', $sekolah->rt) }}"
                                       maxlength="10">
                                @error('rt')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">RW</label>
                                <input type="text"
                                       name="rw"
                                       class="form-control @error('rw') is-invalid @enderror"
                                       value="{{ old('rw', $sekolah->rw) }}"
                                       maxlength="10">
                                @error('rw')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Kode Pos</label>
                                <input type="text"
                                       name="kodepos"
                                       class="form-control @error('kodepos') is-invalid @enderror"
                                       value="{{ old('kodepos', $sekolah->kodepos) }}"
                                       maxlength="10">
                                @error('kodepos')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">
                                    Desa / Kecamatan <span class="text-danger">*</span>
                                </label>
                                <select name="iddesa"
                                        class="form-select @error('iddesa') is-invalid @enderror"
                                        required>
                                    <option value="">Pilih Desa</option>
                                    @foreach($desa as $wilayah)
                                        <option value="{{ $wilayah->iddesa }}"
                                            @selected((string) old('iddesa', $sekolah->iddesa) === (string) $wilayah->iddesa)>
                                            {{ $wilayah->namadesa }} — {{ $wilayah->namakecamatan }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('iddesa')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h6 class="fw-bold mb-0">
                            <i class="bi bi-gear me-2 text-primary"></i>
                            Status Operasional
                        </h6>
                    </div>

                    <div class="card-body">
                        <label class="form-label fw-semibold">
                            Status Sekolah <span class="text-danger">*</span>
                        </label>

                        <select name="statusoperasional"
                                class="form-select @error('statusoperasional') is-invalid @enderror"
                                required>
                            <option value="aktif"
                                @selected(old('statusoperasional', $sekolah->statusoperasional) === 'aktif')>
                                Aktif
                            </option>
                            <option value="tutup_sementara"
                                @selected(old('statusoperasional', $sekolah->statusoperasional) === 'tutup_sementara')>
                                Tutup Sementara
                            </option>
                            <option value="tutup_permanen"
                                @selected(old('statusoperasional', $sekolah->statusoperasional) === 'tutup_permanen')>
                                Tutup Permanen
                            </option>
                        </select>

                        @error('statusoperasional')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="alert alert-info mb-0">
                            <i class="bi bi-info-circle me-2"></i>
                            <strong>Informasi:</strong>
                            <p class="small mb-0 mt-2">
                                Perubahan alamat akan mengatur ulang status verifikasi lokasi.
                                Data koordinat dan hasil verifikasi lokasi tidak diubah langsung melalui formulir ini.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="d-flex justify-content-end gap-2 mt-4">
            <a href="{{ route('admin.sekolah.show', $sekolah->idsekolah) }}"
               class="btn btn-light border">
                Batal
            </a>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-1"></i> Simpan Perubahan
            </button>
        </div>

    </form>
</div>
@endsection

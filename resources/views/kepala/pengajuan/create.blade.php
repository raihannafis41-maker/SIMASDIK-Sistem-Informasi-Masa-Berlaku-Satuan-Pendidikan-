@extends('layouts.appkepala')

@section('title', 'Buat Pengajuan Perubahan')
@section('page-heading', 'Buat Pengajuan Perubahan')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="mb-4">
        <a href="{{ route('kepala.pengajuan.index') }}"
            class="text-decoration-none text-muted small">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Pengajuan
        </a>

        <h4 class="fw-bold mt-2 mb-1">Buat Pengajuan Perubahan</h4>

        <p class="text-muted mb-0">
            Isi data yang ingin diubah. Pengajuan akan diperiksa oleh Admin.
        </p>
    </div>

    {{-- VALIDASI --}}
    @if($errors->any())
    <div class="alert alert-danger">
        <div class="fw-bold mb-2">
            Terdapat kesalahan pada pengisian formulir:
        </div>

        <ul class="mb-0">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- INFORMASI SEKOLAH --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-building me-2"></i>
                Informasi Sekolah
            </h6>
        </div>

        <div class="card-body">
            <div class="row g-3">

                <div class="col-md-6">
                    <label class="text-muted small">Nama Sekolah</label>
                    <div class="fw-semibold">
                        {{ $sekolah->namasekolah ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">NPSN</label>
                    <div class="fw-semibold">
                        {{ $sekolah->npsn ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Alamat</label>
                    <div class="fw-semibold">
                        {{ $sekolah->alamat ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Status Operasional</label>
                    <div class="fw-semibold">
                        {{ $sekolah->statusoperasional ?? '-' }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- FORM PENGAJUAN --}}
    <form action="{{ route('kepala.pengajuan.store') }}"
        method="POST">

        @csrf

        <input type="hidden"
            name="idsekolah"
            value="{{ $sekolah->idsekolah }}">

        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-pencil-square me-2"></i>
                    Formulir Perubahan Data
                </h6>
            </div>

            <div class="card-body">

                {{-- JENIS PERUBAHAN --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Jenis Perubahan
                        <span class="text-danger">*</span>
                    </label>

                    <select name="jenisperubahan"
                        class="form-select @error('jenisperubahan') is-invalid @enderror"
                        required>

                        <option value="">-- Pilih Jenis Perubahan --</option>

                        <option value="Perubahan Identitas Sekolah"
                            @selected(old('jenisperubahan')==='Perubahan Identitas Sekolah' )>
                            Perubahan Identitas Sekolah
                        </option>

                        <option value="Perubahan Alamat Sekolah"
                            @selected(old('jenisperubahan')==='Perubahan Alamat Sekolah' )>
                            Perubahan Alamat Sekolah
                        </option>

                        <option value="Perubahan Data Operasional"
                            @selected(old('jenisperubahan')==='Perubahan Data Operasional' )>
                            Perubahan Data Operasional
                        </option>

                        <option value="Perubahan Data Lainnya"
                            @selected(old('jenisperubahan')==='Perubahan Data Lainnya' )>
                            Perubahan Data Lainnya
                        </option>

                    </select>

                    @error('jenisperubahan')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <hr>

                <h6 class="fw-bold mb-3">Data yang Diusulkan</h6>

                <p class="text-muted small mb-4">
                    Isi hanya kolom yang ingin diubah. Kosongkan kolom lainnya
                    apabila tidak ada perubahan.
                </p>

                <div class="row g-3">

                    {{-- NPSN --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">NPSN</label>

                        <input type="text"
                            name="datausulan[npsn]"
                            class="form-control"
                            value="{{ old('datausulan.npsn', $sekolah->npsn) }}"
                            maxlength="5000">

                        <small class="text-muted">
                            NPSN sekolah yang diusulkan.
                        </small>
                    </div>

                    {{-- NAMA SEKOLAH --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Sekolah</label>

                        <input type="text"
                            name="datausulan[namasekolah]"
                            class="form-control"
                            value="{{ old('datausulan.namasekolah', $sekolah->namasekolah) }}"
                            maxlength="5000">
                    </div>

                    {{-- STATUS SEKOLAH --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Status Sekolah</label>

                        <input type="text"
                            name="datausulan[statussekolah]"
                            class="form-control"
                            value="{{ old('datausulan.statussekolah', $sekolah->statussekolah) }}"
                            maxlength="5000">
                    </div>

                    {{-- TAHUN BERDIRI --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tahun Berdiri</label>

                        <input type="number"
                            name="datausulan[tahunberdiri]"
                            class="form-control"
                            value="{{ old('datausulan.tahunberdiri', $sekolah->tahunberdiri) }}"
                            min="1900"
                            max="{{ date('Y') + 1 }}">
                    </div>

                    {{-- PENYELENGGARA --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Penyelenggara</label>

                        <input type="text"
                            name="datausulan[penyelenggara]"
                            class="form-control"
                            value="{{ old('datausulan.penyelenggara', $sekolah->penyelenggara) }}"
                            maxlength="5000">
                    </div>

                    {{-- ALAMAT --}}
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Alamat</label>

                        <textarea name="datausulan[alamat]"
                            class="form-control"
                            rows="3"
                            maxlength="5000">{{ old('datausulan.alamat', $sekolah->alamat) }}</textarea>
                    </div>

                    {{-- RT --}}
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">RT</label>

                        <input type="text"
                            name="datausulan[rt]"
                            class="form-control"
                            value="{{ old('datausulan.rt', $sekolah->rt) }}"
                            maxlength="5000">
                    </div>

                    {{-- RW --}}
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">RW</label>

                        <input type="text"
                            name="datausulan[rw]"
                            class="form-control"
                            value="{{ old('datausulan.rw', $sekolah->rw) }}"
                            maxlength="5000">
                    </div>

                    {{-- KODE POS --}}
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Kode Pos</label>

                        <input type="text"
                            name="datausulan[kodepos]"
                            class="form-control"
                            value="{{ old('datausulan.kodepos', $sekolah->kodepos) }}"
                            maxlength="5000">
                    </div>

                    {{-- STATUS OPERASIONAL --}}
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Status Operasional</label>

                        <input type="text"
                            name="datausulan[statusoperasional]"
                            class="form-control"
                            value="{{ old('datausulan.statusoperasional', $sekolah->statusoperasional) }}"
                            maxlength="5000">
                    </div>

                    {{-- LATITUDE --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Latitude</label>

                        <input type="text"
                            name="datausulan[latitude]"
                            class="form-control"
                            value="{{ old('datausulan.latitude', $sekolah->latitude) }}"
                            maxlength="5000">
                    </div>

                    {{-- LONGITUDE --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Longitude</label>

                        <input type="text"
                            name="datausulan[longitude]"
                            class="form-control"
                            value="{{ old('datausulan.longitude', $sekolah->longitude) }}"
                            maxlength="5000">
                    </div>

                </div>

                <hr class="my-4">

                {{-- CATATAN --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Alasan / Catatan Pengajuan
                    </label>

                    <textarea name="catatan"
                        class="form-control"
                        rows="4"
                        maxlength="2000"
                        placeholder="Jelaskan alasan perubahan data sekolah...">{{ old('catatan') }}</textarea>

                    @error('catatan')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

            </div>
        </div>

        {{-- INFORMASI --}}
        <div class="alert alert-info border-0">
            <i class="bi bi-info-circle-fill me-2"></i>
            Pengajuan perubahan tidak langsung mengubah data sekolah.
            Perubahan hanya diterapkan setelah disetujui oleh Admin.
        </div>

        {{-- TOMBOL --}}
        <div class="d-flex flex-wrap justify-content-end gap-2 mb-4">

            <a href="{{ route('kepala.pengajuan.index') }}"
                class="btn btn-light border">
                Batal
            </a>

            <button type="submit"
                class="btn btn-primary"
                onclick="return confirm('Apakah Anda yakin ingin mengirim pengajuan perubahan ini?')">
                <i class="bi bi-send me-1"></i>
                Kirim Pengajuan
            </button>

        </div>

    </form>

</div>
@endsection
@extends('layouts.appadmin')

@section('title', 'Detail Verifikasi Dokumen')

@section('content')
<div class="container-fluid py-3">

    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Detail Verifikasi Dokumen</h4>
            <p class="text-muted mb-0">
                Periksa informasi dokumen sebelum memberikan keputusan verifikasi.
            </p>
        </div>

        <a href="{{ route('admin.dokumen.verifikasi.index') }}"
            class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>
    </div>

    {{-- Informasi Status --}}
    <div class="alert
        @if ($dokumen->statusverifikasi === 'menunggu') alert-warning
        @elseif ($dokumen->statusverifikasi === 'terverifikasi') alert-success
        @elseif ($dokumen->statusverifikasi === 'ditolak') alert-danger
        @else alert-info
        @endif
        border-0 shadow-sm">

        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-info-circle-fill fs-5"></i>
            <div>
                <strong>Status Verifikasi:</strong>

                @if ($dokumen->statusverifikasi === 'menunggu')
                Menunggu Verifikasi
                @elseif ($dokumen->statusverifikasi === 'terverifikasi')
                Terverifikasi
                @elseif ($dokumen->statusverifikasi === 'ditolak')
                Ditolak
                @elseif ($dokumen->statusverifikasi === 'perlu_perbaikan')
                Perlu Perbaikan
                @else
                {{ $dokumen->statusverifikasi ?? '-' }}
                @endif
            </div>
        </div>
    </div>

    <div class="row g-4">

        {{-- Informasi Dokumen --}}
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-file-earmark-text text-primary me-2"></i>
                        Informasi Dokumen
                    </h5>
                </div>

                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-sm-5 text-muted">ID Dokumen</div>
                        <div class="col-sm-7 fw-semibold">
                            {{ $dokumen->iddokumen }}
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-3">
                        <div class="col-sm-5 text-muted">Nama Dokumen</div>
                        <div class="col-sm-7 fw-semibold">
                            {{ $dokumen->namadokumen }}
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-3">
                        <div class="col-sm-5 text-muted">Nomor Dokumen</div>
                        <div class="col-sm-7">
                            {{ $dokumen->nomordokumen ?: '-' }}
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-3">
                        <div class="col-sm-5 text-muted">Tanggal Terbit</div>
                        <div class="col-sm-7">
                            {{ $dokumen->tanggalterbit
                                ? \Carbon\Carbon::parse($dokumen->tanggalterbit)->format('d-m-Y')
                                : '-' }}
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-3">
                        <div class="col-sm-5 text-muted">Tanggal Berakhir</div>
                        <div class="col-sm-7">
                            {{ $dokumen->tanggalberakhir
                                ? \Carbon\Carbon::parse($dokumen->tanggalberakhir)->format('d-m-Y')
                                : 'Tidak dicantumkan' }}
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-3">
                        <div class="col-sm-5 text-muted">Status Dokumen</div>
                        <div class="col-sm-7">
                            {{ $dokumen->statusdokumen ?? '-' }}
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-3">
                        <div class="col-sm-5 text-muted">Tanggal Pengunggahan</div>
                        <div class="col-sm-7">
                            {{ $dokumen->createdat
                                ? \Carbon\Carbon::parse($dokumen->createdat)->format('d-m-Y H:i')
                                : '-' }}
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-sm-5 text-muted">File Dokumen</div>
                        <div class="col-sm-7">
                            <a href="{{ route('admin.dokumen.verifikasi.download', $dokumen->iddokumen) }}"
                                class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-download me-1"></i>
                                Unduh Dokumen
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Informasi Sekolah --}}
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-building text-primary me-2"></i>
                        Informasi Satuan Pendidikan
                    </h5>
                </div>

                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted d-block">Nama Sekolah</small>
                        <strong>{{ $dokumen->namasekolah }}</strong>
                    </div>

                    <hr>

                    <div class="mb-3">
                        <small class="text-muted d-block">NPSN</small>
                        <strong>{{ $dokumen->npsn ?: '-' }}</strong>
                    </div>

                    <hr>

                    <div>
                        <small class="text-muted d-block">Jenis Dokumen</small>
                        <strong>{{ $dokumen->namadokumen }}</strong>
                    </div>
                </div>
            </div>

            {{-- Informasi Verifikasi Sebelumnya --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-shield-check text-primary me-2"></i>
                        Informasi Verifikasi
                    </h5>
                </div>

                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted d-block">Verifikator</small>
                        <strong>{{ $dokumen->namaverifikator ?: 'Belum diverifikasi' }}</strong>
                    </div>

                    <hr>

                    <div class="mb-3">
                        <small class="text-muted d-block">Tanggal Verifikasi</small>
                        <strong>
                            {{ $dokumen->diverifikasipada
                                ? \Carbon\Carbon::parse($dokumen->diverifikasipada)->format('d-m-Y H:i')
                                : '-' }}
                        </strong>
                    </div>

                    <hr>

                    <div>
                        <small class="text-muted d-block">Catatan Verifikasi</small>
                        <p class="mb-0">
                            {{ $dokumen->catatan ?: 'Belum ada catatan.' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Form Proses Verifikasi --}}
    @if ($dokumen->statusverifikasi === 'menunggu')
    <div class="card border-0 shadow-sm mt-4">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-clipboard-check text-primary me-2"></i>
                Proses Verifikasi
            </h5>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.dokumen.verifikasi.update', $dokumen->iddokumen) }}"
                method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="statusverifikasi" class="form-label fw-semibold">
                        Keputusan Verifikasi <span class="text-danger">*</span>
                    </label>

                    <select name="statusverifikasi"
                        id="statusverifikasi"
                        class="form-select @error('statusverifikasi') is-invalid @enderror"
                        required>

                        <option value="">-- Pilih Keputusan --</option>

                        <option value="terverifikasi"
                            @selected(old('statusverifikasi')==='terverifikasi' )>
                            Terverifikasi
                        </option>

                        <option value="ditolak"
                            @selected(old('statusverifikasi')==='ditolak' )>
                            Ditolak
                        </option>

                        <option value="perlu_perbaikan"
                            @selected(old('statusverifikasi')==='perlu_perbaikan' )>
                            Perlu Perbaikan
                        </option>
                    </select>

                    @error('statusverifikasi')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="catatan" class="form-label fw-semibold">
                        Catatan Verifikasi
                    </label>

                    <textarea name="catatan"
                        id="catatan"
                        rows="4"
                        maxlength="1000"
                        class="form-control @error('catatan') is-invalid @enderror"
                        placeholder="Tuliskan alasan penolakan atau perbaikan jika diperlukan...">{{ old('catatan') }}</textarea>

                    @error('catatan')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <small class="text-muted">
                        Catatan wajib diisi jika dokumen ditolak atau perlu perbaikan.
                    </small>
                </div>

                <div class="alert alert-warning border-0">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    Pastikan dokumen sudah diperiksa sebelum menyimpan keputusan.
                    Keputusan yang sudah diproses tidak dapat diproses ulang melalui halaman ini.
                </div>

                <div class="d-flex flex-wrap justify-content-end gap-2">
                    <a href="{{ route('admin.dokumen.verifikasi.index') }}"
                        class="btn btn-outline-secondary">
                        Batal
                    </a>

                    <button type="submit"
                        class="btn btn-primary"
                        onclick="return confirm('Apakah Anda yakin ingin menyimpan keputusan verifikasi ini?')">
                        <i class="bi bi-save me-1"></i>
                        Simpan Verifikasi
                    </button>
                </div>

            </form>
        </div>
    </div>
    @else
    <div class="alert alert-secondary border-0 shadow-sm mt-4">
        <i class="bi bi-lock-fill me-2"></i>
        Dokumen ini sudah diproses. Form verifikasi tidak tersedia lagi.
    </div>
    @endif

</div>
@endsection
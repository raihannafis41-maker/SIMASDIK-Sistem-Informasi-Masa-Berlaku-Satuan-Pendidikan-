@extends('layouts.appetugas')

@section('title', 'Detail Verifikasi Dokumen')
@section('page-heading', 'Detail Verifikasi Dokumen')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
        <div>
            <h4 class="fw-bold mb-1">Detail Dokumen Sekolah</h4>
            <p class="text-muted mb-0">
                Periksa informasi dan file dokumen sebelum melakukan verifikasi.
            </p>
        </div>

        <a href="{{ route('petugas.dokumen.verifikasi.index') }}"
            class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    @php
    $warna = [
    'menunggu' => 'warning',
    'terverifikasi' => 'success',
    'ditolak' => 'danger',
    'perlu_perbaikan' => 'info',
    ];

    $label = [
    'menunggu' => 'Menunggu',
    'terverifikasi' => 'Terverifikasi',
    'ditolak' => 'Ditolak',
    'perlu_perbaikan' => 'Perlu Perbaikan',
    ];
    @endphp

    <div class="row g-4">

        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">Informasi Dokumen</h6>
                </div>

                <div class="card-body">
                    <table class="table table-borderless align-middle">
                        <tr>
                            <th width="35%">Nama Sekolah</th>
                            <td>{{ $dokumen->namasekolah }}</td>
                        </tr>

                        <tr>
                            <th>NPSN</th>
                            <td>{{ $dokumen->npsn }}</td>
                        </tr>

                        <tr>
                            <th>Jenis Dokumen</th>
                            <td>{{ $dokumen->namadokumen }}</td>
                        </tr>

                        <tr>
                            <th>Nomor Dokumen</th>
                            <td>{{ $dokumen->nomordokumen ?: '-' }}</td>
                        </tr>

                        <tr>
                            <th>Tanggal Terbit</th>
                            <td>
                                {{ $dokumen->tanggalterbit
                                    ? \Carbon\Carbon::parse($dokumen->tanggalterbit)->format('d-m-Y')
                                    : '-' }}
                            </td>
                        </tr>

                        <tr>
                            <th>Mulai Berlaku</th>
                            <td>
                                {{ $dokumen->mulaiberlaku
                                    ? \Carbon\Carbon::parse($dokumen->mulaiberlaku)->format('d-m-Y')
                                    : '-' }}
                            </td>
                        </tr>

                        <tr>
                            <th>Tanggal Berakhir</th>
                            <td>
                                {{ $dokumen->tanggalberakhir
                                    ? \Carbon\Carbon::parse($dokumen->tanggalberakhir)->format('d-m-Y')
                                    : '-' }}
                            </td>
                        </tr>

                        <tr>
                            <th>Status Verifikasi</th>
                            <td>
                                <span class="badge text-bg-{{ $warna[$dokumen->statusverifikasi] ?? 'secondary' }}">
                                    {{ $label[$dokumen->statusverifikasi] ?? $dokumen->statusverifikasi }}
                                </span>
                            </td>
                        </tr>

                        <tr>
                            <th>Catatan</th>
                            <td>{{ $dokumen->catatan ?: '-' }}</td>
                        </tr>

                        <tr>
                            <th>Verifikator</th>
                            <td>{{ $dokumen->namaverifikator ?: '-' }}</td>
                        </tr>

                        <tr>
                            <th>Waktu Verifikasi</th>
                            <td>
                                {{ $dokumen->diverifikasipada
                                    ? \Carbon\Carbon::parse($dokumen->diverifikasipada)->format('d-m-Y H:i')
                                    : '-' }}
                            </td>
                        </tr>
                    </table>

                    <hr>

                    <div>
                        <h6 class="fw-bold mb-3">File Dokumen</h6>

                        @if($dokumen->filedokumen)
                        <a
                            href="{{ route('petugas.dokumen.verifikasi.download', $dokumen->iddokumen) }}"
                            class="btn btn-outline-primary">
                            <i class="bi bi-download me-1"></i>
                            Unduh Dokumen
                        </a>
                        @else
                        <span class="text-danger">
                            File dokumen belum tersedia.
                        </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">Proses Verifikasi</h6>
                </div>

                <div class="card-body">

                    @if($dokumen->statusverifikasi === 'menunggu')

                    <form
                        action="{{ route('petugas.dokumen.verifikasi.update', $dokumen->iddokumen) }}"
                        method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Keputusan Verifikasi
                            </label>

                            <select
                                name="statusverifikasi"
                                id="statusverifikasi"
                                class="form-select @error('statusverifikasi') is-invalid @enderror"
                                required>
                                <option value="">Pilih Keputusan</option>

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
                            <label class="form-label fw-semibold">
                                Catatan Verifikasi
                            </label>

                            <textarea
                                name="catatan"
                                rows="4"
                                class="form-control @error('catatan') is-invalid @enderror"
                                placeholder="Tuliskan alasan jika dokumen ditolak atau perlu diperbaiki.">{{ old('catatan') }}</textarea>

                            @error('catatan')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <small class="text-muted">
                                Catatan wajib diisi jika dokumen ditolak atau perlu perbaikan.
                            </small>
                        </div>

                        <button
                            type="submit"
                            class="btn btn-primary w-100"
                            onclick="return confirm('Apakah Anda yakin ingin menyimpan hasil verifikasi ini?')">
                            <i class="bi bi-check-circle me-1"></i>
                            Simpan Hasil Verifikasi
                        </button>
                    </form>

                    @else

                    <div class="alert alert-info mb-0">
                        Dokumen ini sudah diproses dan tidak dapat diverifikasi kembali.
                    </div>

                    @endif

                </div>
            </div>
        </div>

    </div>
</div>
@endsection
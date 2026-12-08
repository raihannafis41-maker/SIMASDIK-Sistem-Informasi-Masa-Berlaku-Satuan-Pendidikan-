@extends('layouts.appetugas')

@section('title', 'Detail Verifikasi Lokasi')

@push('styles')
<link
    rel="stylesheet"
    href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<style>
    .verification-card {
        border: 0;
        border-radius: 14px;
        box-shadow: 0 3px 15px rgba(0, 0, 0, .06);
    }

    #petaVerifikasi {
        width: 100%;
        height: 380px;
        border-radius: 12px;
        z-index: 1;
    }

    .info-label {
        color: #6c757d;
        font-size: 13px;
        margin-bottom: 4px;
    }

    .info-value {
        font-weight: 600;
        color: #212529;
        overflow-wrap: anywhere;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h4 class="fw-bold mb-1">Detail Verifikasi Lokasi</h4>
            <p class="text-muted mb-0">
                Periksa kesesuaian titik lokasi sekolah pada peta.
            </p>
        </div>

        <a href="{{ route('petugas.verifikasi-lokasi.index') }}"
            class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>
    </div>

    {{-- IDENTITAS SEKOLAH --}}
    <div class="card verification-card mb-4">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-building text-success me-2"></i>
                Informasi Sekolah
            </h5>
        </div>

        <div class="card-body px-4">
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="info-label">Nama Sekolah</div>
                    <div class="info-value">
                        {{ $verifikasi->namasekolah }}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-label">NPSN</div>
                    <div class="info-value">
                        {{ $verifikasi->npsn ?: '-' }}
                    </div>
                </div>

                <div class="col-12">
                    <div class="info-label">Alamat Sekolah</div>
                    <div class="info-value">
                        {{ $verifikasi->alamat ?: '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-label">Alamat yang Dicari</div>
                    <div class="info-value">
                        {{ $verifikasi->alamatdicari ?: '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-label">Sumber Peta</div>
                    <div class="info-value">
                        {{ $verifikasi->sumberpeta ?: '-' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- PETA --}}
    <div class="card verification-card mb-4">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <h5 class="fw-bold mb-1">
                <i class="bi bi-geo-alt-fill text-danger me-2"></i>
                Peta Lokasi Sekolah
            </h5>
            <small class="text-muted">
                Periksa apakah titik pada peta sesuai dengan alamat sekolah.
            </small>
        </div>

        <div class="card-body px-4">
            @if(
            is_numeric($verifikasi->latitudeditemukan) &&
            is_numeric($verifikasi->longitudeditemukan)
            )
            <div id="petaVerifikasi"></div>

            <div class="row g-3 mt-3">
                <div class="col-md-6">
                    <div class="info-label">Latitude</div>
                    <div class="info-value">
                        {{ $verifikasi->latitudeditemukan }}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-label">Longitude</div>
                    <div class="info-value">
                        {{ $verifikasi->longitudeditemukan }}
                    </div>
                </div>
            </div>

            <div class="mt-3">
                <a href="https://www.google.com/maps?q={{ $verifikasi->latitudeditemukan }},{{ $verifikasi->longitudeditemukan }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-map me-1"></i>
                    Buka di Google Maps
                </a>
            </div>
            @else
            <div class="alert alert-warning mb-0">
                <i class="bi bi-exclamation-triangle me-2"></i>
                Koordinat lokasi belum tersedia. Lokasi belum dapat ditampilkan pada peta.
            </div>
            @endif
        </div>
    </div>

    {{-- HASIL VERIFIKASI --}}
    <div class="card verification-card mb-4">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <h5 class="fw-bold mb-1">
                <i class="bi bi-clipboard-check text-success me-2"></i>
                Pemeriksaan Lokasi
            </h5>
            <small class="text-muted">
                Pilih hasil pemeriksaan berdasarkan kondisi lokasi sebenarnya.
            </small>
        </div>

        <div class="card-body px-4">

            @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('petugas.verifikasi-lokasi.update', $verifikasi->idverifikasi) }}"
                method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Hasil Verifikasi
                    </label>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="border rounded-3 p-3 d-flex gap-2 h-100 w-100">
                                <input type="radio"
                                    name="hasilverifikasi"
                                    value="sesuai"
                                    required
                                    {{ old('hasilverifikasi') == 'sesuai' ? 'checked' : '' }}>

                                <span>
                                    <span class="d-block fw-bold text-success">
                                        <i class="bi bi-check-circle me-1"></i>
                                        Sesuai
                                    </span>
                                    <small class="text-muted">
                                        Titik lokasi sesuai dengan lokasi sekolah.
                                    </small>
                                </span>
                            </label>
                        </div>

                        <div class="col-md-6">
                            <label class="border rounded-3 p-3 d-flex gap-2 h-100 w-100">
                                <input type="radio"
                                    name="hasilverifikasi"
                                    value="tidak_sesuai"
                                    required
                                    {{ old('hasilverifikasi') == 'tidak_sesuai' ? 'checked' : '' }}>

                                <span>
                                    <span class="d-block fw-bold text-danger">
                                        <i class="bi bi-x-circle me-1"></i>
                                        Tidak Sesuai
                                    </span>
                                    <small class="text-muted">
                                        Titik lokasi tidak sesuai dengan lokasi sekolah.
                                    </small>
                                </span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="catatan" class="form-label fw-semibold">
                        Catatan Pemeriksaan
                    </label>

                    <textarea name="catatan"
                        id="catatan"
                        rows="4"
                        class="form-control"
                        placeholder="Tuliskan keterangan hasil pemeriksaan lokasi...">{{ old('catatan') }}</textarea>
                </div>

                <div class="d-flex flex-wrap justify-content-end gap-2">
                    <a href="{{ route('petugas.verifikasi-lokasi.index') }}"
                        class="btn btn-light border">
                        Batal
                    </a>

                    <button type="submit"
                        class="btn btn-success"
                        onclick="return confirm('Apakah hasil verifikasi lokasi sudah benar?')">
                        <i class="bi bi-check-circle me-1"></i>
                        Simpan Hasil Verifikasi
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

@if(
is_numeric($verifikasi->latitudeditemukan) &&
is_numeric($verifikasi->longitudeditemukan)
)
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const latitude = Number(@json($verifikasi->latitudeditemukan));
        const longitude = Number(@json($verifikasi->longitudeditemukan));

        const peta = L.map('petaVerifikasi').setView(
            [latitude, longitude],
            17
        );

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap'
        }).addTo(peta);

        L.marker([latitude, longitude])
            .addTo(peta)
            .bindPopup(@json($verifikasi->namasekolah))
            .openPopup();
    });
</script>
@endif
@endpush
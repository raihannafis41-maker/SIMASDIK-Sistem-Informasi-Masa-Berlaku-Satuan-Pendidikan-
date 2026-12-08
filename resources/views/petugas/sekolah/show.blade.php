@extends('layouts.appetugas')

@section('title', 'Detail Sekolah')
@section('page-heading', 'Detail Data Sekolah')

@push('styles')
<link rel="stylesheet"
    href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

<style>
    #petaDetailSekolah {
        width: 100%;
        height: 430px;
        border-radius: 12px;
        background: #e9ecef;
        z-index: 1;
    }

    .koordinat-box {
        background: #f8f9fa;
        border: 1px solid #e9ecef;
        border-radius: 8px;
        padding: 12px;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">

   

        <div class="d-flex gap-2">
            <a href="{{ route('petugas.sekolah.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>

            @if ($sekolah->statuspendataan !== 'terverifikasi')
            <a href="{{ route('petugas.sekolah.edit', $sekolah->idsekolah) }}"
                class="btn btn-success">
                <i class="bi bi-pencil-square me-1"></i> Edit Data
            </a>
            @endif
        </div>
    </div>

    {{-- PESAN --}}
    @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- ERROR VALIDASI --}}
    @if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show">
        <strong>Verifikasi belum berhasil.</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- IDENTITAS SEKOLAH --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="row align-items-center g-3">
                <div class="col-auto">
                    @if ($sekolah->fotosekolah)
                    <img
                        src="{{ asset('storage/' . $sekolah->fotosekolah) }}"
                        alt="Foto {{ $sekolah->namasekolah }}"
                        class="rounded border"
                        style="width: 110px; height: 110px; object-fit: cover;">
                    @else
                    <div class="rounded bg-light border d-flex align-items-center justify-content-center"
                        style="width: 110px; height: 110px;">
                        <i class="bi bi-building text-secondary" style="font-size: 2.5rem;"></i>
                    </div>
                    @endif
                </div>

                <div class="col">
                    <h4 class="fw-bold mb-1">{{ $sekolah->namasekolah }}</h4>

                    <div class="text-muted mb-2">
                        {{ $sekolah->namajenis ?? 'Jenis sekolah belum tersedia' }}

                        @if ($sekolah->npsn)
                        <span class="mx-2">|</span>
                        NPSN: {{ $sekolah->npsn }}
                        @endif
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        @if ($sekolah->statuspendataan === 'terverifikasi')
                        <span class="badge bg-success">Terverifikasi</span>
                        @elseif ($sekolah->statuspendataan === 'perlu_perbaikan')
                        <span class="badge bg-warning text-dark">Perlu Perbaikan</span>
                        @else
                        <span class="badge bg-secondary">Belum Diverifikasi</span>
                        @endif

                        @if ($sekolah->statusoperasional === 'aktif')
                        <span class="badge bg-primary">Operasional Aktif</span>
                        @elseif ($sekolah->statusoperasional === 'tutup_sementara')
                        <span class="badge bg-warning text-dark">Tutup Sementara</span>
                        @else
                        <span class="badge bg-danger">Tutup Permanen</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- VERIFIKASI PENDATAAN --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-clipboard-check text-success me-2"></i>
                Verifikasi Pendataan Sekolah
            </h6>
        </div>

        <div class="card-body">

            @if ($sekolah->statuspendataan === 'terverifikasi')

            <div class="alert alert-success mb-0">
                <i class="bi bi-check-circle-fill me-2"></i>
                <strong>Data sekolah sudah terverifikasi.</strong>
                <p class="mb-0 mt-1">
                    Pendataan sekolah ini telah dinyatakan benar oleh Petugas.
                </p>
            </div>

            @else

            <p class="text-muted mb-3">
                Periksa informasi sekolah sebelum menentukan hasil verifikasi pendataan.
            </p>

            <form
                action="{{ route('petugas.sekolah.verifikasi-pendataan', $sekolah->idsekolah) }}"
                method="POST"
                id="formVerifikasiPendataan">

                @csrf

                <div class="mb-3">
                    <label for="statuspendataan" class="form-label fw-semibold">
                        Hasil Verifikasi <span class="text-danger">*</span>
                    </label>

                    <select
                        name="statuspendataan"
                        id="statuspendataan"
                        class="form-select @error('statuspendataan') is-invalid @enderror"
                        required>

                        <option value="">-- Pilih Hasil Verifikasi --</option>

                        <option value="terverifikasi"
                            {{ old('statuspendataan') === 'terverifikasi' ? 'selected' : '' }}>
                            Terverifikasi
                        </option>

                        <option value="perlu_perbaikan"
                            {{ old('statuspendataan') === 'perlu_perbaikan' ? 'selected' : '' }}>
                            Perlu Perbaikan
                        </option>
                    </select>

                    @error('statuspendataan')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3" id="bagianCatatan" style="display: none;">
                    <label for="catatan" class="form-label fw-semibold">
                        Catatan Perbaikan <span class="text-danger">*</span>
                    </label>

                    <textarea
                        name="catatan"
                        id="catatan"
                        rows="4"
                        maxlength="2000"
                        class="form-control @error('catatan') is-invalid @enderror"
                        placeholder="Jelaskan bagian data sekolah yang perlu diperbaiki...">{{ old('catatan') }}</textarea>

                    <small class="text-muted">
                        Catatan wajib diisi jika hasil verifikasi adalah Perlu Perbaikan.
                    </small>

                    @error('catatan')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-success" id="tombolVerifikasi" disabled>
                        <i class="bi bi-check-circle me-1"></i>
                        Simpan Hasil Verifikasi
                    </button>
                </div>

            </form>

            @endif

        </div>
    </div>

    {{-- INFORMASI UMUM --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-info-circle text-success me-2"></i>
                Informasi Umum
            </h6>
        </div>

        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <small class="text-muted d-block">Nama Sekolah</small>
                    <span class="fw-semibold">{{ $sekolah->namasekolah }}</span>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block">NPSN</small>
                    <span class="fw-semibold">{{ $sekolah->npsn ?: '-' }}</span>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block">Jenis Sekolah</small>
                    <span class="fw-semibold">{{ $sekolah->namajenis ?? '-' }}</span>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block">Status Sekolah</small>
                    <span class="fw-semibold">{{ ucfirst($sekolah->statussekolah ?? '-') }}</span>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block">Tahun Berdiri</small>
                    <span class="fw-semibold">{{ $sekolah->tahunberdiri ?: '-' }}</span>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block">Penyelenggara</small>
                    <span class="fw-semibold">{{ $sekolah->penyelenggara ?: '-' }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- ALAMAT --}}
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
                    <small class="text-muted d-block">Alamat Lengkap</small>
                    <span class="fw-semibold">{{ $sekolah->alamat ?: '-' }}</span>
                </div>

                <div class="col-md-4">
                    <small class="text-muted d-block">Desa / Kelurahan</small>
                    <span class="fw-semibold">{{ $sekolah->namadesa ?? '-' }}</span>
                </div>

                <div class="col-md-4">
                    <small class="text-muted d-block">Kecamatan</small>
                    <span class="fw-semibold">{{ $sekolah->namakecamatan ?? '-' }}</span>
                </div>

                <div class="col-md-4">
                    <small class="text-muted d-block">RT / RW</small>
                    <span class="fw-semibold">
                        {{ $sekolah->rt ?: '-' }} / {{ $sekolah->rw ?: '-' }}
                    </span>
                </div>

                <div class="col-md-4">
                    <small class="text-muted d-block">Kode Pos</small>
                    <span class="fw-semibold">{{ $sekolah->kodepos ?: '-' }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- INFORMASI LOKASI --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-pin-map text-success me-2"></i>
                Informasi Lokasi Sekolah
            </h6>
        </div>

        <div class="card-body">

            <div class="row g-3 mb-4">

                <div class="col-md-6">
                    <div class="koordinat-box">
                        <small class="text-muted d-block">Latitude</small>
                        <span class="fw-semibold">
                            {{ $sekolah->latitude ?? '-' }}
                        </span>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="koordinat-box">
                        <small class="text-muted d-block">Longitude</small>
                        <span class="fw-semibold">
                            {{ $sekolah->longitude ?? '-' }}
                        </span>
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block">Place ID</small>
                    <span class="fw-semibold">{{ $sekolah->placeid ?: '-' }}</span>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block">Sumber Lokasi</small>
                    <span class="fw-semibold">{{ $sekolah->sumberlokasi ?: '-' }}</span>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block">Status Lokasi</small>

                    @if ($sekolah->statuslokasi === 'terverifikasi')
                    <span class="badge bg-success">Terverifikasi</span>
                    @elseif ($sekolah->statuslokasi === 'perlu_perbaikan')
                    <span class="badge bg-warning text-dark">Perlu Perbaikan</span>
                    @else
                    <span class="badge bg-secondary">Belum Diverifikasi</span>
                    @endif
                </div>

            </div>

            {{-- PETA JIKA KOORDINAT TERSEDIA --}}
            @if (
            is_numeric($sekolah->latitude) &&
            is_numeric($sekolah->longitude)
            )

            <div class="mb-3">
                <h6 class="fw-bold mb-1">
                    <i class="bi bi-map text-success me-2"></i>
                    Peta Lokasi Sekolah
                </h6>

                <p class="text-muted small mb-0">
                    Periksa apakah penanda peta sudah sesuai dengan lokasi sekolah sebenarnya.
                </p>
            </div>

            <div id="petaDetailSekolah"></div>

            <div class="d-flex flex-wrap gap-2 mt-3">
                <a
                    href="https://www.google.com/maps?q={{ $sekolah->latitude }},{{ $sekolah->longitude }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="btn btn-outline-success btn-sm">
                    <i class="bi bi-google me-1"></i>
                    Lihat di Google Maps
                </a>

                <a
                    href="{{ route('petugas.lokasi.index', $sekolah->idsekolah) }}"
                    class="btn btn-success btn-sm">
                    <i class="bi bi-geo-alt me-1"></i>
                    Periksa / Cari Ulang Lokasi
                </a>
            </div>

            @else

            <div class="alert alert-warning mb-0">
                <i class="bi bi-exclamation-triangle me-2"></i>
                Koordinat lokasi sekolah belum tersedia. Silakan lakukan
                pencarian lokasi terlebih dahulu.

                <div class="mt-3">
                    <a
                        href="{{ route('petugas.lokasi.index', $sekolah->idsekolah) }}"
                        class="btn btn-success btn-sm">
                        <i class="bi bi-search me-1"></i>
                        Cari Lokasi Sekolah
                    </a>
                </div>
            </div>

            @endif

        </div>
    </div>

    {{-- DATA KEPALA SEKOLAH --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-person-badge text-success me-2"></i>
                Riwayat Kepala Sekolah
            </h6>
        </div>

        <div class="card-body">
            @if ($kepalaSekolah->isNotEmpty())

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Nama Kepala Sekolah</th>
                            <th>WhatsApp</th>
                            <th>Masa Jabatan</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($kepalaSekolah as $index => $kepala)
                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td class="fw-semibold">
                                {{ $kepala->nama ?? '-' }}
                            </td>

                            <td>{{ $kepala->whatsapp ?: '-' }}</td>

                            <td>
                                {{ $kepala->tanggalmulai ?: '-' }}
                                <span class="text-muted">s/d</span>
                                {{ $kepala->tanggalselesai ?: 'Sekarang' }}
                            </td>

                            <td>
                                @if ($kepala->statusaktif)
                                <span class="badge bg-success">Aktif</span>
                                @else
                                <span class="badge bg-secondary">Tidak Aktif</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @else

            <div class="text-center text-muted py-4">
                <i class="bi bi-person-x fs-2 d-block mb-2"></i>
                Belum ada data kepala sekolah.
            </div>

            @endif
        </div>
    </div>

</div>
@endsection

@push('scripts')

{{-- JAVASCRIPT VERIFIKASI PENDATAAN --}}
@if ($sekolah->statuspendataan !== 'terverifikasi')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const statusSelect = document.getElementById('statuspendataan');
        const bagianCatatan = document.getElementById('bagianCatatan');
        const catatan = document.getElementById('catatan');
        const tombol = document.getElementById('tombolVerifikasi');

        if (!statusSelect || !bagianCatatan || !catatan || !tombol) {
            return;
        }

        function perbaruiForm() {
            const perluPerbaikan = statusSelect.value === 'perlu_perbaikan';

            bagianCatatan.style.display = perluPerbaikan ? 'block' : 'none';
            catatan.required = perluPerbaikan;
            tombol.disabled = statusSelect.value === '';

            if (!perluPerbaikan) {
                catatan.value = '';
            }
        }

        statusSelect.addEventListener('change', perbaruiForm);

        perbaruiForm();

        document.getElementById('formVerifikasiPendataan')
            .addEventListener('submit', function(event) {
                const perluPerbaikan = statusSelect.value === 'perlu_perbaikan';

                if (perluPerbaikan && catatan.value.trim() === '') {
                    event.preventDefault();
                    catatan.focus();
                    alert('Catatan perbaikan wajib diisi.');
                }
            });
    });
</script>
@endif

{{-- JAVASCRIPT PETA --}}
@if (
is_numeric($sekolah->latitude) &&
is_numeric($sekolah->longitude)
)

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const latitude = Number(@json($sekolah ->latitude));
        const longitude = Number(@json($sekolah ->longitude));
        const namaSekolah = @json($sekolah ->namasekolah);

        const petaElement = document.getElementById('petaDetailSekolah');

        if (
            !petaElement ||
            typeof L === 'undefined' ||
            !Number.isFinite(latitude) ||
            !Number.isFinite(longitude)
        ) {
            return;
        }

        const peta = L.map('petaDetailSekolah').setView(
            [latitude, longitude],
            17
        );

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(peta);

        const marker = L.marker([latitude, longitude]).addTo(peta);

        marker.bindPopup(`
            <div>
                <strong>${namaSekolah}</strong>
                <br>
                <small>Lokasi sekolah</small>
                <br>
                <small>Latitude: ${latitude}</small>
                <br>
                <small>Longitude: ${longitude}</small>
            </div>
        `).openPopup();

        setTimeout(function() {
            peta.invalidateSize();
        }, 300);

    });
</script>

@endif
@endpush
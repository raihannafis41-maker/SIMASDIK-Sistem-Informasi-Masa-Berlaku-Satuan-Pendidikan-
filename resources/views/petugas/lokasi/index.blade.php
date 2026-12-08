@extends('layouts.appetugas')

@section('title', 'Verifikasi Lokasi Sekolah')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Verifikasi Lokasi Sekolah</h4>
            <p class="text-muted mb-0">Cari dan konfirmasi titik lokasi sekolah.</p>
        </div>

        <a href="{{ route('petugas.sekolah.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    {{-- PESAN --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert-danger">
        <strong>Terjadi kesalahan:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- INFORMASI SEKOLAH --}}
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-building text-primary me-2"></i>Informasi Sekolah
            </h6>
        </div>

        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <small class="text-muted">Nama Sekolah</small>
                    <div class="fw-semibold">{{ $sekolah->namasekolah }}</div>
                </div>

                <div class="col-md-3">
                    <small class="text-muted">NPSN</small>
                    <div class="fw-semibold">{{ $sekolah->npsn ?: '-' }}</div>
                </div>

                <div class="col-md-3">
                    <small class="text-muted">Status Lokasi</small>
                    <div>
                        @if($sekolah->statuslokasi === 'terverifikasi')
                        <span class="badge bg-success">Terverifikasi</span>
                        @elseif($sekolah->statuslokasi === 'belum_diverifikasi')
                        <span class="badge bg-warning text-dark">Belum Diverifikasi</span>
                        @else
                        <span class="badge bg-secondary">
                            {{ ucfirst(str_replace('_', ' ', $sekolah->statuslokasi ?? '-')) }}
                        </span>
                        @endif
                    </div>
                </div>

                <div class="col-12">
                    <small class="text-muted">Alamat Sekolah</small>
                    <div class="fw-semibold">{{ $sekolah->alamat ?: '-' }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- FORM PENCARIAN --}}
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-search text-primary me-2"></i>Cari Lokasi Sekolah
            </h6>
        </div>

        <div class="card-body">
            <p class="text-muted small">
                Masukkan nama sekolah atau alamat lengkap untuk mencari koordinat.
            </p>

            <form action="{{ route('petugas.lokasi.cari', ['id' => $sekolah->idsekolah]) }}"
                method="POST">
                @csrf

                <div class="mb-3">
                    <label for="alamatdicari" class="form-label fw-semibold">
                        Alamat yang Dicari
                    </label>

                    <textarea
                        name="alamatdicari"
                        id="alamatdicari"
                        rows="3"
                        class="form-control @error('alamatdicari') is-invalid @enderror"
                        placeholder="Masukkan nama sekolah, desa, kecamatan, dan kabupaten"
                        required>{{ old('alamatdicari', $sekolah->alamat) }}</textarea>

                    @error('alamatdicari')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-geo-alt me-1"></i>Cari Koordinat
                </button>
            </form>
        </div>
    </div>

    {{-- KOORDINAT --}}
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-pin-map text-primary me-2"></i>Koordinat Lokasi Sekolah
            </h6>
        </div>

        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <small class="text-muted">Latitude</small>
                    <div class="fw-semibold">{{ $sekolah->latitude ?? '-' }}</div>
                </div>

                <div class="col-md-4">
                    <small class="text-muted">Longitude</small>
                    <div class="fw-semibold">{{ $sekolah->longitude ?? '-' }}</div>
                </div>

                <div class="col-md-4">
                    <small class="text-muted">Sumber Lokasi</small>
                    <div class="fw-semibold">{{ $sekolah->sumberlokasi ?? '-' }}</div>
                </div>
            </div>

            @if($sekolah->latitude !== null && $sekolah->longitude !== null)
            <a href="https://www.google.com/maps?q={{ $sekolah->latitude }},{{ $sekolah->longitude }}"
                target="_blank"
                rel="noopener noreferrer"
                class="btn btn-outline-primary btn-sm mt-3">
                <i class="bi bi-map me-1"></i>Lihat di Google Maps
            </a>
            @else
            <div class="alert alert-warning mt-3 mb-0">
                Koordinat lokasi belum tersedia. Silakan cari lokasi terlebih dahulu.
            </div>
            @endif
        </div>
    </div>

    {{-- RIWAYAT LOKASI --}}
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-clock-history text-primary me-2"></i>Riwayat Verifikasi Lokasi
            </h6>
        </div>

        <div class="card-body p-0">
            @if($riwayatLokasi->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">No.</th>
                            <th>Petugas</th>
                            <th>Koordinat</th>
                            <th>Hasil Verifikasi</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($riwayatLokasi as $index => $item)
                        <tr>
                            <td class="ps-3">{{ $index + 1 }}</td>
                            <td>{{ $item->namapetugas ?? '-' }}</td>
                            <td>
                                {{ $item->latitudeditemukan ?? '-' }},
                                {{ $item->longitudeditemukan ?? '-' }}
                            </td>
                            <td>
                                @if($item->hasilverifikasi === 'terverifikasi')
                                <span class="badge bg-success">Terverifikasi</span>
                                @elseif($item->hasilverifikasi === 'ditolak')
                                <span class="badge bg-danger">Ditolak</span>
                                @else
                                <span class="badge bg-warning text-dark">
                                    {{ ucfirst(str_replace('_', ' ', $item->hasilverifikasi ?? 'Menunggu')) }}
                                </span>
                                @endif
                            </td>
                            <td>
                                {{ $item->tanggalverifikasi
                                            ? \Carbon\Carbon::parse($item->tanggalverifikasi)->format('d-m-Y H:i')
                                            : '-' }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center text-muted py-4">
                <i class="bi bi-clock-history fs-2 d-block mb-2"></i>
                Belum ada riwayat verifikasi lokasi.
            </div>
            @endif
        </div>
    </div>

</div>
@endsection
@extends('layouts.appetugas')

@section('title', 'Verifikasi Lokasi Sekolah')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-3 bg-success bg-opacity-10 text-success p-3">
                <i class="bi bi-geo-alt-fill fs-3"></i>
            </div>

            <div>
                <h4 class="fw-bold mb-1">Verifikasi Lokasi Sekolah</h4>
                <p class="text-muted mb-0">
                    Periksa dan pastikan lokasi satuan pendidikan sesuai dengan kondisi sebenarnya.
                </p>
            </div>
        </div>

        <a href="{{ route('petugas.sekolah.index') }}"
            class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Data Sekolah
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
        <i class="bi bi-exclamation-circle-fill me-2"></i>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- INFORMASI --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body d-flex align-items-start gap-3">
            <div class="text-primary">
                <i class="bi bi-info-circle-fill fs-4"></i>
            </div>

            <div>
                <div class="fw-semibold mb-1">Informasi Verifikasi Lokasi</div>
                <p class="text-muted small mb-0">
                    Petugas melakukan pemeriksaan terhadap titik koordinat dan alamat sekolah.
                    Pastikan lokasi sesuai dengan keberadaan satuan pendidikan sebelum memberikan hasil verifikasi.
                </p>
            </div>
        </div>
    </div>

    {{-- RINGKASAN --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-warning bg-opacity-10 text-warning p-3">
                        <i class="bi bi-hourglass-split fs-3"></i>
                    </div>

                    <div>
                        <div class="text-muted small">Perlu Pemeriksaan</div>
                        <h4 class="fw-bold mb-0">
                            {{ $verifikasiLokasi->getCollection()->where('hasilverifikasi', 'perlu_pemeriksaan')->count() }}
                        </h4>
                        <small class="text-muted">Pada halaman ini</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-success bg-opacity-10 text-success p-3">
                        <i class="bi bi-check-circle fs-3"></i>
                    </div>

                    <div>
                        <div class="text-muted small">Lokasi Sesuai</div>
                        <h4 class="fw-bold mb-0">
                            {{ $verifikasiLokasi->getCollection()->where('hasilverifikasi', 'sesuai')->count() }}
                        </h4>
                        <small class="text-muted">Pada halaman ini</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-danger bg-opacity-10 text-danger p-3">
                        <i class="bi bi-exclamation-triangle fs-3"></i>
                    </div>

                    <div>
                        <div class="text-muted small">Lokasi Tidak Sesuai</div>
                        <h4 class="fw-bold mb-0">
                            {{ $verifikasiLokasi->getCollection()->where('hasilverifikasi', 'tidak_sesuai')->count() }}
                        </h4>
                        <small class="text-muted">Pada halaman ini</small>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- FILTER PENCARIAN --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-header bg-white border-0 pt-3 px-4">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-funnel text-success me-2"></i>
                Filter dan Pencarian
            </h6>
        </div>

        <div class="card-body px-4">
            <form action="{{ route('petugas.verifikasi-lokasi.index') }}"
                method="GET">

                <div class="row g-3 align-items-end">

                    <div class="col-lg-6">
                        <label for="cari" class="form-label fw-semibold">
                            Cari Sekolah
                        </label>

                        <div class="input-group">
                            <span class="input-group-text bg-light">
                                <i class="bi bi-search"></i>
                            </span>

                            <input type="text"
                                name="cari"
                                id="cari"
                                class="form-control"
                                value="{{ request('cari') }}"
                                placeholder="Nama sekolah, NPSN, atau alamat">
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <label for="hasilverifikasi" class="form-label fw-semibold">
                            Hasil Verifikasi
                        </label>

                        <select name="hasilverifikasi"
                            id="hasilverifikasi"
                            class="form-select">

                            <option value="">Semua Hasil</option>

                            <option value="perlu_pemeriksaan"
                                @selected(request('hasilverifikasi')==='perlu_pemeriksaan' )>
                                Perlu Pemeriksaan
                            </option>

                            <option value="sesuai"
                                @selected(request('hasilverifikasi')==='sesuai' )>
                                Sesuai
                            </option>

                            <option value="tidak_sesuai"
                                @selected(request('hasilverifikasi')==='tidak_sesuai' )>
                                Tidak Sesuai
                            </option>

                        </select>
                    </div>

                    <div class="col-lg-2 d-flex gap-2">
                        <button type="submit" class="btn btn-success flex-grow-1">
                            <i class="bi bi-search me-1"></i>
                            Cari
                        </button>

                        <a href="{{ route('petugas.verifikasi-lokasi.index') }}"
                            class="btn btn-outline-secondary"
                            title="Reset filter">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>

                </div>

            </form>
        </div>
    </div>

    {{-- DAFTAR VERIFIKASI --}}
    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-header bg-white border-0 p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">

                <div>
                    <h5 class="fw-bold mb-1">
                        <i class="bi bi-list-ul text-success me-2"></i>
                        Daftar Verifikasi Lokasi
                    </h5>

                    <small class="text-muted">
                        Daftar sekolah yang perlu diperiksa oleh Petugas.
                    </small>
                </div>

                <span class="badge bg-light text-dark border px-3 py-2">
                    {{ $verifikasiLokasi->total() }} Data
                </span>

            </div>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="text-center px-4" width="65">No.</th>
                            <th>Nama Sekolah</th>
                            <th>NPSN</th>
                            <th>Alamat Sekolah</th>
                            <th>Hasil Verifikasi</th>
                            <th>Status Lokasi</th>
                            <th class="text-center" width="160">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($verifikasiLokasi as $item)
                        <tr>

                            {{-- NOMOR --}}
                            <td class="text-center px-4">
                                {{ $verifikasiLokasi->firstItem() + $loop->index }}
                            </td>

                            {{-- NAMA SEKOLAH --}}
                            <td style="min-width: 190px;">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-2 bg-success bg-opacity-10 text-success p-2">
                                        <i class="bi bi-building"></i>
                                    </div>

                                    <div class="fw-semibold">
                                        {{ $item->namasekolah }}
                                    </div>
                                </div>
                            </td>

                            {{-- NPSN --}}
                            <td>
                                <span class="fw-medium">
                                    {{ $item->npsn ?: '-' }}
                                </span>
                            </td>

                            {{-- ALAMAT --}}
                            <td style="min-width: 220px; max-width: 300px;">
                                <div class="small">
                                    <i class="bi bi-geo-alt text-muted me-1"></i>
                                    {{ $item->alamatdicari ?: $item->alamat ?: '-' }}
                                </div>
                            </td>

                            {{-- HASIL VERIFIKASI --}}
                            <td>
                                @if($item->hasilverifikasi === 'sesuai')
                                <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle px-2 py-2">
                                    <i class="bi bi-check-circle me-1"></i>
                                    Sesuai
                                </span>

                                @elseif($item->hasilverifikasi === 'tidak_sesuai')
                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle px-2 py-2">
                                    <i class="bi bi-x-circle me-1"></i>
                                    Tidak Sesuai
                                </span>

                                @else
                                <span class="badge bg-warning bg-opacity-10 text-dark border border-warning-subtle px-2 py-2">
                                    <i class="bi bi-clock me-1"></i>
                                    Perlu Pemeriksaan
                                </span>
                                @endif
                            </td>

                            {{-- STATUS LOKASI --}}
                            <td>
                                @if($item->statuslokasi === 'terverifikasi')
                                <span class="badge bg-success">
                                    Terverifikasi
                                </span>

                                @elseif($item->statuslokasi === 'perlu_perbaikan')
                                <span class="badge bg-danger">
                                    Perlu Perbaikan
                                </span>

                                @else
                                <span class="badge bg-secondary">
                                    Belum Diverifikasi
                                </span>
                                @endif
                            </td>

                            {{-- AKSI --}}
                            <td class="text-center">
                                <a href="{{ route('petugas.verifikasi-lokasi.show', $item->idverifikasi) }}"
                                    class="btn btn-sm btn-success">
                                    <i class="bi bi-geo-alt me-1"></i>
                                    Periksa Lokasi
                                </a>
                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="7" class="text-center py-5">

                                <div class="mb-3">
                                    <i class="bi bi-geo-alt text-muted"
                                        style="font-size: 3.5rem;"></i>
                                </div>

                                <h6 class="fw-bold">
                                    Data Verifikasi Belum Tersedia
                                </h6>

                                <p class="text-muted mb-3">
                                    Belum ada data lokasi sekolah yang dapat ditampilkan.
                                    Pastikan sekolah sudah memiliki hasil pencarian dan konfirmasi lokasi.
                                </p>

                                <a href="{{ route('petugas.sekolah.index') }}"
                                    class="btn btn-outline-success btn-sm">
                                    <i class="bi bi-building me-1"></i>
                                    Lihat Data Sekolah
                                </a>

                            </td>
                        </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>
        </div>

        {{-- PAGINATION --}}
        @if($verifikasiLokasi->hasPages())
        <div class="card-footer bg-white border-0 p-4">

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">

                <small class="text-muted">
                    Menampilkan {{ $verifikasiLokasi->firstItem() ?? 0 }}
                    sampai {{ $verifikasiLokasi->lastItem() ?? 0 }}
                    dari {{ $verifikasiLokasi->total() }} data
                </small>

                {{ $verifikasiLokasi->withQueryString()->links() }}

            </div>

        </div>
        @endif

    </div>

</div>
@endsection
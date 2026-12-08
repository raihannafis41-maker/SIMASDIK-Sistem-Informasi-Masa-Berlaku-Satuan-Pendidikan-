@extends('layouts.appetugas')

@section('title', 'Verifikasi Lokasi Sekolah')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1">Verifikasi Lokasi Sekolah</h4>
            <p class="text-muted mb-0">
                Periksa kesesuaian titik lokasi sekolah tanpa menunggu Admin.
            </p>
        </div>

        <a href="{{ route('petugas.sekolah.index') }}"
            class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Data Sekolah
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle-fill me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- PENCARIAN --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body">
            <form action="{{ route('petugas.verifikasi-lokasi.index') }}"
                method="GET"
                class="row g-3 align-items-end">

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Cari Sekolah</label>
                    <input type="text"
                        name="cari"
                        class="form-control"
                        value="{{ request('cari') }}"
                        placeholder="Nama sekolah, NPSN, atau alamat">
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Hasil Verifikasi</label>
                    <select name="hasilverifikasi" class="form-select">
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

                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-success w-100">
                        <i class="bi bi-search"></i> Cari
                    </button>
                    <a href="{{ route('petugas.verifikasi-lokasi.index') }}"
                        class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- TABEL --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white border-0 p-4">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-geo-alt-fill text-success me-2"></i>
                Daftar Verifikasi Lokasi
            </h5>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4">No.</th>
                            <th>Nama Sekolah</th>
                            <th>NPSN</th>
                            <th>Alamat</th>
                            <th>Hasil Verifikasi</th>
                            <th>Status Lokasi</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($verifikasiLokasi as $item)
                        <tr>
                            <td class="px-4">
                                {{ $verifikasiLokasi->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <div class="fw-semibold">
                                    {{ $item->namasekolah }}
                                </div>
                            </td>

                            <td>
                                {{ $item->npsn ?: '-' }}
                            </td>

                            <td style="min-width: 220px;">
                                {{ $item->alamatdicari ?: $item->alamat ?: '-' }}
                            </td>

                            <td>
                                @if($item->hasilverifikasi === 'sesuai')
                                <span class="badge bg-success">Sesuai</span>
                                @elseif($item->hasilverifikasi === 'tidak_sesuai')
                                <span class="badge bg-danger">Tidak Sesuai</span>
                                @else
                                <span class="badge bg-warning text-dark">
                                    Perlu Pemeriksaan
                                </span>
                                @endif
                            </td>

                            <td>
                                @if($item->statuslokasi === 'terverifikasi')
                                <span class="badge bg-success">Terverifikasi</span>
                                @elseif($item->statuslokasi === 'perlu_perbaikan')
                                <span class="badge bg-danger">Perlu Perbaikan</span>
                                @else
                                <span class="badge bg-secondary">
                                    Belum Diverifikasi
                                </span>
                                @endif
                            </td>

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
                                <i class="bi bi-geo-alt text-muted fs-1"></i>
                                <h6 class="fw-bold mt-3">Belum Ada Data Verifikasi</h6>
                                <p class="text-muted mb-0">
                                    Pastikan sekolah sudah memiliki hasil pencarian dan konfirmasi lokasi.
                                </p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($verifikasiLokasi->hasPages())
        <div class="card-footer bg-white border-0 p-4">
            {{ $verifikasiLokasi->links() }}
        </div>
        @endif
    </div>

</div>
@endsection
@extends('layouts.appadmin')

@section('title', 'Verifikasi Lokasi Sekolah')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Verifikasi Lokasi Sekolah</h4>
            <p class="text-muted mb-0">
                Kelola dan periksa kesesuaian lokasi satuan pendidikan.
            </p>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-1"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-circle me-1"></i>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- DAFTAR VERIFIKASI --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            {{-- FILTER PENCARIAN --}}
            <form method="GET"
                action="{{ route('admin.lokasi.index') }}"
                class="row g-3 mb-4">

                <div class="col-md-5">
                    <label class="form-label fw-semibold">Pencarian</label>
                    <input
                        type="text"
                        name="cari"
                        class="form-control"
                        placeholder="Nama sekolah, NPSN, atau alamat..."
                        value="{{ request('cari') }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Hasil Verifikasi</label>
                    <select name="hasilverifikasi" class="form-select">
                        <option value="">Semua Hasil</option>

                        <option value="sesuai"
                            @selected(request('hasilverifikasi')==='sesuai' )>
                            Sesuai
                        </option>

                        <option value="tidak_sesuai"
                            @selected(request('hasilverifikasi')==='tidak_sesuai' )>
                            Tidak Sesuai
                        </option>

                        <option value="perlu_pemeriksaan"
                            @selected(request('hasilverifikasi')==='perlu_pemeriksaan' )>
                            Perlu Pemeriksaan
                        </option>
                    </select>
                </div>

                <div class="col-md-3 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search me-1"></i>
                        Cari
                    </button>

                    <a href="{{ route('admin.lokasi.index') }}"
                        class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-clockwise me-1"></i>
                        Reset
                    </a>
                </div>

            </form>

            {{-- TABEL --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th width="55">No.</th>
                            <th>Nama Sekolah</th>
                            <th>NPSN</th>
                            <th>Alamat Dicari</th>
                            <th>Status Lokasi</th>
                            <th>Hasil Verifikasi</th>
                            <th>Pemeriksa</th>
                            <th width="110" class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($verifikasiLokasi as $item)
                        <tr>
                            {{-- NOMOR --}}
                            <td>
                                {{ $verifikasiLokasi->firstItem() + $loop->index }}
                            </td>

                            {{-- NAMA SEKOLAH --}}
                            <td class="fw-semibold">
                                {{ $item->namasekolah }}
                            </td>

                            {{-- NPSN --}}
                            <td>
                                {{ $item->npsn ?? '-' }}
                            </td>

                            {{-- ALAMAT --}}
                            <td>
                                {{ $item->alamatdicari ?? '-' }}
                            </td>

                            {{-- STATUS LOKASI --}}
                            <td>
                                @php
                                $statusLokasi = $item->statuslokasi ?? 'belum_diverifikasi';

                                $badgeLokasi = match($statusLokasi) {
                                'terverifikasi' => 'success',
                                'perlu_perbaikan' => 'danger',
                                default => 'warning',
                                };

                                $labelLokasi = match($statusLokasi) {
                                'terverifikasi' => 'Terverifikasi',
                                'perlu_perbaikan' => 'Perlu Perbaikan',
                                'belum_diverifikasi' => 'Belum Diverifikasi',
                                default => ucfirst(str_replace('_', ' ', $statusLokasi)),
                                };
                                @endphp

                                <span class="badge bg-{{ $badgeLokasi }}">
                                    {{ $labelLokasi }}
                                </span>
                            </td>

                            {{-- HASIL VERIFIKASI --}}
                            <td>
                                @php
                                $hasil = $item->hasilverifikasi;

                                $badgeHasil = match($hasil) {
                                'sesuai' => 'success',
                                'tidak_sesuai' => 'danger',
                                'perlu_pemeriksaan' => 'warning',
                                default => 'secondary',
                                };

                                $labelHasil = match($hasil) {
                                'sesuai' => 'Sesuai',
                                'tidak_sesuai' => 'Tidak Sesuai',
                                'perlu_pemeriksaan' => 'Perlu Pemeriksaan',
                                default => 'Belum Diverifikasi',
                                };
                                @endphp

                                <span class="badge bg-{{ $badgeHasil }}">
                                    {{ $labelHasil }}
                                </span>
                            </td>

                            {{-- PEMERIKSA --}}
                            <td>
                                {{ $item->namapemeriksa ?? '-' }}
                            </td>

                            {{-- AKSI --}}
                            <td class="text-center">
                                <a
                                    href="{{ route('admin.lokasi.show', [
                                            'idverifikasi' => $item->idverifikasi
                                        ]) }}"
                                    class="btn btn-sm btn-outline-primary"
                                    title="Lihat detail">
                                    <i class="bi bi-eye me-1"></i>
                                    Detail
                                </a>
                            </td>
                        </tr>

                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <i class="bi bi-geo-alt fs-1 text-muted"></i>

                                <p class="text-muted mt-2 mb-0">
                                    Belum ada data verifikasi lokasi.
                                </p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="mt-3">
                {{ $verifikasiLokasi->links() }}
            </div>

        </div>
    </div>

</div>
@endsection
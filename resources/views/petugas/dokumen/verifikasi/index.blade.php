@extends('layouts.appetugas')

@section('title', 'Verifikasi Dokumen')
@section('page-heading', 'Verifikasi Dokumen')

@section('content')
<div class="container-fluid">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Verifikasi Dokumen Sekolah</h4>
            <p class="text-muted mb-0">
                Periksa dokumen yang diunggah oleh Kepala Sekolah.
            </p>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
    @endif

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('petugas.dokumen.verifikasi.index') }}">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Cari Dokumen</label>
                        <input
                            type="text"
                            name="cari"
                            class="form-control"
                            value="{{ request('cari') }}"
                            placeholder="Nama sekolah, NPSN, atau nomor dokumen">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Status Verifikasi</label>
                        <select name="statusverifikasi" class="form-select">
                            <option value="">Menunggu Verifikasi</option>
                            <option value="menunggu" @selected(request('statusverifikasi')==='menunggu' )>
                                Menunggu
                            </option>
                            <option value="terverifikasi" @selected(request('statusverifikasi')==='terverifikasi' )>
                                Terverifikasi
                            </option>
                            <option value="ditolak" @selected(request('statusverifikasi')==='ditolak' )>
                                Ditolak
                            </option>
                            <option value="perlu_perbaikan" @selected(request('statusverifikasi')==='perlu_perbaikan' )>
                                Perlu Perbaikan
                            </option>
                        </select>
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search me-1"></i> Cari
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">Daftar Dokumen</h6>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center">No.</th>
                            <th>Nama Sekolah</th>
                            <th>NPSN</th>
                            <th>Jenis Dokumen</th>
                            <th>Nomor Dokumen</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($dokumen as $item)
                        <tr>
                            <td class="text-center">
                                {{ $dokumen->firstItem() + $loop->index }}
                            </td>

                            <td class="fw-semibold">
                                {{ $item->namasekolah }}
                            </td>

                            <td>{{ $item->npsn }}</td>

                            <td>{{ $item->namadokumen }}</td>

                            <td>{{ $item->nomordokumen ?: '-' }}</td>

                            <td>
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

                                <span class="badge text-bg-{{ $warna[$item->statusverifikasi] ?? 'secondary' }}">
                                    {{ $label[$item->statusverifikasi] ?? $item->statusverifikasi }}
                                </span>
                            </td>

                            <td class="text-center">
                                <a
                                    href="{{ route('petugas.dokumen.verifikasi.show', $item->iddokumen) }}"
                                    class="btn btn-sm btn-primary">
                                    <i class="bi bi-eye me-1"></i> Detail
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-folder2-open fs-2 d-block mb-2"></i>
                                Belum ada dokumen yang ditemukan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($dokumen->hasPages())
        <div class="card-footer bg-white">
            {{ $dokumen->links() }}
        </div>
        @endif
    </div>

</div>
@endsection
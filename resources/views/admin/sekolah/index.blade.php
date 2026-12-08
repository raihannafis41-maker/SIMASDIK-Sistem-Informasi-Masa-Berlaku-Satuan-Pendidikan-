@extends('layouts.appadmin')

@section('title', 'Data Sekolah')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1">Data Sekolah</h4>
            <p class="text-muted mb-0">Lihat dan pantau seluruh data satuan pendidikan.</p>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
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

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('admin.sekolah.index') }}" method="GET">
                <div class="row g-3">

                    <div class="col-lg-4">
                        <label class="form-label fw-semibold">Cari Sekolah</label>
                        <input type="text"
                            name="cari"
                            class="form-control"
                            placeholder="Nama sekolah, NPSN, atau nama petugas..."
                            value="{{ request('cari') }}">
                    </div>

                    <div class="col-lg-2">
                        <label class="form-label fw-semibold">Status Pendataan</label>
                        <select name="statuspendataan" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="belum_diverifikasi" @selected(request('statuspendataan')==='belum_diverifikasi' )>Belum Diverifikasi</option>
                            <option value="terverifikasi" @selected(request('statuspendataan')==='terverifikasi' )>Terverifikasi</option>
                            <option value="perlu_perbaikan" @selected(request('statuspendataan')==='perlu_perbaikan' )>Perlu Perbaikan</option>
                        </select>
                    </div>

                    <div class="col-lg-2">
                        <label class="form-label fw-semibold">Status Lokasi</label>
                        <select name="statuslokasi" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="belum_diverifikasi" @selected(request('statuslokasi')==='belum_diverifikasi' )>Belum Diverifikasi</option>
                            <option value="terverifikasi" @selected(request('statuslokasi')==='terverifikasi' )>Terverifikasi</option>
                            <option value="perlu_perbaikan" @selected(request('statuslokasi')==='perlu_perbaikan' )>Perlu Perbaikan</option>
                        </select>
                    </div>

                    <div class="col-lg-2">
                        <label class="form-label fw-semibold">Operasional</label>
                        <select name="statusoperasional" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="aktif" @selected(request('statusoperasional')==='aktif' )>Aktif</option>
                            <option value="tutup_sementara" @selected(request('statusoperasional')==='tutup_sementara' )>Tutup Sementara</option>
                            <option value="tutup_permanen" @selected(request('statusoperasional')==='tutup_permanen' )>Tutup Permanen</option>
                        </select>
                    </div>

                    <div class="col-lg-2 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1">
                            <i class="bi bi-search me-1"></i> Cari
                        </button>

                        <a href="{{ route('admin.sekolah.index') }}"
                            class="btn btn-outline-secondary"
                            title="Reset filter">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0">Daftar Satuan Pendidikan</h6>
                <span class="badge bg-primary">{{ $sekolah->total() }} Sekolah</span>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="text-center" width="60">No.</th>
                            <th>Nama Sekolah</th>
                            <th>NPSN</th>
                            <th>Jenis</th>
                            <th>Wilayah</th>
                            <th>Petugas Pendata</th>
                            <th>Status Pendataan</th>
                            <th>Status Lokasi</th>
                            <th>Operasional</th>
                            <th class="text-center" width="90">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($sekolah as $item)
                        <tr>
                            <td class="text-center">
                                {{ $sekolah->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <div class="fw-semibold">{{ $item->namasekolah }}</div>
                                <small class="text-muted">{{ ucfirst($item->statussekolah ?? '-') }}</small>
                            </td>

                            <td>{{ $item->npsn ?: '-' }}</td>
                            <td>{{ $item->namajenis ?? '-' }}</td>

                            <td>
                                <div>{{ $item->namadesa ?? '-' }}</div>
                                <small class="text-muted">{{ $item->namakecamatan ?? '-' }}</small>
                            </td>

                            <td>{{ $item->namapetugas ?? '-' }}</td>

                            <td>
                                @if($item->statuspendataan === 'terverifikasi')
                                <span class="badge bg-success">Terverifikasi</span>
                                @elseif($item->statuspendataan === 'perlu_perbaikan')
                                <span class="badge bg-warning text-dark">Perlu Perbaikan</span>
                                @else
                                <span class="badge bg-secondary">Belum Diverifikasi</span>
                                @endif
                            </td>

                            <td>
                                @if($item->statuslokasi === 'terverifikasi')
                                <span class="badge bg-success">Terverifikasi</span>
                                @elseif($item->statuslokasi === 'perlu_perbaikan')
                                <span class="badge bg-warning text-dark">Perlu Perbaikan</span>
                                @else
                                <span class="badge bg-secondary">Belum Diverifikasi</span>
                                @endif
                            </td>

                            <td>
                                @if($item->statusoperasional === 'aktif')
                                <span class="badge bg-success">Aktif</span>
                                @elseif($item->statusoperasional === 'tutup_sementara')
                                <span class="badge bg-warning text-dark">Tutup Sementara</span>
                                @elseif($item->statusoperasional === 'tutup_permanen')
                                <span class="badge bg-danger">Tutup Permanen</span>
                                @else
                                <span class="badge bg-secondary">-</span>
                                @endif
                            </td>

                            <td class="text-center">
                                <a href="{{ route('admin.sekolah.show', $item->idsekolah) }}"
                                    class="btn btn-sm btn-outline-primary"
                                    title="Lihat Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center py-5">
                                <i class="bi bi-building fs-1 text-muted d-block mb-2"></i>
                                <div class="fw-semibold">Data sekolah belum tersedia</div>
                                <small class="text-muted">
                                    Belum ada data yang sesuai dengan pencarian atau filter.
                                </small>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </div>

        @if($sekolah->hasPages())
        <div class="card-footer bg-white">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <small class="text-muted">
                    Menampilkan {{ $sekolah->firstItem() }}–{{ $sekolah->lastItem() }}
                    dari {{ $sekolah->total() }} data
                </small>

                {{ $sekolah->withQueryString()->links() }}
            </div>
        </div>
        @endif

    </div>
</div>
@endsection
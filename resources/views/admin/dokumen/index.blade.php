@extends(auth('web')->user()?->role === 'admin' ? 'layouts.appadmin' : 'layouts.appetugas')

@section('title', 'Data Dokumen Sekolah')

@section('content')

@php
$isAdmin = auth('web')->user()?->role === 'admin';

$daftarDokumen = $dokumen->getCollection();

$jumlahMenunggu = $daftarDokumen->where('statusverifikasi', 'menunggu')->count();
$jumlahTerverifikasi = $daftarDokumen->where('statusverifikasi', 'terverifikasi')->count();
$jumlahDitolak = $daftarDokumen->where('statusverifikasi', 'ditolak')->count();
$jumlahPerbaikan = $daftarDokumen->where('statusverifikasi', 'perlu_perbaikan')->count();
@endphp

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1">Data Dokumen Sekolah</h4>

            <p class="text-muted mb-0">
                @if($isAdmin)
                Kelola dan pantau seluruh dokumen sekolah.
                @else
                Kelola dokumen dari sekolah yang menjadi tanggung jawab Anda.
                @endif
            </p>
        </div>

        @if(!$isAdmin)
        <a href="{{ route('petugas.dokumen.create') }}"
            class="btn btn-primary">
            <i class="bi bi-cloud-arrow-up me-1"></i>
            Unggah Dokumen
        </a>
        @endif
    </div>

    {{-- ALERT --}}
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

    {{-- RINGKASAN --}}
    <div class="row g-3 mb-4">

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small mb-2">Total Dokumen</div>
                    <h3 class="fw-bold mb-0">{{ $dokumen->total() }}</h3>
                    <small class="text-muted">Seluruh hasil pencarian</small>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small mb-2">Menunggu Verifikasi</div>
                    <h3 class="fw-bold text-warning mb-0">{{ $jumlahMenunggu }}</h3>
                    <small class="text-muted">Pada halaman ini</small>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small mb-2">Terverifikasi</div>
                    <h3 class="fw-bold text-success mb-0">{{ $jumlahTerverifikasi }}</h3>
                    <small class="text-muted">Pada halaman ini</small>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small mb-2">Ditolak / Perlu Perbaikan</div>
                    <h3 class="fw-bold text-danger mb-0">
                        {{ $jumlahDitolak + $jumlahPerbaikan }}
                    </h3>
                    <small class="text-muted">Pada halaman ini</small>
                </div>
            </div>
        </div>

    </div>

    {{-- FILTER DAN PENCARIAN --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <form method="GET"
                action="{{ route($isAdmin ? 'admin.dokumen.index' : 'petugas.dokumen.index') }}">

                <div class="row g-3 align-items-end">

                    <div class="col-12 col-md-6">
                        <label for="cari" class="form-label fw-semibold">
                            Cari Dokumen
                        </label>

                        <input
                            type="text"
                            name="cari"
                            id="cari"
                            class="form-control"
                            placeholder="Nama sekolah, NPSN, nomor dokumen..."
                            value="{{ request('cari') }}">
                    </div>

                    <div class="col-12 col-md-4">
                        <label for="statusverifikasi" class="form-label fw-semibold">
                            Status Verifikasi
                        </label>

                        <select name="statusverifikasi"
                            id="statusverifikasi"
                            class="form-select">

                            <option value="">Semua Status</option>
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

                    <div class="col-12 col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-fill">
                            <i class="bi bi-search me-1"></i>
                            Cari
                        </button>

                        <a href="{{ route($isAdmin ? 'admin.dokumen.index' : 'petugas.dokumen.index') }}"
                            class="btn btn-outline-secondary"
                            title="Reset filter">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>

                </div>
            </form>

        </div>
    </div>

    {{-- TABEL DOKUMEN --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-folder2-open me-2"></i>
                Daftar Dokumen Sekolah
            </h6>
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
                            <th>Tanggal Berakhir</th>
                            <th>Status Verifikasi</th>
                            <th>Status Dokumen</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($dokumen as $index => $item)

                        <tr>
                            <td class="text-center">
                                {{ $dokumen->firstItem() + $index }}
                            </td>

                            <td class="fw-semibold">
                                {{ $item->namasekolah }}
                            </td>

                            <td>
                                {{ $item->npsn ?? '-' }}
                            </td>

                            <td>
                                {{ $item->namadokumen }}
                            </td>

                            <td>
                                {{ $item->nomordokumen ?: '-' }}
                            </td>

                            <td>
                                @if($item->tanggalberakhir)
                                {{ \Carbon\Carbon::parse($item->tanggalberakhir)->format('d-m-Y') }}
                                @else
                                <span class="text-muted">Tidak ada</span>
                                @endif
                            </td>

                            <td>
                                @switch($item->statusverifikasi)
                                @case('menunggu')
                                <span class="badge bg-warning text-dark">
                                    Menunggu
                                </span>
                                @break

                                @case('terverifikasi')
                                <span class="badge bg-success">
                                    Terverifikasi
                                </span>
                                @break

                                @case('ditolak')
                                <span class="badge bg-danger">
                                    Ditolak
                                </span>
                                @break

                                @case('perlu_perbaikan')
                                <span class="badge bg-info text-dark">
                                    Perlu Perbaikan
                                </span>
                                @break

                                @default
                                <span class="badge bg-secondary">
                                    {{ $item->statusverifikasi ?? '-' }}
                                </span>
                                @endswitch
                            </td>

                            <td>
                                @if($item->statusdokumen === 'digantikan')
                                <span class="badge bg-secondary">Digantikan</span>
                                @else
                                <span class="badge bg-primary">
                                    {{ ucfirst($item->statusdokumen ?? '-') }}
                                </span>
                                @endif
                            </td>

                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">

                                    @if($isAdmin)

                                    <a href="{{ route('admin.dokumen.verifikasi.show', $item->iddokumen) }}"
                                        class="btn btn-sm btn-outline-primary"
                                        title="Lihat detail dan verifikasi">
                                        <i class="bi bi-eye"></i>
                                        <span class="d-none d-lg-inline">Detail</span>
                                    </a>

                                    @else

                                    @if($item->filedokumen)
                                    <a href="{{ route('petugas.dokumen.download', $item->iddokumen) }}"
                                        class="btn btn-sm btn-outline-success"
                                        title="Unduh dokumen">
                                        <i class="bi bi-download"></i>
                                        <span class="d-none d-lg-inline">Unduh</span>
                                    </a>
                                    @else
                                    <span class="text-muted small">File tidak tersedia</span>
                                    @endif

                                    @endif

                                </div>
                            </td>
                        </tr>

                        @empty

                        <tr>
                            <td colspan="9" class="text-center py-5">
                                <i class="bi bi-folder-x fs-1 text-muted"></i>
                                <p class="text-muted mt-2 mb-0">
                                    Belum ada dokumen sekolah.
                                </p>
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

        </div>

        @if($dokumen->hasPages())
        <div class="card-footer bg-white">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <small class="text-muted">
                    Menampilkan {{ $dokumen->firstItem() }}–{{ $dokumen->lastItem() }}
                    dari {{ $dokumen->total() }} dokumen
                </small>

                {{ $dokumen->links() }}
            </div>
        </div>
        @endif

    </div>

</div>

@endsection
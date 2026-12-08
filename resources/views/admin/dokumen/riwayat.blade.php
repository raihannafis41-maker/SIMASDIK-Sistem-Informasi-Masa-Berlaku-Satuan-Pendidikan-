@php
$user = $user ?? auth('web')->user();

$role = $user->role;

$layout = match ($role) {
'admin' => 'layouts.appadmin',
'petugas' => 'layouts.appetugas',
'kepala_sekolah' => 'layouts.appkepala',
default => abort(403),
};

$routeIndex = match ($role) {
'admin' => 'admin.riwayat-dokumen.index',
'petugas' => 'petugas.riwayat-dokumen.index',
'kepala_sekolah' => 'kepala.riwayat-dokumen.index',
};

$routeShow = match ($role) {
'admin' => 'admin.riwayat-dokumen.show',
'petugas' => 'petugas.riwayat-dokumen.show',
'kepala_sekolah' => 'kepala.riwayat-dokumen.show',
};

$halamanDetail = isset($riwayat) &&
!($riwayat instanceof \Illuminate\Pagination\AbstractPaginator);

$statusLabel = [
'menunggu' => 'Menunggu Verifikasi',
'terverifikasi' => 'Terverifikasi',
'ditolak' => 'Ditolak',
'perlu_perbaikan' => 'Perlu Perbaikan',
];

$statusWarna = [
'menunggu' => 'warning',
'terverifikasi' => 'success',
'ditolak' => 'danger',
'perlu_perbaikan' => 'info',
];
@endphp

@extends($layout)

@section('title', $halamanDetail ? 'Detail Riwayat Dokumen' : 'Riwayat Dokumen')

@section('content')

<div class="container-fluid py-3">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">
                <i class="bi bi-clock-history me-2 text-primary"></i>
                {{ $halamanDetail ? 'Detail Riwayat Dokumen' : 'Riwayat Dokumen' }}
            </h4>

            <p class="text-muted mb-0">
                Catatan perubahan status dan proses verifikasi dokumen sekolah.
            </p>
        </div>

        @if($halamanDetail)
        <a href="{{ route($routeIndex) }}"
            class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>
        @endif
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="bi bi-exclamation-circle me-2"></i>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if($halamanDetail)

    {{-- DETAIL RIWAYAT --}}
    <div class="row g-4">

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 p-4">
                    <h5 class="fw-bold mb-0">Informasi Riwayat</h5>
                </div>

                <div class="card-body px-4 pb-4">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <small class="text-muted">Nama Sekolah</small>
                            <div class="fw-semibold">
                                {{ $riwayat->namasekolah }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">NPSN</small>
                            <div class="fw-semibold">
                                {{ $riwayat->npsn ?: '-' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Jenis Dokumen</small>
                            <div class="fw-semibold">
                                {{ $riwayat->namadokumen }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Nomor Dokumen</small>
                            <div class="fw-semibold">
                                {{ $riwayat->nomordokumen ?: '-' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Status Sebelumnya</small>
                            <div class="mt-1">
                                @if($riwayat->statuslama)
                                <span class="badge bg-secondary">
                                    {{ $statusLabel[$riwayat->statuslama] ?? ucfirst(str_replace('_', ' ', $riwayat->statuslama)) }}
                                </span>
                                @else
                                <span class="text-muted">
                                    Belum ada status sebelumnya
                                </span>
                                @endif
                            </div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Status Terbaru</small>
                            <div class="mt-1">
                                <span class="badge bg-{{ $statusWarna[$riwayat->statusbaru] ?? 'secondary' }}">
                                    {{ $statusLabel[$riwayat->statusbaru] ?? ucfirst(str_replace('_', ' ', $riwayat->statusbaru)) }}
                                </span>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Tanggal Perubahan</small>
                            <div class="fw-semibold">
                                {{ $riwayat->createdat ? \Carbon\Carbon::parse($riwayat->createdat)->translatedFormat('d F Y, H:i') : '-' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Pengguna yang Memproses</small>
                            <div class="fw-semibold">
                                {{ $riwayat->namauser ?: 'Sistem' }}
                            </div>
                        </div>

                        <div class="col-12">
                            <hr>
                            <small class="text-muted">Keterangan Perubahan</small>
                            <div class="p-3 bg-light rounded-3 mt-2">
                                {{ $riwayat->keterangan ?: 'Tidak ada keterangan.' }}
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">

                    <div class="text-muted small mb-2">ID Riwayat</div>
                    <h4 class="fw-bold">
                        #{{ $riwayat->idriwayatstatus }}
                    </h4>

                    <hr>

                    <div class="text-muted small mb-2">ID Dokumen</div>
                    <div class="fw-semibold">
                        #{{ $riwayat->iddokumen }}
                    </div>

                    <hr>

                    <div class="text-muted small mb-2">Masa Berlaku</div>
                    <div class="fw-semibold">
                        {{ $riwayat->tanggalberakhir ? \Carbon\Carbon::parse($riwayat->tanggalberakhir)->translatedFormat('d F Y') : 'Tidak memiliki masa berlaku' }}
                    </div>

                    <hr>

                    <div class="text-muted small mb-2">Status Dokumen</div>
                    <span class="badge bg-{{ $riwayat->statusdokumen === 'aktif' ? 'success' : 'secondary' }}">
                        {{ ucfirst(str_replace('_', ' ', $riwayat->statusdokumen)) }}
                    </span>

                </div>
            </div>
        </div>

    </div>

    @else

    {{-- FILTER RIWAYAT --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">

            <form method="GET"
                action="{{ route($routeIndex) }}"
                class="row g-3">

                <div class="col-lg-6">
                    <label class="form-label fw-semibold">
                        Cari Riwayat
                    </label>

                    <input type="text"
                        name="cari"
                        class="form-control"
                        placeholder="Nama sekolah, NPSN, nomor dokumen..."
                        value="{{ request('cari') }}">
                </div>

                <div class="col-lg-4">
                    <label class="form-label fw-semibold">
                        Status Perubahan
                    </label>

                    <select name="statusbaru" class="form-select">
                        <option value="">Semua Status</option>

                        @foreach($statusLabel as $value => $label)
                        <option value="{{ $value }}"
                            @selected(request('statusbaru')===$value)>
                            {{ $label }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-lg-2 d-flex align-items-end gap-2">
                    <button type="submit"
                        class="btn btn-primary flex-grow-1">
                        <i class="bi bi-search me-1"></i>
                        Cari
                    </button>

                    <a href="{{ route($routeIndex) }}"
                        class="btn btn-outline-secondary"
                        title="Reset pencarian">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>

            </form>

        </div>
    </div>

    {{-- DAFTAR RIWAYAT --}}
    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-header bg-white border-0 p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="fw-bold mb-1">
                        Daftar Riwayat Dokumen
                    </h5>

                    <small class="text-muted">
                        Total {{ $riwayat->total() }} catatan perubahan
                    </small>
                </div>

                <span class="badge bg-primary-subtle text-primary px-3 py-2">
                    <i class="bi bi-clock-history me-1"></i>
                    Riwayat
                </span>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="px-4">No.</th>
                            <th>Sekolah</th>
                            <th>Jenis Dokumen</th>
                            <th>Nomor Dokumen</th>
                            <th>Perubahan Status</th>
                            <th>Pengguna</th>
                            <th>Tanggal</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($riwayat as $item)

                        <tr>
                            <td class="px-4">
                                {{ $riwayat->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <div class="fw-semibold">
                                    {{ $item->namasekolah }}
                                </div>

                                <small class="text-muted">
                                    NPSN: {{ $item->npsn ?: '-' }}
                                </small>
                            </td>

                            <td>{{ $item->namadokumen }}</td>

                            <td>{{ $item->nomordokumen ?: '-' }}</td>

                            <td>
                                @if($item->statuslama)
                                <span class="badge bg-secondary">
                                    {{ $statusLabel[$item->statuslama] ?? $item->statuslama }}
                                </span>

                                <i class="bi bi-arrow-right mx-1"></i>
                                @else
                                <i class="bi bi-arrow-right me-1"></i>
                                @endif

                                <span class="badge bg-{{ $statusWarna[$item->statusbaru] ?? 'secondary' }}">
                                    {{ $statusLabel[$item->statusbaru] ?? $item->statusbaru }}
                                </span>
                            </td>

                            <td>
                                {{ $item->namauser ?: 'Sistem' }}
                            </td>

                            <td>
                                {{ $item->createdat ? \Carbon\Carbon::parse($item->createdat)->format('d/m/Y H:i') : '-' }}
                            </td>

                            <td class="text-center">
                                <a href="{{ route($routeShow, $item->idriwayatstatus) }}"
                                    class="btn btn-sm btn-outline-primary"
                                    title="Detail Riwayat">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>

                        @empty

                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <i class="bi bi-clock-history display-5 text-muted"></i>

                                <h6 class="fw-bold mt-3">
                                    Belum Ada Riwayat
                                </h6>

                                <p class="text-muted mb-0">
                                    Data riwayat perubahan dokumen belum tersedia.
                                </p>
                            </td>
                        </tr>

                        @endforelse
                    </tbody>

                </table>

            </div>
        </div>

        @if($riwayat->hasPages())
        <div class="card-footer bg-white border-0 p-4">
            {{ $riwayat->links() }}
        </div>
        @endif

    </div>

    @endif

</div>

@endsection
@extends('layouts.appkepala')

@section('title', 'Pengajuan Perubahan')
@section('page-heading', 'Pengajuan Perubahan')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Pengajuan Perubahan Sekolah</h4>
            <p class="text-muted mb-0">
                Kelola dan pantau pengajuan perubahan data sekolah Anda.
            </p>
        </div>

        <a href="{{ route('kepala.pengajuan.create') }}"
            class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Buat Pengajuan
        </a>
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
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- RINGKASAN --}}
    @php
    $semua = $pengajuan->total();
    $menunggu = $pengajuan->getCollection()->where('statuspengajuan', 'menunggu')->count();
    $disetujui = $pengajuan->getCollection()->where('statuspengajuan', 'disetujui')->count();
    $ditolak = $pengajuan->getCollection()->where('statuspengajuan', 'ditolak')->count();
    @endphp

    <div class="row g-3 mb-4">

        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Total Pengajuan</p>
                            <h3 class="fw-bold mb-0">{{ $semua }}</h3>
                        </div>
                        <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3">
                            <i class="bi bi-file-earmark-text fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Menunggu</p>
                            <h3 class="fw-bold mb-0">{{ $menunggu }}</h3>
                        </div>
                        <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-3">
                            <i class="bi bi-hourglass-split fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Disetujui</p>
                            <h3 class="fw-bold mb-0">{{ $disetujui }}</h3>
                        </div>
                        <div class="bg-success bg-opacity-10 text-success rounded-3 p-3">
                            <i class="bi bi-check-circle fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Ditolak</p>
                            <h3 class="fw-bold mb-0">{{ $ditolak }}</h3>
                        </div>
                        <div class="bg-danger bg-opacity-10 text-danger rounded-3 p-3">
                            <i class="bi bi-x-circle fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- FILTER --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('kepala.pengajuan.index') }}"
                method="GET"
                class="row g-2 align-items-end">

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Filter Status</label>
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="menunggu" @selected(request('status')==='menunggu' )>
                            Menunggu
                        </option>
                        <option value="disetujui" @selected(request('status')==='disetujui' )>
                            Disetujui
                        </option>
                        <option value="ditolak" @selected(request('status')==='ditolak' )>
                            Ditolak
                        </option>
                        <option value="perlu_perbaikan" @selected(request('status')==='perlu_perbaikan' )>
                            Perlu Perbaikan
                        </option>
                    </select>
                </div>

                <div class="col-md-auto">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search me-1"></i>
                        Filter
                    </button>

                    <a href="{{ route('kepala.pengajuan.index') }}"
                        class="btn btn-light border">
                        Reset
                    </a>
                </div>

            </form>
        </div>
    </div>

    {{-- TABEL PENGAJUAN --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-list-ul me-2"></i>
                Daftar Pengajuan Perubahan
            </h6>
        </div>

        <div class="card-body p-0">

            @if($pengajuan->isEmpty())

            <div class="text-center py-5">
                <i class="bi bi-inbox text-secondary"
                    style="font-size: 3.5rem;"></i>

                <h6 class="fw-bold mt-3">Belum Ada Pengajuan</h6>

                <p class="text-muted mb-3">
                    Anda belum memiliki pengajuan perubahan data sekolah.
                </p>

                <a href="{{ route('kepala.pengajuan.create') }}"
                    class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-circle me-1"></i>
                    Buat Pengajuan Pertama
                </a>
            </div>

            @else

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="px-3">No.</th>
                            <th>Jenis Perubahan</th>
                            <th>Tanggal Pengajuan</th>
                            <th>Status</th>
                            <th>Catatan Admin</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($pengajuan as $item)
                        @php
                        $status = $item->statuspengajuan ?? 'menunggu';

                        $badge = match($status) {
                        'disetujui' => 'success',
                        'ditolak' => 'danger',
                        'perlu_perbaikan' => 'info',
                        default => 'warning',
                        };

                        $label = match($status) {
                        'disetujui' => 'Disetujui',
                        'ditolak' => 'Ditolak',
                        'perlu_perbaikan' => 'Perlu Perbaikan',
                        default => 'Menunggu Verifikasi',
                        };
                        @endphp

                        <tr>
                            <td class="px-3">
                                {{ $pengajuan->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <span class="fw-semibold">
                                    {{ $item->jenisperubahan ?? '-' }}
                                </span>
                            </td>

                            <td>
                                {{ $item->createdat
                                            ? \Carbon\Carbon::parse($item->createdat)->translatedFormat('d F Y')
                                            : '-' }}
                            </td>

                            <td>
                                <span class="badge bg-{{ $badge }}-subtle text-{{ $badge }} px-3 py-2">
                                    {{ $label }}
                                </span>
                            </td>

                            <td>
                                {{ $item->catatan ?: '-' }}
                            </td>

                            <td class="text-center">
                                <a href="{{ route('kepala.pengajuan.show', $item->idpengajuan) }}"
                                    class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye me-1"></i>
                                    Detail
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

            <div class="p-3">
                {{ $pengajuan->links() }}
            </div>

            @endif

        </div>
    </div>

</div>
@endsection
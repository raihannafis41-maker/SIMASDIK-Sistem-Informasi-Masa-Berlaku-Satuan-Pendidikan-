@extends('layouts.appadmin')

@section('title', 'Pengajuan Perubahan Sekolah')

@section('content')
<div class="container-fluid">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Pengajuan Perubahan Sekolah</h4>
            <p class="text-muted mb-0">
                Daftar pengajuan perubahan data satuan pendidikan.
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
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            {{-- FILTER --}}
            <form method="GET" action="{{ url()->current() }}" class="row g-3 mb-4">

                <div class="col-md-5">
                    <label class="form-label">Nama Sekolah</label>
                    <input
                        type="text"
                        name="sekolah"
                        class="form-control"
                        placeholder="Cari nama sekolah..."
                        value="{{ request('sekolah') }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Status Pengajuan</label>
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

                <div class="col-md-3 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>

                    <a href="{{ url()->current() }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-clockwise me-1"></i> Reset
                    </a>
                </div>

            </form>

            {{-- TABEL --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th width="55">No.</th>
                            <th>Sekolah</th>
                            <th>Jenis Perubahan</th>
                            <th>Pengaju</th>
                            <th>Tanggal Pengajuan</th>
                            <th>Status</th>
                            <th width="100" class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($pengajuan as $item)

                        @php
                        $status = $item->statuspengajuan;

                        $badge = match($status) {
                        'menunggu' => 'warning',
                        'disetujui' => 'success',
                        'ditolak' => 'danger',
                        'perlu_perbaikan' => 'info',
                        default => 'secondary',
                        };

                        $labelStatus = match($status) {
                        'menunggu' => 'Menunggu',
                        'disetujui' => 'Disetujui',
                        'ditolak' => 'Ditolak',
                        'perlu_perbaikan' => 'Perlu Perbaikan',
                        default => ucfirst(str_replace('_', ' ', $status ?? '-')),
                        };
                        @endphp

                        <tr>
                            <td>
                                {{ $pengajuan->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <div class="fw-semibold">
                                    {{ $item->sekolah->namasekolah ?? '-' }}
                                </div>
                                <small class="text-muted">
                                    NPSN: {{ $item->sekolah->npsn ?? '-' }}
                                </small>
                            </td>

                            <td>
                                {{ $item->jenisperubahan ?? '-' }}
                            </td>

                            <td>
                                {{ $item->pengaju->nama ?? '-' }}
                            </td>

                            <td>
                                {{ $item->createdat
                                        ? \Carbon\Carbon::parse($item->createdat)->format('d-m-Y H:i')
                                        : '-' }}
                            </td>

                            <td>
                                <span class="badge bg-{{ $badge }}">
                                    {{ $labelStatus }}
                                </span>
                            </td>

                            <td class="text-center">
                                <a
                                    href="{{ route('admin.pengajuan.show', $item->idpengajuan) }}"
                                    class="btn btn-sm btn-outline-primary"
                                    title="Lihat detail">
                                    <i class="bi bi-eye me-1"></i> Detail
                                </a>
                            </td>
                        </tr>

                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i class="bi bi-inbox fs-1 text-muted"></i>
                                <p class="text-muted mt-2 mb-0">
                                    Belum ada pengajuan perubahan sekolah.
                                </p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="mt-3">
                {{ $pengajuan->links() }}
            </div>

        </div>
    </div>

</div>
@endsection
@extends('layouts.appetugas')

@section('title', 'Pengajuan Perubahan')
@section('page-heading', 'Pengajuan Perubahan')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Pengajuan Perubahan Sekolah</h4>
            <p class="text-muted mb-0">
                Daftar pengajuan perubahan data sekolah yang telah kamu kirim.
            </p>
        </div>

        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-primary-subtle text-primary px-3 py-2">
                Total: {{ $pengajuan->total() }} Pengajuan
            </span>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-circle-fill me-2"></i>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- FILTER --}}
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body">
            <form action="{{ route('petugas.pengajuan.index') }}"
                method="GET"
                class="row g-3 align-items-end">

                <div class="col-md-5">
                    <label for="status" class="form-label fw-semibold">
                        Filter Status Pengajuan
                    </label>

                    <select name="status" id="status" class="form-select">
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
                        <i class="bi bi-funnel me-1"></i>
                        Terapkan
                    </button>

                    <a href="{{ route('petugas.pengajuan.index') }}"
                        class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>
                        Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- DAFTAR PENGAJUAN --}}
    <div class="card border-0 shadow-sm rounded-3">

        <div class="card-header bg-white border-bottom py-3">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-file-earmark-text me-2 text-primary"></i>
                Riwayat Pengajuan Perubahan
            </h6>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="px-3">No.</th>
                            <th>Sekolah</th>
                            <th>Jenis Perubahan</th>
                            <th>Tanggal Pengajuan</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($pengajuan as $item)
                        @php
                        $status = $item->statuspengajuan;

                        $statusTampilan = match ($status) {
                        'menunggu' => [
                        'Menunggu Verifikasi',
                        'bg-warning-subtle text-warning-emphasis'
                        ],
                        'disetujui' => [
                        'Disetujui',
                        'bg-success-subtle text-success'
                        ],
                        'ditolak' => [
                        'Ditolak',
                        'bg-danger-subtle text-danger'
                        ],
                        'perlu_perbaikan' => [
                        'Perlu Perbaikan',
                        'bg-info-subtle text-info-emphasis'
                        ],
                        default => [
                        ucfirst(str_replace('_', ' ', $status ?? 'Tidak diketahui')),
                        'bg-secondary-subtle text-secondary'
                        ],
                        };

                        $tanggal = $item->createdat ?? $item->created_at ?? null;
                        @endphp

                        <tr>
                            <td class="px-3">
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
                                {{ ucfirst(str_replace('_', ' ', $item->jenisperubahan ?? '-')) }}
                            </td>

                            <td>
                                @if($tanggal)
                                {{ \Illuminate\Support\Carbon::parse($tanggal)->translatedFormat('d F Y') }}
                                @else
                                -
                                @endif
                            </td>

                            <td>
                                <span class="badge {{ $statusTampilan[1] }} px-3 py-2">
                                    {{ $statusTampilan[0] }}
                                </span>
                            </td>

                            <td class="text-center">
                                <a href="{{ route('petugas.pengajuan.show', $item->idpengajuan) }}"
                                    class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye me-1"></i>
                                    Detail
                                </a>
                            </td>
                        </tr>

                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="mb-3">
                                    <i class="bi bi-inbox text-muted"
                                        style="font-size: 3rem;"></i>
                                </div>

                                <h6 class="fw-bold">Belum Ada Pengajuan</h6>

                                <p class="text-muted mb-0">
                                    Belum terdapat data pengajuan perubahan sekolah.
                                </p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </div>

        {{-- PAGINATION --}}
        @if($pengajuan->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <small class="text-muted">
                    Menampilkan {{ $pengajuan->firstItem() }}
                    sampai {{ $pengajuan->lastItem() }}
                    dari {{ $pengajuan->total() }} pengajuan
                </small>

                {{ $pengajuan->links() }}
            </div>
        </div>
        @endif

    </div>
</div>
@endsection
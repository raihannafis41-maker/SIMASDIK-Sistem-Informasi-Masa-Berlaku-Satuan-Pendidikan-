@extends('layouts.appadmin')

@section('title', 'Aturan Notifikasi')

@section('content')
<div class="container-fluid py-3">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">
                <i class="bi bi-bell-fill text-primary me-2"></i>
                Aturan Notifikasi
            </h4>
            <p class="text-muted mb-0">
                Kelola jadwal dan pesan pengingat masa berlaku dokumen sekolah.
            </p>
        </div>

        <a href="{{ route('admin.aturan-notifikasi.create') }}"
            class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Tambah Aturan
        </a>
    </div>

    {{-- ALERT --}}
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

    {{-- RINGKASAN --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted">Total Aturan</small>
                            <h3 class="fw-bold mb-0 text-primary">
                                {{ $aturan->total() }}
                            </h3>
                        </div>
                        <i class="bi bi-list-check fs-2 text-primary"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted">Aturan Aktif</small>
                            <h3 class="fw-bold mb-0 text-success">
                                {{ $aturan->getCollection()->where('aktif', 1)->count() }}
                            </h3>
                        </div>
                        <i class="bi bi-bell-fill fs-2 text-success"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted">Aturan Nonaktif</small>
                            <h3 class="fw-bold mb-0 text-secondary">
                                {{ $aturan->getCollection()->where('aktif', 0)->count() }}
                            </h3>
                        </div>
                        <i class="bi bi-bell-slash fs-2 text-secondary"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- TABEL ATURAN --}}
    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-header bg-white border-0 p-4">
            <h5 class="fw-bold mb-1">Daftar Aturan Pengingat</h5>
            <small class="text-muted">
                Pengiriman pengingat berdasarkan jarak hari menuju atau setelah tanggal berakhir dokumen.
            </small>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="px-4">No.</th>
                            <th>Nama Aturan</th>
                            <th>Jenis Dokumen</th>
                            <th>Waktu Pengingat</th>
                            <th>Template Pesan</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($aturan as $item)

                        <tr>
                            <td class="px-4">
                                {{ $aturan->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <span class="fw-semibold">
                                    {{ $item->namaaturan }}
                                </span>
                            </td>

                            <td>
                                {{ $item->namadokumen ?? 'Semua Jenis Dokumen' }}
                            </td>

                            <td>
                                @if($item->hari > 0)
                                <span class="badge bg-info text-dark">
                                    H-{{ $item->hari }}
                                </span>
                                <div class="small text-muted mt-1">
                                    {{ $item->hari }} hari sebelum berakhir
                                </div>
                                @elseif($item->hari === 0)
                                <span class="badge bg-warning text-dark">
                                    Hari H
                                </span>
                                <div class="small text-muted mt-1">
                                    Pada tanggal berakhir
                                </div>
                                @else
                                <span class="badge bg-danger">
                                    H+{{ abs($item->hari) }}
                                </span>
                                <div class="small text-muted mt-1">
                                    {{ abs($item->hari) }} hari setelah berakhir
                                </div>
                                @endif
                            </td>

                            <td style="min-width: 220px; max-width: 300px;">
                                <span class="text-muted small">
                                    {{ \Illuminate\Support\Str::limit($item->templatepesan, 90) }}
                                </span>
                            </td>

                            <td>
                                @if($item->aktif)
                                <span class="badge bg-success">
                                    <i class="bi bi-check-circle me-1"></i>
                                    Aktif
                                </span>
                                @else
                                <span class="badge bg-secondary">
                                    <i class="bi bi-pause-circle me-1"></i>
                                    Nonaktif
                                </span>
                                @endif
                            </td>

                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">

                                    <a href="{{ route('admin.aturan-notifikasi.edit', $item->idaturan) }}"
                                        class="btn btn-sm btn-outline-warning"
                                        title="Edit Aturan">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form action="{{ route('admin.aturan-notifikasi.destroy', $item->idaturan) }}"
                                        method="POST"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus aturan notifikasi ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                            title="Hapus Aturan">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                        @empty

                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i class="bi bi-bell-slash display-4 text-muted"></i>
                                <h6 class="fw-bold mt-3">
                                    Belum Ada Aturan Notifikasi
                                </h6>
                                <p class="text-muted mb-3">
                                    Belum ada aturan pengingat yang tersedia.
                                </p>

                                <a href="{{ route('admin.aturan-notifikasi.create') }}"
                                    class="btn btn-primary btn-sm">
                                    <i class="bi bi-plus-circle me-1"></i>
                                    Tambah Aturan
                                </a>
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

        </div>

        @if($aturan->hasPages())
        <div class="card-footer bg-white border-0 p-4">
            {{ $aturan->links() }}
        </div>
        @endif

    </div>

    {{-- KETERANGAN --}}
    <div class="alert alert-info border-0 rounded-4 mt-4">
        <div class="d-flex gap-2">
            <i class="bi bi-info-circle-fill fs-5"></i>
            <div>
                <strong>Informasi:</strong>
                <p class="mb-0 small">
                    Aturan H-90 sampai H-1 digunakan sebagai pengingat sebelum dokumen berakhir.
                    Aturan Hari H dikirim pada tanggal berakhir, sedangkan H+7 digunakan sebagai
                    pengingat setelah dokumen melewati tanggal berakhir.
                </p>
            </div>
        </div>
    </div>

</div>
@endsection
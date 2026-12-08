@extends('layouts.appadmin')

@section('title', 'Data Pelayanan')

@section('content')
@php
$statusLabel = [
'menunggu' => 'Menunggu',
'sedang_dilayani' => 'Sedang Dilayani',
'ditunda' => 'Ditunda',
'selesai' => 'Selesai',
'dibatalkan' => 'Dibatalkan',
];

$statusWarna = [
'menunggu' => 'warning',
'sedang_dilayani' => 'primary',
'ditunda' => 'secondary',
'selesai' => 'success',
'dibatalkan' => 'danger',
];

$prioritasLabel = [
'rendah' => 'Rendah',
'normal' => 'Normal',
'tinggi' => 'Tinggi',
'mendesak' => 'Mendesak',
];

$prioritasWarna = [
'rendah' => 'secondary',
'normal' => 'info',
'tinggi' => 'warning',
'mendesak' => 'danger',
];
@endphp

<div class="container-fluid py-3">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">
                <i class="bi bi-headset text-primary me-2"></i>
                Monitoring Pelayanan
            </h4>
            <p class="text-muted mb-0">
                Pantau seluruh permintaan pelayanan sekolah dan aktivitas Petugas.
            </p>
        </div>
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

        @foreach([
        ['label' => 'Total Permintaan', 'key' => 'total', 'icon' => 'bi-collection', 'color' => 'primary'],
        ['label' => 'Menunggu', 'key' => 'menunggu', 'icon' => 'bi-hourglass-split', 'color' => 'warning'],
        ['label' => 'Sedang Dilayani', 'key' => 'sedang_dilayani', 'icon' => 'bi-person-workspace', 'color' => 'info'],
        ['label' => 'Selesai', 'key' => 'selesai', 'icon' => 'bi-check-circle', 'color' => 'success'],
        ] as $item)

        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted">{{ $item['label'] }}</small>
                            <h3 class="fw-bold text-{{ $item['color'] }} mb-0">
                                {{ $ringkasan[$item['key']] ?? 0 }}
                            </h3>
                        </div>
                        <i class="bi {{ $item['icon'] }} fs-2 text-{{ $item['color'] }}"></i>
                    </div>
                </div>
            </div>
        </div>

        @endforeach

    </div>

    {{-- FILTER --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">

            <form method="GET" action="{{ route('admin.permintaan.index') }}">

                <div class="row g-2">

                    <div class="col-lg-5">
                        <input
                            type="text"
                            name="cari"
                            class="form-control"
                            placeholder="Cari nomor permintaan, sekolah, atau judul..."
                            value="{{ request('cari') }}">
                    </div>

                    <div class="col-lg-3">
                        <select name="status" class="form-select">
                            <option value="">Semua Status</option>

                            @foreach($statusLabel as $kode => $label)
                            <option value="{{ $kode }}"
                                @selected(request('status')===$kode)>
                                {{ $label }}
                            </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="col-lg-2">
                        <select name="prioritas" class="form-select">
                            <option value="">Semua Prioritas</option>

                            @foreach($prioritasLabel as $kode => $label)
                            <option value="{{ $kode }}"
                                @selected(request('prioritas')===$kode)>
                                {{ $label }}
                            </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="col-lg-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-fill">
                            <i class="bi bi-search"></i>
                        </button>

                        <a href="{{ route('admin.permintaan.index') }}"
                            class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>

                </div>

            </form>

        </div>
    </div>

    {{-- TABEL --}}
    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-header bg-white border-0 p-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h5 class="fw-bold mb-1">Daftar Permintaan Pelayanan</h5>
                    <small class="text-muted">
                        Seluruh permintaan pelayanan yang tercatat dalam sistem.
                    </small>
                </div>

                <span class="badge bg-primary px-3 py-2">
                    {{ $permintaan->total() }} Permintaan
                </span>
            </div>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="px-4">No.</th>
                            <th>Nomor Permintaan</th>
                            <th>Sekolah</th>
                            <th>Jenis Pelayanan</th>
                            <th>Prioritas</th>
                            <th>Petugas</th>
                            <th>Status</th>
                            <th>Tanggal Pengajuan</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($permintaan as $item)

                        @php
                        $petugas = $item->petugas ?? null;
                        @endphp

                        <tr>

                            <td class="px-4">
                                {{ $permintaan->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <span class="fw-semibold">
                                    {{ $item->nomorpermintaan }}
                                </span>
                            </td>

                            <td>
                                <div class="fw-semibold">
                                    {{ $item->namasekolah }}
                                </div>
                                <small class="text-muted">
                                    {{ $item->npsn ?: 'NPSN belum tersedia' }}
                                </small>
                            </td>

                            <td>
                                {{ $item->jenispelayanan }}
                            </td>

                            <td>
                                <span class="badge bg-{{ $prioritasWarna[$item->prioritas] ?? 'secondary' }}">
                                    {{ $prioritasLabel[$item->prioritas] ?? $item->prioritas }}
                                </span>
                            </td>

                            <td>
                                @if($petugas)
                                <span class="fw-semibold">
                                    {{ $petugas->nama }}
                                </span>
                                @else
                                <span class="text-muted">
                                    Belum diambil
                                </span>
                                @endif
                            </td>

                            <td>
                                <span class="badge bg-{{ $statusWarna[$item->statuspermintaan] ?? 'secondary' }}">
                                    {{ $statusLabel[$item->statuspermintaan] ?? $item->statuspermintaan }}
                                </span>
                            </td>

                            <td>
                                {{ $item->dibuatpada
                                        ? \Carbon\Carbon::parse($item->dibuatpada)->format('d/m/Y H:i')
                                        : '-' }}
                            </td>

                            <td class="text-center">
                                <a href="{{ route('admin.permintaan.show', $item->idpermintaan) }}"
                                    class="btn btn-sm btn-outline-primary"
                                    title="Detail Permintaan">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="9" class="text-center py-5">
                                <i class="bi bi-inbox display-4 text-muted"></i>
                                <h6 class="fw-bold mt-3">
                                    Belum Ada Permintaan Pelayanan
                                </h6>
                                <p class="text-muted mb-0">
                                    Data permintaan pelayanan belum tersedia.
                                </p>
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        @if($permintaan->hasPages())
        <div class="card-footer bg-white border-0 p-4">
            {{ $permintaan->withQueryString()->links() }}
        </div>
        @endif

    </div>

</div>
@endsection
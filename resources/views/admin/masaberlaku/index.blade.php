@extends('layouts.appadmin')

@section('title', 'Monitoring Masa Berlaku')

@section('content')
@php
$warnaStatus = [
'menunggu_verifikasi' => 'secondary',
'digantikan' => 'dark',
'tidak_berlaku' => 'secondary',
'berlaku' => 'success',
'segera_berakhir' => 'warning',
'berakhir_hari_ini' => 'danger',
'kedaluwarsa' => 'danger',
'belum_ada_dokumen' => 'secondary',
];

$ikonStatus = [
'menunggu_verifikasi' => 'bi-hourglass-split',
'digantikan' => 'bi-arrow-left-right',
'tidak_berlaku' => 'bi-file-earmark-x',
'berlaku' => 'bi-check-circle',
'segera_berakhir' => 'bi-exclamation-triangle',
'berakhir_hari_ini' => 'bi-calendar-x',
'kedaluwarsa' => 'bi-x-circle',
'belum_ada_dokumen' => 'bi-file-earmark-plus',
];

$labelStatus = [
'menunggu_verifikasi' => 'Menunggu Verifikasi',
'digantikan' => 'Digantikan',
'tidak_berlaku' => 'Tidak Berlaku',
'berlaku' => 'Berlaku',
'segera_berakhir' => 'Segera Berakhir',
'berakhir_hari_ini' => 'Berakhir Hari Ini',
'kedaluwarsa' => 'Kedaluwarsa',
'belum_ada_dokumen' => 'Belum Ada Dokumen',
];
@endphp

<div class="container-fluid py-3">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">
                <i class="bi bi-calendar-check text-primary me-2"></i>
                Monitoring Masa Berlaku Dokumen
            </h4>
            <p class="text-muted mb-0">
                Pantau masa berlaku izin operasional dan sertifikat akreditasi sekolah.
            </p>
        </div>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-circle me-2"></i>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- RINGKASAN --}}
    <div class="row g-3 mb-4">

        @foreach([
        ['label' => 'Total Dokumen', 'key' => 'total', 'icon' => 'bi-files', 'color' => 'primary'],
        ['label' => 'Berlaku', 'key' => 'berlaku', 'icon' => 'bi-check-circle', 'color' => 'success'],
        ['label' => 'Segera Berakhir', 'key' => 'segera_berakhir', 'icon' => 'bi-exclamation-triangle', 'color' => 'warning'],
        ['label' => 'Kedaluwarsa', 'key' => 'kedaluwarsa', 'icon' => 'bi-x-circle', 'color' => 'danger'],
        ] as $item)

        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted">
                                {{ $item['label'] }}
                            </small>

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

    {{-- RINGKASAN TAMBAHAN --}}
    <div class="row g-3 mb-4">

        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted">Berakhir Hari Ini</small>
                        <h4 class="fw-bold text-danger mb-0">
                            {{ $ringkasan['berakhir_hari_ini'] ?? 0 }}
                        </h4>
                    </div>
                    <i class="bi bi-calendar-x fs-2 text-danger"></i>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted">Menunggu Verifikasi</small>
                        <h4 class="fw-bold text-secondary mb-0">
                            {{ $ringkasan['menunggu_verifikasi'] ?? 0 }}
                        </h4>
                    </div>
                    <i class="bi bi-hourglass-split fs-2 text-secondary"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- FILTER --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">

            <form method="GET" action="{{ route('admin.masa-berlaku.index') }}">

                <div class="row g-2">

                    <div class="col-lg-6">
                        <input
                            type="text"
                            name="cari"
                            class="form-control"
                            placeholder="Cari nama sekolah, NPSN, atau nomor dokumen..."
                            value="{{ request('cari') }}">
                    </div>

                    <div class="col-lg-3">
                        <select name="status" class="form-select">
                            <option value="">Semua Status Masa Berlaku</option>

                            @foreach($labelStatus as $kode => $label)
                            <option value="{{ $kode }}"
                                @selected(request('status')===$kode)>
                                {{ $label }}
                            </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="col-lg-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-fill">
                            <i class="bi bi-search me-1"></i>
                            Cari
                        </button>

                        <a href="{{ route('admin.masa-berlaku.index') }}"
                            class="btn btn-outline-secondary"
                            title="Reset Filter">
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
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h5 class="fw-bold mb-1">Daftar Masa Berlaku Dokumen</h5>
                    <small class="text-muted">
                        Informasi masa berlaku berdasarkan data dokumen sekolah.
                    </small>
                </div>

                <span class="badge bg-primary px-3 py-2">
                    {{ $dataDokumen->total() }} Data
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
                            <th>Tanggal Berakhir</th>
                            <th>Sisa Masa Berlaku</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($dataDokumen as $item)

                        @php
                        $kode = $item->kodestatus ?? 'belum_ada_dokumen';
                        $warna = $warnaStatus[$kode] ?? 'secondary';
                        $ikon = $ikonStatus[$kode] ?? 'bi-file-earmark';
                        $label = $labelStatus[$kode] ?? ($item->statusmasaberlaku ?? 'Belum Ada Dokumen');
                        @endphp

                        <tr>

                            <td class="px-4">
                                {{ $dataDokumen->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <div class="fw-semibold">
                                    {{ $item->namasekolah }}
                                </div>
                                <small class="text-muted">
                                    NPSN: {{ $item->npsn ?: '-' }}
                                </small>
                            </td>

                            <td>
                                {{ $item->namadokumen ?: '-' }}
                            </td>

                            <td>
                                {{ $item->nomordokumen ?: '-' }}
                            </td>

                            <td>
                                {{ $item->tanggalberakhir
                                        ? \Carbon\Carbon::parse($item->tanggalberakhir)->format('d/m/Y')
                                        : 'Tidak terbatas' }}
                            </td>

                            <td>
                                @if($item->sisahari !== null)
                                @if($item->sisahari > 0)
                                <span class="fw-semibold">
                                    {{ $item->sisahari }} hari lagi
                                </span>
                                @elseif($item->sisahari === 0)
                                <span class="fw-semibold text-danger">
                                    Hari ini
                                </span>
                                @else
                                <span class="fw-semibold text-danger">
                                    Lewat {{ abs($item->sisahari) }} hari
                                </span>
                                @endif
                                @else
                                <span class="text-muted">-</span>
                                @endif
                            </td>

                            <td>
                                <span class="badge bg-{{ $warna }}">
                                    <i class="bi {{ $ikon }} me-1"></i>
                                    {{ $label }}
                                </span>
                            </td>

                            {{-- AKSI --}}
                            <td class="text-center">
                                @if(!empty($item->iddokumen))
                                <a href="{{ route('admin.masa-berlaku.show', [
                                                'iddokumen' => $item->iddokumen
                                            ]) }}"
                                    class="btn btn-sm btn-outline-primary"
                                    title="Lihat Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @else
                                <span class="text-muted"
                                    title="Sekolah belum memiliki dokumen">
                                    <i class="bi bi-dash-circle"></i>
                                </span>
                                @endif
                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <i class="bi bi-calendar2-check display-4 text-muted"></i>
                                <h6 class="fw-bold mt-3">
                                    Tidak Ada Data Dokumen
                                </h6>
                                <p class="text-muted mb-0">
                                    Data masa berlaku dokumen belum tersedia atau tidak sesuai filter.
                                </p>
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>
        </div>

        @if($dataDokumen->hasPages())
        <div class="card-footer bg-white border-0 p-4">
            {{ $dataDokumen->withQueryString()->links() }}
        </div>
        @endif

    </div>

</div>
@endsection
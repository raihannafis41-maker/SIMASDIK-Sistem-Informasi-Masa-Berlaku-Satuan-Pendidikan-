@extends('layouts.appkepala')

@section('title', 'Masa Berlaku Dokumen')
@section('page-heading', 'Masa Berlaku Dokumen')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Masa Berlaku Dokumen</h4>
            <p class="text-muted mb-0">
                Pantau masa berlaku dokumen Izin Operasional dan Akreditasi sekolah.
            </p>
        </div>

        <a href="{{ route('kepala.dokumen.create') }}" class="btn btn-primary">
            <i class="bi bi-file-earmark-plus me-1"></i>
            Tambah / Perpanjang Dokumen
        </a>
    </div>

    {{-- STATISTIK --}}
    @php
    $kartu = [
    'total' => [
    'judul' => 'Total Dokumen',
    'ikon' => 'bi-file-earmark-text',
    'warna' => 'primary',
    ],
    'berlaku' => [
    'judul' => 'Masih Berlaku',
    'ikon' => 'bi-check-circle',
    'warna' => 'success',
    ],
    'segera_berakhir' => [
    'judul' => 'Segera Berakhir',
    'ikon' => 'bi-clock-history',
    'warna' => 'warning',
    ],
    'berakhir_hari_ini' => [
    'judul' => 'Berakhir Hari Ini',
    'ikon' => 'bi-calendar-x',
    'warna' => 'danger',
    ],
    'kedaluwarsa' => [
    'judul' => 'Kedaluwarsa',
    'ikon' => 'bi-exclamation-circle',
    'warna' => 'danger',
    ],
    'belum_ada_dokumen' => [
    'judul' => 'Belum Ada Dokumen',
    'ikon' => 'bi-file-earmark-plus',
    'warna' => 'secondary',
    ],
    ];
    @endphp

    <div class="row g-3 mb-4">
        @foreach ($kartu as $kode => $item)
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-{{ $item['warna'] }} bg-opacity-10
                                    text-{{ $item['warna'] }} p-3">
                        <i class="bi {{ $item['ikon'] }} fs-3"></i>
                    </div>

                    <div>
                        <div class="text-muted small">{{ $item['judul'] }}</div>
                        <h4 class="fw-bold mb-0">
                            {{ $statistik[$kode] ?? 0 }}
                        </h4>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- PESAN --}}
    @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-1"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-circle me-1"></i>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- FILTER DAN PENCARIAN --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('kepala.masa-berlaku.index') }}" method="GET">
                <div class="row g-3">

                    <div class="col-md-5">
                        <label class="form-label fw-semibold">Cari Dokumen</label>
                        <input
                            type="text"
                            name="cari"
                            class="form-control"
                            value="{{ $cari ?? request('cari') }}"
                            placeholder="Nomor dokumen atau nama sekolah">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Status Masa Berlaku</label>
                        <select name="status" class="form-select">
                            <option value="">Semua Status</option>

                            @foreach ([
                            'berlaku' => 'Masih Berlaku',
                            'segera_berakhir' => 'Segera Berakhir',
                            'berakhir_hari_ini' => 'Berakhir Hari Ini',
                            'kedaluwarsa' => 'Kedaluwarsa',
                            'menunggu_verifikasi' => 'Menunggu Verifikasi',
                            'digantikan' => 'Digantikan',
                            'tidak_berlaku' => 'Tidak Berlaku',
                            'belum_ada_dokumen' => 'Belum Ada Dokumen',
                            ] as $value => $label)
                            <option value="{{ $value }}"
                                {{ ($filter ?? request('status')) == $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary flex-fill">
                            <i class="bi bi-search me-1"></i> Cari
                        </button>

                        <a
                            href="{{ route('kepala.masa-berlaku.index') }}"
                            class="btn btn-outline-secondary"
                            title="Reset pencarian">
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
            <h5 class="fw-bold mb-0">
                <i class="bi bi-calendar-check me-2 text-primary"></i>
                Daftar Masa Berlaku Dokumen
            </h5>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="px-3">No.</th>
                            <th>Jenis Dokumen</th>
                            <th>Nomor Dokumen</th>
                            <th>Tanggal Terbit</th>
                            <th>Tanggal Berakhir</th>
                            <th>Sisa Hari</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($dokumen as $index => $item)

                        @php
                        // Kode status untuk menentukan warna badge.
                        $kodeStatus = $item->kodestatus
                        ?? $item->kodemasa
                        ?? null;

                        // Nama status untuk ditampilkan.
                        $labelStatus = $item->statusmasaberlaku
                        ?? $item->statusmasa
                        ?? 'Tidak diketahui';

                        $warna = match ($kodeStatus) {
                        'berlaku' => 'success',
                        'segera_berakhir' => 'warning',
                        'berakhir_hari_ini' => 'danger',
                        'kedaluwarsa' => 'danger',
                        'menunggu_verifikasi' => 'info',
                        'digantikan' => 'secondary',
                        'tidak_berlaku' => 'dark',
                        'belum_ada_dokumen' => 'secondary',
                        default => 'secondary',
                        };

                        // Nama jenis dokumen dari Controller.
                        $namaJenis = $item->namajenis
                        ?? 'Jenis Dokumen Tidak Diketahui';

                        $nomor = method_exists($dokumen, 'firstItem')
                        ? (($dokumen->firstItem() ?? 0) + $index)
                        : ($index + 1);
                        @endphp

                        <tr>

                            <td class="px-3">{{ $nomor }}</td>

                            <td>
                                <span class="fw-semibold">
                                    {{ $namaJenis }}
                                </span>
                            </td>

                            <td>
                                {{ $item->nomordokumen ?? '-' }}
                            </td>

                            <td>
                                {{ $item->tanggalterbit
                                        ? \Carbon\Carbon::parse($item->tanggalterbit)->format('d-m-Y')
                                        : '-' }}
                            </td>

                            <td>
                                {{ $item->tanggalberakhir
                                        ? \Carbon\Carbon::parse($item->tanggalberakhir)->format('d-m-Y')
                                        : '-' }}
                            </td>

                            <td>
                                @if ($item->sisahari !== null)
                                @if ($item->sisahari < 0)
                                    <span class="text-danger fw-semibold">
                                    Terlambat {{ abs($item->sisahari) }} hari
                                    </span>
                                    @elseif ($item->sisahari === 0)
                                    <span class="text-danger fw-semibold">
                                        Hari ini
                                    </span>
                                    @else
                                    <span class="fw-semibold">
                                        {{ $item->sisahari }} hari
                                    </span>
                                    @endif
                                    @else
                                    -
                                    @endif
                            </td>

                            <td>
                                <span class="badge bg-{{ $warna }}">
                                    {{ $labelStatus }}
                                </span>
                            </td>

                            <td class="text-center">
                                @if (!empty($item->iddokumen))
                                <a
                                    href="{{ route('kepala.masa-berlaku.show', $item->iddokumen) }}"
                                    class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye me-1"></i>
                                    Detail
                                </a>
                                @else
                                <span class="text-muted small">
                                    Belum tersedia
                                </span>
                                @endif
                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <i class="bi bi-folder2-open fs-1 text-muted"></i>

                                <p class="fw-semibold mt-2 mb-1">
                                    Belum ada data masa berlaku
                                </p>

                                <small class="text-muted">
                                    Data dokumen sekolah akan ditampilkan di sini.
                                </small>
                            </td>
                        </tr>

                        @endforelse
                    </tbody>

                </table>

            </div>
        </div>

        {{-- PAGINATION --}}
        @if ($dokumen instanceof \Illuminate\Pagination\AbstractPaginator)
        <div class="card-footer bg-white">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">

                <small class="text-muted">
                    Menampilkan {{ $dokumen->firstItem() ?? 0 }}
                    sampai {{ $dokumen->lastItem() ?? 0 }}
                    dari {{ $dokumen->total() }} data
                </small>

                {{ $dokumen->withQueryString()->links() }}

            </div>
        </div>
        @endif

    </div>

</div>
@endsection
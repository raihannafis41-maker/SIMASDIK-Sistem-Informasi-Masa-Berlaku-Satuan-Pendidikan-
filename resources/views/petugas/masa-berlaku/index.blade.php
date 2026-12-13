@extends('layouts.appetugas')

@section('title', 'Masa Berlaku Dokumen')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Masa Berlaku Dokumen</h4>
        <p class="text-muted mb-0">
            Pantau masa berlaku dokumen sekolah yang menjadi tanggung jawab Anda.
        </p>
    </div>

    {{-- NOTIFIKASI --}}
    @foreach (['success', 'error', 'warning'] as $tipe)
    @if(session($tipe))
    <div class="alert alert-{{ $tipe === 'error' ? 'danger' : $tipe }} alert-dismissible fade show">
        {{ session($tipe) }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
    @endforeach

    {{-- RINGKASAN --}}
    <div class="row g-3 mb-4">

        @php
        $kartu = [
        ['Total Dokumen', 'total', 'success', 'bi-files'],
        ['Belum Ada Dokumen', 'belum_ada_dokumen', 'danger', 'bi-file-earmark-x'],
        ['Menunggu Verifikasi', 'menunggu_verifikasi', 'secondary', 'bi-hourglass-split'],
        ['Berlaku', 'berlaku', 'success', 'bi-check-circle'],
        ['Segera Berakhir', 'segera_berakhir', 'warning', 'bi-exclamation-triangle'],
        ['Kedaluwarsa', 'kedaluwarsa', 'danger', 'bi-x-circle'],
        ];
        @endphp

        @foreach($kartu as $k)
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">{{ $k[0] }}</div>
                    <h3 class="fw-bold text-{{ $k[2] }} mb-0">
                        {{ $statistik[$k[1]] ?? 0 }}
                    </h3>
                    <i class="bi {{ $k[3] }} text-{{ $k[2] }} fs-4"></i>
                </div>
            </div>
        </div>
        @endforeach

    </div>

    {{-- FILTER DAN PENCARIAN --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('petugas.masa-berlaku.index') }}">
                <div class="row g-3">

                    <div class="col-md-7">
                        <label class="form-label fw-semibold">Pencarian</label>
                        <input
                            type="text"
                            name="cari"
                            class="form-control"
                            value="{{ $cari ?? '' }}"
                            placeholder="Nama sekolah, NPSN, nomor dokumen...">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Status Masa Berlaku</label>
                        <select name="status" class="form-select">
                            <option value="">Semua Status</option>

                            @foreach([
                            'belum_ada_dokumen' => 'Belum Ada Dokumen',
                            'menunggu_verifikasi' => 'Menunggu Verifikasi',
                            'berlaku' => 'Berlaku',
                            'segera_berakhir' => 'Segera Berakhir',
                            'berakhir_hari_ini' => 'Berakhir Hari Ini',
                            'kedaluwarsa' => 'Kedaluwarsa',
                            'digantikan' => 'Digantikan',
                            'tidak_berlaku' => 'Tidak Berlaku',
                            ] as $kode => $nama)
                            <option value="{{ $kode }}" @selected(($filter ?? '' )===$kode)>
                                {{ $nama }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-success flex-fill">
                            <i class="bi bi-search me-1"></i>
                            Cari
                        </button>

                        <a href="{{ route('petugas.masa-berlaku.index') }}"
                            class="btn btn-outline-secondary"
                            title="Reset filter">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- TABEL MASA BERLAKU --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-calendar-check me-2 text-success"></i>
                Daftar Sekolah dan Masa Berlaku Dokumen
            </h6>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">No.</th>
                            <th>Sekolah</th>
                            <th>Jenis Dokumen</th>
                            <th>Nomor Dokumen</th>
                            <th>Tanggal Berakhir</th>
                            <th>Sisa Hari</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($dokumen as $item)
                        <tr>
                            <td class="ps-3">
                                {{ $dokumen->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <div class="fw-semibold">
                                    {{ $item->namasekolah }}
                                </div>
                                <small class="text-muted">
                                    NPSN: {{ $item->npsn ?: '-' }}
                                </small>
                            </td>

                            <td>{{ $item->namadokumen ?: '-' }}</td>

                            <td>{{ $item->nomordokumen ?: '-' }}</td>

                            <td>
                                @if($item->tanggalberakhir)
                                {{ \Carbon\Carbon::parse($item->tanggalberakhir)->format('d-m-Y') }}
                                @else
                                -
                                @endif
                            </td>

                            {{-- SISA HARI --}}
                            <td>
                                @if(is_null($item->sisahari))
                                -
                                @elseif($item->sisahari < 0)
                                    <span class="text-danger fw-semibold">
                                    Lewat {{ abs($item->sisahari) }} hari
                                    </span>
                                    @elseif($item->sisahari == 0)
                                    <span class="text-danger fw-semibold">
                                        Hari ini
                                    </span>
                                    @else
                                    <span class="fw-semibold">
                                        {{ $item->sisahari }} hari
                                    </span>
                                    @endif
                            </td>

                            {{-- STATUS --}}
                            <td>
                                @php
                                $statusTampilan = [
                                'belum_ada_dokumen' => ['Belum Ada Dokumen', 'danger'],
                                'berlaku' => ['Berlaku', 'success'],
                                'segera_berakhir' => ['Segera Berakhir', 'warning'],
                                'berakhir_hari_ini' => ['Berakhir Hari Ini', 'danger'],
                                'kedaluwarsa' => ['Kedaluwarsa', 'danger'],
                                'menunggu_verifikasi' => ['Menunggu Verifikasi', 'secondary'],
                                'digantikan' => ['Digantikan', 'info'],
                                'tidak_berlaku' => ['Tidak Berlaku', 'dark'],
                                ];

                                $status = $statusTampilan[$item->kodemasa] ?? [
                                $item->statusmasa ?? 'Tidak Diketahui',
                                'secondary'
                                ];
                                @endphp

                                <span class="badge bg-{{ $status[1] }} {{ $status[1] === 'warning' || $status[1] === 'info' ? 'text-dark' : '' }}">
                                    {{ $status[0] }}
                                </span>
                            </td>

                            {{-- AKSI --}}
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2 flex-wrap">

                                    @if($item->iddokumen)

                                    <a href="{{ route('petugas.masa-berlaku.show', $item->iddokumen) }}"
                                        class="btn btn-sm btn-outline-success">
                                        <i class="bi bi-eye me-1"></i>
                                        Detail
                                    </a>

                                    @if($item->bolehkirimwa ?? false)

                                    <form
                                        action="{{ route('petugas.notifikasi.masa-berlaku.kirim', $item->iddokumen) }}"
                                        method="POST"
                                        onsubmit="return confirm('Kirim pengingat WhatsApp kepada Kepala Sekolah untuk dokumen ini?')">
                                        @csrf

                                        <button type="submit" class="btn btn-sm btn-success">
                                            <i class="bi bi-whatsapp me-1"></i>
                                            Kirim WA
                                        </button>
                                    </form>

                                    @elseif($item->sudahdiperpanjang ?? false)

                                    <span class="badge bg-info text-dark align-self-center">
                                        Sudah Diperpanjang
                                    </span>

                                    @elseif($item->sudahterkirimharini ?? false)

                                    <span class="badge bg-success align-self-center">
                                        Sudah Dikirim Hari Ini
                                    </span>

                                    @elseif($item->sedangdikirim ?? false)

                                    <span class="badge bg-secondary align-self-center">
                                        Sedang Diproses
                                    </span>

                                    @endif

                                    @else
                                    <span class="text-muted small">
                                        Belum tersedia
                                    </span>
                                    @endif

                                </div>
                            </td>
                        </tr>

                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <i class="bi bi-calendar-x fs-1 text-muted"></i>
                                <h6 class="fw-semibold mt-3">
                                    Data Sekolah Tidak Ditemukan
                                </h6>
                                <p class="text-muted mb-0">
                                    Belum ada sekolah yang sesuai dengan pencarian atau filter.
                                </p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>

        {{-- PAGINATION --}}
        @if($dokumen->hasPages())
        <div class="card-footer bg-white">
            {{ $dokumen->links() }}
        </div>
        @endif

    </div>

</div>
@endsection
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
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('warning'))
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
        {{ session('warning') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- RINGKASAN --}}
    <div class="row g-3 mb-4">

        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Total Dokumen</div>
                    <h3 class="fw-bold mb-0">{{ $statistik['total'] ?? 0 }}</h3>
                    <i class="bi bi-files text-success fs-4"></i>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Belum Ada Dokumen</div>
                    <h3 class="fw-bold text-danger mb-0">{{ $statistik['belum_ada_dokumen'] ?? 0 }}</h3>
                    <i class="bi bi-file-earmark-x text-danger fs-4"></i>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Menunggu Verifikasi</div>
                    <h3 class="fw-bold text-secondary mb-0">{{ $statistik['menunggu_verifikasi'] ?? 0 }}</h3>
                    <i class="bi bi-hourglass-split text-secondary fs-4"></i>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Berlaku</div>
                    <h3 class="fw-bold text-success mb-0">{{ $statistik['berlaku'] ?? 0 }}</h3>
                    <i class="bi bi-check-circle text-success fs-4"></i>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Segera Berakhir</div>
                    <h3 class="fw-bold text-warning mb-0">{{ $statistik['segera_berakhir'] ?? 0 }}</h3>
                    <i class="bi bi-exclamation-triangle text-warning fs-4"></i>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4 col-xl-2">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Kedaluwarsa</div>
                    <h3 class="fw-bold text-danger mb-0">{{ $statistik['kedaluwarsa'] ?? 0 }}</h3>
                    <i class="bi bi-x-circle text-danger fs-4"></i>
                </div>
            </div>
        </div>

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
                            <option value="semua" @selected(($filter ?? 'semua' )==='semua' )>
                                Semua Status
                            </option>
                            <option value="belum_ada_dokumen" @selected(($filter ?? '' )==='belum_ada_dokumen' )>
                                Belum Ada Dokumen
                            </option>
                            <option value="menunggu_verifikasi" @selected(($filter ?? '' )==='menunggu_verifikasi' )>
                                Menunggu Verifikasi
                            </option>
                            <option value="berlaku" @selected(($filter ?? '' )==='berlaku' )>
                                Berlaku
                            </option>
                            <option value="segera_berakhir" @selected(($filter ?? '' )==='segera_berakhir' )>
                                Segera Berakhir
                            </option>
                            <option value="berakhir_hari_ini" @selected(($filter ?? '' )==='berakhir_hari_ini' )>
                                Berakhir Hari Ini
                            </option>
                            <option value="kedaluwarsa" @selected(($filter ?? '' )==='kedaluwarsa' )>
                                Kedaluwarsa
                            </option>
                            <option value="digantikan" @selected(($filter ?? '' )==='digantikan' )>
                                Digantikan
                            </option>
                            <option value="tidak_berlaku" @selected(($filter ?? '' )==='tidak_berlaku' )>
                                Tidak Berlaku
                            </option>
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
                                <div class="fw-semibold">{{ $item->namasekolah }}</div>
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

                            <td>
                                @if($item->sisahari === null)
                                -
                                @elseif($item->sisahari < 0)
                                    <span class="text-danger fw-semibold">
                                    Lewat {{ abs($item->sisahari) }} hari
                                    </span>
                                    @elseif($item->sisahari === 0)
                                    <span class="text-danger fw-semibold">Hari ini</span>
                                    @else
                                    {{ $item->sisahari }} hari
                                    @endif
                            </td>

                            <td>
                                @switch($item->kodemasa)

                                @case('belum_ada_dokumen')
                                <span class="badge bg-danger">Belum Ada Dokumen</span>
                                @break

                                @case('berlaku')
                                <span class="badge bg-success">Berlaku</span>
                                @break

                                @case('segera_berakhir')
                                <span class="badge bg-warning text-dark">Segera Berakhir</span>
                                @break

                                @case('berakhir_hari_ini')
                                <span class="badge bg-danger">Berakhir Hari Ini</span>
                                @break

                                @case('kedaluwarsa')
                                <span class="badge bg-danger">Kedaluwarsa</span>
                                @break

                                @case('menunggu_verifikasi')
                                <span class="badge bg-secondary">Menunggu Verifikasi</span>
                                @break

                                @case('digantikan')
                                <span class="badge bg-info text-dark">Digantikan</span>
                                @break

                                @case('tidak_berlaku')
                                <span class="badge bg-dark">Tidak Berlaku</span>
                                @break

                                @default
                                <span class="badge bg-secondary">
                                    {{ $item->statusmasa }}
                                </span>
                                @endswitch
                            </td>

                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2 flex-wrap">

                                    @if($item->iddokumen)
                                    <a href="{{ route('petugas.masa-berlaku.show', $item->iddokumen) }}"
                                        class="btn btn-sm btn-outline-success">
                                        <i class="bi bi-eye me-1"></i>
                                        Detail
                                    </a>

                                    @if(in_array($item->kodemasa, [
                                    'segera_berakhir',
                                    'berakhir_hari_ini',
                                    'kedaluwarsa'
                                    ]))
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
                                    @endif
                                    @else
                                    <span class="text-muted small">Belum tersedia</span>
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
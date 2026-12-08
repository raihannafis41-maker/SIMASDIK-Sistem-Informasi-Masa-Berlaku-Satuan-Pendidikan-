@extends('layouts.appkepala')

@section('title', 'Detail Sekolah')
@section('page-heading', 'Detail Sekolah')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1">Detail Sekolah</h4>
            <p class="text-muted mb-0">
                Informasi lengkap profil dan dokumen satuan pendidikan.
            </p>
        </div>

        <a href="{{ route('kepala.sekolah.index') }}"
            class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>
    </div>

    {{-- IDENTITAS SEKOLAH --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-mortarboard-fill text-primary me-2"></i>
                Identitas Sekolah
            </h5>
        </div>

        <div class="card-body">
            <div class="row g-4">

                <div class="col-md-6">
                    <small class="text-muted d-block mb-1">Nama Sekolah</small>
                    <div class="fw-semibold">{{ $sekolah->namasekolah ?? '-' }}</div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block mb-1">NPSN</small>
                    <div class="fw-semibold">{{ $sekolah->npsn ?? '-' }}</div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block mb-1">Jenis Satuan Pendidikan</small>
                    <div class="fw-semibold">{{ $sekolah->namajenis ?? '-' }}</div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block mb-1">Penyelenggara</small>
                    <div class="fw-semibold">{{ $sekolah->penyelenggara ?? '-' }}</div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block mb-1">Tahun Berdiri</small>
                    <div class="fw-semibold">{{ $sekolah->tahunberdiri ?? '-' }}</div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block mb-1">Status Sekolah</small>
                    <div class="fw-semibold">{{ $sekolah->statussekolah ?? '-' }}</div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block mb-1">Status Operasional</small>
                    <div>{{ $sekolah->statusoperasional ?? '-' }}</div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block mb-1">Status Pendataan</small>
                    <div>{{ $sekolah->statuspendataan ?? '-' }}</div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block mb-1">Status Lokasi</small>
                    <div>{{ $sekolah->statuslokasi ?? '-' }}</div>
                </div>

            </div>
        </div>
    </div>

    {{-- ALAMAT SEKOLAH --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-geo-alt-fill text-success me-2"></i>
                Alamat dan Lokasi Sekolah
            </h5>
        </div>

        <div class="card-body">
            <div class="row g-4">

                <div class="col-12">
                    <small class="text-muted d-block mb-1">Alamat Lengkap</small>
                    <div class="fw-semibold">{{ $sekolah->alamat ?? '-' }}</div>
                </div>

                <div class="col-md-4">
                    <small class="text-muted d-block mb-1">RT</small>
                    <div>{{ $sekolah->rt ?? '-' }}</div>
                </div>

                <div class="col-md-4">
                    <small class="text-muted d-block mb-1">RW</small>
                    <div>{{ $sekolah->rw ?? '-' }}</div>
                </div>

                <div class="col-md-4">
                    <small class="text-muted d-block mb-1">Kode Pos</small>
                    <div>{{ $sekolah->kodepos ?? '-' }}</div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block mb-1">Desa</small>
                    <div>{{ $sekolah->namadesa ?? '-' }}</div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block mb-1">Kecamatan</small>
                    <div>{{ $sekolah->namakecamatan ?? '-' }}</div>
                </div>

                @if($sekolah->latitude && $sekolah->longitude)
                <div class="col-12">
                    <small class="text-muted d-block mb-1">Koordinat Lokasi</small>
                    <div class="fw-semibold">
                        {{ $sekolah->latitude }}, {{ $sekolah->longitude }}
                    </div>
                </div>

                <div class="col-12">
                    <a href="https://www.google.com/maps?q={{ $sekolah->latitude }},{{ $sekolah->longitude }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn btn-sm btn-outline-success">
                        <i class="bi bi-map me-1"></i>
                        Lihat di Google Maps
                    </a>
                </div>
                @endif

            </div>
        </div>
    </div>

    {{-- DOKUMEN SEKOLAH --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-file-earmark-text text-primary me-2"></i>
                    Dokumen Sekolah
                </h5>
                <small class="text-muted">
                    Daftar dokumen yang telah didaftarkan untuk sekolah Anda.
                </small>
            </div>

            <span class="badge bg-primary">
                {{ $dokumen->count() }} Dokumen
            </span>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="text-center">No.</th>
                            <th>Jenis Dokumen</th>
                            <th>Nomor Dokumen</th>
                            <th>Tanggal Terbit</th>
                            <th>Masa Berlaku</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($dokumen as $item)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>

                            <td class="fw-semibold">
                                {{ $item->namadokumen ?? '-' }}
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
                                @if($item->mulaiberlaku || $item->tanggalberakhir)
                                {{ $item->mulaiberlaku
                                            ? \Carbon\Carbon::parse($item->mulaiberlaku)->format('d-m-Y')
                                            : '-' }}
                                s.d.
                                {{ $item->tanggalberakhir
                                            ? \Carbon\Carbon::parse($item->tanggalberakhir)->format('d-m-Y')
                                            : '-' }}
                                @else
                                -
                                @endif
                            </td>

                            <td>
                                @php
                                $status = $item->statusdokumen ?? '-';
                                @endphp

                                @if($status === 'berlaku')
                                <span class="badge bg-success">Berlaku</span>
                                @elseif($status === 'menunggu_verifikasi')
                                <span class="badge bg-warning text-dark">Menunggu Verifikasi</span>
                                @elseif($status === 'digantikan')
                                <span class="badge bg-secondary">Digantikan</span>
                                @elseif($status === 'tidak_berlaku')
                                <span class="badge bg-dark">Tidak Berlaku</span>
                                @elseif($status === 'segera_berakhir')
                                <span class="badge bg-warning text-dark">Segera Berakhir</span>
                                @elseif($status === 'berakhir_hari_ini')
                                <span class="badge bg-danger">Berakhir Hari Ini</span>
                                @elseif($status === 'kedaluwarsa')
                                <span class="badge bg-danger">Kedaluwarsa</span>
                                @else
                                <span class="badge bg-light text-dark">{{ $status }}</span>
                                @endif
                            </td>
                        </tr>

                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="bi bi-file-earmark-x fs-1 text-muted d-block mb-2"></i>
                                <div class="fw-semibold">Belum Ada Dokumen</div>
                                <small class="text-muted">
                                    Belum ada dokumen yang terdaftar untuk sekolah ini.
                                </small>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </div>
    </div>

</div>
@endsection
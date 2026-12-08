@extends('layouts.appkepala')

@section('title', 'Detail Riwayat Pelayanan')
@section('page-heading', 'Detail Riwayat Pelayanan')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h4 class="fw-bold mb-1">Detail Riwayat Pelayanan</h4>
            <p class="text-muted mb-0">
                Informasi lengkap permintaan dan proses pelayanan sekolah.
            </p>
        </div>

        <a href="{{ route('kepala.riwayat-pelayanan.index') }}"
            class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>
    </div>

    {{-- INFORMASI PERMINTAAN --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-clipboard-check me-2 text-primary"></i>
                Informasi Permintaan
            </h5>
        </div>

        <div class="card-body">
            <div class="row g-3">

                <div class="col-md-6">
                    <small class="text-muted d-block">Nomor Permintaan</small>
                    <div class="fw-semibold">
                        {{ $riwayat->nomorpermintaan ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block">Judul Pelayanan</small>
                    <div class="fw-semibold">
                        {{ $riwayat->judul ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block">Jenis Pelayanan</small>
                    <div>
                        {{ $riwayat->jenispelayanan ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block">Prioritas</small>
                    <div>
                        {{ $riwayat->prioritas ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block">Status Permintaan</small>
                    <div>
                        {{ $riwayat->statuspermintaan ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block">Status Pelayanan</small>
                    <div>
                        @if($riwayat->statuspelayanan === 'aktif')
                        <span class="badge bg-primary">Aktif</span>
                        @elseif($riwayat->statuspelayanan === 'selesai')
                        <span class="badge bg-success">Selesai</span>
                        @elseif($riwayat->statuspelayanan === 'dilepaskan')
                        <span class="badge bg-secondary">Dilepaskan</span>
                        @else
                        <span class="badge bg-light text-dark">
                            {{ $riwayat->statuspelayanan ?? '-' }}
                        </span>
                        @endif
                    </div>
                </div>

                <div class="col-12">
                    <small class="text-muted d-block">Deskripsi Permintaan</small>
                    <div class="border rounded-3 p-3 bg-light">
                        {{ $riwayat->deskripsi ?: 'Tidak ada deskripsi.' }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- INFORMASI SEKOLAH --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-mortarboard me-2 text-primary"></i>
                Informasi Sekolah
            </h5>
        </div>

        <div class="card-body">
            <div class="row g-3">

                <div class="col-md-6">
                    <small class="text-muted d-block">Nama Sekolah</small>
                    <div class="fw-semibold">
                        {{ $riwayat->namasekolah ?? '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block">NPSN</small>
                    <div>
                        {{ $riwayat->npsn ?? '-' }}
                    </div>
                </div>

                <div class="col-12">
                    <small class="text-muted d-block">Alamat</small>
                    <div>
                        {{ $riwayat->alamat ?? '-' }}
                        @if($riwayat->rt)
                        , RT {{ $riwayat->rt }}
                        @endif
                        @if($riwayat->rw)
                        / RW {{ $riwayat->rw }}
                        @endif
                        @if($riwayat->kodepos)
                        , {{ $riwayat->kodepos }}
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- INFORMASI PENUGASAN --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-person-workspace me-2 text-primary"></i>
                Informasi Penugasan
            </h5>
        </div>

        <div class="card-body">
            <div class="row g-3">

                <div class="col-md-6">
                    <small class="text-muted d-block">Waktu Diambil</small>
                    <div>
                        {{ $riwayat->diambilpada
                            ? \Carbon\Carbon::parse($riwayat->diambilpada)->format('d-m-Y H:i')
                            : '-' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block">Waktu Dilepaskan</small>
                    <div>
                        {{ $riwayat->dilepaskanpada
                            ? \Carbon\Carbon::parse($riwayat->dilepaskanpada)->format('d-m-Y H:i')
                            : '-' }}
                    </div>
                </div>

                @if($riwayat->alasanpelepasan)
                <div class="col-12">
                    <small class="text-muted d-block">Alasan Pelepasan</small>
                    <div class="border rounded-3 p-3 bg-light">
                        {{ $riwayat->alasanpelepasan }}
                    </div>
                </div>
                @endif

            </div>
        </div>
    </div>

    {{-- RIWAYAT PERUBAHAN STATUS --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-clock-history me-2 text-primary"></i>
                Riwayat Proses Pelayanan
            </h5>
        </div>

        <div class="card-body">
            @forelse($riwayatStatus as $item)
            <div class="d-flex gap-3 pb-3 mb-3 border-bottom">
                <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center flex-shrink-0"
                    style="width: 42px; height: 42px;">
                    <i class="bi bi-check2-circle fs-5"></i>
                </div>

                <div class="flex-grow-1">
                    <div class="fw-semibold">
                        {{ data_get($item, 'statusbaru')
                                ?? data_get($item, 'status')
                                ?? data_get($item, 'aksi')
                                ?? 'Pembaruan pelayanan' }}
                    </div>

                    @if(data_get($item, 'keterangan'))
                    <div class="text-muted">
                        {{ data_get($item, 'keterangan') }}
                    </div>
                    @elseif(data_get($item, 'deskripsi'))
                    <div class="text-muted">
                        {{ data_get($item, 'deskripsi') }}
                    </div>
                    @endif

                    <small class="text-muted">
                        {{ data_get($item, 'namauser') ?? 'Sistem' }}

                        @php
                        $waktuRiwayat = data_get($item, 'createdat')
                        ?? data_get($item, 'created_at')
                        ?? data_get($item, 'tanggal');
                        @endphp

                        @if($waktuRiwayat)
                        &bull;
                        {{ \Carbon\Carbon::parse($waktuRiwayat)->format('d-m-Y H:i') }}
                        @endif
                    </small>
                </div>
            </div>
            @empty
            <div class="text-center py-4">
                <i class="bi bi-clock-history fs-1 text-muted d-block mb-2"></i>
                <p class="text-muted mb-0">
                    Belum ada catatan perubahan status pelayanan.
                </p>
            </div>
            @endforelse
        </div>
    </div>

</div>
@endsection
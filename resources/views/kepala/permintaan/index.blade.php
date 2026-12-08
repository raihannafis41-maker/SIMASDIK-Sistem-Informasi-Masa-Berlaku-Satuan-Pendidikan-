
@extends('layouts.appkepala')

@section('title', 'Permintaan Pelayanan')
@section('page-heading', 'Permintaan Pelayanan')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Permintaan Pelayanan</h4>
            <p class="text-muted mb-0">
                Daftar permintaan pelayanan sekolah yang telah diajukan.
            </p>
        </div>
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

    {{-- DAFTAR PERMINTAAN --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">Riwayat Permintaan Pelayanan</h6>
        </div>

        <div class="card-body p-0">
            @if($permintaan->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-inbox text-secondary" style="font-size: 3rem;"></i>
                    <h6 class="fw-bold mt-3">Belum Ada Permintaan</h6>
                    <p class="text-muted mb-0">
                        Belum terdapat permintaan pelayanan untuk sekolah Anda.
                    </p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="px-3">No.</th>
                                <th>Jenis Pelayanan</th>
                                <th>Tanggal Pengajuan</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($permintaan as $item)
                                @php
                                    $status = strtolower($item->status ?? 'menunggu');

                                    $badge = match($status) {
                                        'selesai' => 'success',
                                        'ditolak' => 'danger',
                                        'diproses' => 'primary',
                                        'dibatalkan' => 'secondary',
                                        default => 'warning',
                                    };
                                @endphp

                                <tr>
                                    <td class="px-3">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td>
                                        <span class="fw-semibold">
                                            {{ $item->jenislayanan
                                                ?? $item->namapelayanan
                                                ?? $item->jenispermintaan
                                                ?? 'Pelayanan' }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ !empty($item->createdat)
                                            ? \Carbon\Carbon::parse($item->createdat)->translatedFormat('d F Y')
                                            : '-' }}
                                    </td>

                                    <td>
                                        <span class="badge bg-{{ $badge }}-subtle text-{{ $badge }} px-3 py-2">
                                            {{ ucfirst(str_replace('_', ' ', $status)) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if(method_exists($permintaan, 'links'))
                    <div class="p-3">
                        {{ $permintaan->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>

</div>
@endsection

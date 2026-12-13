@extends('layouts.appetugas')

@section('title', 'Laporan SIMASDIK')

@section('content')
<div class="container-fluid py-3">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">
                <i class="bi bi-file-earmark-bar-graph text-success me-2"></i>
                Laporan SIMASDIK
            </h4>
            <p class="text-muted mb-0">
                Lihat dan cetak laporan data sekolah, dokumen, masa berlaku, dan pelayanan.
            </p>
        </div>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- FILTER LAPORAN --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-header bg-white border-0 p-4">
            <h5 class="fw-bold mb-1">
                <i class="bi bi-funnel text-success me-2"></i>
                Filter Laporan
            </h5>

            <small class="text-muted">
                Tentukan periode dan jenis laporan yang ingin ditampilkan.
            </small>
        </div>

        <div class="card-body p-4">

            <form method="GET" action="{{ route('petugas.laporan.index') }}">

                <div class="row g-3">

                    <div class="col-md-4">
                        <label for="jenis" class="form-label fw-semibold">
                            Jenis Laporan
                        </label>

                        <select name="jenis" id="jenis" class="form-select">

                            <option value="sekolah" @selected(request('jenis', 'sekolah' )==='sekolah' )>
                                Data Sekolah
                            </option>

                            <option value="dokumen" @selected(request('jenis')==='dokumen' )>
                                Data Dokumen
                            </option>

                            <option value="masaberlaku" @selected(request('jenis')==='masaberlaku' )>
                                Monitoring Masa Berlaku
                            </option>

                            <option value="pelayanan" @selected(request('jenis')==='pelayanan' )>
                                Data Pelayanan
                            </option>

                        </select>
                    </div>

                    <div class="col-md-3">
                        <label for="tanggalmulai" class="form-label fw-semibold">
                            Tanggal Mulai
                        </label>

                        <input type="date"
                            name="tanggalmulai"
                            id="tanggalmulai"
                            class="form-control"
                            value="{{ request('tanggalmulai') }}">
                    </div>

                    <div class="col-md-3">
                        <label for="tanggalakhir" class="form-label fw-semibold">
                            Tanggal Akhir
                        </label>

                        <input type="date"
                            name="tanggalakhir"
                            id="tanggalakhir"
                            class="form-control"
                            value="{{ request('tanggalakhir') }}">
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-search me-1"></i>
                            Tampilkan
                        </button>
                    </div>

                </div>

            </form>

        </div>
    </div>

    {{-- RINGKASAN --}}
    @if(isset($ringkasan) && is_array($ringkasan))
    <div class="row g-3 mb-4">

        @foreach($ringkasan as $label => $jumlah)

        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">

                    <small class="text-muted">
                        {{ ucfirst(str_replace('_', ' ', $label)) }}
                    </small>

                    <h3 class="fw-bold text-success mb-0">
                        {{ $jumlah }}
                    </h3>

                </div>
            </div>
        </div>

        @endforeach

    </div>
    @endif

    {{-- HASIL LAPORAN --}}
    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-header bg-white border-0 p-4">

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">

                <div>
                    <h5 class="fw-bold mb-1">
                        Hasil Laporan
                    </h5>

                    <small class="text-muted">
                        Data berdasarkan filter yang dipilih.
                    </small>
                </div>

                <a href="{{ route('petugas.laporan.cetak', request()->query()) }}"
                    class="btn btn-success">

                    <i class="bi bi-printer me-1"></i>
                    Cetak Laporan

                </a>

            </div>

        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>

                            @forelse(($kolom ?? []) as $judul)

                            <th class="px-4">{{ $judul }}</th>

                            @empty

                            <th class="px-4">Informasi</th>

                            @endforelse

                        </tr>
                    </thead>

                    <tbody>

                        @forelse(($dataLaporan ?? []) as $baris)

                        <tr>

                            @foreach(($kolom ?? []) as $key => $judul)

                            <td class="px-4">
                                {{ data_get($baris, $key, '-') }}
                            </td>

                            @endforeach

                        </tr>

                        @empty

                        <tr>
                            <td colspan="{{ max(count($kolom ?? []), 1) }}"
                                class="text-center py-5">

                                <i class="bi bi-file-earmark-x display-4 text-muted"></i>

                                <h6 class="fw-bold mt-3">
                                    Belum Ada Data Laporan
                                </h6>

                                <p class="text-muted mb-0">
                                    Data laporan belum tersedia untuk filter yang dipilih.
                                </p>

                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        {{-- PAGINATION --}}
        @if(isset($dataLaporan) && method_exists($dataLaporan, 'hasPages') && $dataLaporan->hasPages())

        <div class="card-footer bg-white border-0 p-4">
            {{ $dataLaporan->withQueryString()->links() }}
        </div>

        @endif

    </div>

    {{-- INFORMASI --}}
    <div class="alert alert-info border-0 rounded-4 mt-4">

        <div class="d-flex gap-2">

            <i class="bi bi-info-circle-fill fs-5"></i>

            <div>
                <strong>Informasi Laporan</strong>

                <p class="small mb-0">
                    Laporan Petugas ditampilkan berdasarkan data sekolah,
                    dokumen, dan pelayanan sesuai hak akses Petugas.
                    Pastikan periode tanggal sudah sesuai sebelum mencetak laporan.
                </p>
            </div>

        </div>

    </div>

</div>
@endsection
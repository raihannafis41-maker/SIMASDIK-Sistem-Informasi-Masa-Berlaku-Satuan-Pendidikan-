@extends('layouts.appadmin')

@section('title', 'Data Kecamatan')

@section('content')
<div class="container-fluid py-4">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Data Kecamatan</h4>
            <p class="text-muted mb-0">
                Kelola data kecamatan Kabupaten Aceh Tamiang.
            </p>
        </div>

        <a href="{{ route('admin.kecamatan.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Tambah Kecamatan
        </a>
    </div>

    {{-- NOTIFIKASI --}}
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

    {{-- TABEL DATA KECAMATAN --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            {{-- PENCARIAN --}}
            <form action="{{ route('admin.kecamatan.index') }}"
                  method="GET"
                  class="row g-2 mb-4">

                <div class="col-md-5">
                    <input type="text"
                           name="cari"
                           class="form-control"
                           placeholder="Cari nama atau kode kecamatan..."
                           value="{{ request('cari') }}">
                </div>

                <div class="col-auto">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>

                    <a href="{{ route('admin.kecamatan.index') }}"
                       class="btn btn-outline-secondary">
                        Reset
                    </a>
                </div>
            </form>

            {{-- JUMLAH DATA --}}
            <div class="mb-3">
                <span class="text-muted">
                    Total data kecamatan:
                    <strong>{{ $kecamatan->count() }}</strong>
                </span>
            </div>

            {{-- SATU TABEL --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th width="60">No.</th>
                            <th>Nama Kecamatan</th>
                            <th>Kode Wilayah</th>
                            <th class="text-center">Jumlah Desa</th>
                            <th class="text-center">Status</th>
                            <th class="text-center" width="150">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($kecamatan as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td class="fw-semibold">
                                    {{ $item->namakecamatan }}
                                </td>

                                <td>
                                    {{ $item->kodewilayah ?: '-' }}
                                </td>

                                <td class="text-center">
                                    {{ $item->jumlahdesa }}
                                </td>

                                <td class="text-center">
                                    @if($item->aktif)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Tidak Aktif</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <a href="{{ route('admin.kecamatan.edit', $item->idkecamatan) }}"
                                       class="btn btn-sm btn-warning"
                                       title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form action="{{ route('admin.kecamatan.destroy', $item->idkecamatan) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus kecamatan ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-danger"
                                                title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6"
                                    class="text-center text-muted py-4">
                                    Belum ada data kecamatan.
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

@extends('layouts.appadmin')

@section('title', 'Jenis Sekolah')
@section('page-heading', 'Jenis Sekolah')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Data Jenis Sekolah</h4>
            <p class="text-muted mb-0">
                Kelola kategori satuan pendidikan SIMASDIK.
            </p>
        </div>

        <a href="{{ route('admin.jenissekolah.create') }}"
           class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Tambah Jenis Sekolah
        </a>
    </div>

    {{-- NOTIFIKASI --}}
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

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- TABEL --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <form action="{{ route('admin.jenissekolah.index') }}"
                  method="GET"
                  class="row g-2">

                <div class="col-md-6">
                    <input type="text"
                           name="cari"
                           class="form-control"
                           placeholder="Cari kode atau nama jenis sekolah..."
                           value="{{ request('cari') }}">
                </div>

                <div class="col-auto">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search me-1"></i>
                        Cari
                    </button>

                    <a href="{{ route('admin.jenissekolah.index') }}"
                       class="btn btn-outline-secondary">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" width="65">No.</th>
                            <th width="150">Kode Jenis</th>
                            <th>Nama Jenis Sekolah</th>
                            <th class="text-center" width="120">Status</th>
                            <th class="text-center" width="170">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($jenisSekolah as $index => $item)
                            <tr>
                                <td class="text-center">
                                    {{ $jenisSekolah->firstItem() + $index }}
                                </td>

                                <td>
                                    <span class="fw-semibold">
                                        {{ $item->kodejenis }}
                                    </span>
                                </td>

                                <td>
                                    {{ $item->namajenis }}
                                </td>

                                <td class="text-center">
                                    @if($item->aktif)
                                        <span class="badge bg-success">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            Tidak Aktif
                                        </span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <a href="{{ route('admin.jenissekolah.edit', $item->idjenis) }}"
                                       class="btn btn-sm btn-warning"
                                       title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form action="{{ route('admin.jenissekolah.destroy', $item->idjenis) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus jenis sekolah ini?')">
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
                                <td colspan="5" class="text-center py-5">
                                    <i class="bi bi-inbox fs-1 text-muted"></i>
                                    <p class="text-muted mt-2 mb-0">
                                        Data jenis sekolah belum tersedia.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($jenisSekolah->hasPages())
            <div class="card-footer bg-white">
                {{ $jenisSekolah->links() }}
            </div>
        @endif
    </div>

</div>
@endsection

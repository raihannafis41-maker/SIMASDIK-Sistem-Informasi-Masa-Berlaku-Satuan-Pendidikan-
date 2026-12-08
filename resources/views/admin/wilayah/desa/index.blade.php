@extends('layouts.appadmin')

@section('title', 'Data Desa')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Data Desa</h4>
            <p class="text-muted mb-0">Kelola data desa berdasarkan kecamatan.</p>
        </div>
        <a href="{{ route('admin.desa.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Tambah Desa
        </a>
    </div>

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

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.desa.index') }}" method="GET" class="row g-2 mb-4">
                <div class="col-md-4">
                    <input type="text" name="cari" class="form-control"
                        placeholder="Cari nama desa, kode, atau kecamatan..."
                        value="{{ request('cari') }}">
                </div>

                <div class="col-md-4">
                    <select name="idkecamatan" class="form-select">
                        <option value="">Semua Kecamatan</option>
                        @foreach($daftarKecamatan as $kec)
                        <option value="{{ $kec->idkecamatan }}"
                            {{ request('idkecamatan') == $kec->idkecamatan ? 'selected' : '' }}>
                            {{ $kec->namakecamatan }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-auto">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>
                    <a href="{{ route('admin.desa.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="60">No.</th>
                            <th>Nama Desa</th>
                            <th>Kecamatan</th>
                            <th>Kode Wilayah</th>
                            <th class="text-center">Status</th>
                            <th class="text-center" width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($desa as $item)
                        <tr>
                            <td>{{ $desa->firstItem() + $loop->index }}</td>
                            <td class="fw-semibold">{{ $item->namadesa }}</td>
                            <td>{{ $item->namakecamatan }}</td>
                            <td>{{ $item->kodewilayah ?: '-' }}</td>
                            <td class="text-center">
                                @if($item->aktif)
                                <span class="badge bg-success">Aktif</span>
                                @else
                                <span class="badge bg-secondary">Tidak Aktif</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.desa.edit', $item->iddesa) }}"
                                    class="btn btn-sm btn-warning" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <form action="{{ route('admin.desa.destroy', $item->iddesa) }}"
                                    method="POST" class="d-inline"
                                    onsubmit="return confirm('Yakin ingin menghapus desa ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Belum ada data desa.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $desa->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
@extends('layouts.appadmin')

@section('title', 'Data Kepala Sekolah')

@section('content')
<div class="container-fluid">

    {{-- Header halaman --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1">Data Kepala Sekolah</h4>
            <p class="text-muted mb-0">
                Kelola data Kepala Sekolah seluruh satuan pendidikan.
            </p>
        </div>

        <a href="{{ route('admin.kepala-sekolah.create') }}"
            class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Tambah Kepala Sekolah
        </a>
    </div>

    {{-- Notifikasi --}}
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

    {{-- Filter pencarian --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('admin.kepala-sekolah.index') }}"
                method="GET">
                <div class="row g-3 align-items-end">

                    <div class="col-md-6">
                        <label for="cari" class="form-label fw-semibold">
                            Cari Kepala Sekolah
                        </label>
                        <input type="text"
                            name="cari"
                            id="cari"
                            class="form-control"
                            value="{{ request('cari') }}"
                            placeholder="Nama, NIK, sekolah, atau NPSN">
                    </div>

                    <div class="col-md-3">
                        <label for="statusaktif" class="form-label fw-semibold">
                            Status Jabatan
                        </label>
                        <select name="statusaktif"
                            id="statusaktif"
                            class="form-select">
                            <option value="">Semua Status</option>
                            <option value="1" @selected(request('statusaktif')==='1' )>
                                Aktif
                            </option>
                            <option value="0" @selected(request('statusaktif')==='0' )>
                                Tidak Aktif
                            </option>
                        </select>
                    </div>

                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-fill">
                            <i class="bi bi-search me-1"></i>
                            Cari
                        </button>

                        <a href="{{ route('admin.kepala-sekolah.index') }}"
                            class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Tabel data --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-person-badge me-2"></i>
                    Daftar Kepala Sekolah
                </h6>
                <span class="badge bg-primary">
                    {{ $kepalaSekolah->total() }} Data
                </span>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">No.</th>
                            <th>Kepala Sekolah</th>
                            <th>Satuan Pendidikan</th>
                            <th>Kontak</th>
                            <th>Masa Jabatan</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($kepalaSekolah as $index => $kepala)
                        <tr>
                            <td class="ps-3">
                                {{ $kepalaSekolah->firstItem() + $index }}
                            </td>

                            <td>
                                <div class="fw-semibold">
                                    {{ $kepala->nama }}
                                </div>
                                <small class="text-muted">
                                    NIK: {{ $kepala->nik ?: '-' }}
                                </small>
                                @if($kepala->username)
                                <br>
                                <small class="text-muted">
                                    Akun: {{ $kepala->username }}
                                </small>
                                @endif
                            </td>

                            <td>
                                <div class="fw-semibold">
                                    {{ $kepala->namasekolah }}
                                </div>
                                <small class="text-muted">
                                    NPSN: {{ $kepala->npsn ?: '-' }}
                                </small>
                            </td>

                            <td>
                                <div>
                                    <i class="bi bi-telephone me-1 text-muted"></i>
                                    {{ $kepala->nohp ?: '-' }}
                                </div>
                                <small class="text-muted">
                                    <i class="bi bi-whatsapp me-1"></i>
                                    {{ $kepala->whatsapp ?: '-' }}
                                </small>
                            </td>

                            <td>
                                <div>
                                    {{ $kepala->tanggalmulai
                                            ? \Carbon\Carbon::parse($kepala->tanggalmulai)->format('d-m-Y')
                                            : '-' }}
                                </div>
                                <small class="text-muted">
                                    Selesai:
                                    {{ $kepala->tanggalselesai
                                            ? \Carbon\Carbon::parse($kepala->tanggalselesai)->format('d-m-Y')
                                            : ($kepala->statusaktif ? 'Belum berakhir' : '-') }}
                                </small>
                            </td>

                            <td>
                                @if($kepala->statusaktif)
                                <span class="badge bg-success">
                                    Aktif
                                </span>
                                @else
                                <span class="badge bg-secondary">
                                    Tidak Aktif
                                </span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex justify-content-center gap-1">

                                    <a href="{{ route('admin.kepala-sekolah.show', $kepala->idkepala) }}"
                                        class="btn btn-sm btn-outline-info"
                                        title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <a href="{{ route('admin.kepala-sekolah.edit', $kepala->idkepala) }}"
                                        class="btn btn-sm btn-outline-primary"
                                        title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    @if($kepala->statusaktif)
                                    <form action="{{ route('admin.kepala-sekolah.destroy', $kepala->idkepala) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin mengakhiri masa jabatan Kepala Sekolah ini? Riwayat tetap akan disimpan.');">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                            title="Akhiri Masa Jabatan">
                                            <i class="bi bi-person-dash"></i>
                                        </button>
                                    </form>
                                    @endif

                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i class="bi bi-person-x fs-1 text-muted"></i>
                                <p class="fw-semibold mt-2 mb-1">
                                    Data Kepala Sekolah belum tersedia
                                </p>
                                <small class="text-muted">
                                    Silakan tambahkan data Kepala Sekolah.
                                </small>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pagination --}}
        @if($kepalaSekolah->hasPages())
        <div class="card-footer bg-white">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <small class="text-muted">
                    Menampilkan {{ $kepalaSekolah->firstItem() }}
                    sampai {{ $kepalaSekolah->lastItem() }}
                    dari {{ $kepalaSekolah->total() }} data
                </small>

                {{ $kepalaSekolah->links() }}
            </div>
        </div>
        @endif
    </div>

</div>
@endsection
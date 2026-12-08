@extends('layouts.appadmin')

@section('title', 'Tambah Kecamatan')

@section('content')
<div class="container-fluid py-4">
    <div class="mb-4">
        <a href="{{ route('admin.kecamatan.index') }}" class="text-decoration-none text-muted">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Data Kecamatan
        </a>
        <h4 class="fw-bold mt-3 mb-1">Tambah Kecamatan</h4>
        <p class="text-muted mb-0">Masukkan informasi kecamatan yang akan didaftarkan.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('admin.kecamatan.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Kecamatan <span class="text-danger">*</span></label>
                    <input type="text" name="namakecamatan"
                           class="form-control @error('namakecamatan') is-invalid @enderror"
                           value="{{ old('namakecamatan') }}"
                           placeholder="Masukkan nama kecamatan" required>
                    @error('namakecamatan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Kode Wilayah</label>
                    <input type="text" name="kodewilayah"
                           class="form-control @error('kodewilayah') is-invalid @enderror"
                           value="{{ old('kodewilayah') }}"
                           placeholder="Masukkan kode wilayah jika tersedia">
                    @error('kodewilayah')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Status Kecamatan <span class="text-danger">*</span></label>
                    <select name="aktif" class="form-select @error('aktif') is-invalid @enderror" required>
                        <option value="1" {{ old('aktif', '1') == '1' ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ old('aktif') == '0' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                    @error('aktif')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.kecamatan.index') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Simpan Kecamatan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@extends('layouts.appadmin')

@section('title', 'Edit Kecamatan')

@section('content')
<div class="container-fluid py-4">
    <div class="mb-4">
        <a href="{{ route('admin.kecamatan.index') }}" class="text-decoration-none text-muted">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Data Kecamatan
        </a>
        <h4 class="fw-bold mt-3 mb-1">Edit Kecamatan</h4>
        <p class="text-muted mb-0">Perbarui informasi kecamatan.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('admin.kecamatan.update', $dataKecamatan->idkecamatan) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Kecamatan <span class="text-danger">*</span></label>
                    <input type="text" name="namakecamatan"
                           class="form-control @error('namakecamatan') is-invalid @enderror"
                           value="{{ old('namakecamatan', $dataKecamatan->namakecamatan) }}" required>
                    @error('namakecamatan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Kode Wilayah</label>
                    <input type="text" name="kodewilayah"
                           class="form-control @error('kodewilayah') is-invalid @enderror"
                           value="{{ old('kodewilayah', $dataKecamatan->kodewilayah) }}">
                    @error('kodewilayah')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Status Kecamatan <span class="text-danger">*</span></label>
                    <select name="aktif" class="form-select @error('aktif') is-invalid @enderror" required>
                        <option value="1" {{ old('aktif', $dataKecamatan->aktif) == '1' ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ old('aktif', $dataKecamatan->aktif) == '0' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                    @error('aktif')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.kecamatan.index') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
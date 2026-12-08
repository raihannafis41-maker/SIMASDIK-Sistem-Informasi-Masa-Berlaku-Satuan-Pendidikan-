@extends('layouts.appadmin')

@section('title', 'Edit Desa')

@section('content')
<div class="container-fluid py-4">
    <div class="mb-4">
        <a href="{{ route('admin.desa.index') }}" class="text-decoration-none text-muted">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Data Desa
        </a>
        <h4 class="fw-bold mt-3 mb-1">Edit Desa</h4>
        <p class="text-muted mb-0">Perbarui informasi desa.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('admin.desa.update', $dataDesa->iddesa) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">Kecamatan <span class="text-danger">*</span></label>
                    <select name="idkecamatan"
                            class="form-select @error('idkecamatan') is-invalid @enderror" required>
                        <option value="">Pilih Kecamatan</option>
                        @foreach($daftarKecamatan as $kec)
                            <option value="{{ $kec->idkecamatan }}"
                                {{ old('idkecamatan', $dataDesa->idkecamatan) == $kec->idkecamatan ? 'selected' : '' }}>
                                {{ $kec->namakecamatan }}
                            </option>
                        @endforeach
                    </select>
                    @error('idkecamatan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Desa <span class="text-danger">*</span></label>
                    <input type="text" name="namadesa"
                           class="form-control @error('namadesa') is-invalid @enderror"
                           value="{{ old('namadesa', $dataDesa->namadesa) }}" required>
                    @error('namadesa')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Kode Wilayah</label>
                    <input type="text" name="kodewilayah"
                           class="form-control @error('kodewilayah') is-invalid @enderror"
                           value="{{ old('kodewilayah', $dataDesa->kodewilayah) }}">
                    @error('kodewilayah')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Status Desa <span class="text-danger">*</span></label>
                    <select name="aktif" class="form-select @error('aktif') is-invalid @enderror" required>
                        <option value="1" {{ old('aktif', $dataDesa->aktif) == '1' ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ old('aktif', $dataDesa->aktif) == '0' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                    @error('aktif')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.desa.index') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
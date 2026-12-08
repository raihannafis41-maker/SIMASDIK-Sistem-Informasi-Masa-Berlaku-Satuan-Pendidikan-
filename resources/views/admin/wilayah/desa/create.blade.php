@extends('layouts.appadmin')

@section('title', 'Tambah Desa')

@section('content')
<div class="container-fluid py-4">
    <div class="mb-4">
        <a href="{{ route('admin.desa.index') }}" class="text-decoration-none text-muted">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Data Desa
        </a>
        <h4 class="fw-bold mt-3 mb-1">Tambah Desa</h4>
        <p class="text-muted mb-0">Daftarkan desa dan tentukan kecamatannya.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            @if($daftarKecamatan->isEmpty())
            <div class="alert alert-warning mb-0">
                Belum ada kecamatan aktif. Tambahkan kecamatan terlebih dahulu sebelum mendaftarkan desa.
                <div class="mt-2">
                    <a href="{{ route('admin.kecamatan.create') }}" class="btn btn-sm btn-primary">
                        Tambah Kecamatan
                    </a>
                </div>
            </div>
            @else
            <form action="{{ route('admin.desa.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Kecamatan <span class="text-danger">*</span></label>
                    <select name="idkecamatan"
                        class="form-select @error('idkecamatan') is-invalid @enderror" required>
                        <option value="">Pilih Kecamatan</option>
                        @foreach($daftarKecamatan as $kec)
                        <option value="{{ $kec->idkecamatan }}"
                            {{ old('idkecamatan') == $kec->idkecamatan ? 'selected' : '' }}>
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
                        value="{{ old('namadesa') }}"
                        placeholder="Masukkan nama desa" required>
                    @error('namadesa')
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
                    <label class="form-label fw-semibold">Status Desa <span class="text-danger">*</span></label>
                    <select name="aktif" class="form-select @error('aktif') is-invalid @enderror" required>
                        <option value="1" {{ old('aktif', '1') == '1' ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ old('aktif') == '0' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                    @error('aktif')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.desa.index') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Simpan Desa
                    </button>
                </div>
            </form>
            @endif
        </div>
    </div>
</div>
@endsection
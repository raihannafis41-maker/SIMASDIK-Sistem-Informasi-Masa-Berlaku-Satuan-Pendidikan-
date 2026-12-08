@extends('layouts.appadmin')

@section('title', 'Edit Jenis Dokumen')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Edit Jenis Dokumen</h4>
            <p class="text-muted mb-0">Perbarui informasi jenis dokumen.</p>
        </div>
        <a href="{{ route('admin.jenis-dokumen.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.jenis-dokumen.update', $jenisDokumen->idjenisdokumen) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Kode Dokumen</label>
                    <input type="text" name="kodedokumen"
                        class="form-control @error('kodedokumen') is-invalid @enderror"
                        value="{{ old('kodedokumen', $jenisDokumen->kodedokumen) }}" required>
                    @error('kodedokumen')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Dokumen</label>
                    <input type="text" name="namadokumen"
                        class="form-control @error('namadokumen') is-invalid @enderror"
                        value="{{ old('namadokumen', $jenisDokumen->namadokumen) }}" required>
                    @error('namadokumen')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Dokumen Wajib</label>
                        <select name="wajib" class="form-select" required>
                            <option value="1" {{ old('wajib', $jenisDokumen->wajib) == '1' ? 'selected' : '' }}>Ya</option>
                            <option value="0" {{ old('wajib', $jenisDokumen->wajib) == '0' ? 'selected' : '' }}>Tidak</option>
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Memiliki Masa Berlaku</label>
                        <select name="memilikimasaberlaku" class="form-select" required>
                            <option value="1" {{ old('memilikimasaberlaku', $jenisDokumen->memilikimasaberlaku) == '1' ? 'selected' : '' }}>Ya</option>
                            <option value="0" {{ old('memilikimasaberlaku', $jenisDokumen->memilikimasaberlaku) == '0' ? 'selected' : '' }}>Tidak</option>
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Status</label>
                        <select name="aktif" class="form-select" required>
                            <option value="1" {{ old('aktif', $jenisDokumen->aktif) == '1' ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ old('aktif', $jenisDokumen->aktif) == '0' ? 'selected' : '' }}>Tidak Aktif</option>
                        </select>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-3">
                    <a href="{{ route('admin.jenis-dokumen.index') }}" class="btn btn-light">
                        Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
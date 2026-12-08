@extends('layouts.appadmin')

@section('title', 'Tambah Jenis Dokumen')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Tambah Jenis Dokumen</h4>
            <p class="text-muted mb-0">Tambahkan jenis dokumen baru SIMASDIK.</p>
        </div>
        <a href="{{ route('admin.jenis-dokumen.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.jenis-dokumen.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Kode Dokumen</label>
                    <input type="text" name="kodedokumen"
                        class="form-control @error('kodedokumen') is-invalid @enderror"
                        value="{{ old('kodedokumen') }}"
                        placeholder="Contoh: IZINOPERASIONAL" required>
                    @error('kodedokumen')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Dokumen</label>
                    <input type="text" name="namadokumen"
                        class="form-control @error('namadokumen') is-invalid @enderror"
                        value="{{ old('namadokumen') }}"
                        placeholder="Masukkan nama dokumen" required>
                    @error('namadokumen')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Dokumen Wajib</label>
                        <select name="wajib" class="form-select" required>
                            <option value="1" {{ old('wajib', '1') == '1' ? 'selected' : '' }}>Ya</option>
                            <option value="0" {{ old('wajib') == '0' ? 'selected' : '' }}>Tidak</option>
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Memiliki Masa Berlaku</label>
                        <select name="memilikimasaberlaku" class="form-select" required>
                            <option value="1" {{ old('memilikimasaberlaku', '1') == '1' ? 'selected' : '' }}>Ya</option>
                            <option value="0" {{ old('memilikimasaberlaku') == '0' ? 'selected' : '' }}>Tidak</option>
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Status</label>
                        <select name="aktif" class="form-select" required>
                            <option value="1" {{ old('aktif', '1') == '1' ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ old('aktif') == '0' ? 'selected' : '' }}>Tidak Aktif</option>
                        </select>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-3">
                    <a href="{{ route('admin.jenis-dokumen.index') }}" class="btn btn-light">
                        Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan Jenis Dokumen
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
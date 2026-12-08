@extends('layouts.appadmin')

@section('title', 'Edit Jenis Sekolah')
@section('page-heading', 'Edit Jenis Sekolah')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="mb-4">
        <a href="{{ route('admin.jenissekolah.index') }}"
            class="text-decoration-none text-muted">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Jenis Sekolah
        </a>

        <h4 class="fw-bold mt-3 mb-1">Edit Jenis Sekolah</h4>
        <p class="text-muted mb-0">
            Perbarui informasi jenis satuan pendidikan.
        </p>
    </div>

    {{-- VALIDASI --}}
    @if($errors->any())
    <div class="alert alert-danger">
        <strong>Periksa kembali data berikut:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- FORM --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-pencil-square me-2"></i>
                Formulir Edit Jenis Sekolah
            </h6>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.jenissekolah.update', $jenisSekolah->idjenis) }}"
                method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    <div class="col-md-6">
                        <label for="kodejenis" class="form-label fw-semibold">
                            Kode Jenis <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                            name="kodejenis"
                            id="kodejenis"
                            class="form-control @error('kodejenis') is-invalid @enderror"
                            value="{{ old('kodejenis', $jenisSekolah->kodejenis) }}"
                            maxlength="30"
                            required>

                        @error('kodejenis')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="namajenis" class="form-label fw-semibold">
                            Nama Jenis Sekolah <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                            name="namajenis"
                            id="namajenis"
                            class="form-control @error('namajenis') is-invalid @enderror"
                            value="{{ old('namajenis', $jenisSekolah->namajenis) }}"
                            maxlength="100"
                            required>

                        @error('namajenis')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="aktif" class="form-label fw-semibold">
                            Status <span class="text-danger">*</span>
                        </label>

                        <select name="aktif"
                            id="aktif"
                            class="form-select @error('aktif') is-invalid @enderror"
                            required>
                            <option value="1"
                                {{ old('aktif', (string) $jenisSekolah->aktif) == '1' ? 'selected' : '' }}>
                                Aktif
                            </option>

                            <option value="0"
                                {{ old('aktif', (string) $jenisSekolah->aktif) == '0' ? 'selected' : '' }}>
                                Tidak Aktif
                            </option>
                        </select>

                        @error('aktif')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.jenissekolah.index') }}"
                        class="btn btn-outline-secondary">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Simpan Perubahan
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>
@endsection
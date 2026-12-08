@extends('layouts.appadmin')

@section('title', 'Edit Aturan Notifikasi')

@section('content')
<div class="container-fluid py-3">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">
                <i class="bi bi-pencil-square text-warning me-2"></i>
                Edit Aturan Notifikasi
            </h4>
            <p class="text-muted mb-0">
                Perbarui pengaturan pengingat masa berlaku dokumen sekolah.
            </p>
        </div>

        <a href="{{ route('admin.aturan-notifikasi.index') }}"
            class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>
    </div>

    {{-- VALIDATION ERROR --}}
    @if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show">
        <strong>
            <i class="bi bi-exclamation-triangle me-2"></i>
            Periksa kembali data berikut:
        </strong>

        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>

        <button type="button"
            class="btn-close"
            data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- FORM EDIT --}}
    <div class="row justify-content-center">
        <div class="col-xl-9">

            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-header bg-white border-0 p-4">
                    <h5 class="fw-bold mb-1">
                        Formulir Edit Aturan
                    </h5>

                    <small class="text-muted">
                        Ubah informasi aturan notifikasi sesuai kebutuhan.
                    </small>
                </div>

                <div class="card-body p-4">

                    <form action="{{ route('admin.aturan-notifikasi.update', $aturan->idaturan) }}"
                        method="POST">

                        @csrf
                        @method('PUT')

                        {{-- NAMA ATURAN --}}
                        <div class="mb-4">
                            <label for="namaaturan" class="form-label fw-semibold">
                                Nama Aturan <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                name="namaaturan"
                                id="namaaturan"
                                class="form-control @error('namaaturan') is-invalid @enderror"
                                value="{{ old('namaaturan', $aturan->namaaturan) }}"
                                maxlength="150"
                                placeholder="Contoh: Pengingat 30 Hari Sebelum Berakhir"
                                required>

                            @error('namaaturan')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        {{-- JENIS DOKUMEN --}}
                        <div class="mb-4">
                            <label for="idjenisdokumen" class="form-label fw-semibold">
                                Jenis Dokumen
                            </label>

                            <select name="idjenisdokumen"
                                id="idjenisdokumen"
                                class="form-select @error('idjenisdokumen') is-invalid @enderror">

                                <option value="">
                                    Semua Jenis Dokumen
                                </option>

                                @foreach($jenisDokumen as $jenis)
                                <option value="{{ $jenis->idjenisdokumen }}"
                                    @selected(
                                    old('idjenisdokumen', $aturan->idjenisdokumen)
                                    == $jenis->idjenisdokumen
                                    )>
                                    {{ $jenis->namadokumen }}
                                </option>
                                @endforeach

                            </select>

                            @error('idjenisdokumen')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror

                            <small class="text-muted">
                                Kosongkan jika aturan berlaku untuk semua jenis dokumen.
                            </small>
                        </div>

                        {{-- WAKTU PENGINGAT --}}
                        <div class="mb-4">
                            <label for="hari" class="form-label fw-semibold">
                                Waktu Pengingat <span class="text-danger">*</span>
                            </label>

                            <select name="hari"
                                id="hari"
                                class="form-select @error('hari') is-invalid @enderror"
                                required>

                                <option value="">Pilih Waktu Pengingat</option>

                                <optgroup label="Sebelum Tanggal Berakhir">
                                    <option value="90"
                                        @selected((string) old('hari', $aturan->hari) === '90')>
                                        H-90 (90 hari sebelum)
                                    </option>

                                    <option value="60"
                                        @selected((string) old('hari', $aturan->hari) === '60')>
                                        H-60 (60 hari sebelum)
                                    </option>

                                    <option value="30"
                                        @selected((string) old('hari', $aturan->hari) === '30')>
                                        H-30 (30 hari sebelum)
                                    </option>

                                    <option value="14"
                                        @selected((string) old('hari', $aturan->hari) === '14')>
                                        H-14 (14 hari sebelum)
                                    </option>

                                    <option value="7"
                                        @selected((string) old('hari', $aturan->hari) === '7')>
                                        H-7 (7 hari sebelum)
                                    </option>

                                    <option value="1"
                                        @selected((string) old('hari', $aturan->hari) === '1')>
                                        H-1 (1 hari sebelum)
                                    </option>
                                </optgroup>

                                <optgroup label="Pada Tanggal Berakhir">
                                    <option value="0"
                                        @selected((string) old('hari', $aturan->hari) === '0')>
                                        Hari H (tanggal berakhir)
                                    </option>
                                </optgroup>

                                <optgroup label="Setelah Tanggal Berakhir">
                                    <option value="-7"
                                        @selected((string) old('hari', $aturan->hari) === '-7')>
                                        H+7 (7 hari setelah)
                                    </option>
                                </optgroup>

                            </select>

                            @error('hari')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        {{-- TEMPLATE PESAN --}}
                        <div class="mb-4">
                            <label for="templatepesan" class="form-label fw-semibold">
                                Template Pesan <span class="text-danger">*</span>
                            </label>

                            <textarea name="templatepesan"
                                id="templatepesan"
                                rows="7"
                                class="form-control @error('templatepesan') is-invalid @enderror"
                                placeholder="Tuliskan isi pesan pengingat..."
                                required>{{ old('templatepesan', $aturan->templatepesan) }}</textarea>

                            @error('templatepesan')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror

                            <div class="bg-light rounded-3 p-3 mt-3">

                                <strong class="small">
                                    Variabel pesan yang dapat digunakan:
                                </strong>

                                <div class="d-flex flex-wrap gap-2 mt-2">
                                    @foreach([
                                    '{{namasekolah}}',
                                    '{{namadokumen}}',
                                    '{{nomordokumen}}',
                                    '{{tanggalberakhir}}',
                                    '{{keteranganmasa}}',
                                    ] as $variabel)

                                    <code class="bg-white border rounded px-2 py-1">
                                        {{ $variabel }}
                                    </code>

                                    @endforeach
                                </div>

                                <small class="text-muted d-block mt-2">
                                    Variabel akan diganti dengan informasi dokumen dan sekolah saat pesan disiapkan.
                                </small>

                            </div>
                        </div>

                        {{-- STATUS --}}
                        <div class="mb-4">
                            <div class="form-check form-switch">

                                <input type="checkbox"
                                    name="aktif"
                                    id="aktif"
                                    class="form-check-input"
                                    value="1"
                                    @checked((string) old('aktif', $aturan->aktif) === '1')>

                                <label for="aktif" class="form-check-label fw-semibold">
                                    Aktifkan Aturan Notifikasi
                                </label>

                            </div>

                            <small class="text-muted">
                                Aturan aktif dapat digunakan oleh proses penjadwalan notifikasi.
                            </small>
                        </div>

                        <hr>

                        {{-- BUTTON --}}
                        <div class="d-flex justify-content-end gap-2">

                            <a href="{{ route('admin.aturan-notifikasi.index') }}"
                                class="btn btn-light border">
                                Batal
                            </a>

                            <button type="submit" class="btn btn-warning">
                                <i class="bi bi-save me-1"></i>
                                Perbarui Aturan
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>
@endsection
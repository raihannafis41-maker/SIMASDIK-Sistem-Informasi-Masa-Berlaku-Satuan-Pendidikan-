 
@extends('layouts.appetugas')

@section('title', 'Unggah Dokumen Sekolah')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Unggah Dokumen Sekolah</h4>
            <p class="text-muted mb-0">
                Tambahkan dokumen izin operasional atau akreditasi sekolah.
            </p>
        </div>

        <a href="{{ route('petugas.dokumen.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    {{-- VALIDATION ERROR --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <div class="fw-semibold mb-1">
                Terdapat kesalahan pada data:
            </div>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('petugas.dokumen.store') }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf

        <div class="row g-4">

            {{-- DATA DOKUMEN --}}
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h6 class="fw-bold mb-0">
                            <i class="bi bi-file-earmark-text me-2"></i>
                            Informasi Dokumen
                        </h6>
                    </div>

                    <div class="card-body">
                        <div class="row g-3">

                            {{-- SEKOLAH --}}
                            <div class="col-12">
                                <label for="idsekolah" class="form-label fw-semibold">
                                    Sekolah <span class="text-danger">*</span>
                                </label>

                                <select name="idsekolah"
                                        id="idsekolah"
                                        class="form-select @error('idsekolah') is-invalid @enderror"
                                        required>
                                    <option value="">-- Pilih Sekolah --</option>

                                    @foreach ($sekolah as $item)
                                        <option value="{{ $item->idsekolah }}"
                                            {{ (string) old('idsekolah') === (string) $item->idsekolah ? 'selected' : '' }}>
                                            {{ $item->namasekolah }}
                                            @if (!empty($item->npsn))
                                                ({{ $item->npsn }})
                                            @endif
                                        </option>
                                    @endforeach
                                </select>

                                @error('idsekolah')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- JENIS DOKUMEN --}}
                            <div class="col-md-6">
                                <label for="idjenisdokumen" class="form-label fw-semibold">
                                    Jenis Dokumen <span class="text-danger">*</span>
                                </label>

                                <select name="idjenisdokumen"
                                        id="idjenisdokumen"
                                        class="form-select @error('idjenisdokumen') is-invalid @enderror"
                                        required>
                                    <option value="">-- Pilih Jenis Dokumen --</option>

                                    @foreach ($jenisDokumen as $item)
                                        <option
                                            value="{{ $item->idjenisdokumen }}"
                                            data-masa-berlaku="{{ (int) $item->memilikimasaberlaku }}"
                                            {{ (string) old('idjenisdokumen') === (string) $item->idjenisdokumen ? 'selected' : '' }}>
                                            {{ $item->namadokumen }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('idjenisdokumen')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- DOKUMEN SEBELUMNYA --}}
                            <div class="col-md-6">
                                <label for="iddokumensebelumnya" class="form-label fw-semibold">
                                    Dokumen Sebelumnya
                                </label>

                                <select name="iddokumensebelumnya"
                                        id="iddokumensebelumnya"
                                        class="form-select @error('iddokumensebelumnya') is-invalid @enderror">
                                    <option value="">-- Dokumen Baru --</option>

                                    @foreach ($dokumenSebelumnya as $item)
                                        <option
                                            value="{{ $item->iddokumen }}"
                                            data-sekolah="{{ $item->idsekolah }}"
                                            data-jenis="{{ $item->idjenisdokumen }}"
                                            data-status="{{ $item->statusdokumen }}"
                                            {{ (string) old('iddokumensebelumnya') === (string) $item->iddokumen ? 'selected' : '' }}>
                                            {{ $item->nomordokumen }}
                                            (Dokumen #{{ $item->iddokumen }})
                                        </option>
                                    @endforeach
                                </select>

                                @error('iddokumensebelumnya')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                <small class="text-muted">
                                    Pilih jika dokumen ini merupakan pengganti dokumen sebelumnya.
                                </small>
                            </div>

                            {{-- NOMOR DOKUMEN --}}
                            <div class="col-12">
                                <label for="nomordokumen" class="form-label fw-semibold">
                                    Nomor Dokumen <span class="text-danger">*</span>
                                </label>

                                <input type="text"
                                       name="nomordokumen"
                                       id="nomordokumen"
                                       class="form-control @error('nomordokumen') is-invalid @enderror"
                                       value="{{ old('nomordokumen') }}"
                                       maxlength="100"
                                       placeholder="Masukkan nomor dokumen"
                                       required>

                                @error('nomordokumen')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- TANGGAL TERBIT --}}
                            <div class="col-md-4">
                                <label for="tanggalterbit" class="form-label fw-semibold">
                                    Tanggal Terbit <span class="text-danger">*</span>
                                </label>

                                <input type="date"
                                       name="tanggalterbit"
                                       id="tanggalterbit"
                                       class="form-control @error('tanggalterbit') is-invalid @enderror"
                                       value="{{ old('tanggalterbit') }}"
                                       required>

                                @error('tanggalterbit')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- MULAI BERLAKU --}}
                            <div class="col-md-4">
                                <label for="mulaiberlaku" class="form-label fw-semibold">
                                    Mulai Berlaku <span class="text-danger">*</span>
                                </label>

                                <input type="date"
                                       name="mulaiberlaku"
                                       id="mulaiberlaku"
                                       class="form-control @error('mulaiberlaku') is-invalid @enderror"
                                       value="{{ old('mulaiberlaku') }}"
                                       required>

                                @error('mulaiberlaku')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- TANGGAL BERAKHIR --}}
                            <div class="col-md-4">
                                <label for="tanggalberakhir" class="form-label fw-semibold">
                                    Tanggal Berakhir
                                </label>

                                <input type="date"
                                       name="tanggalberakhir"
                                       id="tanggalberakhir"
                                       class="form-control @error('tanggalberakhir') is-invalid @enderror"
                                       value="{{ old('tanggalberakhir') }}">

                                @error('tanggalberakhir')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                <small id="keteranganMasaBerlaku" class="text-muted">
                                    Pilih jenis dokumen terlebih dahulu.
                                </small>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- FILE DOKUMEN --}}
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-header bg-white py-3">
                        <h6 class="fw-bold mb-0">
                            <i class="bi bi-cloud-arrow-up me-2"></i>
                            File Dokumen
                        </h6>
                    </div>

                    <div class="card-body">
                        <label for="filedokumen" class="form-label fw-semibold">
                            Pilih File <span class="text-danger">*</span>
                        </label>

                        <input type="file"
                               name="filedokumen"
                               id="filedokumen"
                               class="form-control @error('filedokumen') is-invalid @enderror"
                               accept=".pdf,.jpg,.jpeg,.png"
                               required>

                        @error('filedokumen')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <div class="form-text">
                            Format yang diperbolehkan: PDF, JPG, JPEG, dan PNG.
                            Ukuran maksimal 10 MB.
                        </div>
                    </div>
                </div>
            </div>

            {{-- INFORMASI --}}
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h6 class="fw-bold mb-0">
                            <i class="bi bi-info-circle me-2"></i>
                            Petunjuk Pengunggahan
                        </h6>
                    </div>

                    <div class="card-body">
                        <div class="d-flex gap-3 mb-3">
                            <i class="bi bi-1-circle text-success fs-4"></i>
                            <div>
                                <div class="fw-semibold">Pilih Sekolah</div>
                                <small class="text-muted">
                                    Pilih sekolah yang menjadi tanggung jawab Anda.
                                </small>
                            </div>
                        </div>

                        <div class="d-flex gap-3 mb-3">
                            <i class="bi bi-2-circle text-success fs-4"></i>
                            <div>
                                <div class="fw-semibold">Isi Data Dokumen</div>
                                <small class="text-muted">
                                    Lengkapi jenis, nomor, dan tanggal dokumen.
                                </small>
                            </div>
                        </div>

                        <div class="d-flex gap-3 mb-3">
                            <i class="bi bi-3-circle text-success fs-4"></i>
                            <div>
                                <div class="fw-semibold">Unggah File</div>
                                <small class="text-muted">
                                    Pastikan file jelas dan sesuai dokumen aslinya.
                                </small>
                            </div>
                        </div>

                        <div class="d-flex gap-3">
                            <i class="bi bi-4-circle text-success fs-4"></i>
                            <div>
                                <div class="fw-semibold">Menunggu Verifikasi</div>
                                <small class="text-muted">
                                    Dokumen yang dikirim akan menunggu pemeriksaan Admin.
                                </small>
                            </div>
                        </div>

                        <hr>

                        <div class="alert alert-info mb-0 small">
                            <i class="bi bi-shield-check me-1"></i>
                            Dokumen yang diunggah akan tersimpan dengan status
                            <strong>Menunggu Verifikasi</strong>.
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- TOMBOL --}}
        <div class="d-flex justify-content-end gap-2 mt-4">
            <a href="{{ route('petugas.dokumen.index') }}"
               class="btn btn-light border">
                Batal
            </a>

            <button type="submit" class="btn btn-success">
                <i class="bi bi-cloud-arrow-up me-1"></i>
                Simpan Dokumen
            </button>
        </div>

    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const sekolah = document.getElementById('idsekolah');
    const jenis = document.getElementById('idjenisdokumen');
    const sebelumnya = document.getElementById('iddokumensebelumnya');
    const tanggalBerakhir = document.getElementById('tanggalberakhir');
    const keterangan = document.getElementById('keteranganMasaBerlaku');

    function aturDokumenSebelumnya() {
        const idSekolah = sekolah.value;
        const idJenis = jenis.value;

        Array.from(sebelumnya.options).forEach(function (option) {
            if (!option.value) {
                option.hidden = false;
                return;
            }

            const sesuaiSekolah = option.dataset.sekolah === idSekolah;
            const sesuaiJenis = option.dataset.jenis === idJenis;
            const masihAktif = option.dataset.status !== 'digantikan';

            option.hidden = !(sesuaiSekolah && sesuaiJenis && masihAktif);

            if (option.selected && option.hidden) {
                sebelumnya.value = '';
            }
        });
    }

    function aturMasaBerlaku() {
        const option = jenis.options[jenis.selectedIndex];
        const memilikiMasaBerlaku = option && option.dataset.masaBerlaku === '1';

        tanggalBerakhir.required = Boolean(memilikiMasaBerlaku);
        tanggalBerakhir.disabled = !jenis.value || !memilikiMasaBerlaku;

        if (!jenis.value || !memilikiMasaBerlaku) {
            tanggalBerakhir.value = '';
            keterangan.textContent = 'Jenis dokumen ini tidak memiliki masa berlaku.';
        } else {
            keterangan.textContent = 'Tanggal berakhir wajib diisi.';
        }
    }

    sekolah.addEventListener('change', aturDokumenSebelumnya);
    jenis.addEventListener('change', function () {
        aturMasaBerlaku();
        aturDokumenSebelumnya();
    });

    aturMasaBerlaku();
    aturDokumenSebelumnya();
});
</script>
@endpush
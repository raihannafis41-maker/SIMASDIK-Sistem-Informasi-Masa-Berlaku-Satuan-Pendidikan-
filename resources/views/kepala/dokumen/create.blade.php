@extends('layouts.appkepala')

@section('title', 'Tambah Dokumen')
@section('page-heading', 'Tambah Dokumen Sekolah')

@section('content')
@php
$dataSekolah = $sekolah instanceof \Illuminate\Support\Collection
? $sekolah->first()
: $sekolah;

$pengajuanLama = old('jenispengajuan', old('iddokumensebelumnya') ? 'perpanjangan' : 'baru');
@endphp

<div class="container-fluid">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Tambah Dokumen Sekolah</h4>
            <p class="text-muted mb-0">
                Unggah dokumen baru atau ajukan perpanjangan masa berlaku dokumen.
            </p>
        </div>

        <a href="{{ route('kepala.masa-berlaku.index') }}"
            class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert-danger">
        <div class="fw-bold mb-2">Periksa kembali data berikut:</div>
        <ul class="mb-0">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-file-earmark-plus text-primary me-2"></i>
                Formulir Dokumen
            </h5>
        </div>

        <div class="card-body p-4">

            @if(!$dataSekolah)
            <div class="alert alert-warning mb-0">
                Data sekolah belum ditemukan. Silakan hubungi Petugas.
            </div>
            @else

            <form action="{{ route('kepala.dokumen.store') }}"
                method="POST"
                enctype="multipart/form-data"
                id="formDokumen">

                @csrf

                <input type="hidden"
                    name="idsekolah"
                    value="{{ $dataSekolah->idsekolah }}">

                {{-- INFORMASI SEKOLAH --}}
                <h6 class="fw-bold text-primary mb-3">Informasi Sekolah</h6>

                <div class="row mb-4">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Nama Sekolah</label>
                        <input type="text"
                            class="form-control"
                            value="{{ $dataSekolah->namasekolah ?? '-' }}"
                            readonly>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">NPSN</label>
                        <input type="text"
                            class="form-control"
                            value="{{ $dataSekolah->npsn ?? '-' }}"
                            readonly>
                    </div>
                </div>

                <hr>

                {{-- JENIS PENGAJUAN --}}
                <h6 class="fw-bold text-primary mb-3">Jenis Pengajuan</h6>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Pilih Pengajuan <span class="text-danger">*</span>
                    </label>

                    <select name="jenispengajuan"
                        class="form-select"
                        id="jenispengajuan"
                        required>

                        <option value="baru"
                            {{ $pengajuanLama === 'baru' ? 'selected' : '' }}>
                            Tambah Dokumen Baru
                        </option>

                        <option value="perpanjangan"
                            {{ $pengajuanLama === 'perpanjangan' ? 'selected' : '' }}>
                            Perpanjang Dokumen
                        </option>
                    </select>

                    <small class="text-muted">
                        Pilih perpanjangan jika dokumen merupakan pembaruan dari dokumen sebelumnya.
                    </small>
                </div>

                {{-- DOKUMEN SEBELUMNYA --}}
                <div class="mb-4 {{ $pengajuanLama === 'perpanjangan' ? '' : 'd-none' }}"
                    id="bagianDokumenLama">

                    <label class="form-label fw-semibold">
                        Dokumen yang Diperpanjang
                        <span class="text-danger">*</span>
                    </label>

                    <select class="form-select"
                        id="pilihDokumenLama"
                        name="pilihdokumenlama">

                        <option value="">-- Pilih dokumen sebelumnya --</option>

                        @foreach($dokumenSebelumnya as $lama)
                        <option
                            value="{{ $lama->iddokumen }}"
                            data-jenis="{{ $lama->idjenisdokumen }}"
                            {{ old('iddokumensebelumnya') == $lama->iddokumen ? 'selected' : '' }}>

                            {{ $lama->nomordokumen }}
                            - {{ $lama->tanggalberakhir ?? 'Tidak ada tanggal berakhir' }}
                        </option>
                        @endforeach
                    </select>

                    <input type="hidden"
                        name="iddokumensebelumnya"
                        id="iddokumensebelumnya"
                        value="{{ old('iddokumensebelumnya') }}">

                    <small class="text-muted">
                        Pilih dokumen lama yang akan diperbarui.
                    </small>
                </div>

                <hr>

                {{-- INFORMASI DOKUMEN --}}
                <h6 class="fw-bold text-primary mb-3">Informasi Dokumen</h6>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Jenis Dokumen <span class="text-danger">*</span>
                        </label>

                        <select name="idjenisdokumen"
                            id="idjenisdokumen"
                            class="form-select"
                            required>

                            <option value="">-- Pilih jenis dokumen --</option>

                            @foreach($jenisDokumen as $jenis)
                            <option value="{{ $jenis->idjenisdokumen }}"
                                {{ old('idjenisdokumen') == $jenis->idjenisdokumen ? 'selected' : '' }}>
                                {{ $jenis->namadokumen }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Nomor Dokumen <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                            name="nomordokumen"
                            class="form-control"
                            value="{{ old('nomordokumen') }}"
                            placeholder="Masukkan nomor dokumen"
                            maxlength="100"
                            required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">
                            Tanggal Terbit <span class="text-danger">*</span>
                        </label>

                        <input type="date"
                            name="tanggalterbit"
                            class="form-control"
                            value="{{ old('tanggalterbit') }}"
                            required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">
                            Mulai Berlaku <span class="text-danger">*</span>
                        </label>

                        <input type="date"
                            name="mulaiberlaku"
                            class="form-control"
                            value="{{ old('mulaiberlaku') }}"
                            required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">
                            Tanggal Berakhir
                        </label>

                        <input type="date"
                            name="tanggalberakhir"
                            id="tanggalberakhir"
                            class="form-control"
                            value="{{ old('tanggalberakhir') }}">

                        <small class="text-muted">
                            Wajib diisi untuk dokumen yang memiliki masa berlaku.
                        </small>
                    </div>

                    <div class="col-12 mb-4">
                        <label class="form-label fw-semibold">
                            File Dokumen <span class="text-danger">*</span>
                        </label>

                        <input type="file"
                            name="filedokumen"
                            class="form-control"
                            accept=".pdf,.jpg,.jpeg,.png"
                            required>

                        <small class="text-muted">
                            Format PDF, JPG, JPEG, atau PNG. Maksimal 10 MB.
                        </small>
                    </div>

                </div>

                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    Dokumen yang diajukan akan berstatus menunggu verifikasi.
                    Masa berlaku dokumen diperbarui setelah dokumen diverifikasi.
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('kepala.masa-berlaku.index') }}"
                        class="btn btn-light border">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-send me-1"></i>
                        Ajukan Dokumen
                    </button>
                </div>

            </form>
            @endif
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const jenisPengajuan = document.getElementById('jenispengajuan');
        const bagianDokumenLama = document.getElementById('bagianDokumenLama');
        const pilihDokumenLama = document.getElementById('pilihDokumenLama');
        const idDokumenSebelumnya = document.getElementById('iddokumensebelumnya');
        const jenisDokumen = document.getElementById('idjenisdokumen');

        if (!jenisPengajuan || !pilihDokumenLama) return;

        function isiDokumenLama() {
            const pilihan = pilihDokumenLama.options[pilihDokumenLama.selectedIndex];

            if (!pilihan || !pilihan.value) {
                idDokumenSebelumnya.value = '';
                return;
            }

            idDokumenSebelumnya.value = pilihan.value;
            jenisDokumen.value = pilihan.dataset.jenis || '';
        }

        function aturPengajuan() {
            const perpanjangan = jenisPengajuan.value === 'perpanjangan';

            bagianDokumenLama.classList.toggle('d-none', !perpanjangan);
            pilihDokumenLama.required = perpanjangan;

            if (!perpanjangan) {
                pilihDokumenLama.value = '';
                idDokumenSebelumnya.value = '';
            } else {
                isiDokumenLama();
            }
        }

        jenisPengajuan.addEventListener('change', aturPengajuan);
        pilihDokumenLama.addEventListener('change', isiDokumenLama);

        aturPengajuan();
    });
</script>
@endsection
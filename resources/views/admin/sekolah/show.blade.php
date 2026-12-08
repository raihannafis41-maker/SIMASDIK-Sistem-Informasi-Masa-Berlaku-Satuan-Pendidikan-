@extends('layouts.appadmin')

@section('title', 'Detail Sekolah')

@section('content')
<div class="container-fluid py-4">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1">Detail Sekolah</h4>
            <p class="text-muted mb-0">Informasi lengkap satuan pendidikan.</p>
        </div>

        <a href="{{ route('admin.sekolah.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="row g-4">

        {{-- KOLOM KIRI --}}
        <div class="col-lg-8">

            {{-- INFORMASI SEKOLAH --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-building me-2 text-primary"></i>
                        Informasi Sekolah
                    </h6>
                </div>

                <div class="card-body">

                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
                        <div>
                            <h5 class="fw-bold mb-1">{{ $sekolah->namasekolah }}</h5>
                            <span class="text-muted">{{ $sekolah->namajenis ?? '-' }}</span>
                        </div>

                        @if($sekolah->statusoperasional === 'aktif')
                        <span class="badge bg-success">Aktif</span>
                        @elseif($sekolah->statusoperasional === 'tutup_sementara')
                        <span class="badge bg-warning text-dark">Tutup Sementara</span>
                        @elseif($sekolah->statusoperasional === 'tutup_permanen')
                        <span class="badge bg-danger">Tutup Permanen</span>
                        @else
                        <span class="badge bg-secondary">-</span>
                        @endif
                    </div>

                    <div class="row g-3">

                        <div class="col-md-6">
                            <small class="text-muted d-block">NPSN</small>
                            <strong>{{ $sekolah->npsn ?: '-' }}</strong>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block">Jenis Sekolah</small>
                            <strong>{{ $sekolah->namajenis ?? '-' }}</strong>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block">Status Sekolah</small>
                            <strong>{{ ucfirst($sekolah->statussekolah ?? '-') }}</strong>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block">Tahun Berdiri</small>
                            <strong>{{ $sekolah->tahunberdiri ?: '-' }}</strong>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block">Penyelenggara</small>
                            <strong>{{ $sekolah->penyelenggara ?: '-' }}</strong>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block">Petugas Pendata</small>
                            <strong>{{ $sekolah->namapetugas ?: '-' }}</strong>
                        </div>

                        <div class="col-12">
                            <hr>
                            <small class="text-muted d-block">Alamat</small>
                            <strong>{{ $sekolah->alamat ?: '-' }}</strong>
                        </div>

                        <div class="col-md-4">
                            <small class="text-muted d-block">Desa</small>
                            <strong>{{ $sekolah->namadesa ?: '-' }}</strong>
                        </div>

                        <div class="col-md-4">
                            <small class="text-muted d-block">Kecamatan</small>
                            <strong>{{ $sekolah->namakecamatan ?: '-' }}</strong>
                        </div>

                        <div class="col-md-4">
                            <small class="text-muted d-block">Kode Pos</small>
                            <strong>{{ $sekolah->kodepos ?: '-' }}</strong>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block">RT / RW</small>
                            <strong>{{ $sekolah->rt ?: '-' }} / {{ $sekolah->rw ?: '-' }}</strong>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block">Koordinat</small>
                            <strong>
                                @if($sekolah->latitude && $sekolah->longitude)
                                {{ $sekolah->latitude }}, {{ $sekolah->longitude }}
                                @else
                                Belum tersedia
                                @endif
                            </strong>
                        </div>

                        @if($sekolah->latitude && $sekolah->longitude)
                        <div class="col-12">
                            <a href="https://www.openstreetmap.org/?mlat={{ $sekolah->latitude }}&mlon={{ $sekolah->longitude }}#map=17/{{ $sekolah->latitude }}/{{ $sekolah->longitude }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-geo-alt me-1"></i>
                                Lihat Lokasi di Peta
                            </a>
                        </div>
                        @endif

                    </div>
                </div>
            </div>

            {{-- RIWAYAT KEPALA SEKOLAH --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-person-badge me-2 text-primary"></i>
                        Riwayat Kepala Sekolah
                    </h6>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>No.</th>
                                    <th>Nama</th>
                                    <th>Nomor HP</th>
                                    <th>Mulai Menjabat</th>
                                    <th>Selesai Menjabat</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($kepalaSekolah as $kepala)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="fw-semibold">{{ $kepala->nama }}</div>
                                        <small class="text-muted">{{ $kepala->email ?: '-' }}</small>
                                    </td>
                                    <td>{{ $kepala->nohp ?: '-' }}</td>
                                    <td>
                                        {{ $kepala->tanggalmulai
                                                ? \Carbon\Carbon::parse($kepala->tanggalmulai)->format('d-m-Y')
                                                : '-' }}
                                    </td>
                                    <td>
                                        {{ $kepala->tanggalselesai
                                                ? \Carbon\Carbon::parse($kepala->tanggalselesai)->format('d-m-Y')
                                                : '-' }}
                                    </td>
                                    <td>
                                        @if($kepala->statusaktif)
                                        <span class="badge bg-success">Aktif</span>
                                        @else
                                        <span class="badge bg-secondary">Tidak Aktif</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        Belum ada data kepala sekolah.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- RIWAYAT VERIFIKASI LOKASI --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-geo-alt me-2 text-primary"></i>
                        Riwayat Verifikasi Lokasi
                    </h6>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>No.</th>
                                    <th>Tanggal</th>
                                    <th>Verifikator</th>
                                    <th>Hasil</th>
                                    <th>Catatan</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($verifikasiLokasi as $verifikasi)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        {{ $verifikasi->tanggalverifikasi
                                                ? \Carbon\Carbon::parse($verifikasi->tanggalverifikasi)->format('d-m-Y H:i')
                                                : '-' }}
                                    </td>
                                    <td>{{ $verifikasi->namaverifikator ?: '-' }}</td>
                                    <td>
                                        @if($verifikasi->hasilverifikasi === 'sesuai')
                                        <span class="badge bg-success">Sesuai</span>
                                        @elseif($verifikasi->hasilverifikasi === 'tidak_sesuai')
                                        <span class="badge bg-danger">Tidak Sesuai</span>
                                        @else
                                        <span class="badge bg-warning text-dark">Perlu Pemeriksaan</span>
                                        @endif
                                    </td>
                                    <td>{{ $verifikasi->catatan ?: '-' }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">
                                        Belum ada riwayat verifikasi lokasi.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>

        {{-- KOLOM KANAN --}}
        <div class="col-lg-4">

            {{-- VERIFIKASI PENDATAAN --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-clipboard-check me-2 text-primary"></i>
                        Status Pendataan
                    </h6>
                </div>

                <div class="card-body">

                    @if($sekolah->statuspendataan === 'terverifikasi')
                    <div class="alert alert-success mb-3">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        Data sekolah telah terverifikasi.
                    </div>
                    @elseif($sekolah->statuspendataan === 'perlu_perbaikan')
                    <div class="alert alert-warning mb-3">
                        <i class="bi bi-exclamation-circle-fill me-2"></i>
                        Data sekolah memerlukan perbaikan.
                    </div>
                    @else
                    <div class="alert alert-secondary mb-3">
                        <i class="bi bi-clock-history me-2"></i>
                        Data sekolah menunggu verifikasi.
                    </div>
                    @endif

                    <form action="{{ route('admin.sekolah.verifikasi-data', $sekolah->idsekolah) }}"
                        method="POST">
                        @csrf
                        @method('PATCH')

                        <label class="form-label fw-semibold">
                            Hasil Verifikasi <span class="text-danger">*</span>
                        </label>

                        <select name="statuspendataan" class="form-select mb-3" required>
                            <option value="">Pilih Hasil</option>
                            <option value="terverifikasi"
                                @selected(old('statuspendataan')==='terverifikasi' )>
                                Terverifikasi
                            </option>
                            <option value="perlu_perbaikan"
                                @selected(old('statuspendataan')==='perlu_perbaikan' )>
                                Perlu Perbaikan
                            </option>
                        </select>

                        @error('statuspendataan')
                        <div class="text-danger small mb-2">{{ $message }}</div>
                        @enderror

                        <label class="form-label fw-semibold">Keterangan</label>
                        <textarea name="keterangan"
                            rows="3"
                            maxlength="1000"
                            class="form-control mb-3"
                            placeholder="Tuliskan catatan verifikasi jika diperlukan...">{{ old('keterangan') }}</textarea>

                        @error('keterangan')
                        <div class="text-danger small mb-2">{{ $message }}</div>
                        @enderror

                        <button type="submit"
                            class="btn btn-primary w-100"
                            onclick="return confirm('Apakah Anda yakin ingin memperbarui status pendataan sekolah ini?')">
                            <i class="bi bi-check2-circle me-1"></i>
                            Simpan Hasil Verifikasi
                        </button>
                    </form>

                </div>
            </div>

            {{-- STATUS LOKASI --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-geo-alt me-2 text-primary"></i>
                        Status Lokasi
                    </h6>
                </div>

                <div class="card-body">
                    @if($sekolah->statuslokasi === 'terverifikasi')
                    <span class="badge bg-success mb-2">Terverifikasi</span>
                    <p class="small text-muted mb-0">
                        Lokasi sekolah telah diverifikasi.
                    </p>
                    @elseif($sekolah->statuslokasi === 'perlu_perbaikan')
                    <span class="badge bg-warning text-dark mb-2">Perlu Perbaikan</span>
                    <p class="small text-muted mb-0">
                        Lokasi sekolah memerlukan pemeriksaan ulang.
                    </p>
                    @else
                    <span class="badge bg-secondary mb-2">Belum Diverifikasi</span>
                    <p class="small text-muted mb-0">
                        Lokasi sekolah belum mendapatkan verifikasi akhir.
                    </p>
                    @endif
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
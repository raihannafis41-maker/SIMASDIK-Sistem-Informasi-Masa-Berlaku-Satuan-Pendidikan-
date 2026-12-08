
@extends('layouts.appetugas')

@section('title', 'Detail Kepala Sekolah')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Detail Kepala Sekolah</h4>
            <p class="text-muted mb-0">Informasi lengkap Kepala Sekolah dan masa jabatannya.</p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('petugas.kepalasekolah.index') }}"
               class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>

            <a href="{{ route('petugas.kepalasekolah.edit', $kepala->idkepala) }}"
               class="btn btn-warning">
                <i class="bi bi-pencil-square me-1"></i> Edit
            </a>
        </div>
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

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-person-badge me-2 text-success"></i>
                        Identitas Kepala Sekolah
                    </h6>
                </div>

                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center"
                             style="width:65px;height:65px;">
                            <i class="bi bi-person-fill fs-2"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">{{ $kepala->nama }}</h5>
                            @if($kepala->statusaktif)
                                <span class="badge bg-success">Sedang Menjabat</span>
                            @else
                                <span class="badge bg-secondary">Masa Jabatan Berakhir</span>
                            @endif
                        </div>
                    </div>

                    <div class="row g-4">
                        <div class="col-md-6">
                            <small class="text-muted d-block">NIK</small>
                            <strong>{{ $kepala->nik ?: '-' }}</strong>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block">Nomor HP</small>
                            <strong>{{ $kepala->nohp ?: '-' }}</strong>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block">Nomor WhatsApp</small>
                            <strong>{{ $kepala->whatsapp ?: '-' }}</strong>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block">Email</small>
                            <strong>{{ $kepala->email ?: '-' }}</strong>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-building me-2 text-success"></i>
                        Informasi Sekolah
                    </h6>
                </div>

                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted d-block">Nama Sekolah</small>
                        <strong>{{ $kepala->namasekolah }}</strong>
                    </div>

                    <div>
                        <small class="text-muted d-block">NPSN</small>
                        <strong>{{ $kepala->npsn ?: '-' }}</strong>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-calendar-check me-2 text-success"></i>
                        Informasi Masa Jabatan
                    </h6>
                </div>

                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <small class="text-muted d-block">Tanggal Mulai</small>
                            <strong>
                                {{ $kepala->tanggalmulai
                                    ? \Carbon\Carbon::parse($kepala->tanggalmulai)->format('d F Y')
                                    : '-' }}
                            </strong>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block">Tanggal Selesai</small>
                            <strong>
                                {{ $kepala->tanggalselesai
                                    ? \Carbon\Carbon::parse($kepala->tanggalselesai)->format('d F Y')
                                    : 'Belum berakhir' }}
                            </strong>
                        </div>
                    </div>

                    <div class="alert {{ $kepala->statusaktif ? 'alert-success' : 'alert-secondary' }} mt-4 mb-0">
                        @if($kepala->statusaktif)
                            <i class="bi bi-check-circle me-2"></i>
                            Kepala Sekolah ini masih tercatat aktif menjabat.
                        @else
                            <i class="bi bi-info-circle me-2"></i>
                            Masa jabatan Kepala Sekolah ini telah berakhir. Data tetap disimpan sebagai riwayat.
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-person-lock me-2 text-success"></i>
                        Akun Login
                    </h6>
                </div>

                <div class="card-body">
                    @if($kepala->iduser)
                        <div class="mb-3">
                            <small class="text-muted d-block">Username</small>
                            <strong>{{ $kepala->username ?: '-' }}</strong>
                        </div>

                        <span class="badge bg-success">
                            <i class="bi bi-check-circle me-1"></i> Terhubung dengan akun
                        </span>
                    @else
                        <div class="alert alert-warning mb-0">
                            <i class="bi bi-exclamation-circle me-2"></i>
                            Kepala Sekolah ini belum memiliki akun login.
                        </div>
                    @endif
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-whatsapp me-2 text-success"></i>
                        Notifikasi WhatsApp
                    </h6>
                </div>

                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted d-block">Persetujuan</small>
                        @if($kepala->persetujuanwhatsapp)
                            <span class="badge bg-success">Menyetujui</span>
                        @else
                            <span class="badge bg-secondary">Tidak Menyetujui</span>
                        @endif
                    </div>

                    <div>
                        <small class="text-muted d-block">Status Verifikasi Nomor</small>
                        @if($kepala->whatsappdiverifikasiat)
                            <span class="badge bg-success">Terverifikasi</span>
                            <small class="text-muted d-block mt-1">
                                {{ \Carbon\Carbon::parse($kepala->whatsappdiverifikasiat)->format('d-m-Y H:i') }}
                            </small>
                        @else
                            <span class="badge bg-warning text-dark">Belum Terverifikasi</span>
                        @endif
                    </div>

                    @if($kepala->persetujuanwhatsapp && !$kepala->whatsappdiverifikasiat)
                        <div class="alert alert-info small mt-3 mb-0">
                            Nomor WhatsApp belum diverifikasi sehingga belum dapat digunakan untuk pengiriman notifikasi otomatis.
                        </div>
                    @endif
                </div>
            </div>

            @if($kepala->statusaktif)
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h6 class="fw-bold mb-0 text-danger">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            Akhiri Masa Jabatan
                        </h6>
                    </div>

                    <div class="card-body">
                        <p class="small text-muted">
                            Gunakan tindakan ini jika Kepala Sekolah sudah tidak menjabat. Data tidak dihapus dan tetap tersimpan sebagai riwayat.
                        </p>

                        <form action="{{ route('petugas.kepalasekolah.destroy', $kepala->idkepala) }}"
                              method="POST"
                              onsubmit="return confirm('Apakah Anda yakin ingin mengakhiri masa jabatan Kepala Sekolah ini?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-outline-danger w-100">
                                <i class="bi bi-person-x me-1"></i>
                                Akhiri Masa Jabatan
                            </button>
                        </form>
                    </div>
                </div>
            @endif
        </div>

    </div>
</div>
@endsection

@extends('layouts.appetugas')

@section('title', 'Status Ketersediaan Petugas')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Status Ketersediaan Petugas</h4>
        <p class="text-muted mb-0">
            Atur status ketersediaan dan lihat jadwal kerja serta tugas pelayanan aktif.
        </p>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert-danger">
        <div class="fw-semibold mb-1">
            <i class="bi bi-exclamation-circle me-2"></i>
            Periksa kembali data berikut:
        </div>
        <ul class="mb-0">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- STATUS KETERSEDIAAN --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-person-check me-2 text-success"></i>
                Status Ketersediaan Saya
            </h6>
        </div>

        <div class="card-body">

            @php
            $statusSekarang = $statusPetugas->statusketersediaan ?? 'tidak_tersedia';

            $daftarStatus = [
            'tersedia' => [
            'label' => 'Tersedia',
            'deskripsi' => 'Siap menerima dan mengambil tugas pelayanan.',
            'warna' => 'success',
            'ikon' => 'bi-check-circle-fill',
            ],
            'istirahat' => [
            'label' => 'Istirahat',
            'deskripsi' => 'Sedang beristirahat dan tidak menerima tugas baru.',
            'warna' => 'warning',
            'ikon' => 'bi-cup-hot-fill',
            ],
            'tidak_tersedia' => [
            'label' => 'Tidak Tersedia',
            'deskripsi' => 'Tidak dapat menerima tugas pelayanan.',
            'warna' => 'secondary',
            'ikon' => 'bi-x-circle-fill',
            ],
            'selesai_bekerja' => [
            'label' => 'Selesai Bekerja',
            'deskripsi' => 'Jam kerja untuk hari ini sudah selesai.',
            'warna' => 'dark',
            'ikon' => 'bi-moon-stars-fill',
            ],
            ];

            $infoStatus = $daftarStatus[$statusSekarang] ?? $daftarStatus['tidak_tersedia'];
            @endphp

            <div class="p-3 rounded border bg-light mb-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="text-{{ $infoStatus['warna'] }} fs-2">
                        <i class="bi {{ $infoStatus['ikon'] }}"></i>
                    </div>

                    <div>
                        <small class="text-muted d-block">Status Saat Ini</small>
                        <h5 class="fw-bold mb-1">
                            {{ $infoStatus['label'] }}
                        </h5>
                        <div class="text-muted small">
                            {{ $infoStatus['deskripsi'] }}
                        </div>
                    </div>
                </div>

                @if($statusPetugas?->diperbaruipada)
                <div class="small text-muted mt-3">
                    Terakhir diperbarui:
                    {{ \Carbon\Carbon::parse($statusPetugas->diperbaruipada)->format('d-m-Y H:i') }}
                </div>
                @endif
            </div>

            @if($tugasAktif)
            <div class="alert alert-info mb-0">
                <div class="fw-semibold">
                    <i class="bi bi-info-circle me-2"></i>
                    Kamu masih memiliki tugas pelayanan aktif.
                </div>
                <div class="small mt-1">
                    Selesaikan atau lepaskan tugas tersebut sebelum mengubah status ketersediaan.
                </div>
                <a href="{{ route('petugas.antrian.show', $tugasAktif->idpermintaan) }}"
                    class="btn btn-sm btn-outline-primary mt-2">
                    Lihat Tugas Aktif
                </a>
            </div>
            @else

            <form action="{{ route('petugas.status.update') }}" method="POST">
                @csrf
                @method('PUT')

                <label for="statusketersediaan" class="form-label fw-semibold">
                    Ubah Status Ketersediaan
                </label>

                <select
                    name="statusketersediaan"
                    id="statusketersediaan"
                    class="form-select mb-3"
                    required>
                    @foreach($daftarStatus as $nilai => $status)
                    <option
                        value="{{ $nilai }}"
                        @selected(old('statusketersediaan', $statusSekarang)===$nilai)>
                        {{ $status['label'] }}
                    </option>
                    @endforeach
                </select>

                <button type="submit" class="btn btn-success">
                    <i class="bi bi-save me-1"></i>
                    Simpan Status
                </button>
            </form>

            @endif

        </div>
    </div>

    {{-- TUGAS AKTIF --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-clipboard-check me-2 text-success"></i>
                Tugas Pelayanan Aktif
            </h6>
        </div>

        <div class="card-body">

            @if($tugasAktif)
            <div class="row g-3">

                <div class="col-md-6">
                    <small class="text-muted d-block">Nomor Permintaan</small>
                    <div class="fw-semibold">
                        {{ $tugasAktif->nomorpermintaan }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block">Judul Permintaan</small>
                    <div class="fw-semibold">
                        {{ $tugasAktif->judul }}
                    </div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block">Jenis Pelayanan</small>
                    <div>{{ $tugasAktif->jenispelayanan }}</div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block">Prioritas</small>
                    <span class="badge bg-warning text-dark">
                        {{ ucfirst($tugasAktif->prioritas) }}
                    </span>
                </div>

                <div class="col-12">
                    <a href="{{ route('petugas.antrian.show', $tugasAktif->idpermintaan) }}"
                        class="btn btn-outline-success btn-sm">
                        <i class="bi bi-eye me-1"></i>
                        Lihat Detail Tugas
                    </a>
                </div>

            </div>
            @else
            <div class="text-center py-4">
                <i class="bi bi-clipboard-x fs-1 text-muted"></i>
                <h6 class="fw-semibold mt-3">
                    Tidak Ada Tugas Aktif
                </h6>
                <p class="text-muted mb-3">
                    Saat ini kamu belum memiliki tugas pelayanan yang sedang dikerjakan.
                </p>
                <a href="{{ route('petugas.antrian.index') }}"
                    class="btn btn-success btn-sm">
                    <i class="bi bi-list-task me-1"></i>
                    Lihat Antrian Pelayanan
                </a>
            </div>
            @endif

        </div>
    </div>

    {{-- JADWAL KERJA --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-calendar-week me-2 text-success"></i>
                Jadwal Kerja Saya
            </h6>
        </div>

        <div class="card-body p-0">
            @php
            $namaHari = [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            7 => 'Minggu',
            ];
            @endphp

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Hari</th>
                            <th>Jam Mulai</th>
                            <th>Jam Selesai</th>
                            <th>Status Jadwal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($jadwal as $item)
                        <tr>
                            <td class="ps-3 fw-semibold">
                                {{ $namaHari[(int) $item->hari] ?? 'Hari tidak dikenal' }}
                            </td>

                            <td>
                                {{ substr((string) $item->jammulai, 0, 5) }}
                            </td>

                            <td>
                                {{ substr((string) $item->jamselesai, 0, 5) }}
                            </td>

                            <td>
                                @if($item->aktif)
                                <span class="badge bg-success">Aktif</span>
                                @else
                                <span class="badge bg-secondary">Nonaktif</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-4">
                                <i class="bi bi-calendar-x fs-2 text-muted"></i>
                                <p class="text-muted mt-2 mb-0">
                                    Belum ada jadwal kerja yang ditetapkan.
                                </p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
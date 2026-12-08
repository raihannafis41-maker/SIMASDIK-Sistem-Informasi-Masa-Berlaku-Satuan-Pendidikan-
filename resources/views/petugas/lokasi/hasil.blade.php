@extends('layouts.appetugas')

@section('title', 'Hasil Pencarian Lokasi')

@push('styles')
<link rel="stylesheet"
    href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

<style>
    #petaLokasi {
        width: 100%;
        height: 450px;
        min-height: 350px;
        border-radius: 12px;
        background: #e9ecef;
        z-index: 1;
    }

    .kandidat-card {
        transition: border-color .2s, box-shadow .2s;
    }

    .kandidat-card.terpilih {
        border: 2px solid #198754 !important;
        box-shadow: 0 0 0 .15rem rgba(25, 135, 84, .12) !important;
    }

    .marker-nomor {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #198754;
        color: white;
        border: 2px solid white;
        font-size: 13px;
        font-weight: bold;
        box-shadow: 0 2px 6px rgba(0, 0, 0, .35);
    }

    .marker-nomor.aktif {
        background: #0d6efd;
        transform: scale(1.2);
    }
</style>
@endpush

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Hasil Pencarian Lokasi</h4>
            <p class="text-muted mb-0">
                Periksa titik lokasi sekolah melalui peta sebelum memilih.
            </p>
        </div>

        <a href="{{ route('petugas.lokasi.index', $sekolah->idsekolah) }}"
            class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h6 class="fw-bold mb-3">
                <i class="bi bi-building me-2 text-success"></i>
                Informasi Sekolah
            </h6>

            <div class="row g-3">
                <div class="col-md-6">
                    <small class="text-muted d-block">Nama Sekolah</small>
                    <div class="fw-semibold">{{ $sekolah->namasekolah }}</div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block">NPSN</small>
                    <div>{{ $sekolah->npsn ?: '-' }}</div>
                </div>

                <div class="col-12">
                    <small class="text-muted d-block">Alamat Sekolah</small>
                    <div>{{ $sekolah->alamat ?: '-' }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="alert alert-info">
        <div class="fw-semibold mb-1">
            <i class="bi bi-search me-1"></i> Alamat yang dicari
        </div>
        {{ $alamat }}
    </div>

    <div class="alert alert-warning">
        <i class="bi bi-exclamation-triangle me-2"></i>
        Periksa apakah marker benar-benar menunjukkan lokasi sekolah.
        Lokasi juga harus berada di wilayah Kabupaten Aceh Tamiang.
        Admin akan memeriksa kembali lokasi yang dikonfirmasi.
    </div>

    @if($errors->any())
    <div class="alert alert-danger">
        <strong>Terjadi kesalahan:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    @if(count($hasil) > 0)

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h6 class="fw-bold mb-2">
                <i class="bi bi-map text-success me-2"></i>
                Peta Kandidat Lokasi Sekolah
            </h6>

            <p class="text-muted small mb-3">
                Klik marker pada peta atau pilih kandidat di bawah
                untuk melihat titik lokasinya.
            </p>

            <div id="petaLokasi"></div>

            <div class="small text-muted mt-2">
                <i class="bi bi-info-circle me-1"></i>
                Peta menggunakan OpenStreetMap.
            </div>
        </div>
    </div>

    @endif

    <form action="{{ route('petugas.lokasi.konfirmasi', $sekolah->idsekolah) }}"
        method="POST"
        id="formKonfirmasiLokasi">

        @csrf

        <input type="hidden"
            name="alamatdicari"
            value="{{ $alamat }}">

        <div class="row g-3">

            @forelse($hasil as $index => $item)

            <div class="col-12">
                <div class="card border shadow-sm h-100 kandidat-card"
                    id="cardKandidat{{ $index }}">

                    <div class="card-body">

                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                            <div class="d-flex gap-3">
                                <div class="rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center"
                                    style="width:42px;height:42px;flex-shrink:0;">
                                    <i class="bi bi-geo-alt fs-5"></i>
                                </div>

                                <div>
                                    <h6 class="fw-bold mb-1">
                                        Kandidat Lokasi {{ $index + 1 }}
                                    </h6>

                                    <div class="text-muted small">
                                        {{ $item['nama'] }}
                                    </div>
                                </div>
                            </div>

                            <span class="badge bg-light text-dark border">
                                {{ $item['sumberpeta'] }}
                            </span>
                        </div>

                        <hr>

                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <small class="text-muted d-block">Latitude</small>
                                <span class="fw-semibold">
                                    {{ $item['latitude'] }}
                                </span>
                            </div>

                            <div class="col-md-4">
                                <small class="text-muted d-block">Longitude</small>
                                <span class="fw-semibold">
                                    {{ $item['longitude'] }}
                                </span>
                            </div>

                            <div class="col-md-4">
                                <small class="text-muted d-block">Jenis Lokasi</small>
                                <span>{{ $item['jenis'] ?: '-' }}</span>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                            <a href="https://www.openstreetmap.org/?mlat={{ urlencode($item['latitude']) }}&mlon={{ urlencode($item['longitude']) }}#map=18/{{ urlencode($item['latitude']) }}/{{ urlencode($item['longitude']) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-box-arrow-up-right me-1"></i>
                                Buka Peta
                            </a>

                            <div class="form-check">
                                <input
                                    class="form-check-input pilihan-kandidat"
                                    type="radio"
                                    name="indekskandidat"
                                    id="kandidat{{ $index }}"
                                    value="{{ $index }}"
                                    required
                                    {{ (string) old('indekskandidat') === (string) $index ? 'checked' : '' }}>

                                <label class="form-check-label fw-semibold"
                                    for="kandidat{{ $index }}">
                                    Pilih Lokasi Ini
                                </label>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            @empty

            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-geo-alt fs-1 text-muted"></i>

                        <h6 class="fw-bold mt-3">
                            Tidak Ada Kandidat Lokasi
                        </h6>

                        <p class="text-muted mb-3">
                            Silakan lakukan pencarian dengan alamat yang lebih lengkap.
                        </p>

                        <a href="{{ route('petugas.lokasi.index', $sekolah->idsekolah) }}"
                            class="btn btn-success">
                            Kembali ke Pencarian
                        </a>
                    </div>
                </div>
            </div>

            @endforelse

        </div>

        @if(count($hasil) > 0)
        <div class="card border-0 shadow-sm mt-4">
            <div class="card-body">

                <div class="mb-3">
                    <label for="catatan" class="form-label fw-semibold">
                        Catatan Petugas
                        <span class="text-muted fw-normal">(Opsional)</span>
                    </label>

                    <textarea
                        name="catatan"
                        id="catatan"
                        rows="3"
                        maxlength="1000"
                        class="form-control"
                        placeholder="Tuliskan alasan memilih lokasi ini atau informasi tambahan...">{{ old('catatan') }}</textarea>
                </div>

                <div class="alert alert-warning mb-3">
                    <i class="bi bi-info-circle me-2"></i>
                    Setelah dikonfirmasi, koordinat sekolah akan diperbarui
                    dan menunggu pemeriksaan Admin.
                </div>

                <div class="d-flex justify-content-end gap-2 flex-wrap">
                    <a href="{{ route('petugas.lokasi.index', $sekolah->idsekolah) }}"
                        class="btn btn-outline-secondary">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle me-1"></i>
                        Konfirmasi Lokasi
                    </button>
                </div>

            </div>
        </div>
        @endif

    </form>
</div>
@endsection

@push('scripts')
@if(count($hasil) > 0)
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const kandidat = @json($hasil);
        const petaElement = document.getElementById('petaLokasi');

        if (!petaElement || typeof L === 'undefined') {
            return;
        }

        const peta = L.map('petaLokasi');

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(peta);

        const semuaMarker = [];

        function buatIkon(nomor, aktif = false) {
            return L.divIcon({
                className: '',
                html: `
                            <div class="marker-nomor ${aktif ? 'aktif' : ''}">
                                ${nomor}
                            </div>
                        `,
                iconSize: [32, 32],
                iconAnchor: [16, 16]
            });
        }

        function pilihKandidat(index, fokusPeta = true) {
            const radio = document.getElementById('kandidat' + index);

            if (!radio || !semuaMarker[index]) {
                return;
            }

            radio.checked = true;

            document.querySelectorAll('.kandidat-card').forEach(card => {
                card.classList.remove('terpilih');
            });

            const card = document.getElementById('cardKandidat' + index);

            if (card) {
                card.classList.add('terpilih');
            }

            semuaMarker.forEach((marker, i) => {
                if (marker) {
                    marker.setIcon(buatIkon(i + 1, i === index));
                }
            });

            if (fokusPeta) {
                peta.setView(semuaMarker[index].getLatLng(), 17);
                semuaMarker[index].openPopup();
            }
        }

        kandidat.forEach((item, index) => {
            const latitude = Number(item.latitude);
            const longitude = Number(item.longitude);

            if (
                !Number.isFinite(latitude) ||
                !Number.isFinite(longitude) ||
                latitude < -90 ||
                latitude > 90 ||
                longitude < -180 ||
                longitude > 180
            ) {
                return;
            }

            const marker = L.marker([latitude, longitude], {
                icon: buatIkon(index + 1)
            }).addTo(peta);

            const namaAman = String(item.nama ?? '').replace(/[&<>"']/g, char => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            })[char]);

            marker.bindPopup(`
                        <div style="min-width:180px">
                            <strong>Kandidat Lokasi ${index + 1}</strong>
                            <div class="small mt-1">${namaAman}</div>
                            <button type="button"
                                    class="btn btn-sm btn-success mt-2"
                                    onclick="pilihLokasiDariPeta(${index})">
                                Pilih lokasi ini
                            </button>
                        </div>
                    `);

            marker.on('click', function() {
                pilihKandidat(index, false);
            });

            semuaMarker[index] = marker;
        });

        const koordinat = semuaMarker
            .filter(Boolean)
            .map(marker => marker.getLatLng());

        if (koordinat.length > 0) {
            peta.fitBounds(
                L.latLngBounds(koordinat), {
                    padding: [40, 40],
                    maxZoom: 16
                }
            );
        } else {
            peta.setView([4.2, 97.9], 10);
        }

        window.pilihLokasiDariPeta = function(index) {
            pilihKandidat(index, true);
        };

        document.querySelectorAll('.pilihan-kandidat').forEach(radio => {
            radio.addEventListener('change', function() {
                if (this.checked) {
                    pilihKandidat(Number(this.value), true);
                }
            });
        });

        const pilihanAwal = document.querySelector(
            '.pilihan-kandidat:checked'
        );

        if (pilihanAwal) {
            pilihKandidat(Number(pilihanAwal.value), false);
        }

        setTimeout(function() {
            peta.invalidateSize();
        }, 300);
    });
</script>
@endif
@endpush
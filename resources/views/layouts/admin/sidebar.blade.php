<div class="p-4 border-bottom border-secondary border-opacity-25">
    <div class="d-flex align-items-center gap-3">
        <div class="bg-primary rounded-3 p-2">
            <i class="bi bi-mortarboard-fill text-white fs-4"></i>
        </div>

        <div>
            <h5 class="text-white fw-bold mb-0">SIMASDIK</h5>
            <small class="text-secondary">Administrator</small>
        </div>
    </div>
</div>

<div class="p-3">

    {{-- MENU UTAMA --}}
    <small class="text-uppercase text-secondary fw-bold px-3">
        Menu Utama
    </small>

    <a href="{{ route('admin.dashboard') }}"
        class="d-flex align-items-center gap-3 text-decoration-none rounded-3 p-3 mt-2
       {{ request()->routeIs('admin.dashboard') ? 'bg-primary text-white' : 'text-light' }}">
        <i class="bi bi-grid-1x2-fill"></i>
        <span>Dashboard</span>
    </a>


    {{-- DATA MASTER --}}
    <small class="text-uppercase text-secondary fw-bold px-3 d-block mt-4 mb-2">
        Data Master
    </small>

    <a href="{{ route('admin.user.index') }}"
        class="d-flex align-items-center gap-3 text-decoration-none rounded-3 p-3
       {{ request()->routeIs('admin.user.*') ? 'bg-primary text-white' : 'text-light' }}">
        <i class="bi bi-people-fill"></i>
        <span>Manajemen Pengguna</span>
    </a>

    <a href="{{ route('admin.sekolah.index') }}"
        class="d-flex align-items-center gap-3 text-decoration-none rounded-3 p-3
       {{ request()->routeIs('admin.sekolah.*') ? 'bg-primary text-white' : 'text-light' }}">
        <i class="bi bi-building"></i>
        <span>Data Sekolah</span>
    </a>

    <a href="{{ route('admin.kepala-sekolah.index') }}"
        class="d-flex align-items-center gap-3 text-decoration-none rounded-3 p-3
       {{ request()->routeIs('admin.kepala-sekolah.*') ? 'bg-primary text-white' : 'text-light' }}">
        <i class="bi bi-person-badge"></i>
        <span>Kepala Sekolah</span>
    </a>

    <a href="{{ route('admin.jenissekolah.index') }}"
        class="d-flex align-items-center gap-3 text-decoration-none rounded-3 p-3
       {{ request()->routeIs('admin.jenissekolah.*') ? 'bg-primary text-white' : 'text-light' }}">
        <i class="bi bi-diagram-3"></i>
        <span>Jenis Sekolah</span>
    </a>


    {{-- DATA WILAYAH --}}
    <small class="text-uppercase text-secondary fw-bold px-3 d-block mt-4 mb-2">
        Data Wilayah
    </small>

    <a href="{{ route('admin.kecamatan.index') }}"
        class="d-flex align-items-center gap-3 text-decoration-none rounded-3 p-3
       {{ request()->routeIs('admin.kecamatan.*') ? 'bg-primary text-white' : 'text-light' }}">
        <i class="bi bi-geo-alt"></i>
        <span>Kecamatan</span>
    </a>

    <a href="{{ route('admin.desa.index') }}"
        class="d-flex align-items-center gap-3 text-decoration-none rounded-3 p-3
       {{ request()->routeIs('admin.desa.*') ? 'bg-primary text-white' : 'text-light' }}">
        <i class="bi bi-geo"></i>
        <span>Desa</span>
    </a>


    {{-- DOKUMEN DAN MONITORING --}}
    <small class="text-uppercase text-secondary fw-bold px-3 d-block mt-4 mb-2">
        Dokumen dan Monitoring
    </small>

    <a href="{{ route('admin.jenis-dokumen.index') }}"
        class="d-flex align-items-center gap-3 text-decoration-none rounded-3 p-3
       {{ request()->routeIs('admin.jenis-dokumen.*') ? 'bg-primary text-white' : 'text-light' }}">
        <i class="bi bi-folder2-open"></i>
        <span>Jenis Dokumen</span>
    </a>

    <a href="{{ route('admin.dokumen.index') }}"
        class="d-flex align-items-center gap-3 text-decoration-none rounded-3 p-3
       {{ request()->routeIs('admin.dokumen.index') ? 'bg-primary text-white' : 'text-light' }}">
        <i class="bi bi-files"></i>
        <span>Dokumen Sekolah</span>
    </a>

    <a href="{{ route('admin.dokumen.verifikasi.index') }}"
        class="d-flex align-items-center gap-3 text-decoration-none rounded-3 p-3
       {{ request()->routeIs('admin.dokumen.verifikasi.*') ? 'bg-primary text-white' : 'text-light' }}">
        <i class="bi bi-patch-check"></i>
        <span>Verifikasi Dokumen</span>
    </a>

    <a href="{{ route('admin.masa-berlaku.index') }}"
        class="d-flex align-items-center gap-3 text-decoration-none rounded-3 p-3
       {{ request()->routeIs('admin.masa-berlaku.*') ? 'bg-primary text-white' : 'text-light' }}">
        <i class="bi bi-calendar2-check"></i>
        <span>Masa Berlaku</span>
    </a>

    <a href="{{ route('admin.lokasi.index') }}"
        class="d-flex align-items-center gap-3 text-decoration-none rounded-3 p-3
       {{ request()->routeIs('admin.lokasi.*') ? 'bg-primary text-white' : 'text-light' }}">
        <i class="bi bi-pin-map"></i>
        <span>Verifikasi Lokasi</span>
    </a>


    {{-- PELAYANAN --}}
    <small class="text-uppercase text-secondary fw-bold px-3 d-block mt-4 mb-2">
        Pelayanan
    </small>

    <a href="{{ route('admin.permintaan.index') }}"
        class="d-flex align-items-center gap-3 text-decoration-none rounded-3 p-3
       {{ request()->routeIs('admin.permintaan.*') ? 'bg-primary text-white' : 'text-light' }}">
        <i class="bi bi-headset"></i>
        <span>Permintaan Pelayanan</span>
    </a>

    <a href="{{ route('admin.pengajuan.index') }}"
        class="d-flex align-items-center gap-3 text-decoration-none rounded-3 p-3
       {{ request()->routeIs('admin.pengajuan.*') ? 'bg-primary text-white' : 'text-light' }}">
        <i class="bi bi-pencil-square"></i>
        <span>Pengajuan Perubahan</span>
    </a>


    {{-- NOTIFIKASI --}}
    <small class="text-uppercase text-secondary fw-bold px-3 d-block mt-4 mb-2">
        Notifikasi
    </small>

    <a href="{{ route('admin.notifikasi.index') }}"
        class="d-flex align-items-center gap-3 text-decoration-none rounded-3 p-3
       {{ request()->routeIs('admin.notifikasi.*') ? 'bg-primary text-white' : 'text-light' }}">
        <i class="bi bi-whatsapp"></i>
        <span>Notifikasi WhatsApp</span>
    </a>

    <a href="{{ route('admin.aturan-notifikasi.index') }}"
        class="d-flex align-items-center gap-3 text-decoration-none rounded-3 p-3
       {{ request()->routeIs('admin.aturan-notifikasi.*') ? 'bg-primary text-white' : 'text-light' }}">
        <i class="bi bi-calendar-event"></i>
        <span>Aturan Notifikasi</span>
    </a>

    <a href="{{ route('admin.riwayat-notifikasi.index') }}"
        class="d-flex align-items-center gap-3 text-decoration-none rounded-3 p-3
       {{ request()->routeIs('admin.riwayat-notifikasi.*') ? 'bg-primary text-white' : 'text-light' }}">
        <i class="bi bi-clock-history"></i>
        <span>Riwayat Notifikasi</span>
    </a>


    {{-- LAPORAN DAN PENGATURAN --}}
    <small class="text-uppercase text-secondary fw-bold px-3 d-block mt-4 mb-2">
        Laporan dan Pengaturan
    </small>

    <a href="{{ route('admin.laporan.index') }}"
        class="d-flex align-items-center gap-3 text-decoration-none rounded-3 p-3
       {{ request()->routeIs('admin.laporan.*') ? 'bg-primary text-white' : 'text-light' }}">
        <i class="bi bi-file-earmark-bar-graph"></i>
        <span>Laporan</span>
    </a>

    <a href="{{ route('admin.riwayat-aktivitas.index') }}"
        class="d-flex align-items-center gap-3 text-decoration-none rounded-3 p-3
       {{ request()->routeIs('admin.riwayat-aktivitas.*') ? 'bg-primary text-white' : 'text-light' }}">
        <i class="bi bi-journal-text"></i>
        <span>Riwayat Aktivitas</span>
    </a>

    <a href="{{ route('admin.pengaturan.index') }}"
        class="d-flex align-items-center gap-3 text-decoration-none rounded-3 p-3
       {{ request()->routeIs('admin.pengaturan.*') ? 'bg-primary text-white' : 'text-light' }}">
        <i class="bi bi-gear"></i>
        <span>Pengaturan Sistem</span>
    </a>

</div>
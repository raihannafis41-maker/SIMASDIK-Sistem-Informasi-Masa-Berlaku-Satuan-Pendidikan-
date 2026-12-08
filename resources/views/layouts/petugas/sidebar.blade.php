<div class="p-4 border-bottom border-secondary border-opacity-25">
    <div class="d-flex align-items-center gap-3">
        <div class="bg-success rounded-3 p-2">
            <i class="bi bi-mortarboard-fill text-white fs-4"></i>
        </div>

        <div>
            <h5 class="text-white fw-bold mb-0">SIMASDIK</h5>
            <small class="text-secondary">Portal Petugas</small>
        </div>
    </div>
</div>

<div class="p-3">

    {{-- MENU UTAMA --}}
    <small class="text-uppercase text-secondary fw-bold px-3">
        Menu Utama
    </small>

    <a href="{{ route('petugas.dashboard') }}"
        class="d-flex align-items-center gap-3 text-decoration-none rounded-3 p-3 mt-2
        {{ request()->routeIs('petugas.dashboard') ? 'bg-success text-white' : 'text-light' }}">
        <i class="bi bi-grid-1x2-fill"></i>
        <span>Dashboard</span>
    </a>

    {{-- PENDATAAN SEKOLAH --}}
    <small class="text-uppercase text-secondary fw-bold px-3 d-block mt-4 mb-2">
        Pendataan Sekolah
    </small>

    <a href="{{ route('petugas.sekolah.index') }}"
        class="d-flex align-items-center gap-3 text-decoration-none rounded-3 p-3
        {{ request()->routeIs('petugas.sekolah.*') || request()->routeIs('petugas.lokasi.*') ? 'bg-success text-white' : 'text-light' }}">
        <i class="bi bi-building"></i>
        <span>Data Sekolah</span>
    </a>

    <a href="{{ route('petugas.verifikasi-lokasi.index') }}"
        class="d-flex align-items-center gap-3 text-decoration-none rounded-3 p-3
        {{ request()->routeIs('petugas.verifikasi-lokasi.*') ? 'bg-success text-white' : 'text-light' }}">
        <i class="bi bi-geo-alt-fill"></i>
        <span>Verifikasi Lokasi</span>
    </a>

    <a href="{{ route('petugas.kepalasekolah.index') }}"
        class="d-flex align-items-center gap-3 text-decoration-none rounded-3 p-3
        {{ request()->routeIs('petugas.kepalasekolah.*') ? 'bg-success text-white' : 'text-light' }}">
        <i class="bi bi-person-badge"></i>
        <span>Kepala Sekolah</span>
    </a>

    {{-- DOKUMEN SEKOLAH --}}
    <small class="text-uppercase text-secondary fw-bold px-3 d-block mt-4 mb-2">
        Dokumen Sekolah
    </small>

    <a href="{{ route('petugas.dokumen.index') }}"
        class="d-flex align-items-center gap-3 text-decoration-none rounded-3 p-3
        {{ request()->routeIs('petugas.dokumen.*') ? 'bg-success text-white' : 'text-light' }}">
        <i class="bi bi-folder2-open"></i>
        <span>Data Dokumen</span>
    </a>

    <a href="{{ route('petugas.riwayat-dokumen.index') }}"
        class="d-flex align-items-center gap-3 text-decoration-none rounded-3 p-3
        {{ request()->routeIs('petugas.riwayat-dokumen.*') ? 'bg-success text-white' : 'text-light' }}">
        <i class="bi bi-clock-history"></i>
        <span>Riwayat Dokumen</span>
    </a>

    <a href="{{ route('petugas.masa-berlaku.index') }}"
        class="d-flex align-items-center gap-3 text-decoration-none rounded-3 p-3
        {{ request()->routeIs('petugas.masa-berlaku.*') ? 'bg-success text-white' : 'text-light' }}">
        <i class="bi bi-calendar2-check"></i>
        <span>Monitoring Masa Berlaku</span>
    </a>

    {{-- PELAYANAN --}}
    <small class="text-uppercase text-secondary fw-bold px-3 d-block mt-4 mb-2">
        Pelayanan
    </small>

    <a href="{{ route('petugas.status.index') }}"
        class="d-flex align-items-center gap-3 text-decoration-none rounded-3 p-3
        {{ request()->routeIs('petugas.status.*') ? 'bg-success text-white' : 'text-light' }}">
        <i class="bi bi-person-check"></i>
        <span>Status Ketersediaan</span>
    </a>

    <a href="{{ route('petugas.antrian.index') }}"
        class="d-flex align-items-center gap-3 text-decoration-none rounded-3 p-3
        {{ request()->routeIs('petugas.antrian.*') || request()->routeIs('petugas.tugas.*') ? 'bg-success text-white' : 'text-light' }}">
        <i class="bi bi-list-task"></i>
        <span>Antrian Pelayanan</span>
    </a>

    <a href="{{ route('petugas.pengajuan.index') }}"
        class="d-flex align-items-center gap-3 text-decoration-none rounded-3 p-3
        {{ request()->routeIs('petugas.pengajuan.*') ? 'bg-success text-white' : 'text-light' }}">
        <i class="bi bi-pencil-square"></i>
        <span>Pengajuan Perubahan</span>
    </a>

    <a href="{{ route('petugas.riwayat-pelayanan.index') }}"
        class="d-flex align-items-center gap-3 text-decoration-none rounded-3 p-3
        {{ request()->routeIs('petugas.riwayat-pelayanan.*') ? 'bg-success text-white' : 'text-light' }}">
        <i class="bi bi-journal-text"></i>
        <span>Riwayat Pelayanan</span>
    </a>

    {{-- LAPORAN --}}
    <small class="text-uppercase text-secondary fw-bold px-3 d-block mt-4 mb-2">
        Laporan
    </small>

    <a href="{{ route('petugas.laporan.index') }}"
        class="d-flex align-items-center gap-3 text-decoration-none rounded-3 p-3
        {{ request()->routeIs('petugas.laporan.*') ? 'bg-success text-white' : 'text-light' }}">
        <i class="bi bi-file-earmark-bar-graph"></i>
        <span>Laporan</span>
    </a>

    {{-- AKUN --}}
    <small class="text-uppercase text-secondary fw-bold px-3 d-block mt-4 mb-2">
        Akun
    </small>

    <a href="{{ route('password.index') }}"
        class="d-flex align-items-center gap-3 text-decoration-none rounded-3 p-3
        {{ request()->routeIs('password.*') ? 'bg-success text-white' : 'text-light' }}">
        <i class="bi bi-person-gear"></i>
        <span>Ganti Password</span>
    </a>

</div>
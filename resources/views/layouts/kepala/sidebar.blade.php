
<div class="p-4 border-bottom border-light border-opacity-10">
    <div class="d-flex align-items-center gap-3">
        <div class="bg-white text-primary rounded-3 d-flex align-items-center justify-content-center"
            style="width: 45px; height: 45px;">
            <i class="bi bi-mortarboard-fill fs-3"></i>
        </div>

        <div>
            <div class="fw-bold fs-5 text-white">SIMASDIK</div>
            <small class="text-white-50">PORTAL KEPALA SEKOLAH</small>
        </div>
    </div>
</div>

<div class="p-3">

    {{-- MENU UTAMA --}}
    <div class="sidebar-heading">Menu Utama</div>

    <a href="{{ route('kepala.dashboard') }}"
        class="nav-link {{ request()->routeIs('kepala.dashboard') ? 'active' : '' }}">
        <i class="bi bi-grid-1x2-fill"></i>
        <span>Dashboard</span>
    </a>

    <a href="{{ route('kepala.sekolah.index') }}"
        class="nav-link {{ request()->routeIs('kepala.sekolah.*') ? 'active' : '' }}">
        <i class="bi bi-building"></i>
        <span>Data Sekolah</span>
    </a>

    {{-- DOKUMEN SEKOLAH --}}
    <div class="sidebar-heading mt-4">Dokumen Sekolah</div>

    <a href="{{ route('kepala.riwayat-dokumen.index') }}"
        class="nav-link {{ request()->routeIs('kepala.riwayat-dokumen.*') ? 'active' : '' }}">
        <i class="bi bi-folder2-open"></i>
        <span>Riwayat Dokumen</span>
    </a>

    <a href="{{ route('kepala.masa-berlaku.index') }}"
        class="nav-link {{ request()->routeIs('kepala.masa-berlaku.*') ? 'active' : '' }}">
        <i class="bi bi-calendar-check"></i>
        <span>Masa Berlaku Dokumen</span>
    </a>

    {{-- PELAYANAN --}}
    <div class="sidebar-heading mt-4">Pelayanan</div>

    <a href="{{ route('kepala.permintaan.index') }}"
        class="nav-link {{ request()->routeIs('kepala.permintaan.*') ? 'active' : '' }}">
        <i class="bi bi-headset"></i>
        <span>Permintaan Pelayanan</span>
    </a>

    <a href="{{ route('kepala.riwayat-pelayanan.index') }}"
        class="nav-link {{ request()->routeIs('kepala.riwayat-pelayanan.*') ? 'active' : '' }}">
        <i class="bi bi-clock-history"></i>
        <span>Riwayat Pelayanan</span>
    </a>

    <a href="{{ route('kepala.pengajuan.index') }}"
        class="nav-link {{ request()->routeIs('kepala.pengajuan.*') ? 'active' : '' }}">
        <i class="bi bi-pencil-square"></i>
        <span>Pengajuan Perubahan</span>
    </a>

    {{-- AKUN --}}
    <div class="sidebar-heading mt-4">Akun</div>

    <a href="{{ route('password.index') }}"
        class="nav-link {{ request()->routeIs('password.*') ? 'active' : '' }}">
        <i class="bi bi-shield-lock"></i>
        <span>Ganti Password</span>
    </a>

    <form action="{{ route('logout') }}" method="POST" class="mt-2">
        @csrf
        <button type="submit" class="nav-link sidebar-logout w-100 border-0">
            <i class="bi bi-box-arrow-left"></i>
            <span>Keluar</span>
        </button>
    </form>

</div>

<style>
    .sidebar .sidebar-heading {
        color: rgba(255, 255, 255, .5);
        font-size: .72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .7px;
        padding: 0 12px;
        margin-bottom: 10px;
    }

    .sidebar .nav-link {
        display: flex;
        align-items: center;
        gap: 12px;
        color: #fff;
        text-decoration: none;
        border-radius: 9px;
        padding: 11px 13px;
        margin-bottom: 5px;
        font-size: .92rem;
        transition: all .2s ease;
    }

    .sidebar .nav-link i {
        font-size: 1.1rem;
        width: 20px;
        text-align: center;
    }

    .sidebar .nav-link:hover {
        background: rgba(255, 255, 255, .12);
        color: #fff;
    }

    .sidebar .nav-link.active {
        background: #0d6efd;
        color: #fff;
        font-weight: 600;
    }

    .sidebar .sidebar-logout {
        background: transparent;
        text-align: left;
        cursor: pointer;
    }

    .sidebar .sidebar-logout:hover {
        background: rgba(220, 53, 69, .2);
        color: #ffb3b8;
    }
</style>

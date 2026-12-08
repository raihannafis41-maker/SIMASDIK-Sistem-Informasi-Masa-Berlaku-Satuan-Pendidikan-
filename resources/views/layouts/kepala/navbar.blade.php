<nav class="top-navbar d-flex align-items-center justify-content-between">
    <div class="d-flex align-items-center gap-3">
        <button type="button" class="btn btn-light d-lg-none" id="sidebarToggle">
            <i class="bi bi-list fs-4"></i>
        </button>

        <div>
            <div class="fw-bold text-dark">Portal Kepala Sekolah</div>
            <small class="text-muted">Sistem Informasi Masa Berlaku Satuan Pendidikan</small>
        </div>
    </div>

    <div class="dropdown">
        <button class="btn btn-light dropdown-toggle d-flex align-items-center gap-2"
            data-bs-toggle="dropdown">
            <i class="bi bi-person-circle fs-5 text-primary"></i>
            <span class="d-none d-sm-inline">
                {{ auth()->user()->nama ?? 'Kepala Sekolah' }}
            </span>
        </button>

        <ul class="dropdown-menu dropdown-menu-end shadow border-0">
            <li>
                <div class="dropdown-item-text">
                    <strong>{{ auth()->user()->nama ?? '-' }}</strong>
                    <div class="small text-muted">{{ auth()->user()->username ?? '-' }}</div>
                </div>
            </li>
            <li>
                <hr class="dropdown-divider">
            </li>
            <li>
                <a class="dropdown-item" href="{{ route('password.index') }}">
                    <i class="bi bi-key me-2"></i> Ganti Password
                </a>
            </li>
            <li>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="dropdown-item text-danger">
                        <i class="bi bi-box-arrow-right me-2"></i> Keluar
                    </button>
                </form>
            </li>
        </ul>
    </div>
</nav>
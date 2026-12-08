<nav class="navbar navbar-expand-lg bg-white border-bottom px-3 px-lg-4 py-3 shadow-sm">
    <div class="container-fluid">

        {{-- TOMBOL SIDEBAR MOBILE --}}
        <button class="btn btn-light border d-lg-none me-3"
            type="button"
            onclick="togglePetugasSidebar()"
            aria-label="Buka menu navigasi">
            <i class="bi bi-list fs-5"></i>
        </button>

        {{-- JUDUL HALAMAN --}}
        <div>
            <h6 class="fw-bold mb-0 text-dark">
                @yield('page-heading', 'Portal Petugas')
            </h6>

            <small class="text-secondary">
                Sistem Informasi Masa Berlaku Satuan Pendidikan
            </small>
        </div>

        {{-- INFORMASI AKUN --}}
        <div class="ms-auto d-flex align-items-center gap-3">

            <div class="text-end d-none d-sm-block">
                <div class="fw-semibold small">
                    {{ auth('web')->user()->nama ?? 'Petugas' }}
                </div>

                <small class="text-secondary">
                    Petugas SIMASDIK
                </small>
            </div>

            {{-- DROPDOWN AKUN --}}
            <div class="dropdown">
                <button class="btn btn-light border rounded-circle"
                    type="button"
                    data-bs-toggle="dropdown"
                    aria-expanded="false"
                    aria-label="Menu akun">
                    <i class="bi bi-person-circle fs-5"></i>
                </button>

                <ul class="dropdown-menu dropdown-menu-end shadow border-0">

                    <li>
                        <span class="dropdown-item-text fw-semibold">
                            {{ auth('web')->user()->username ?? '' }}
                        </span>
                    </li>

                    <li>
                        <hr class="dropdown-divider">
                    </li>

                    <li>
                        <a class="dropdown-item"
                            href="{{ route('password.index') }}">
                            <i class="bi bi-key me-2"></i>
                            Ganti Password
                        </a>
                    </li>

                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf

                            <button type="submit"
                                class="dropdown-item text-danger">
                                <i class="bi bi-box-arrow-right me-2"></i>
                                Keluar
                            </button>
                        </form>
                    </li>

                </ul>
            </div>

        </div>
    </div>
</nav>
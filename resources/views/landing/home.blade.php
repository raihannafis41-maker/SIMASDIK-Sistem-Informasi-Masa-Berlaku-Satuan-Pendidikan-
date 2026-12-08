
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMASDIK | Sistem Informasi Masa Berlaku Satuan Pendidikan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #1d4ed8;
            --primary-dark: #1e40af;
            --navy: #102a56;
            --light: #f4f7fc;
            --text: #334155;
        }

        * { font-family: 'Inter', sans-serif; }

        body {
            background: #fff;
            color: var(--text);
            overflow-x: hidden;
        }

        .navbar {
            background: rgba(255,255,255,.96);
            box-shadow: 0 2px 15px rgba(15,23,42,.05);
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--primary);
            color: white;
            border-radius: 12px;
            font-size: 23px;
        }

        .navbar-brand {
            color: var(--navy);
            font-weight: 800;
            letter-spacing: .5px;
        }

        .nav-link {
            color: #475569;
            font-size: 14px;
            font-weight: 600;
        }

        .nav-link:hover { color: var(--primary); }

        .btn-login {
            background: var(--primary);
            color: white;
            padding: 11px 23px;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 700;
            border: none;
        }

        .btn-login:hover {
            background: var(--primary-dark);
            color: white;
        }

        .btn-kepala {
            background: #059669;
            color: white;
            padding: 11px 23px;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 700;
            border: none;
        }

        .btn-kepala:hover {
            background: #047857;
            color: white;
        }

        .login-kepala-form {
            max-width: 470px;
            padding: 18px;
            background: #ffffff;
            border: 1px solid #dbeafe;
            border-radius: 14px;
            box-shadow: 0 10px 28px rgba(30,64,175,.07);
        }

        .login-kepala-form .form-control {
            min-height: 46px;
            border-color: #cbd5e1;
        }

        .login-kepala-form .form-control:focus {
            border-color: #059669;
            box-shadow: 0 0 0 .2rem rgba(5,150,105,.12);
        }

        .hero {
            background:
                radial-gradient(circle at 85% 20%, rgba(59,130,246,.16), transparent 28%),
                linear-gradient(135deg,#eff6ff 0%,#fff 65%);
            padding: 105px 0 95px;
        }

        .hero-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #dbeafe;
            color: #1d4ed8;
            border-radius: 50px;
            padding: 9px 15px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .5px;
        }

        .hero h1 {
            color: var(--navy);
            font-size: clamp(34px,5vw,54px);
            font-weight: 800;
            line-height: 1.2;
            letter-spacing: -1.5px;
        }

        .hero h1 span { color: var(--primary); }

        .hero-description {
            max-width: 570px;
            color: #64748b;
            font-size: 16px;
            line-height: 1.9;
        }

        .hero-visual {
            min-height: 365px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .visual-card {
            width: 100%;
            max-width: 440px;
            background: white;
            border-radius: 22px;
            padding: 28px;
            box-shadow: 0 25px 65px rgba(30,64,175,.13);
            border: 1px solid #e2e8f0;
        }

        .visual-icon {
            width: 65px;
            height: 65px;
            background: #dbeafe;
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            border-radius: 17px;
        }

        .visual-stat {
            background: #f8fafc;
            padding: 17px;
            border-radius: 13px;
            border: 1px solid #e2e8f0;
        }

        .section-padding { padding: 85px 0; }

        .section-title {
            color: var(--navy);
            font-weight: 800;
            font-size: 32px;
        }

        .section-description {
            color: #64748b;
            max-width: 650px;
            line-height: 1.8;
        }

        .feature-card {
            height: 100%;
            padding: 28px;
            border: 1px solid #e2e8f0;
            border-radius: 17px;
            background: white;
            transition: .25s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(15,23,42,.08);
            border-color: #bfdbfe;
        }

        .feature-icon {
            width: 55px;
            height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            background: #eff6ff;
            color: var(--primary);
            font-size: 25px;
            margin-bottom: 20px;
        }

        .feature-card h5 {
            color: var(--navy);
            font-weight: 700;
            font-size: 16px;
        }

        .feature-card p {
            color: #64748b;
            font-size: 13px;
            line-height: 1.8;
            margin-bottom: 0;
        }

        .role-section { background: var(--light); }

        .role-card {
            background: white;
            border-radius: 16px;
            padding: 25px;
            height: 100%;
            border: 1px solid #e2e8f0;
        }

        .role-number {
            color: #93c5fd;
            font-weight: 800;
            font-size: 30px;
        }

        .role-card h5 {
            color: var(--navy);
            font-weight: 700;
        }

        .role-card p {
            color: #64748b;
            font-size: 13px;
            line-height: 1.8;
        }

        .cta-section {
            background: linear-gradient(120deg,#1e40af,#2563eb);
            color: white;
            border-radius: 22px;
            padding: 55px 30px;
        }

        .cta-section h2 { font-weight: 800; }

        .btn-white {
            background: white;
            color: var(--primary);
            font-weight: 700;
            padding: 13px 25px;
            border-radius: 9px;
        }

        .btn-white:hover {
            background: #eff6ff;
            color: var(--primary-dark);
        }

        footer {
            background: #102a56;
            color: #cbd5e1;
            padding: 30px 0;
            font-size: 13px;
        }

        @media (max-width:768px) {
            .hero { padding: 75px 0 55px; }
            .hero-visual {
                margin-top: 35px;
                min-height: auto;
            }
            .section-padding { padding: 60px 0; }
        }
    </style>
</head>

<body>

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">

            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ url('/') }}">
                <div class="brand-icon">
                    <i class="bi bi-mortarboard-fill"></i>
                </div>
                <div>
                    <div>SIMASDIK</div>
                    <small class="text-secondary fw-normal" style="font-size:10px;">
                        SISTEM INFORMASI PENDIDIKAN
                    </small>
                </div>
            </a>

            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">

                    <li class="nav-item">
                        <a class="nav-link" href="#beranda">Beranda</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#tentang">Tentang</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#fitur">Fitur</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#pengguna">Pengguna</a>
                    </li>

                    <li class="nav-item dropdown ms-lg-2">
                        <a class="btn btn-login dropdown-toggle" href="#"
                            role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-box-arrow-in-right me-1"></i>
                            Login
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
                            <li>
                                <a class="dropdown-item py-2" href="{{ route('login') }}">
                                    <i class="bi bi-person-lock text-primary me-2"></i>
                                    Admin / Petugas
                                </a>
                            </li>
                        </ul>
                    </li>

                </ul>
            </div>
        </div>
    </nav>

    {{-- HERO --}}
    <section class="hero" id="beranda">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-lg-7">

                    <div class="hero-label mb-4">
                        <i class="bi bi-shield-check"></i>
                        SISTEM INFORMASI PENDIDIKAN
                    </div>

                    <h1 class="mb-4">
                        Pengelolaan Data dan
                        <span>Masa Berlaku</span>
                        Dokumen Satuan Pendidikan
                    </h1>

                    <p class="hero-description mb-4">
                        SIMASDIK merupakan sistem informasi yang membantu
                        pengelolaan data satuan pendidikan, dokumen perizinan,
                        akreditasi, serta pemantauan masa berlaku dokumen
                        secara terintegrasi di Kabupaten Aceh Tamiang.
                    </p>

                    <div class="d-flex flex-wrap gap-3 mb-4">
                        <a href="{{ route('login') }}" class="btn btn-login">
                            Login Admin / Petugas
                            <i class="bi bi-arrow-right ms-2"></i>
                        </a>
                    </div>

                    <div class="login-kepala-form mb-4" id="login-kepala">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <div class="rounded-3 d-flex align-items-center justify-content-center"
                                style="width:42px;height:42px;background:#d1fae5;color:#047857;">
                                <i class="bi bi-mortarboard-fill fs-5"></i>
                            </div>
                            <div>
                                <div class="fw-bold text-dark">Login Kepala Sekolah</div>
                                <small class="text-secondary">Masuk menggunakan NPSN sekolah</small>
                            </div>
                        </div>

                        <form action="{{ route('login.proses') }}" method="POST">
                            @csrf

                            <label for="npsn" class="form-label fw-semibold small text-dark">
                                Nomor Pokok Sekolah Nasional (NPSN)
                            </label>

                            <div class="input-group">
                                <input
                                    type="text"
                                    name="npsn"
                                    id="npsn"
                                    class="form-control @error('npsn') is-invalid @enderror"
                                    value="{{ old('npsn') }}"
                                    placeholder="Masukkan 8 digit NPSN"
                                    inputmode="numeric"
                                    pattern="[0-9]{8}"
                                    maxlength="8"
                                    minlength="8"
                                    autocomplete="off"
                                    required
                                >

                                <button type="submit" class="btn btn-kepala">
                                    <i class="bi bi-box-arrow-in-right me-1"></i>
                                    Masuk
                                </button>
                            </div>

                            @error('npsn')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                        </form>
                    </div>

                    <div class="d-flex flex-wrap gap-4 mt-4">
                        <div>
                            <div class="fw-bold text-dark">
                                <i class="bi bi-check-circle-fill text-primary me-1"></i>
                                Terintegrasi
                            </div>
                            <small class="text-secondary">Pengelolaan data</small>
                        </div>

                        <div>
                            <div class="fw-bold text-dark">
                                <i class="bi bi-check-circle-fill text-primary me-1"></i>
                                Terpantau
                            </div>
                            <small class="text-secondary">Masa berlaku dokumen</small>
                        </div>

                        <div>
                            <div class="fw-bold text-dark">
                                <i class="bi bi-check-circle-fill text-primary me-1"></i>
                                Terorganisir
                            </div>
                            <small class="text-secondary">Informasi sekolah</small>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="hero-visual">
                        <div class="visual-card">

                            <div class="d-flex align-items-center gap-3 mb-4">
                                <div class="visual-icon">
                                    <i class="bi bi-building-check"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold text-dark mb-1">SIMASDIK</h5>
                                    <small class="text-secondary">
                                        Monitoring Dokumen Sekolah
                                    </small>
                                </div>
                            </div>

                            <div class="visual-stat mb-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-secondary small">
                                        <i class="bi bi-file-earmark-text me-1"></i>
                                        Dokumen Sekolah
                                    </span>
                                    <i class="bi bi-files text-primary"></i>
                                </div>
                                <div class="fw-bold fs-5 text-dark mt-2">
                                    Pengelolaan Terpusat
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-6">
                                    <div class="visual-stat">
                                        <i class="bi bi-calendar-check text-success fs-4"></i>
                                        <div class="fw-bold text-dark mt-2 small">
                                            Masa Berlaku
                                        </div>
                                        <small class="text-secondary">
                                            Pemantauan dokumen
                                        </small>
                                    </div>
                                </div>

                                <div class="col-6">
                                    <div class="visual-stat">
                                        <i class="bi bi-bell text-warning fs-4"></i>
                                        <div class="fw-bold text-dark mt-2 small">
                                            Notifikasi
                                        </div>
                                        <small class="text-secondary">
                                            Pengingat dokumen
                                        </small>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4 p-3 rounded-3" style="background:#eff6ff;">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-shield-lock-fill text-primary"></i>
                                    <small class="fw-semibold text-primary">
                                        Sistem Pengelolaan Terintegrasi
                                    </small>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- TENTANG --}}
    <section class="section-padding" id="tentang">
        <div class="container">

            <div class="text-center mb-5">
                <span class="badge bg-primary-subtle text-primary px-3 py-2 mb-3">
                    TENTANG SIMASDIK
                </span>

                <h2 class="section-title">Mengenal SIMASDIK</h2>

                <p class="section-description mx-auto mt-3">
                    Sistem Informasi Masa Berlaku Satuan Pendidikan
                    dirancang untuk mendukung pengelolaan informasi
                    pendidikan yang lebih tertib, terstruktur, dan mudah dipantau.
                </p>
            </div>

            <div class="row g-4 align-items-center">
                <div class="col-lg-6">
                    <div class="p-4 p-lg-5 rounded-4" style="background:#eff6ff;">
                        <i class="bi bi-mortarboard-fill text-primary" style="font-size:55px;"></i>

                        <h4 class="fw-bold text-dark mt-4">
                            Pengelolaan Pendidikan yang Lebih Terarah
                        </h4>

                        <p class="text-secondary mb-0" style="line-height:1.9;">
                            SIMASDIK membantu proses pendataan satuan pendidikan,
                            pengelolaan informasi kepala sekolah, pencatatan dokumen,
                            serta pemantauan masa berlaku izin operasional dan
                            sertifikat akreditasi.
                        </p>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="ps-lg-4">
                        <h4 class="fw-bold text-dark mb-3">Tujuan Pengembangan</h4>

                        <div class="d-flex gap-3 mb-4">
                            <i class="bi bi-check-circle-fill text-primary fs-4"></i>
                            <div>
                                <h6 class="fw-bold text-dark">Mempermudah Pendataan</h6>
                                <p class="text-secondary small mb-0">
                                    Membantu pencatatan dan pengelolaan data
                                    satuan pendidikan secara terstruktur.
                                </p>
                            </div>
                        </div>

                        <div class="d-flex gap-3 mb-4">
                            <i class="bi bi-check-circle-fill text-primary fs-4"></i>
                            <div>
                                <h6 class="fw-bold text-dark">Memantau Masa Berlaku</h6>
                                <p class="text-secondary small mb-0">
                                    Membantu mengetahui kondisi masa berlaku
                                    dokumen perizinan dan akreditasi.
                                </p>
                            </div>
                        </div>

                        <div class="d-flex gap-3">
                            <i class="bi bi-check-circle-fill text-primary fs-4"></i>
                            <div>
                                <h6 class="fw-bold text-dark">Mendukung Pelayanan</h6>
                                <p class="text-secondary small mb-0">
                                    Mendukung koordinasi dan pelayanan
                                    administrasi satuan pendidikan.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    {{-- FITUR --}}
    <section class="section-padding" id="fitur" style="background:#f8fafc;">
        <div class="container">

            <div class="text-center mb-5">
                <span class="badge bg-primary-subtle text-primary px-3 py-2 mb-3">
                    FITUR SISTEM
                </span>

                <h2 class="section-title">Fitur Utama SIMASDIK</h2>

                <p class="section-description mx-auto mt-3">
                    Berbagai fitur untuk membantu pengelolaan informasi
                    dan administrasi satuan pendidikan.
                </p>
            </div>

            <div class="row g-4">

                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="bi bi-buildings"></i></div>
                        <h5>Data Satuan Pendidikan</h5>
                        <p>
                            Pengelolaan identitas, alamat, jenis, dan
                            informasi satuan pendidikan.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="bi bi-file-earmark-text"></i></div>
                        <h5>Manajemen Dokumen</h5>
                        <p>
                            Pencatatan dan pengelolaan dokumen izin
                            operasional serta sertifikat akreditasi.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="bi bi-calendar2-check"></i></div>
                        <h5>Monitoring Masa Berlaku</h5>
                        <p>
                            Pemantauan status masa berlaku dokumen
                            untuk membantu mencegah keterlambatan pembaruan.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="bi bi-bell"></i></div>
                        <h5>Notifikasi Pengingat</h5>
                        <p>
                            Pengingat terkait masa berlaku dokumen
                            kepada pihak yang berwenang.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="bi bi-geo-alt"></i></div>
                        <h5>Informasi Wilayah dan Lokasi</h5>
                        <p>
                            Pengelolaan informasi kecamatan, desa,
                            dan lokasi satuan pendidikan.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="bi bi-clipboard-data"></i></div>
                        <h5>Laporan dan Riwayat</h5>
                        <p>
                            Penyajian laporan serta pencatatan riwayat
                            aktivitas dan perubahan data.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- PENGGUNA --}}
    <section class="section-padding role-section" id="pengguna">
        <div class="container">

            <div class="text-center mb-5">
                <span class="badge bg-primary-subtle text-primary px-3 py-2 mb-3">
                    HAK AKSES
                </span>

                <h2 class="section-title">Pengguna Sistem</h2>

                <p class="section-description mx-auto mt-3">
                    SIMASDIK memiliki pembagian hak akses berdasarkan
                    tugas dan tanggung jawab masing-masing pengguna.
                </p>
            </div>

            <div class="row g-4">

                <div class="col-md-4">
                    <div class="role-card">
                        <div class="role-number mb-3">01</div>
                        <div class="feature-icon"><i class="bi bi-person-gear"></i></div>
                        <h5>Administrator</h5>
                        <p>
                            Mengelola pengguna, data wilayah, satuan pendidikan,
                            dokumen, verifikasi, pengaturan, laporan,
                            dan pemantauan sistem.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="role-card">
                        <div class="role-number mb-3">02</div>
                        <div class="feature-icon"><i class="bi bi-person-badge"></i></div>
                        <h5>Petugas</h5>
                        <p>
                            Melaksanakan pendataan satuan pendidikan,
                            pengelolaan dokumen, verifikasi lokasi,
                            dan pelayanan sesuai tugasnya.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="role-card">
                        <div class="role-number mb-3">03</div>
                        <div class="feature-icon"><i class="bi bi-person-workspace"></i></div>
                        <h5>Kepala Sekolah</h5>
                        <p>
                            Mengakses informasi sekolah, melihat dokumen,
                            memantau masa berlaku, dan mengajukan
                            perubahan data sesuai kewenangannya.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="py-5">
        <div class="container">
            <div class="cta-section text-center">

                <i class="bi bi-mortarboard-fill mb-3" style="font-size:45px;"></i>

                <h2 class="mb-3">Mulai Gunakan SIMASDIK</h2>

                <p class="mb-4" style="color:#dbeafe;line-height:1.8;">
                    Silakan pilih jenis akses sesuai dengan peran
                    Anda untuk menggunakan layanan dan fitur SIMASDIK.
                </p>

                <div class="d-flex justify-content-center flex-wrap gap-3">
                    <a href="{{ route('login') }}" class="btn btn-white">
                        <i class="bi bi-person-lock me-1"></i>
                        Login Admin / Petugas
                    </a>

                    <a href="#login-kepala"
                        class="btn btn-success px-4 py-3 fw-bold"
                        style="border-radius:9px;">
                        <i class="bi bi-mortarboard me-1"></i>
                        Login Kepala Sekolah
                    </a>
                </div>

            </div>
        </div>
    </section>

    {{-- FOOTER --}}
    <footer>
        <div class="container">
            <div class="row align-items-center gy-3">

                <div class="col-md-7">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <i class="bi bi-mortarboard-fill fs-4 text-white"></i>
                        <strong class="text-white">SIMASDIK</strong>
                    </div>

                    <div>Sistem Informasi Masa Berlaku Satuan Pendidikan</div>
                    <div class="mt-1">Kabupaten Aceh Tamiang</div>
                </div>

                <div class="col-md-5 text-md-end">
                    <div>&copy; {{ date('Y') }} SIMASDIK.</div>
                    <div>Seluruh hak cipta dilindungi.</div>
                </div>

            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

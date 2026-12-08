<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | SIMASDIK</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            min-height: 100vh;
            background: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 1050px;
            min-height: 600px;
            background: #ffffff;
            border-radius: 22px;
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr 1fr;
            box-shadow: 0 20px 60px rgba(15, 23, 42, .10);
        }

        .login-banner {
            background: linear-gradient(145deg, #123b70, #1764a5);
            padding: 55px;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .login-banner::before,
        .login-banner::after {
            content: "";
            position: absolute;
            border: 1px solid rgba(255, 255, 255, .12);
            border-radius: 50%;
        }

        .login-banner::before {
            width: 400px;
            height: 400px;
            right: -180px;
            top: -120px;
        }

        .login-banner::after {
            width: 300px;
            height: 300px;
            right: -100px;
            bottom: -100px;
        }

        .brand {
            position: relative;
            z-index: 1;
        }

        .brand-icon {
            width: 55px;
            height: 55px;
            border-radius: 15px;
            background: rgba(255, 255, 255, .16);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            font-weight: 800;
            margin-bottom: 25px;
        }

        .brand h1 {
            font-size: 38px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .brand p {
            color: #dbeafe;
            line-height: 1.8;
            font-size: 14px;
            max-width: 350px;
        }

        .banner-footer {
            position: relative;
            z-index: 1;
            color: #bfdbfe;
            font-size: 12px;
        }

        .login-form-section {
            padding: 65px 55px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-heading h2 {
            font-weight: 800;
            color: #172554;
            font-size: 28px;
        }

        .login-heading p {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 35px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 9px;
        }

        .form-control {
            height: 49px;
            border-radius: 10px;
            border: 1px solid #dbe2ea;
            font-size: 14px;
            padding: 12px 15px;
        }

        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .10);
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper .form-control {
            padding-right: 75px;
        }

        .toggle-password {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #2563eb;
            font-size: 12px;
            font-weight: 600;
        }

        .btn-login {
            height: 49px;
            border-radius: 10px;
            border: none;
            background: #1d4ed8;
            color: white;
            font-weight: 700;
            font-size: 14px;
            transition: .2s;
        }

        .btn-login:hover {
            background: #1e40af;
            color: white;
            transform: translateY(-1px);
        }

        .login-note {
            font-size: 12px;
            color: #94a3b8;
            text-align: center;
            margin-top: 25px;
        }

        .back-home {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 18px;
            color: #475569;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: .2s;
        }

        .back-home:hover {
            color: #1d4ed8;
        }

        @media(max-width: 768px) {
            .login-wrapper {
                grid-template-columns: 1fr;
            }

            .login-banner {
                min-height: 250px;
                padding: 30px;
            }

            .brand h1 {
                font-size: 30px;
            }

            .banner-footer {
                margin-top: 30px;
            }

            .login-form-section {
                padding: 40px 28px;
            }
        }
    </style>
</head>

<body>

    <div class="login-wrapper">

        <div class="login-banner">

            <div class="brand">
                <div class="brand-icon">S</div>

                <h1>SIMASDIK</h1>

                <p>
                    Sistem Informasi Masa Berlaku Satuan Pendidikan
                    Kabupaten Aceh Tamiang.
                </p>
            </div>

            <div class="banner-footer">
                Sistem Informasi Monitoring dan Pengelolaan Data Satuan Pendidikan
                <br>
                © {{ date('Y') }} SIMASDIK
            </div>

        </div>

        <div class="login-form-section">

            <div class="login-heading">
                <h2>Selamat Datang</h2>
                <p>Silakan masuk menggunakan akun SIMASDIK Anda.</p>
            </div>

            @if(session('success'))
            <div class="alert alert-success small">
                {{ session('success') }}
            </div>
            @endif

            @if($errors->any())
            <div class="alert alert-danger small">
                {{ $errors->first() }}
            </div>
            @endif

            <form action="{{ route('login.proses') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="form-label">Username</label>

                    <input
                        type="text"
                        name="username"
                        class="form-control @error('username') is-invalid @enderror"
                        placeholder="Masukkan username"
                        value="{{ old('username') }}"
                        autocomplete="username"
                        required
                        autofocus>

                    @error('username')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>

                    <div class="password-wrapper">
                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-control"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required>

                        <button
                            type="button"
                            class="toggle-password"
                            onclick="togglePassword()">
                            Lihat
                        </button>
                    </div>
                </div>

                <div class="form-check mb-4">
                    <input
                        type="checkbox"
                        class="form-check-input"
                        name="remember"
                        value="1"
                        id="remember">

                    <label class="form-check-label small" for="remember">
                        Ingat saya
                    </label>
                </div>

                <button type="submit" class="btn btn-login w-100">
                    Masuk ke SIMASDIK
                </button>

            </form>

            <div class="login-note">
                Akses sistem hanya untuk pengguna yang memiliki akun terdaftar.
            </div>

            <div class="text-center">
                <a href="{{ route('landing.home') }}" class="back-home">
                    <span aria-hidden="true">←</span>
                    Kembali ke Halaman Utama
                </a>
            </div>

        </div>

    </div>

    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const button = document.querySelector('.toggle-password');

            if (password.type === 'password') {
                password.type = 'text';
                button.textContent = 'Sembunyikan';
            } else {
                password.type = 'password';
                button.textContent = 'Lihat';
            }
        }
    </script>

</body>

</html>

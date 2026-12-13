<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ganti Password - SIMASDIK</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            min-height: 100vh;
            background: #f4f7f5;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            font-family: Arial, sans-serif;
        }

        .password-card {
            width: 100%;
            max-width: 480px;
            background: #fff;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.08);
        }

        .icon-header {
            width: 65px;
            height: 65px;
            background: #d1e7dd;
            color: #198754;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin: 0 auto 15px;
        }
    </style>
</head>

<body>

    <div class="password-card">

        <div class="text-center mb-4">

            <div class="icon-header">
                <i class="bi bi-shield-lock"></i>
            </div>

            <h4 class="fw-bold mb-2">Ganti Password</h4>

            <p class="text-muted small">
                SIMASDIK - Sistem Informasi Masa Berlaku Satuan Pendidikan
            </p>

            <p class="text-muted small">
                Silakan masukkan password lama dan password baru.
            </p>

        </div>

        {{-- NOTIFIKASI BERHASIL --}}
        @if (session('success'))
        <div class="alert alert-success">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
        </div>
        @endif

        {{-- NOTIFIKASI ERROR --}}
        @if ($errors->any())
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            Terdapat kesalahan pada pengisian formulir.
        </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST">

            @csrf
            @method('PUT')

            {{-- PASSWORD LAMA --}}
            <div class="mb-3">
                <label for="passwordlama" class="form-label fw-semibold">
                    Password Lama
                </label>

                <input type="password"
                    name="passwordlama"
                    id="passwordlama"
                    class="form-control @error('passwordlama') is-invalid @enderror"
                    placeholder="Masukkan password lama"
                    required>

                @error('passwordlama')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>

            {{-- PASSWORD BARU --}}
            <div class="mb-3">
                <label for="passwordbaru" class="form-label fw-semibold">
                    Password Baru
                </label>

                <input type="password"
                    name="passwordbaru"
                    id="passwordbaru"
                    class="form-control @error('passwordbaru') is-invalid @enderror"
                    placeholder="Minimal 8 karakter"
                    minlength="8"
                    required>

                @error('passwordbaru')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>

            {{-- KONFIRMASI PASSWORD --}}
            <div class="mb-4">
                <label for="passwordbaru_confirmation"
                    class="form-label fw-semibold">
                    Konfirmasi Password Baru
                </label>

                <input type="password"
                    name="passwordbaru_confirmation"
                    id="passwordbaru_confirmation"
                    class="form-control"
                    placeholder="Ulangi password baru"
                    minlength="8"
                    required>
            </div>

            <button type="submit"
                class="btn btn-success w-100 fw-semibold">

                <i class="bi bi-shield-check me-2"></i>
                Simpan Password Baru

            </button>

            {{-- KEMBALI SESUAI ROLE --}}
            <a href="{{ auth()->user()->role === 'admin'
                    ? route('admin.dashboard')
                    : (auth()->user()->role === 'petugas'
                        ? route('petugas.dashboard')
                        : route('kepala.dashboard')) }}"
                class="btn btn-outline-secondary w-100 mt-2">

                <i class="bi bi-arrow-left me-2"></i>
                Kembali ke Dashboard

            </a>

        </form>

    </div>

</body>

</html>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard Administrator') | SIMASDIK</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #1d4ed8;
            --primary-dark: #1e40af;
            --sidebar-bg: #0f172a;
            --sidebar-text: #cbd5e1;
            --body-bg: #f1f5f9;
            --sidebar-width: 260px;
        }

        * {
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--body-bg);
            color: #1e293b;
            overflow-x: hidden;
        }

        /* SIDEBAR */
        .admin-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: var(--sidebar-width);
            background: var(--sidebar-bg);
            z-index: 1040;
            overflow-y: auto;
            transition: transform .3s ease;
        }

        .admin-sidebar::-webkit-scrollbar {
            width: 5px;
        }

        .admin-sidebar::-webkit-scrollbar-thumb {
            background: #334155;
            border-radius: 10px;
        }

        /* MAIN CONTENT */
        .admin-main {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left .3s ease;
        }

        .admin-content {
            padding: 28px;
            flex: 1;
            width: 100%;
        }

        /* NAVBAR */
        .admin-navbar {
            position: sticky;
            top: 0;
            z-index: 1030;
            background: #ffffff;
        }

        /* CARD */
        .content-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .04);
        }

        /* PAGE TITLE */
        .page-title {
            font-size: 24px;
            font-weight: 800;
            color: #0f172a;
        }

        .page-subtitle {
            color: #64748b;
            font-size: 14px;
        }

        /* BUTTON */
        .btn-primary {
            background: var(--primary);
            border-color: var(--primary);
        }

        .btn-primary:hover,
        .btn-primary:focus {
            background: var(--primary-dark);
            border-color: var(--primary-dark);
        }

        /* TABLE */
        .table thead th {
            background: #f8fafc;
            color: #475569;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .04em;
            white-space: nowrap;
            vertical-align: middle;
        }

        .table td {
            vertical-align: middle;
        }

        /* FORM */
        .form-control,
        .form-select {
            border-radius: 8px;
            border-color: #cbd5e1;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 .2rem rgba(29, 78, 216, .12);
        }

        /* MOBILE OVERLAY */
        .admin-overlay {
            display: none;
        }

        /* RESPONSIVE */
        @media (max-width: 991.98px) {
            .admin-sidebar {
                transform: translateX(-100%);
            }

            .admin-sidebar.show {
                transform: translateX(0);
            }

            .admin-main {
                margin-left: 0;
            }

            .admin-content {
                padding: 18px;
            }

            .admin-overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(15, 23, 42, .5);
                z-index: 1035;
            }
        }

        @media (max-width: 575.98px) {
            .admin-content {
                padding: 14px;
            }

            .page-title {
                font-size: 20px;
            }

            .table {
                font-size: 13px;
            }
        }
    </style>

    {{-- CSS tambahan dari halaman --}}
    @stack('styles')
</head>

<body>

    {{-- SIDEBAR --}}
    <aside class="admin-sidebar" id="adminSidebar">
        @include('layouts.admin.sidebar')
    </aside>

    {{-- OVERLAY MOBILE --}}
    <div class="admin-overlay" id="adminOverlay" onclick="toggleAdminSidebar()"></div>

    {{-- MAIN --}}
    <div class="admin-main">

        {{-- NAVBAR --}}
        <header class="admin-navbar">
            @include('layouts.admin.navbar')
        </header>

        {{-- CONTENT --}}
        <main class="admin-content">

            {{-- NOTIFIKASI SUKSES --}}
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            {{-- NOTIFIKASI ERROR --}}
            @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle me-2"></i>
                {{ session('error') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            {{-- VALIDASI --}}
            @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    Terjadi kesalahan!
                </strong>

                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            {{-- HALAMAN --}}
            @yield('content')

        </main>

        {{-- FOOTER --}}
        @include('layouts.admin.footer')

    </div>

    {{-- BOOTSTRAP JAVASCRIPT --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- SIDEBAR JAVASCRIPT --}}
    <script>
        function toggleAdminSidebar() {
            const sidebar = document.getElementById('adminSidebar');
            const overlay = document.getElementById('adminOverlay');

            sidebar.classList.toggle('show');
            overlay.classList.toggle('show');
        }

        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('adminSidebar');
            const overlay = document.getElementById('adminOverlay');

            document.addEventListener('click', function(event) {
                const toggleButton = event.target.closest('[data-admin-sidebar-toggle]');

                if (toggleButton) {
                    event.preventDefault();
                    toggleAdminSidebar();
                }
            });

            window.addEventListener('resize', function() {
                if (window.innerWidth > 991) {
                    sidebar.classList.remove('show');
                    overlay.classList.remove('show');
                }
            });
        });
    </script>

    {{-- JAVASCRIPT TAMBAHAN DARI HALAMAN --}}
    @stack('scripts')

</body>

</html>
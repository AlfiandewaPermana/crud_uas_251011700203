<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Beranda') - MobileHub</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #0f172a;
            --indigo: #4f46e5;
            --background: #f8fafc;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 100px;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--background);
            color: #1e293b;
        }

        /* NAVBAR */
        .navbar {
            background: white;
            border-bottom: 1px solid #e2e8f0;
            padding: 15px 0;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            display: inline-grid;
            place-items: center;
            background: var(--indigo);
            color: white;
            border-radius: 12px;
            font-size: 23px;
        }

        .navbar-brand {
            font-size: 23px;
            font-weight: 800;
            color: var(--navy);
        }

        .navbar .nav-link {
            font-size: 14px;
            font-weight: 600;
            color: #475569;
            margin: 0 7px;
            padding: 10px 12px;
            border-bottom: 2px solid transparent;
            transition: .2s;
        }

        .navbar .nav-link:hover {
            color: var(--indigo);
        }

        .navbar .nav-link.active {
            color: var(--indigo);
            font-weight: 800;
            border-bottom: 2px solid var(--indigo);
        }

        /* BUTTON */
        .btn-primary {
            background: var(--indigo);
            border-color: var(--indigo);
            border-radius: 9px;
            font-weight: 600;
        }

        .btn-primary:hover {
            background: #4338ca;
            border-color: #4338ca;
        }

        .btn-soft {
            background: #eef2ff;
            color: #4f46e5;
            border-radius: 9px;
            font-weight: 600;
        }

        .btn-soft:hover {
            background: #4f46e5;
            color: white;
        }

        /* APPLICATION CARD */
        .app-card {
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            background: white;
            padding: 24px;
            height: 100%;
            display: flex;
            flex-direction: column;
            transition: .25s;
        }

        .app-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(79,70,229,.09);
            border-color: #a5b4fc;
        }

        .app-logo {
            width: 66px;
            height: 66px;
            border-radius: 16px;
            object-fit: cover;
            background: #eef2ff;
            flex-shrink: 0;
        }

        .app-placeholder {
            width: 66px;
            height: 66px;
            border-radius: 16px;
            display: grid;
            place-items: center;
            background: #eef2ff;
            color: #4f46e5;
            font-size: 28px;
            flex-shrink: 0;
        }

        .category-badge {
            background: #eef2ff;
            color: #4f46e5;
            padding: 7px 12px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 700;
        }

        /* FORM */
        .form-control,
        .form-select {
            border-radius: 10px;
            border-color: #cbd5e1;
            padding: 11px 15px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #818cf8;
            box-shadow: 0 0 0 .2rem rgba(79,70,229,.1);
        }

        .section-label {
            color: var(--indigo);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        /* PAGINATION */
        .page-link {
            color: var(--indigo);
        }

        .page-item.active .page-link {
            background: var(--indigo);
            border-color: var(--indigo);
        }

        /* FOOTER */
        footer {
            background: var(--navy);
            color: #cbd5e1;
        }

        footer a {
            color: #cbd5e1;
            text-decoration: none;
            transition: .2s;
        }

        footer a:hover {
            color: white;
        }

        /* RESPONSIVE */
        @media(max-width: 991px) {

            .navbar .nav-link {
                margin: 4px 0;
                border-bottom: none;
                border-radius: 8px;
            }

            .navbar .nav-link.active {
                background: #eef2ff;
                border-bottom: none;
            }

            .navbar-collapse {
                padding-top: 15px;
            }

        }
    </style>

    @stack('styles')

</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg sticky-top">

    <div class="container">

        <!-- LOGO -->
        <a href="{{ route('home') }}"
           class="navbar-brand d-flex align-items-center gap-2">

            <span class="brand-icon">
                <i class="bi bi-phone"></i>
            </span>

            <span>
                Mobile<span style="color:#4f46e5;">Hub</span>
            </span>

        </a>

        <!-- MOBILE MENU -->
        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMobileHub"
                aria-controls="navbarMobileHub"
                aria-expanded="false"
                aria-label="Buka menu">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse"
             id="navbarMobileHub">

            <ul class="navbar-nav ms-auto align-items-lg-center">

                <!-- BERANDA -->
                <li class="nav-item">

                    <a href="{{ route('home') }}"
                       class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">

                        Beranda

                    </a>

                </li>

                <!-- KATALOG -->
                <li class="nav-item">

                    <a href="{{ route('katalog') }}"
                       class="nav-link {{ request()->routeIs('katalog', 'aplikasi.show') ? 'active' : '' }}">

                        Katalog

                    </a>

                </li>

                <!-- TENTANG -->
                <li class="nav-item">

                    <a href="{{ route('tentang') }}"
                       class="nav-link {{ request()->routeIs('tentang') ? 'active' : '' }}">

                        Tentang

                    </a>

                </li>

            </ul>

            <!-- LOGIN / DASHBOARD -->
            <div class="ms-lg-3 mt-3 mt-lg-0">

                @auth

                    <a href="{{ route('admin.dashboard') }}"
                       class="btn btn-primary px-4">

                        <i class="bi bi-grid me-1"></i>
                        Dashboard

                    </a>

                @else

                    <a href="{{ route('login') }}"
                       class="btn btn-primary px-4">

                        <i class="bi bi-person-lock me-1"></i>
                        Login Admin

                    </a>

                @endauth

            </div>

        </div>

    </div>

</nav>

<!-- KONTEN HALAMAN -->
<main style="min-height:70vh;">

    @yield('content')

</main>

<!-- FOOTER -->
<footer class="pt-5 pb-3 mt-5">

    <div class="container">

        <div class="row g-4">

            <!-- INFORMASI MOBILEHUB -->
            <div class="col-md-5">

                <h4 class="fw-bold text-white">

                    Mobile<span style="color:#a5b4fc;">Hub</span>

                </h4>

                <p class="small mt-3">

                    Platform katalog aplikasi mobile untuk membantu
                    pengguna menemukan berbagai aplikasi sesuai kebutuhan.

                </p>

            </div>

            <!-- NAVIGASI FOOTER -->
            <div class="col-md-3">

                <h6 class="text-white fw-bold mb-3">
                    Navigasi
                </h6>

                <div class="d-flex flex-column gap-2 small">

                    <a href="{{ route('home') }}">
                        <i class="bi bi-chevron-right me-1"></i>
                        Beranda
                    </a>

                    <a href="{{ route('katalog') }}">
                        <i class="bi bi-chevron-right me-1"></i>
                        Katalog
                    </a>

                    <a href="{{ route('tentang') }}">
                        <i class="bi bi-chevron-right me-1"></i>
                        Tentang
                    </a>

                    @auth

                        <a href="{{ route('admin.dashboard') }}">
                            <i class="bi bi-chevron-right me-1"></i>
                            Dashboard
                        </a>

                    @else

                        <a href="{{ route('login') }}">
                            <i class="bi bi-chevron-right me-1"></i>
                            Login Admin
                        </a>

                    @endauth

                </div>

            </div>

            <!-- IDENTITAS MAHASISWA -->
            <div class="col-md-4">

                <h6 class="text-white fw-bold mb-3">
                    Informasi Project
                </h6>

                <div class="small lh-lg">

                    Alfian Dewa Permana <br>
                    NIM: 251011700203 <br>
                    Kelas: CS03SIFE002 <br>
                    Universitas Pamulang

                </div>

            </div>

        </div>

        <hr class="border-secondary mt-4">

        <div class="text-center small py-2">

            &copy; 2026 MobileHub |
            UAS Rekayasa Web

        </div>

    </div>

</footer>

<!-- BOOTSTRAP JAVASCRIPT -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>

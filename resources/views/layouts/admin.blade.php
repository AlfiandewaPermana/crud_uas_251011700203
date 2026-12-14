<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard') - MobileHub</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #0f172a;
            --indigo: #4f46e5;
            --background: #f1f5f9;
            --sidebar-width: 260px;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--background);
            color: #1e293b;
            margin: 0;
            font-size: 14px;
        }

        /* Sidebar */
        .sidebar {
            --bs-offcanvas-width: 260px;
            width: var(--sidebar-width);
            background: var(--navy) !important;
            color: white;
            flex-shrink: 0;
        }

        @media (min-width: 992px) {
            .sidebar {
                position: sticky;
                top: 0;
                height: 100vh;
                overflow-y: auto;
            }
        }

        .sidebar-inner {
            padding: 25px 18px;
            display: flex;
            flex-direction: column;
            min-height: 100%;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 5px 25px;
            border-bottom: 1px solid #334155;
        }

        .brand-icon {
            width: 45px;
            height: 45px;
            background: var(--indigo);
            border-radius: 13px;
            display: grid;
            place-items: center;
            font-size: 23px;
        }

        .brand-name {
            font-size: 22px;
            font-weight: 800;
            line-height: 1.2;
        }

        .brand-subtitle {
            font-size: 10px;
            color: #94a3b8;
            letter-spacing: 2px;
        }

        .menu-label {
            color: #64748b;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            margin: 28px 12px 12px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 15px;
            color: #cbd5e1;
            text-decoration: none;
            border-radius: 10px;
            margin-bottom: 7px;
            transition: .2s;
            font-weight: 500;
        }

        .sidebar-link i {
            font-size: 18px;
        }

        .sidebar-link:hover {
            background: #1e293b;
            color: white;
        }

        .sidebar-link.active {
            background: var(--indigo);
            color: white;
        }

        .logout-button {
            border: none;
            background: transparent;
            color: #fca5a5;
            text-align: left;
            width: 100%;
        }

        .logout-button:hover {
            color: white;
            background: #991b1b;
        }

        .sidebar-footer {
            margin-top: auto;
            padding-top: 25px;
            color: #64748b;
            font-size: 11px;
            text-align: center;
        }

        /* Main content */
        .main-content {
            flex: 1;
            min-width: 0;
            min-height: 100vh;
        }

        .topbar {
            min-height: 75px;
            background: white;
            border-bottom: 1px solid #e2e8f0;
            padding: 15px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .topbar-title {
            font-weight: 700;
            font-size: 17px;
        }

        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e0e7ff;
            color: var(--indigo);
            display: grid;
            place-items: center;
            font-weight: 800;
        }

        .page-content {
            padding: 28px;
        }

        .content-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 3px 10px rgba(15, 23, 42, .03);
        }

        .btn-primary {
            background: var(--indigo);
            border-color: var(--indigo);
            border-radius: 8px;
        }

        .btn-primary:hover {
            background: #4338ca;
            border-color: #4338ca;
        }

        .form-control,
        .form-select {
            border-radius: 8px;
            padding: 11px 13px;
            border-color: #cbd5e1;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #818cf8;
            box-shadow: 0 0 0 .2rem rgba(79, 70, 229, .12);
        }

        .table th {
            background: #f8fafc;
            color: #64748b;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .table td {
            vertical-align: middle;
        }

        @media (max-width: 991px) {
            .page-content {
                padding: 18px;
            }

            .topbar {
                padding: 15px 18px;
            }

            .sidebar-inner {
                min-height: 100vh;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<div class="d-flex">

    <!-- SIDEBAR -->
    <aside class="sidebar offcanvas-lg offcanvas-start"
           tabindex="-1"
           id="adminSidebar"
           aria-labelledby="sidebarLabel">

        <div class="sidebar-inner">

            <div class="brand">
                <div class="brand-icon">
                    <i class="bi bi-phone"></i>
                </div>

                <div>
                    <div class="brand-name" id="sidebarLabel">
                        Mobile<span style="color: #a5b4fc;">Hub</span>
                    </div>
                    <div class="brand-subtitle">ADMIN PANEL</div>
                </div>

                <button type="button"
                        class="btn-close btn-close-white ms-auto d-lg-none"
                        data-bs-dismiss="offcanvas"
                        data-bs-target="#adminSidebar"
                        aria-label="Tutup menu">
                </button>
            </div>

            <div class="menu-label">MENU UTAMA</div>

            <a href="{{ route('admin.dashboard') }}"
               class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i>
                Dashboard
            </a>

            <a href="{{ route('admin.aplikasi.index') }}"
               class="sidebar-link {{ request()->routeIs('admin.aplikasi.*') ? 'active' : '' }}">
                <i class="bi bi-phone-fill"></i>
                Data Aplikasi
            </a>

            <!-- MENU LAPORAN -->
            <div class="menu-label">LAPORAN</div>

            <a href="{{ route('admin.laporan.pdf') }}"
               class="sidebar-link">
                <i class="bi bi-file-earmark-pdf-fill"></i>
                Export PDF
                <i class="bi bi-download ms-auto" style="font-size:14px;"></i>
            </a>

            <div class="menu-label">WEBSITE</div>

            <a href="{{ route('home') }}"
               target="_blank"
               rel="noopener"
               class="sidebar-link">
                <i class="bi bi-globe2"></i>
                Lihat Website
                <i class="bi bi-box-arrow-up-right ms-auto" style="font-size: 12px;"></i>
            </a>

            <div class="menu-label">AKUN</div>

            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf

                <button type="submit" class="sidebar-link logout-button">
                    <i class="bi bi-box-arrow-left"></i>
                    Logout
                </button>
            </form>

            <div class="sidebar-footer">
                &copy; 2026 MobileHub
                <br>
                UAS Rekayasa Web
            </div>

        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <header class="topbar">

            <div class="d-flex align-items-center gap-3">

                <button class="btn btn-light d-lg-none"
                        type="button"
                        data-bs-toggle="offcanvas"
                        data-bs-target="#adminSidebar"
                        aria-controls="adminSidebar">
                    <i class="bi bi-list fs-4"></i>
                </button>

                <span class="topbar-title">
                    @yield('page-title', 'Dashboard')
                </span>

            </div>

            <div class="d-flex align-items-center gap-3">

                <div class="text-end d-none d-sm-block">
                    <div class="fw-bold">
                        {{ auth()->user()->name ?? auth()->user()->username }}
                    </div>
                    <small class="text-secondary">Administrator</small>
                </div>

                <div class="avatar">
                    {{ strtoupper(substr(auth()->user()->name ?? auth()->user()->username ?? 'A', 0, 1)) }}
                </div>

            </div>

        </header>

        <div class="page-content">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')

        </div>

    </main>

</div>

<!-- Bootstrap JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>

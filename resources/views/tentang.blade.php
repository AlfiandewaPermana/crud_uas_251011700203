@extends('layouts.public')

@section('title', 'Tentang Kami')

@push('styles')
<style>
    .about-banner {
        background: linear-gradient(120deg, #0f172a, #312e81, #4f46e5);
        color: white;
        border-radius: 24px;
        padding: 55px 25px;
        position: relative;
        overflow: hidden;
    }

    .about-banner::after {
        content: "";
        position: absolute;
        width: 280px;
        height: 280px;
        border: 40px solid rgba(255,255,255,.07);
        border-radius: 50%;
        right: -70px;
        top: -100px;
        pointer-events: none;
    }

    .banner-label {
        background: rgba(255,255,255,.12);
        color: #c7d2fe;
        border-radius: 25px;
        padding: 8px 16px;
        font-size: 11px;
        letter-spacing: 2px;
        display: inline-block;
    }

    .about-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 30px;
        height: 100%;
    }

    .profile-avatar {
        width: 110px;
        height: 110px;
        border-radius: 50%;
        background: linear-gradient(135deg, #312e81, #6366f1);
        color: white;
        display: grid;
        place-items: center;
        font-weight: 800;
        font-size: 38px;
        margin: auto;
        border: 5px solid #e0e7ff;
    }

    .profile-info {
        border-bottom: 1px solid #e2e8f0;
        padding: 12px 0;
    }

    .profile-info:last-child {
        border-bottom: none;
    }

    .info-label {
        font-size: 12px;
        color: #64748b;
        margin-bottom: 4px;
    }

    .info-value {
        font-weight: 600;
        font-size: 14px;
    }

    .tech-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 25px 18px;
        text-align: center;
        height: 100%;
        transition: .25s;
    }

    .tech-card:hover {
        transform: translateY(-5px);
        border-color: #a5b4fc;
        box-shadow: 0 10px 25px rgba(79,70,229,.08);
    }

    .tech-icon {
        width: 65px;
        height: 65px;
        border-radius: 16px;
        display: grid;
        place-items: center;
        font-size: 30px;
        margin: 0 auto 18px;
    }

    .feature-icon {
        width: 45px;
        height: 45px;
        background: #eef2ff;
        color: #4f46e5;
        border-radius: 12px;
        display: grid;
        place-items: center;
        font-size: 21px;
        flex-shrink: 0;
    }

    .repository-box {
        background: #0f172a;
        color: white;
        border-radius: 22px;
        padding: 40px;
    }

    @media(max-width:767px) {
        .about-card {
            padding: 22px;
        }

        .repository-box {
            padding: 25px;
        }
    }
</style>
@endpush

@section('content')

<div class="container py-4">

    <!-- BREADCRUMB -->
    <nav aria-label="breadcrumb">

        <ol class="breadcrumb small">

            <li class="breadcrumb-item">

                <a href="{{ route('home') }}"
                   class="text-decoration-none">

                    Beranda

                </a>

            </li>

            <li class="breadcrumb-item active"
                aria-current="page">

                Tentang Kami

            </li>

        </ol>

    </nav>

    <!-- BANNER -->
    <section class="about-banner text-center mb-5">

        <span class="banner-label mb-3">

            <i class="bi bi-info-circle me-1"></i>
            ABOUT MOBILEHUB

        </span>

        <h1 class="fw-bold mb-3">
            Tentang MobileHub
        </h1>

        <p class="mb-0" style="color:#e0e7ff;">

            Sistem Informasi Katalog Aplikasi Mobile
            Berbasis Laravel

        </p>

    </section>

    <!-- INFORMASI PROJECT DAN PROFIL -->
    <section class="row g-4 mb-5">

        <!-- INFORMASI PROJECT -->
        <div class="col-lg-7">

            <div class="about-card">

                <div class="section-label mb-2">
                    OUR PROJECT
                </div>

                <h3 class="fw-bold mb-4">
                    Mengenal MobileHub
                </h3>

                <p class="text-secondary lh-lg">

                    MobileHub merupakan sistem informasi berbasis
                    website yang dirancang untuk menyediakan
                    katalog aplikasi mobile secara informatif,
                    terstruktur, dan mudah diakses oleh pengguna.

                </p>

                <p class="text-secondary lh-lg">

                    Melalui MobileHub, pengunjung dapat menemukan
                    berbagai aplikasi berdasarkan nama, developer,
                    kategori, versi, serta informasi mengenai
                    fungsi dan manfaat aplikasi tersebut.

                </p>

                <p class="text-secondary lh-lg">

                    Sistem ini juga dilengkapi halaman administrator
                    yang memungkinkan pengelolaan data aplikasi
                    melalui fitur Create, Read, Update, dan Delete
                    (CRUD), autentikasi pengguna, validasi input,
                    serta upload gambar.

                </p>

                <p class="text-secondary lh-lg">

                    MobileHub dikembangkan sebagai project Ujian
                    Akhir Semester mata kuliah Rekayasa Web,
                    Program Studi Sistem Informasi,
                    Universitas Pamulang.

                </p>

                <div class="alert alert-light border small">

                    <i class="bi bi-info-circle text-primary me-1"></i>

                    Seluruh aplikasi dalam katalog merupakan
                    data contoh untuk keperluan demonstrasi sistem.

                </div>

                <hr class="my-4">

                <!-- TUJUAN PENGEMBANGAN -->
                <h5 class="fw-bold mb-4">

                    Tujuan Pengembangan

                </h5>

                @foreach([
                    'Menerapkan framework Laravel dalam pengembangan aplikasi berbasis web.',
                    'Mengimplementasikan sistem pengelolaan data menggunakan konsep CRUD.',
                    'Membangun antarmuka website yang responsif dan mudah digunakan.',
                    'Menerapkan autentikasi pengguna dan validasi input.',
                    'Mengintegrasikan sistem dengan database MySQL.'
                ] as $tujuan)

                    <div class="d-flex align-items-start gap-3 mb-3">

                        <i class="bi bi-check-circle-fill text-success"></i>

                        <span class="text-secondary small">
                            {{ $tujuan }}
                        </span>

                    </div>

                @endforeach

            </div>

        </div>

        <!-- PROFIL PENGEMBANG -->
        <div class="col-lg-5">

            <div class="about-card">

                <div class="text-center mb-4">

                    <div class="profile-avatar mb-3">
                        AD
                    </div>

                    <div class="section-label mb-2">
                        WEB DEVELOPER
                    </div>

                    <h4 class="fw-bold mb-1">
                        Alfian Dewa Permana
                    </h4>

                    <p class="text-secondary small mb-0">
                        Mahasiswa Sistem Informasi
                    </p>

                </div>

                <hr>

                @foreach([
                    'Nama Lengkap' => 'Alfian Dewa Permana',
                    'NIM' => '251011700203',
                    'Kelas' => 'CS03SIFE002',
                    'Program Studi' => 'Sistem Informasi',
                    'Fakultas' => 'Ilmu Komputer',
                    'Universitas' => 'Universitas Pamulang',
                    'Mata Kuliah' => 'Rekayasa Web',
                    'Dosen Pengampu' => 'Afif Efendi, S.Kom., M.Kom.',
                    'Tahun' => '2026'
                ] as $label => $value)

                    <div class="profile-info">

                        <div class="info-label">

                            {{ $label }}

                        </div>

                        <div class="info-value">

                            {{ $value }}

                        </div>

                    </div>

                @endforeach

            </div>

        </div>

    </section>

    <!-- FITUR SISTEM -->
    <section class="mb-5">

        <div class="text-center mb-4">

            <div class="section-label mb-2">
                SYSTEM FEATURES
            </div>

            <h2 class="fw-bold">

                Fitur Utama MobileHub

            </h2>

            <p class="text-secondary">

                Fitur yang mendukung pengelolaan dan
                penyajian informasi aplikasi mobile.

            </p>

        </div>

        <div class="row g-4">

            @foreach([
                [
                    'grid-3x3-gap',
                    'Katalog Aplikasi',
                    'Menampilkan informasi aplikasi dalam bentuk card yang menarik.'
                ],
                [
                    'search',
                    'Pencarian dan Filter',
                    'Memudahkan pengguna menemukan aplikasi sesuai kebutuhan.'
                ],
                [
                    'shield-lock',
                    'Autentikasi Admin',
                    'Melindungi halaman pengelolaan data melalui sistem login.'
                ],
                [
                    'database',
                    'Pengelolaan Data CRUD',
                    'Menambahkan, menampilkan, memperbarui, dan menghapus data.'
                ],
                [
                    'image',
                    'Upload Gambar',
                    'Mendukung penyimpanan dan penggantian gambar aplikasi.'
                ],
                [
                    'table',
                    'DataTables',
                    'Mendukung pencarian, pengurutan, dan pagination pada tabel admin.'
                ]
            ] as $fitur)

                <div class="col-md-6 col-lg-4">

                    <div class="about-card">

                        <div class="d-flex gap-3">

                            <div class="feature-icon">

                                <i class="bi bi-{{ $fitur[0] }}"></i>

                            </div>

                            <div>

                                <h6 class="fw-bold mb-2">

                                    {{ $fitur[1] }}

                                </h6>

                                <p class="text-secondary small mb-0">

                                    {{ $fitur[2] }}

                                </p>

                            </div>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    </section>

    <!-- TEKNOLOGI -->
    <section class="mb-5">

        <div class="text-center mb-4">

            <div class="section-label mb-2">

                TECHNOLOGY STACK

            </div>

            <h2 class="fw-bold">

                Teknologi yang Digunakan

            </h2>

            <p class="text-secondary">

                MobileHub dibangun menggunakan berbagai
                teknologi pengembangan website.

            </p>

        </div>

        <div class="row g-4">

            @foreach([
                [
                    'Laravel 12',
                    'Backend Framework',
                    'code-slash',
                    '#fee2e2',
                    '#dc2626'
                ],
                [
                    'PHP',
                    'Programming Language',
                    'filetype-php',
                    '#e0e7ff',
                    '#4338ca'
                ],
                [
                    'Bootstrap 5',
                    'Frontend Framework',
                    'bootstrap',
                    '#ede9fe',
                    '#7c3aed'
                ],
                [
                    'MySQL',
                    'Database Management',
                    'database',
                    '#e0f2fe',
                    '#0284c7'
                ],
                [
                    'JavaScript',
                    'Website Interactivity',
                    'filetype-js',
                    '#fef3c7',
                    '#ca8a04'
                ],
                [
                    'DataTables',
                    'Interactive Data Table',
                    'table',
                    '#dcfce7',
                    '#15803d'
                ],
                [
                    'Blade',
                    'Template Engine',
                    'file-code',
                    '#ffedd5',
                    '#ea580c'
                ],
                [
                    'GitHub',
                    'Version Control',
                    'github',
                    '#f1f5f9',
                    '#0f172a'
                ]
            ] as $tech)

                <div class="col-6 col-lg-3">

                    <div class="tech-card">

                        <div class="tech-icon"
                             style="background:{{ $tech[3] }};
                                    color:{{ $tech[4] }};">

                            <i class="bi bi-{{ $tech[2] }}"></i>

                        </div>

                        <h5 class="fw-bold mb-2">

                            {{ $tech[0] }}

                        </h5>

                        <small class="text-secondary">

                            {{ $tech[1] }}

                        </small>

                    </div>

                </div>

            @endforeach

        </div>

    </section>

    <!-- GITHUB REPOSITORY -->
    <section class="repository-box">

        <div class="row align-items-center g-4">

            <div class="col-md-8">

                <div class="small mb-2"
                     style="color:#a5b4fc;">

                    OPEN SOURCE REPOSITORY

                </div>

                <h3 class="fw-bold">

                    Source Code MobileHub

                </h3>

                <p class="mb-0"
                   style="color:#cbd5e1;">

                    Source code dan riwayat pengembangan project
                    MobileHub tersedia melalui repository GitHub.

                </p>

            </div>

            <div class="col-md-4 text-md-end">

                <a href="https://github.com/AlfiandewaPermana/crud_uas_251011700203"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="btn btn-light fw-bold px-4 py-3">

                    <i class="bi bi-github me-2"></i>
                    Lihat Repository

                </a>

            </div>

        </div>

    </section>

</div>

@endsection

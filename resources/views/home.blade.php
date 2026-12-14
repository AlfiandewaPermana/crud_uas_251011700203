@extends('layouts.public')

@section('title', 'Katalog Aplikasi Mobile')

@push('styles')
<style>
    .hero {
        background: linear-gradient(120deg, #0f172a, #312e81, #4f46e5);
        border-radius: 25px;
        padding: 60px 45px;
        color: white;
        overflow: hidden;
        position: relative;
    }

    .hero h1 {
        font-size: clamp(32px, 4vw, 48px);
        font-weight: 800;
        line-height: 1.3;
    }

    .hero-label {
        display: inline-block;
        padding: 8px 15px;
        border-radius: 30px;
        background: rgba(255,255,255,.12);
        color: #c7d2fe;
        font-size: 11px;
        letter-spacing: 1px;
        font-weight: 600;
    }

    .hero-phone {
        width: 205px;
        background: #0f172a;
        border: 5px solid #64748b;
        border-radius: 32px;
        padding: 10px;
        margin: auto;
        transform: rotate(8deg);
        box-shadow: 0 25px 45px rgba(0,0,0,.3);
    }

    .phone-screen {
        background: #eef2ff;
        border-radius: 21px;
        padding: 20px 12px;
        color: #0f172a;
    }

    .phone-camera {
        width: 65px;
        height: 16px;
        border-radius: 20px;
        background: #0f172a;
        margin: -12px auto 15px;
    }

    .phone-app-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px 10px;
    }

    .phone-app-icon {
        aspect-ratio: 1;
        border-radius: 12px;
        color: white;
        display: grid;
        place-items: center;
        font-size: 23px;
    }

    .stat-card {
        padding: 24px;
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        display: flex;
        align-items: center;
        gap: 18px;
        height: 100%;
    }

    .stat-icon {
        width: 55px;
        height: 55px;
        border-radius: 13px;
        background: #eef2ff;
        color: #4f46e5;
        display: grid;
        place-items: center;
        font-size: 25px;
        flex-shrink: 0;
    }

    .filter-box {
        padding: 22px;
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
    }

    .about-box {
        background: #eef2ff;
        padding: 40px;
        border-radius: 20px;
    }

    @media(max-width:767px) {
        .hero {
            padding: 35px 25px;
        }

        .about-box {
            padding: 25px;
        }
    }
</style>
@endpush

@section('content')

<div class="container">

    <!-- HERO SECTION -->
    <section class="hero mt-4">

        <div class="row align-items-center g-5">

            <div class="col-lg-8">

                <span class="hero-label mb-3">
                    <i class="bi bi-stars me-1"></i>
                    EXPLORE · DISCOVER · CONNECT
                </span>

                <h1 class="mb-3">
                    Temukan Aplikasi <br>

                    <span style="color:#a5b4fc;">
                        Untuk Setiap Kebutuhan.
                    </span>
                </h1>

                <p class="mb-4"
                   style="color:#cbd5e1;max-width:550px;">

                    Jelajahi berbagai aplikasi mobile mulai dari
                    produktivitas, pendidikan, keuangan, hingga
                    gaya hidup dalam satu platform.

                </p>

                <a href="#katalog"
                   class="btn btn-light fw-bold px-4 py-3">

                    Jelajahi Katalog
                    <i class="bi bi-arrow-right ms-2"></i>

                </a>

            </div>

            <div class="col-lg-4 d-none d-lg-block">

                <div class="hero-phone">

                    <div class="phone-screen">

                        <div class="phone-camera"></div>

                        <div class="fw-bold small mb-3">
                            MobileHub
                        </div>

                        <div class="phone-app-grid">

                            @foreach([
                                ['list-check', '#4f46e5'],
                                ['wallet2', '#059669'],
                                ['mortarboard', '#2563eb'],
                                ['heart-pulse', '#e11d48'],
                                ['bicycle', '#ea580c'],
                                ['box-seam', '#0f766e'],
                                ['airplane', '#0284c7'],
                                ['people', '#9333ea'],
                                ['camera', '#d97706']
                            ] as $icon)

                                <div class="phone-app-icon"
                                     style="background:{{ $icon[1] }};">

                                    <i class="bi bi-{{ $icon[0] }}"></i>

                                </div>

                            @endforeach

                        </div>

                        <div class="text-center mt-4">

                            <div style="width:65px;height:4px;background:#94a3b8;border-radius:5px;margin:auto;"></div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- STATISTIK -->
    <section class="row g-3 my-4">

        <div class="col-md-4">

            <div class="stat-card">

                <div class="stat-icon">
                    <i class="bi bi-phone"></i>
                </div>

                <div>
                    <h3 class="fw-bold mb-0">
                        {{ $totalAplikasi }}
                    </h3>

                    <small class="text-secondary">
                        Aplikasi Tersedia
                    </small>
                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="stat-card">

                <div class="stat-icon">
                    <i class="bi bi-collection"></i>
                </div>

                <div>
                    <h3 class="fw-bold mb-0">
                        {{ $totalKategori }}
                    </h3>

                    <small class="text-secondary">
                        Kategori Aplikasi
                    </small>
                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="stat-card">

                <div class="stat-icon">
                    <i class="bi bi-code-slash"></i>
                </div>

                <div>
                    <h3 class="fw-bold mb-0">
                        {{ $totalDeveloper }}
                    </h3>

                    <small class="text-secondary">
                        Developer
                    </small>
                </div>

            </div>

        </div>

    </section>

    <!-- KATALOG APLIKASI -->
    <section id="katalog" class="py-4">

        <div class="mb-4">

            <div class="section-label mb-2">
                MOBILE APPLICATION CATALOG
            </div>

            <h2 class="fw-bold">
                Jelajahi Aplikasi
            </h2>

            <p class="text-secondary">
                Temukan aplikasi yang sesuai dengan kebutuhanmu.
            </p>

        </div>

        <!-- PENCARIAN DAN FILTER -->
        <div class="filter-box mb-4">

            <form action="{{ route('home') }}#katalog"
                  method="GET">

                <div class="row g-3">

                    <div class="col-lg-6">

                        <div class="input-group">

                            <span class="input-group-text bg-white">
                                <i class="bi bi-search"></i>
                            </span>

                            <input type="text"
                                   name="search"
                                   class="form-control"
                                   value="{{ $search }}"
                                   placeholder="Cari nama aplikasi atau developer..."
                                   aria-label="Cari aplikasi">

                        </div>

                    </div>

                    <div class="col-lg-3">

                        <select name="kategori"
                                class="form-select"
                                aria-label="Filter kategori">

                            <option value="">
                                Semua Kategori
                            </option>

                            @foreach($kategoriList as $itemKategori)

                                <option value="{{ $itemKategori }}"
                                    @selected($kategori == $itemKategori)>

                                    {{ $itemKategori }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="col-lg-3">

                        <div class="d-flex gap-2">

                            <button type="submit"
                                    class="btn btn-primary flex-grow-1">

                                <i class="bi bi-search me-1"></i>
                                Cari

                            </button>

                            <a href="{{ route('home') }}#katalog"
                               class="btn btn-outline-secondary">

                                Reset

                            </a>

                        </div>

                    </div>

                </div>

            </form>

        </div>

        <div class="text-secondary small mb-3">

            Menampilkan {{ $aplikasi->count() }}
            dari {{ $aplikasi->total() }} aplikasi.

        </div>

        <!-- CARD APLIKASI -->
        <div class="row g-4">

            @forelse($aplikasi as $item)

                <div class="col-sm-6 col-lg-4">

                    <div class="app-card">

                        <div class="d-flex align-items-center gap-3 mb-3">

                            @if($item->gambar)

                                <img src="{{ asset('storage/' . $item->gambar) }}"
                                     class="app-logo"
                                     alt="{{ $item->nama_aplikasi }}"
                                     loading="lazy">

                            @else

                                <div class="app-placeholder">
                                    <i class="bi bi-phone"></i>
                                </div>

                            @endif

                            <div class="overflow-hidden">

                                <h5 class="fw-bold mb-1">
                                    {{ $item->nama_aplikasi }}
                                </h5>

                                <small class="text-secondary">
                                    {{ $item->developer }}
                                </small>

                            </div>

                        </div>

                        <div class="d-flex justify-content-between
                                    align-items-center gap-2 mb-3">

                            <span class="category-badge">
                                {{ $item->kategori }}
                            </span>

                            <small class="text-secondary">
                                v{{ $item->versi }}
                            </small>

                        </div>

                        <p class="text-secondary small flex-grow-1">

                            {{ \Illuminate\Support\Str::limit($item->deskripsi, 110) }}

                        </p>

                        <a href="{{ route('aplikasi.show', $item->id_aplikasi) }}"
                           class="btn btn-soft w-100 mt-2">

                            Lihat Detail

                            <i class="bi bi-arrow-right ms-1"></i>

                        </a>

                    </div>

                </div>

            @empty

                <div class="col-12">

                    <div class="text-center bg-white rounded-4 border py-5">

                        <i class="bi bi-search display-5 text-secondary"></i>

                        <h5 class="fw-bold mt-3">
                            Aplikasi tidak ditemukan
                        </h5>

                        <p class="text-secondary">
                            Coba kata kunci atau kategori yang berbeda.
                        </p>

                        <a href="{{ route('home') }}#katalog"
                           class="btn btn-primary">

                            Lihat Semua Aplikasi

                        </a>

                    </div>

                </div>

            @endforelse

        </div>

        <!-- PAGINATION -->
        <div class="mt-4">

            {{ $aplikasi->fragment('katalog')->links('pagination::bootstrap-5') }}

        </div>

    </section>

    <!-- TENTANG MOBILEHUB -->
    <section id="tentang" class="py-4">

        <div class="about-box">

            <div class="row align-items-center g-4">

                <div class="col-md-8">

                    <div class="section-label mb-2">
                        ABOUT MOBILEHUB
                    </div>

                    <h2 class="fw-bold mb-3">
                        Tentang MobileHub
                    </h2>

                    <p class="text-secondary">
                        MobileHub merupakan sistem informasi katalog
                        aplikasi mobile berbasis Laravel yang dirancang
                        untuk menyajikan informasi aplikasi secara
                        terstruktur, informatif, dan mudah diakses.
                    </p>

                    <p class="text-secondary mb-0">
                        Website ini dikembangkan sebagai project
                        Ujian Akhir Semester mata kuliah Rekayasa Web
                        Program Studi Sistem Informasi,
                        Universitas Pamulang.
                        Seluruh aplikasi dalam katalog merupakan
                        data demonstrasi.
                    </p>

                </div>

                <div class="col-md-4 text-center">

                    <i class="bi bi-phone"
                       style="font-size:100px;color:#4f46e5;"></i>

                </div>

            </div>

        </div>

    </section>

</div>

@endsection

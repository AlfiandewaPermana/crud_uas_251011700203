@extends('layouts.public')

@section('title', 'Beranda')

@push('styles')
<style>
    .hero {
        background: linear-gradient(120deg, #0f172a, #312e81, #4f46e5);
        border-radius: 25px;
        padding: 65px 45px;
        color: white;
        overflow: hidden;
    }

    .hero h1 {
        font-size: clamp(30px, 4vw, 48px);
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
        height: 14px;
        border-radius: 20px;
        background: #0f172a;
        margin: -10px auto 15px;
    }

    .phone-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
    }

    .phone-icon {
        aspect-ratio: 1;
        border-radius: 12px;
        display: grid;
        place-items: center;
        color: white;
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

    .feature-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 28px;
        height: 100%;
        text-align: center;
    }

    .feature-icon {
        width: 65px;
        height: 65px;
        border-radius: 18px;
        background: #eef2ff;
        color: #4f46e5;
        display: grid;
        place-items: center;
        font-size: 28px;
        margin: 0 auto 20px;
    }

    .cta-box {
        background: #eef2ff;
        border-radius: 22px;
        padding: 45px 25px;
        text-align: center;
    }

    @media(max-width:767px) {
        .hero {
            padding: 35px 25px;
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

                <div class="d-flex flex-wrap gap-3">

                    <a href="{{ route('katalog') }}"
                       class="btn btn-light fw-bold px-4 py-3">

                        Jelajahi Katalog
                        <i class="bi bi-arrow-right ms-2"></i>

                    </a>

                    <a href="{{ route('tentang') }}"
                       class="btn btn-outline-light px-4 py-3">

                        Tentang Kami

                    </a>

                </div>

            </div>

            <!-- ILUSTRASI SMARTPHONE -->
            <div class="col-lg-4 d-none d-lg-block">

                <div class="hero-phone">

                    <div class="phone-screen">

                        <div class="phone-camera"></div>

                        <div class="fw-bold small mb-3">
                            MobileHub
                        </div>

                        <div class="phone-grid">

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

                                <div class="phone-icon"
                                     style="background:{{ $icon[1] }};">

                                    <i class="bi bi-{{ $icon[0] }}"></i>

                                </div>

                            @endforeach

                        </div>

                        <div class="mt-4"
                             style="width:65px;height:4px;background:#94a3b8;border-radius:5px;margin:auto;">
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- STATISTIK -->
    <section class="row g-3 my-4">

        @foreach([
            ['Aplikasi Tersedia', $totalAplikasi, 'phone'],
            ['Kategori Aplikasi', $totalKategori, 'collection'],
            ['Developer', $totalDeveloper, 'code-slash']
        ] as $stat)

            <div class="col-md-4">

                <div class="stat-card">

                    <div class="stat-icon">

                        <i class="bi bi-{{ $stat[2] }}"></i>

                    </div>

                    <div>

                        <h3 class="fw-bold mb-0">
                            {{ $stat[1] }}
                        </h3>

                        <small class="text-secondary">
                            {{ $stat[0] }}
                        </small>

                    </div>

                </div>

            </div>

        @endforeach

    </section>

    <!-- APLIKASI TERBARU -->
    <section class="py-4">

        <div class="d-flex flex-wrap justify-content-between
                    align-items-center gap-3 mb-4">

            <div>

                <div class="section-label mb-2">
                    NEW APPLICATIONS
                </div>

                <h2 class="fw-bold mb-1">
                    Aplikasi Terbaru
                </h2>

                <p class="text-secondary mb-0">
                    Temukan aplikasi yang baru ditambahkan.
                </p>

            </div>

            <a href="{{ route('katalog') }}"
               class="btn btn-soft">

                Lihat Semua Aplikasi
                <i class="bi bi-arrow-right ms-1"></i>

            </a>

        </div>

        <div class="row g-4">

            @forelse($aplikasiTerbaru as $item)

                <div class="col-md-4">

                    <div class="app-card">

                        <div class="d-flex align-items-center gap-3 mb-3">

                            @if($item->gambar)

                                <img src="{{ route('aplikasi.gambar', $item->id_aplikasi, false) }}"
                                     class="app-logo"
                                     alt="{{ $item->nama_aplikasi }}">

                            @else

                                <div class="app-placeholder">
                                    <i class="bi bi-phone"></i>
                                </div>

                            @endif

                            <div>

                                <h5 class="fw-bold mb-1">
                                    {{ $item->nama_aplikasi }}
                                </h5>

                                <small class="text-secondary">
                                    {{ $item->developer }}
                                </small>

                            </div>

                        </div>

                        <div class="d-flex justify-content-between
                                    align-items-center mb-3">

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
                           class="btn btn-soft w-100">

                            Lihat Detail
                            <i class="bi bi-arrow-right ms-1"></i>

                        </a>

                    </div>

                </div>

            @empty

                <div class="col-12">

                    <div class="text-center border bg-white rounded-4 py-5">

                        <i class="bi bi-inbox display-5 text-secondary"></i>

                        <p class="text-secondary mt-3 mb-0">
                            Belum ada aplikasi tersedia.
                        </p>

                    </div>

                </div>

            @endforelse

        </div>

    </section>

    <!-- KEUNGGULAN MOBILEHUB -->
    <section class="py-5">

        <div class="text-center mb-4">

            <div class="section-label mb-2">
                WHY MOBILEHUB
            </div>

            <h2 class="fw-bold">
                Mengapa MobileHub?
            </h2>

            <p class="text-secondary">
                Temukan informasi aplikasi dengan lebih mudah.
            </p>

        </div>

        <div class="row g-4">

            @foreach([
                [
                    'search',
                    'Pencarian Mudah',
                    'Temukan aplikasi berdasarkan nama, developer, dan kategori dengan praktis.'
                ],
                [
                    'collection',
                    'Beragam Kategori',
                    'Jelajahi berbagai kategori aplikasi sesuai kebutuhan dan aktivitas sehari-hari.'
                ],
                [
                    'phone',
                    'Akses Responsif',
                    'Nikmati tampilan website yang nyaman melalui komputer, tablet, maupun smartphone.'
                ]
            ] as $feature)

                <div class="col-md-4">

                    <div class="feature-card">

                        <div class="feature-icon">

                            <i class="bi bi-{{ $feature[0] }}"></i>

                        </div>

                        <h5 class="fw-bold mb-3">
                            {{ $feature[1] }}
                        </h5>

                        <p class="text-secondary small mb-0">
                            {{ $feature[2] }}
                        </p>

                    </div>

                </div>

            @endforeach

        </div>

    </section>

    <!-- CALL TO ACTION -->
    <section class="cta-box mb-4">

        <i class="bi bi-grid-3x3-gap-fill"
           style="font-size:38px;color:#4f46e5;"></i>

        <h2 class="fw-bold mt-3">
            Siap Menjelajahi Aplikasi?
        </h2>

        <p class="text-secondary mb-4">
            Temukan berbagai aplikasi menarik dalam katalog MobileHub.
        </p>

        <a href="{{ route('katalog') }}"
           class="btn btn-primary px-4 py-3">

            Jelajahi Sekarang
            <i class="bi bi-arrow-right ms-2"></i>

        </a>

    </section>

</div>

@endsection

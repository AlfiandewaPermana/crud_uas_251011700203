@extends('layouts.public')

@section('title', 'Katalog Aplikasi')

@push('styles')
<style>
    .catalog-banner {
        background: linear-gradient(120deg, #0f172a, #312e81, #4f46e5);
        border-radius: 22px;
        padding: 45px;
        color: white;
        position: relative;
        overflow: hidden;
    }

    .catalog-banner::after {
        content: "";
        position: absolute;
        width: 250px;
        height: 250px;
        border: 35px solid rgba(255,255,255,.07);
        border-radius: 50%;
        right: -35px;
        top: -70px;
        pointer-events: none;
    }

    .banner-label {
        background: rgba(255,255,255,.12);
        color: #c7d2fe;
        border-radius: 20px;
        padding: 7px 14px;
        font-size: 11px;
        letter-spacing: 1px;
        display: inline-block;
    }

    .filter-box {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 24px;
    }

    .filter-label {
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .category-link {
        display: inline-block;
        padding: 9px 16px;
        border-radius: 30px;
        border: 1px solid #e2e8f0;
        background: white;
        color: #475569;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        transition: .2s;
    }

    .category-link:hover {
        color: #4f46e5;
        border-color: #818cf8;
        background: #eef2ff;
    }

    .category-link.active {
        background: #4f46e5;
        border-color: #4f46e5;
        color: white;
    }

    .version-badge {
        background: #f1f5f9;
        color: #64748b;
        font-size: 11px;
        padding: 6px 10px;
        border-radius: 6px;
        font-weight: 600;
    }

    .app-card h5 {
        overflow-wrap: anywhere;
    }

    .empty-state {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 60px 25px;
        text-align: center;
    }

    .empty-icon {
        width: 90px;
        height: 90px;
        display: grid;
        place-items: center;
        border-radius: 25px;
        background: #eef2ff;
        color: #4f46e5;
        font-size: 38px;
        margin: 0 auto 20px;
    }

    @media(max-width:767px) {
        .catalog-banner {
            padding: 30px 25px;
        }

        .filter-box {
            padding: 18px;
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

                Katalog Aplikasi

            </li>

        </ol>

    </nav>

    <!-- BANNER KATALOG -->
    <section class="catalog-banner mb-4">

        <span class="banner-label mb-3">

            <i class="bi bi-grid-3x3-gap me-1"></i>
            APPLICATION DIRECTORY

        </span>

        <h1 class="fw-bold mb-3">
            Katalog Aplikasi Mobile
        </h1>

        <p class="mb-0" style="color:#e0e7ff;">

            Temukan berbagai aplikasi mobile yang sesuai
            dengan kebutuhan dan aktivitas sehari-hari.

        </p>

    </section>

    <!-- PENCARIAN DAN FILTER -->
    <section class="filter-box mb-4">

        <form action="{{ route('katalog') }}"
              method="GET">

            <div class="row g-3 align-items-end">

                <!-- PENCARIAN -->
                <div class="col-lg-6">

                    <label for="search" class="filter-label">
                        Cari Aplikasi
                    </label>

                    <div class="input-group">

                        <span class="input-group-text bg-white">

                            <i class="bi bi-search text-secondary"></i>

                        </span>

                        <input type="text"
                               name="search"
                               id="search"
                               class="form-control"
                               value="{{ $search }}"
                               placeholder="Cari nama aplikasi atau developer...">

                    </div>

                </div>

                <!-- FILTER KATEGORI -->
                <div class="col-lg-3">

                    <label for="kategori" class="filter-label">
                        Kategori
                    </label>

                    <select name="kategori"
                            id="kategori"
                            class="form-select">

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

                <!-- TOMBOL CARI -->
                <div class="col-lg-3">

                    <div class="d-flex gap-2">

                        <button type="submit"
                                class="btn btn-primary flex-grow-1 py-2">

                            <i class="bi bi-search me-1"></i>
                            Cari

                        </button>

                        <a href="{{ route('katalog') }}"
                           class="btn btn-outline-secondary py-2">

                            <i class="bi bi-arrow-clockwise"></i>
                            Reset

                        </a>

                    </div>

                </div>

            </div>

        </form>

    </section>

    <!-- QUICK FILTER KATEGORI -->
    <section class="mb-4">

        <div class="d-flex flex-wrap gap-2">

            <a href="{{ route('katalog', ['search' => $search]) }}"
               class="category-link {{ $kategori == '' ? 'active' : '' }}">

                <i class="bi bi-grid me-1"></i>
                Semua

            </a>

            @foreach($kategoriList as $itemKategori)

                <a href="{{ route('katalog', [
                    'kategori' => $itemKategori,
                    'search' => $search
                ]) }}"
                   class="category-link {{ $kategori == $itemKategori ? 'active' : '' }}">

                    {{ $itemKategori }}

                </a>

            @endforeach

        </div>

    </section>

    <!-- INFORMASI HASIL -->
    <div class="d-flex flex-wrap justify-content-between
                align-items-center gap-2 mb-4">

        <div>

            <h4 class="fw-bold mb-1">

                @if($kategori)
                    Aplikasi {{ $kategori }}
                @else
                    Semua Aplikasi
                @endif

            </h4>

            <small class="text-secondary">

                Menampilkan {{ $aplikasi->firstItem() ?? 0 }}
                sampai {{ $aplikasi->lastItem() ?? 0 }}
                dari {{ $aplikasi->total() }} aplikasi.

            </small>

        </div>

        @if($search)

            <div class="small text-secondary">

                Hasil pencarian:
                <strong>"{{ $search }}"</strong>

            </div>

        @endif

    </div>

    <!-- DAFTAR CARD APLIKASI -->
    <div class="row g-4">

        @forelse($aplikasi as $item)

            <div class="col-sm-6 col-lg-4">

                <div class="app-card">

                    <!-- LOGO DAN NAMA -->
                    <div class="d-flex align-items-center gap-3 mb-3">

                        @if($item->gambar)

                            <img src="{{ route('aplikasi.gambar', $item->id_aplikasi, false) }}"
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

                    <!-- KATEGORI DAN VERSI -->
                    <div class="d-flex justify-content-between
                                align-items-center gap-2 mb-3">

                        <span class="category-badge">

                            {{ $item->kategori }}

                        </span>

                        <span class="version-badge">

                            v{{ $item->versi }}

                        </span>

                    </div>

                    <!-- DESKRIPSI -->
                    <p class="text-secondary small lh-lg flex-grow-1">

                        {{ \Illuminate\Support\Str::limit(
                            $item->deskripsi, 120
                        ) }}

                    </p>

                    <hr class="mt-0">

                    <!-- TOMBOL DETAIL -->
                    <a href="{{ route('aplikasi.show', $item->id_aplikasi) }}"
                       class="btn btn-soft w-100 py-2">

                        Lihat Detail

                        <i class="bi bi-arrow-right ms-1"></i>

                    </a>

                </div>

            </div>

        @empty

            <div class="col-12">

                <div class="empty-state">

                    <div class="empty-icon">

                        <i class="bi bi-search"></i>

                    </div>

                    <h4 class="fw-bold">

                        Aplikasi Tidak Ditemukan

                    </h4>

                    <p class="text-secondary mb-4">

                        Coba gunakan kata kunci atau kategori lain
                        untuk menemukan aplikasi yang kamu cari.

                    </p>

                    <a href="{{ route('katalog') }}"
                       class="btn btn-primary px-4">

                        <i class="bi bi-arrow-clockwise me-1"></i>
                        Tampilkan Semua Aplikasi

                    </a>

                </div>

            </div>

        @endforelse

    </div>

    <!-- PAGINATION -->
    @if($aplikasi->hasPages())

        <div class="mt-5">

            {{ $aplikasi->links('pagination::bootstrap-5') }}

        </div>

    @endif

    <!-- INFORMASI KATALOG -->
    <div class="rounded-4 border bg-white p-4 mt-5">

        <div class="d-flex align-items-center gap-3">

            <div class="app-placeholder">

                <i class="bi bi-info-circle"></i>

            </div>

            <div>

                <h6 class="fw-bold mb-1">

                    Tentang Katalog MobileHub

                </h6>

                <p class="text-secondary small mb-0">

                    Seluruh aplikasi yang ditampilkan merupakan
                    data demonstrasi untuk project UAS Rekayasa Web.
                    Informasi aplikasi dikelola melalui sistem
                    administrator MobileHub.

                </p>

            </div>

        </div>

    </div>

</div>

@endsection

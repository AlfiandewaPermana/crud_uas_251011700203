
@extends('layouts.public')

@section('title', $aplikasi->nama_aplikasi)

@push('styles')
<style>
    .detail-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 22px;
        overflow: hidden;
    }

    .detail-header {
        background: linear-gradient(120deg, #0f172a, #312e81);
        color: white;
        padding: 40px;
    }

    .detail-logo {
        width: 135px;
        height: 135px;
        border-radius: 28px;
        object-fit: cover;
        background: #eef2ff;
        border: 3px solid rgba(255,255,255,.2);
    }

    .detail-content {
        padding: 35px;
    }

    .info-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        padding: 20px;
        border-radius: 13px;
        height: 100%;
    }

    .info-label {
        font-size: 12px;
        color: #64748b;
        margin-bottom: 7px;
    }

    .info-value {
        font-weight: 700;
    }

    @media(max-width:767px) {
        .detail-header,
        .detail-content {
            padding: 25px;
        }

        .detail-logo {
            width: 100px;
            height: 100px;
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

            <li class="breadcrumb-item">

                <a href="{{ route('katalog') }}"
                   class="text-decoration-none">

                    Katalog

                </a>

            </li>

            <li class="breadcrumb-item active">
                {{ $aplikasi->nama_aplikasi }}
            </li>

        </ol>

    </nav>

    <!-- TOMBOL KEMBALI -->
    <a href="{{ route('katalog') }}"
       class="btn btn-outline-secondary mb-4">

        <i class="bi bi-arrow-left me-1"></i>
        Kembali ke Katalog

    </a>

    <!-- DETAIL APLIKASI -->
    <div class="detail-card">

        <div class="detail-header">

            <div class="d-flex flex-wrap align-items-center gap-4">

                @if($aplikasi->gambar)

                    <img src="{{ route('aplikasi.gambar', $aplikasi->id_aplikasi, false) }}"
                         class="detail-logo"
                         alt="{{ $aplikasi->nama_aplikasi }}">

                @else

                    <div class="app-placeholder">
                        <i class="bi bi-phone"></i>
                    </div>

                @endif

                <div>

                    <span class="category-badge">
                        {{ $aplikasi->kategori }}
                    </span>

                    <h1 class="fw-bold mt-3 mb-2">
                        {{ $aplikasi->nama_aplikasi }}
                    </h1>

                    <p class="mb-0"
                       style="color:#cbd5e1;">

                        <i class="bi bi-code-slash me-1"></i>

                        {{ $aplikasi->developer }}

                    </p>

                </div>

            </div>

        </div>

        <div class="detail-content">

            <!-- INFORMASI -->
            <div class="row g-3 mb-4">

                <div class="col-6 col-lg-3">

                    <div class="info-box">

                        <div class="info-label">
                            <i class="bi bi-hash me-1"></i>
                            ID Aplikasi
                        </div>

                        <div class="info-value">
                            #{{ $aplikasi->id_aplikasi }}
                        </div>

                    </div>

                </div>

                <div class="col-6 col-lg-3">

                    <div class="info-box">

                        <div class="info-label">
                            <i class="bi bi-code-square me-1"></i>
                            Versi
                        </div>

                        <div class="info-value">
                            {{ $aplikasi->versi }}
                        </div>

                    </div>

                </div>

                <div class="col-6 col-lg-3">

                    <div class="info-box">

                        <div class="info-label">
                            <i class="bi bi-grid me-1"></i>
                            Kategori
                        </div>

                        <div class="info-value">
                            {{ $aplikasi->kategori }}
                        </div>

                    </div>

                </div>

                <div class="col-6 col-lg-3">

                    <div class="info-box">

                        <div class="info-label">
                            <i class="bi bi-calendar-check me-1"></i>
                            Diperbarui
                        </div>

                        <div class="info-value">

                            {{ $aplikasi->updated_at
                                ? $aplikasi->updated_at->format('d/m/Y')
                                : '-' }}

                        </div>

                    </div>

                </div>

            </div>

            <!-- DESKRIPSI -->
            <h4 class="fw-bold mb-3">
                Tentang Aplikasi
            </h4>

            <p class="text-secondary lh-lg"
               style="white-space:pre-line;">{{ $aplikasi->deskripsi }}</p>

            <hr class="my-4">

            <h5 class="fw-bold mb-3">
                Informasi Developer
            </h5>

            <div class="d-flex align-items-center gap-3">

                <div class="app-placeholder">
                    <i class="bi bi-building"></i>
                </div>

                <div>

                    <div class="fw-bold">
                        {{ $aplikasi->developer }}
                    </div>

                    <small class="text-secondary">
                        Pengembang aplikasi mobile
                    </small>

                </div>

            </div>

        </div>

    </div>

    <!-- APLIKASI LAINNYA -->
    <section class="mt-5">

        <div class="d-flex flex-wrap justify-content-between
                    align-items-center gap-3 mb-4">

            <div>

                <div class="section-label mb-2">
                    DISCOVER MORE
                </div>

                <h3 class="fw-bold">
                    Aplikasi Lainnya
                </h3>

            </div>

            <a href="{{ route('katalog') }}"
               class="btn btn-soft">

                Lihat Semua
                <i class="bi bi-arrow-right ms-1"></i>

            </a>

        </div>

        <div class="row g-4">

            @forelse($aplikasiLain as $item)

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

                        <p class="text-secondary small flex-grow-1">

                            {{ \Illuminate\Support\Str::limit($item->deskripsi, 90) }}

                        </p>

                        <a href="{{ route('aplikasi.show', $item->id_aplikasi) }}"
                           class="btn btn-soft w-100">

                            Lihat Detail
                            <i class="bi bi-arrow-right ms-1"></i>

                        </a>

                    </div>

                </div>

            @empty

                <p class="text-secondary">
                    Belum ada aplikasi lainnya.
                </p>

            @endforelse

        </div>

    </section>

</div>

@endsection

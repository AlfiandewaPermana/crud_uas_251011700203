@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@push('styles')
<style>
    .welcome-banner {
        background: linear-gradient(120deg, #0f172a, #312e81, #4f46e5);
        border-radius: 18px;
        padding: 32px;
        color: white;
        position: relative;
        overflow: hidden;
    }

    .welcome-banner::after {
        content: "";
        position: absolute;
        width: 240px;
        height: 240px;
        border: 35px solid rgba(255,255,255,.07);
        border-radius: 50%;
        right: -35px;
        top: -65px;
        pointer-events: none;
    }

    .stat-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 24px;
        height: 100%;
    }

    .stat-icon {
        width: 52px;
        height: 52px;
        border-radius: 13px;
        display: grid;
        place-items: center;
        font-size: 24px;
    }

    .stat-number {
        font-size: 32px;
        font-weight: 800;
        margin: 12px 0 0;
    }

    .icon-indigo {
        background: #e0e7ff;
        color: #4f46e5;
    }

    .icon-green {
        background: #dcfce7;
        color: #16a34a;
    }

    .icon-blue {
        background: #e0f2fe;
        color: #0284c7;
    }

    .app-image {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        object-fit: cover;
        background: #e0e7ff;
    }

    .app-placeholder {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        background: #e0e7ff;
        color: #4f46e5;
        display: grid;
        place-items: center;
        font-size: 21px;
    }

    .category-badge {
        background: #eef2ff;
        color: #4f46e5;
        padding: 7px 11px;
        border-radius: 7px;
        display: inline-block;
        font-size: 12px;
        font-weight: 600;
    }
</style>
@endpush

@section('content')

<!-- Welcome Banner -->
<div class="welcome-banner mb-4">

    <div class="small mb-2" style="color: #c7d2fe;">
        <i class="bi bi-stars me-1"></i>
        MOBILE APPLICATION MANAGEMENT SYSTEM
    </div>

    <h3 class="fw-bold mb-2">
        Selamat datang, Alfian!
    </h3>

    <p class="mb-3" style="color: #e0e7ff;">
        Kelola katalog aplikasi mobile dengan mudah, praktis,
        dan terorganisir dalam satu platform.
    </p>

    <div class="small" style="color: #c7d2fe;">
        <i class="bi bi-mortarboard me-2"></i>
        UAS Rekayasa Web | Universitas Pamulang
    </div>

</div>

<!-- Statistik -->
<div class="row g-4 mb-4">

    <div class="col-md-4">

        <div class="stat-card">

            <div class="d-flex justify-content-between align-items-center">

                <span class="text-secondary fw-semibold">
                    Total Aplikasi
                </span>

                <div class="stat-icon icon-indigo">
                    <i class="bi bi-phone"></i>
                </div>

            </div>

            <div class="stat-number">
                {{ $totalAplikasi }}
            </div>

            <small class="text-secondary">
                Aplikasi terdaftar
            </small>

        </div>

    </div>

    <div class="col-md-4">

        <div class="stat-card">

            <div class="d-flex justify-content-between align-items-center">

                <span class="text-secondary fw-semibold">
                    Total Kategori
                </span>

                <div class="stat-icon icon-blue">
                    <i class="bi bi-collection"></i>
                </div>

            </div>

            <div class="stat-number">
                {{ $totalKategori }}
            </div>

            <small class="text-secondary">
                Kategori aplikasi
            </small>

        </div>

    </div>

    <div class="col-md-4">

        <div class="stat-card">

            <div class="d-flex justify-content-between align-items-center">

                <span class="text-secondary fw-semibold">
                    Total Developer
                </span>

                <div class="stat-icon icon-green">
                    <i class="bi bi-code-slash"></i>
                </div>

            </div>

            <div class="stat-number">
                {{ $totalDeveloper }}
            </div>

            <small class="text-secondary">
                Pengembang aplikasi
            </small>

        </div>

    </div>

</div>

<!-- Aplikasi Terbaru -->
<div class="content-card mb-4">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

        <div>
            <h5 class="fw-bold mb-1">Aplikasi Terbaru</h5>

            <small class="text-secondary">
                Daftar aplikasi yang terakhir ditambahkan.
            </small>
        </div>

        <a href="{{ route('admin.aplikasi.create') }}"
           class="btn btn-primary">

            <i class="bi bi-plus-lg me-1"></i>
            Tambah Aplikasi

        </a>

    </div>

    <div class="table-responsive">

        <table class="table align-middle">

            <thead>
                <tr>
                    <th>Nama Aplikasi</th>
                    <th>Developer</th>
                    <th>Kategori</th>
                    <th>Versi</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($aplikasiTerbaru as $item)

                    <tr>

                        <td>
                            <div class="d-flex align-items-center gap-3">

                                @if($item->gambar)

                                    <img src="{{ route('aplikasi.gambar', $item->id_aplikasi, false) }}"
                                         class="app-image"
                                         alt="{{ $item->nama_aplikasi }}">

                                @else

                                    <div class="app-placeholder">
                                        <i class="bi bi-phone"></i>
                                    </div>

                                @endif

                                <span class="fw-bold">
                                    {{ $item->nama_aplikasi }}
                                </span>

                            </div>
                        </td>

                        <td>{{ $item->developer }}</td>

                        <td>
                            <span class="category-badge">
                                {{ $item->kategori }}
                            </span>
                        </td>

                        <td>{{ $item->versi }}</td>

                        <td>
                            <a href="{{ route('admin.aplikasi.edit', $item->id_aplikasi) }}"
                               class="btn btn-sm btn-outline-primary">

                                <i class="bi bi-pencil-square"></i>
                                Edit

                            </a>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="text-center py-5">

                            <i class="bi bi-inbox fs-1 text-secondary"></i>

                            <h6 class="fw-bold mt-3">
                                Belum ada aplikasi
                            </h6>

                            <p class="text-secondary mb-0">
                                Silakan tambahkan data aplikasi pertama.
                            </p>

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="text-end mt-3">

        <a href="{{ route('admin.aplikasi.index') }}"
           class="text-decoration-none fw-semibold"
           style="color: #4f46e5;">

            Lihat Semua Aplikasi
            <i class="bi bi-arrow-right ms-1"></i>

        </a>

    </div>

</div>

<!-- Footer -->
<div class="text-center text-secondary small">

    MobileHub &copy; 2026
    <br>
    Alfian Dewa Permana | 251011700203 | CS03SIFE002

</div>

@endsection

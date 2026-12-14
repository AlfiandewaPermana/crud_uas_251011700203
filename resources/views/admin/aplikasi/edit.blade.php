@extends('layouts.admin')

@section('title', 'Edit Aplikasi')
@section('page-title', 'Edit Aplikasi')

@push('styles')
<style>
    .upload-area {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 30px 20px;
        text-align: center;
    }

    .image-preview {
        width: 150px;
        height: 150px;
        object-fit: cover;
        border-radius: 24px;
        border: 1px solid #e2e8f0;
        margin-bottom: 15px;
    }

    .upload-icon {
        width: 85px;
        height: 85px;
        background: #e0e7ff;
        color: #4f46e5;
        border-radius: 22px;
        display: grid;
        place-items: center;
        font-size: 38px;
        margin: 0 auto 15px;
    }

    .form-label {
        font-weight: 600;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .required {
        color: #dc2626;
    }

    .form-section-title {
        font-size: 16px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 20px;
    }

    .id-badge {
        background: #eef2ff;
        color: #4f46e5;
        padding: 7px 12px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 12px;
    }
</style>
@endpush

@section('content')

<!-- Breadcrumb -->
<nav aria-label="breadcrumb">
    <ol class="breadcrumb small">

        <li class="breadcrumb-item">
            <a href="{{ route('admin.dashboard') }}"
               class="text-decoration-none">
                Dashboard
            </a>
        </li>

        <li class="breadcrumb-item">
            <a href="{{ route('admin.aplikasi.index') }}"
               class="text-decoration-none">
                Data Aplikasi
            </a>
        </li>

        <li class="breadcrumb-item active">
            Edit Aplikasi
        </li>

    </ol>
</nav>

<!-- Judul Halaman -->
<div class="d-flex flex-wrap justify-content-between
            align-items-center gap-3 mb-4">

    <div>

        <h4 class="fw-bold mb-1">
            Edit Aplikasi Mobile
        </h4>

        <p class="text-secondary mb-0">
            Perbarui informasi aplikasi {{ $aplikasi->nama_aplikasi }}.
        </p>

    </div>

    <a href="{{ route('admin.aplikasi.index') }}"
       class="btn btn-outline-secondary">

        <i class="bi bi-arrow-left me-1"></i>
        Kembali

    </a>

</div>

<!-- Pesan Validasi -->
@if($errors->any())

    <div class="alert alert-danger">

        <div class="fw-bold mb-2">
            <i class="bi bi-exclamation-circle me-1"></i>
            Data belum berhasil diperbarui.
        </div>

        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>

    </div>

@endif

<!-- Form Edit -->
<form action="{{ route('admin.aplikasi.update', $aplikasi->id_aplikasi) }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf
    @method('PUT')

    <div class="row g-4">

        <!-- Bagian Gambar -->
        <div class="col-lg-4">

            <div class="content-card">

                <div class="form-section-title">
                    <i class="bi bi-image me-2 text-primary"></i>
                    Gambar Aplikasi
                </div>

                <div class="upload-area mb-3">

                    <div id="uploadPlaceholder"
                         class="upload-icon {{ $aplikasi->gambar ? 'd-none' : '' }}">

                        <i class="bi bi-cloud-arrow-up"></i>

                    </div>

                    <img id="imagePreview"
                         @if($aplikasi->gambar)
                             src="{{ route('aplikasi.gambar', $aplikasi->id_aplikasi, false) }}"
                         @endif
                         class="image-preview {{ !$aplikasi->gambar ? 'd-none' : '' }}"
                         alt="{{ $aplikasi->nama_aplikasi }}">

                    <h6 class="fw-bold" id="imageStatus">
                        Gambar Saat Ini
                    </h6>

                    <p class="text-secondary small mb-0">
                        Upload gambar baru jika ingin menggantinya.
                    </p>

                </div>

                <label for="gambar" class="form-label">
                    Ganti Gambar
                </label>

                <input type="file"
                       name="gambar"
                       id="gambar"
                       class="form-control @error('gambar') is-invalid @enderror"
                       accept=".jpg,.jpeg,.png,.webp">

                @error('gambar')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

                <div class="form-text mt-2">
                    Format JPG, JPEG, PNG, WEBP.
                    Maksimal 2 MB.
                </div>

                <hr>

                <div class="alert alert-light border small mb-0">

                    <i class="bi bi-info-circle me-1 text-primary"></i>

                    Kosongkan pilihan gambar apabila ingin tetap
                    menggunakan gambar sebelumnya.

                </div>

            </div>

        </div>

        <!-- Informasi Aplikasi -->
        <div class="col-lg-8">

            <div class="content-card">

                <div class="d-flex flex-wrap justify-content-between
                            align-items-center gap-2 mb-4">

                    <div class="fw-bold fs-6">
                        <i class="bi bi-phone me-2 text-primary"></i>
                        Informasi Aplikasi
                    </div>

                    <span class="id-badge">
                        ID: #{{ $aplikasi->id_aplikasi }}
                    </span>

                </div>

                <div class="row g-3">

                    <!-- Nama Aplikasi -->
                    <div class="col-md-6">

                        <label for="nama_aplikasi"
                               class="form-label">

                            Nama Aplikasi
                            <span class="required">*</span>

                        </label>

                        <input type="text"
                               name="nama_aplikasi"
                               id="nama_aplikasi"
                               class="form-control @error('nama_aplikasi') is-invalid @enderror"
                               value="{{ old('nama_aplikasi', $aplikasi->nama_aplikasi) }}"
                               maxlength="100"
                               required>

                        @error('nama_aplikasi')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <!-- Developer -->
                    <div class="col-md-6">

                        <label for="developer"
                               class="form-label">

                            Developer
                            <span class="required">*</span>

                        </label>

                        <input type="text"
                               name="developer"
                               id="developer"
                               class="form-control @error('developer') is-invalid @enderror"
                               value="{{ old('developer', $aplikasi->developer) }}"
                               maxlength="100"
                               required>

                        @error('developer')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <!-- Versi -->
                    <div class="col-md-6">

                        <label for="versi"
                               class="form-label">

                            Versi Aplikasi
                            <span class="required">*</span>

                        </label>

                        <input type="text"
                               name="versi"
                               id="versi"
                               class="form-control @error('versi') is-invalid @enderror"
                               value="{{ old('versi', $aplikasi->versi) }}"
                               maxlength="50"
                               required>

                        @error('versi')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <!-- Kategori -->
                    <div class="col-md-6">

                        <label for="kategori"
                               class="form-label">

                            Kategori
                            <span class="required">*</span>

                        </label>

                        @php
                            $kategoriList = [
                                'Produktivitas',
                                'Keuangan',
                                'Pendidikan',
                                'Kesehatan',
                                'Otomotif',
                                'Bisnis',
                                'Travel',
                                'Keluarga',
                                'Kuliner',
                                'Hobi',
                                'Hiburan',
                                'Lainnya'
                            ];

                            $kategoriAktif = old('kategori', $aplikasi->kategori);

                            if ($kategoriAktif && !in_array($kategoriAktif, $kategoriList)) {
                                $kategoriList[] = $kategoriAktif;
                            }
                        @endphp

                        <select name="kategori"
                                id="kategori"
                                class="form-select @error('kategori') is-invalid @enderror"
                                required>

                            <option value="">
                                -- Pilih Kategori --
                            </option>

                            @foreach($kategoriList as $kategori)

                                <option value="{{ $kategori }}"
                                    @selected($kategoriAktif == $kategori)>

                                    {{ $kategori }}

                                </option>

                            @endforeach

                        </select>

                        @error('kategori')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <!-- Deskripsi -->
                    <div class="col-12">

                        <label for="deskripsi"
                               class="form-label">

                            Deskripsi Aplikasi
                            <span class="required">*</span>

                        </label>

                        <textarea name="deskripsi"
                                  id="deskripsi"
                                  class="form-control @error('deskripsi') is-invalid @enderror"
                                  rows="6"
                                  required>{{ old('deskripsi', $aplikasi->deskripsi) }}</textarea>

                        @error('deskripsi')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                </div>

                <hr class="my-4">

                <!-- Tombol Aksi -->
                <div class="d-flex flex-wrap justify-content-end gap-2">

                    <a href="{{ route('admin.aplikasi.index') }}"
                       class="btn btn-outline-secondary px-4">

                        Batal

                    </a>

                    <button type="submit"
                            class="btn btn-primary px-4">

                        <i class="bi bi-floppy me-2"></i>
                        Simpan Perubahan

                    </button>

                </div>

            </div>

            <!-- Informasi Waktu -->
            <div class="content-card mt-4">

                <div class="row g-3">

                    <div class="col-md-6">

                        <small class="text-secondary">
                            <i class="bi bi-calendar-plus me-1"></i>
                            Tanggal Ditambahkan
                        </small>

                        <div class="fw-semibold mt-1">
                            {{ $aplikasi->created_at
                                ? $aplikasi->created_at->format('d/m/Y H:i')
                                : '-' }}
                        </div>

                    </div>

                    <div class="col-md-6">

                        <small class="text-secondary">
                            <i class="bi bi-clock-history me-1"></i>
                            Terakhir Diperbarui
                        </small>

                        <div class="fw-semibold mt-1">
                            {{ $aplikasi->updated_at
                                ? $aplikasi->updated_at->format('d/m/Y H:i')
                                : '-' }}
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</form>

<div class="text-center text-secondary small mt-4">

    MobileHub &copy; 2026
    <br>
    Alfian Dewa Permana | 251011700203 | CS03SIFE002

</div>

@endsection

@push('scripts')
<script>
    const gambar = document.getElementById('gambar');
    const preview = document.getElementById('imagePreview');
    const placeholder = document.getElementById('uploadPlaceholder');
    const imageStatus = document.getElementById('imageStatus');

    const gambarLama = preview.getAttribute('src');

    function resetPreview() {

        if (gambarLama) {
            preview.src = gambarLama;
            preview.classList.remove('d-none');
            placeholder.classList.add('d-none');
        } else {
            preview.removeAttribute('src');
            preview.classList.add('d-none');
            placeholder.classList.remove('d-none');
        }

        imageStatus.textContent = 'Gambar Saat Ini';
    }

    gambar.addEventListener('change', function () {

        const file = this.files[0];

        if (!file) {
            resetPreview();
            return;
        }

        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!allowedTypes.includes(file.type)) {

            alert('Format gambar tidak didukung.');

            this.value = '';
            resetPreview();
            return;

        }

        if (file.size > 2 * 1024 * 1024) {

            alert('Ukuran gambar maksimal 2 MB.');

            this.value = '';
            resetPreview();
            return;

        }

        const reader = new FileReader();

        reader.onload = function (event) {

            preview.src = event.target.result;
            preview.classList.remove('d-none');
            placeholder.classList.add('d-none');

            imageStatus.textContent = 'Preview Gambar Baru';

        };

        reader.readAsDataURL(file);

    });
</script>
@endpush

@extends('layouts.admin')

@section('title', 'Tambah Aplikasi')
@section('page-title', 'Tambah Aplikasi')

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
            Tambah Aplikasi
        </li>
    </ol>
</nav>

<!-- Judul Halaman -->
<div class="d-flex flex-wrap justify-content-between
            align-items-center gap-3 mb-4">

    <div>
        <h4 class="fw-bold mb-1">
            Tambah Aplikasi Mobile
        </h4>

        <p class="text-secondary mb-0">
            Lengkapi informasi aplikasi yang akan ditambahkan.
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
            Data belum berhasil disimpan.
        </div>

        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>

    </div>

@endif

<!-- Form Tambah Aplikasi -->
<form action="{{ route('admin.aplikasi.store') }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf

    <div class="row g-4">

        <!-- Bagian Upload Gambar -->
        <div class="col-lg-4">

            <div class="content-card">

                <div class="form-section-title">
                    <i class="bi bi-image me-2 text-primary"></i>
                    Gambar Aplikasi
                </div>

                <div class="upload-area mb-3">

                    <div id="uploadPlaceholder"
                         class="upload-icon">

                        <i class="bi bi-cloud-arrow-up"></i>

                    </div>

                    <img id="imagePreview"
                         class="image-preview d-none"
                         alt="Preview gambar aplikasi">

                    <h6 class="fw-bold">
                        Upload Gambar
                    </h6>

                    <p class="text-secondary small mb-0">
                        Gunakan logo atau ikon aplikasi.
                    </p>

                </div>

                <label for="gambar" class="form-label">
                    Pilih Gambar
                    <span class="required">*</span>
                </label>

                <input type="file"
                       name="gambar"
                       id="gambar"
                       class="form-control @error('gambar') is-invalid @enderror"
                       accept=".jpg,.jpeg,.png,.webp"
                       required>

                @error('gambar')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

                <div class="form-text mt-2">
                    Format: JPG, JPEG, PNG, WEBP.
                    Maksimal 2 MB.
                </div>

                <hr>

                <div class="small text-secondary">
                    <i class="bi bi-info-circle me-1"></i>
                    Disarankan menggunakan gambar berbentuk
                    persegi dengan resolusi 512 x 512 piksel.
                </div>

            </div>

        </div>

        <!-- Bagian Informasi Aplikasi -->
        <div class="col-lg-8">

            <div class="content-card">

                <div class="form-section-title">
                    <i class="bi bi-phone me-2 text-primary"></i>
                    Informasi Aplikasi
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
                               value="{{ old('nama_aplikasi') }}"
                               placeholder="Contoh: TaskFlow"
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
                               value="{{ old('developer') }}"
                               placeholder="Contoh: Flow Digital Studio"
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
                               value="{{ old('versi') }}"
                               placeholder="Contoh: 1.0.0"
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

                        <select name="kategori"
                                id="kategori"
                                class="form-select @error('kategori') is-invalid @enderror"
                                required>

                            <option value="">
                                -- Pilih Kategori --
                            </option>

                            @foreach([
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
                            ] as $kategori)

                                <option value="{{ $kategori }}"
                                    {{ old('kategori') == $kategori ? 'selected' : '' }}>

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
                                  placeholder="Tuliskan deskripsi, fungsi, dan manfaat aplikasi..."
                                  required>{{ old('deskripsi') }}</textarea>

                        @error('deskripsi')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                        <div class="form-text">
                            Jelaskan kegunaan aplikasi secara singkat dan informatif.
                        </div>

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
                        Simpan Aplikasi

                    </button>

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

    gambar.addEventListener('change', function () {

        const file = this.files[0];

        if (!file) {
            preview.classList.add('d-none');
            placeholder.classList.remove('d-none');
            preview.removeAttribute('src');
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
            preview.classList.add('d-none');
            placeholder.classList.remove('d-none');
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran gambar maksimal 2 MB.');
            this.value = '';
            preview.classList.add('d-none');
            placeholder.classList.remove('d-none');
            return;
        }

        const reader = new FileReader();

        reader.onload = function (event) {
            preview.src = event.target.result;
            preview.classList.remove('d-none');
            placeholder.classList.add('d-none');
        };

        reader.readAsDataURL(file);

    });
</script>
@endpush

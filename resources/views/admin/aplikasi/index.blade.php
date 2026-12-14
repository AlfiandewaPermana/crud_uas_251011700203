@extends('layouts.admin')

@section('title', 'Data Aplikasi')
@section('page-title', 'Data Aplikasi')

@push('styles')

<!-- DataTables Bootstrap 5 -->
<link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">

<style>
    .app-thumbnail {
        width: 52px;
        height: 52px;
        border-radius: 12px;
        object-fit: cover;
        background: #eef2ff;
        border: 1px solid #e2e8f0;
    }

    .app-placeholder {
        width: 52px;
        height: 52px;
        border-radius: 12px;
        display: grid;
        place-items: center;
        background: #eef2ff;
        color: #4f46e5;
        font-size: 24px;
    }

    .category-badge {
        background: #eef2ff;
        color: #4f46e5;
        border-radius: 7px;
        padding: 6px 10px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .version-badge {
        background: #f1f5f9;
        color: #475569;
        border-radius: 6px;
        padding: 5px 9px;
        font-size: 12px;
    }

    .description-text {
        min-width: 160px;
        max-width: 240px;
        font-size: 13px;
        color: #64748b;
    }

    .action-button {
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
    }

    .btn-export {
        background: #fff1f2;
        color: #dc2626;
        border: 1px solid #fecdd3;
        border-radius: 8px;
        font-weight: 600;
        transition: .2s;
    }

    .btn-export:hover {
        background: #dc2626;
        border-color: #dc2626;
        color: white;
    }

    .page-item.active .page-link {
        background-color: #4f46e5;
        border-color: #4f46e5;
        color: white;
    }

    .page-link {
        color: #4f46e5;
    }

    #tabelAplikasi td {
        padding: 15px 10px;
    }

    #tabelAplikasi th {
        padding: 14px 10px;
    }

    div.dt-container {
        font-size: 13px;
    }

    div.dt-container .dt-search input {
        border-radius: 8px;
        border: 1px solid #cbd5e1;
    }
</style>

@endpush

@section('content')

<!-- Judul halaman -->
<div class="d-flex flex-wrap justify-content-between
            align-items-center gap-3 mb-4">

    <div>

        <h4 class="fw-bold mb-1">
            Data Aplikasi Mobile
        </h4>

        <p class="text-secondary mb-0">
            Kelola seluruh data aplikasi yang tersedia di MobileHub.
        </p>

    </div>

    <!-- Tombol Export PDF dan Tambah Aplikasi -->
    <div class="d-flex flex-wrap gap-2">

        <a href="{{ route('admin.laporan.pdf') }}"
           class="btn btn-export px-3 py-2">

            <i class="bi bi-file-earmark-pdf-fill me-1"></i>
            Export PDF

        </a>

        <a href="{{ route('admin.aplikasi.create') }}"
           class="btn btn-primary px-3 py-2">

            <i class="bi bi-plus-lg me-1"></i>
            Tambah Aplikasi

        </a>

    </div>

</div>

<!-- Ringkasan data -->
<div class="content-card mb-4">

    <div class="d-flex align-items-center gap-3">

        <div class="app-placeholder">
            <i class="bi bi-phone"></i>
        </div>

        <div>

            <div class="text-secondary small">
                Total Aplikasi Terdaftar
            </div>

            <h3 class="fw-bold mb-0">
                {{ $aplikasi->count() }}
            </h3>

        </div>

    </div>

</div>

<!-- Tabel Data Aplikasi -->
<div class="content-card">

    <div class="mb-4">

        <h5 class="fw-bold mb-1">
            Daftar Aplikasi
        </h5>

        <small class="text-secondary">
            Cari, tambahkan, perbarui, atau hapus data aplikasi.
        </small>

    </div>

    <div class="table-responsive">

        <table id="tabelAplikasi"
               class="table table-hover align-middle w-100">

            <thead>

                <tr>

                    <th>ID</th>
                    <th>Gambar</th>
                    <th>Nama Aplikasi</th>
                    <th>Developer</th>
                    <th>Kategori</th>
                    <th>Versi</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>

                </tr>

            </thead>

            <tbody>

                @foreach($aplikasi as $item)

                    <tr>

                        <!-- ID Aplikasi -->
                        <td data-order="{{ $item->id_aplikasi }}">

                            #{{ $item->id_aplikasi }}

                        </td>

                        <!-- Gambar Aplikasi -->
                        <td>

                            @if($item->gambar)

                                <img src="{{ route('aplikasi.gambar', $item->id_aplikasi, false) }}"
                                     alt="{{ $item->nama_aplikasi }}"
                                     class="app-thumbnail"
                                     loading="lazy">

                            @else

                                <div class="app-placeholder">
                                    <i class="bi bi-phone"></i>
                                </div>

                            @endif

                        </td>

                        <!-- Nama Aplikasi -->
                        <td>

                            <span class="fw-bold">
                                {{ $item->nama_aplikasi }}
                            </span>

                        </td>

                        <!-- Developer -->
                        <td>

                            {{ $item->developer }}

                        </td>

                        <!-- Kategori -->
                        <td>

                            <span class="category-badge">

                                {{ $item->kategori }}

                            </span>

                        </td>

                        <!-- Versi -->
                        <td>

                            <span class="version-badge">

                                {{ $item->versi }}

                            </span>

                        </td>

                        <!-- Deskripsi -->
                        <td data-search="{{ $item->deskripsi }}">

                            <div class="description-text"
                                 title="{{ $item->deskripsi }}">

                                {{ \Illuminate\Support\Str::limit($item->deskripsi, 65) }}

                            </div>

                        </td>

                        <!-- Aksi -->
                        <td>

                            <div class="d-flex gap-2">

                                <!-- Tombol Edit -->
                                <a href="{{ route('admin.aplikasi.edit', $item->id_aplikasi) }}"
                                   class="btn btn-outline-primary btn-sm action-button"
                                   title="Edit aplikasi"
                                   aria-label="Edit aplikasi">

                                    <i class="bi bi-pencil-square"></i>

                                </a>

                                <!-- Tombol Hapus -->
                                <form action="{{ route('admin.aplikasi.destroy', $item->id_aplikasi) }}"
                                      method="POST"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus aplikasi ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-outline-danger btn-sm action-button"
                                            title="Hapus aplikasi"
                                            aria-label="Hapus aplikasi">

                                        <i class="bi bi-trash3"></i>

                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

<!-- Footer -->
<div class="text-center text-secondary small mt-4">

    MobileHub &copy; 2026
    <br>
    Alfian Dewa Permana | 251011700203 | CS03SIFE002

</div>

@endsection

@push('scripts')

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- DataTables -->
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>

<!-- DataTables Bootstrap 5 -->
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function () {

        $('#tabelAplikasi').DataTable({

            pageLength: 10,

            lengthMenu: [5, 10, 25, 50],

            order: [[0, 'desc']],

            autoWidth: false,

            columnDefs: [
                {
                    targets: [1, 7],
                    orderable: false,
                    searchable: false
                }
            ],

            language: {
                search: "Cari:",
                searchPlaceholder: "Cari aplikasi...",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                infoEmpty: "Menampilkan 0 data",
                infoFiltered: "(disaring dari _MAX_ total data)",
                zeroRecords: "Data yang dicari tidak ditemukan",
                emptyTable: "Belum ada data aplikasi",
                paginate: {
                    first: "Awal",
                    last: "Akhir",
                    next: "Selanjutnya",
                    previous: "Sebelumnya"
                }
            }

        });

    });
</script>

@endpush

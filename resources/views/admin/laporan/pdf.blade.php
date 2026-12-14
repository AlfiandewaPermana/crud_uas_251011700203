<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">

    <title>Laporan Data Aplikasi MobileHub</title>

    <style>
        @page {
            margin: 28px 30px 40px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #1e293b;
            margin: 0;
        }

        .header-table {
            width: 100%;
            border-bottom: 3px solid #4f46e5;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .brand {
            font-size: 27px;
            font-weight: bold;
            color: #0f172a;
        }

        .brand span {
            color: #4f46e5;
        }

        .subtitle {
            font-size: 10px;
            color: #64748b;
            margin-top: 5px;
        }

        .header-right {
            text-align: right;
            vertical-align: middle;
        }

        .report-title {
            text-align: center;
            font-size: 17px;
            font-weight: bold;
            margin-bottom: 18px;
        }

        .identity-table {
            width: 100%;
            margin-bottom: 20px;
            line-height: 1.8;
        }

        .summary {
            background: #eef2ff;
            color: #312e81;
            padding: 10px 14px;
            border: 1px solid #c7d2fe;
            margin-bottom: 15px;
            font-weight: bold;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .data-table thead {
            display: table-header-group;
        }

        .data-table tr {
            page-break-inside: avoid;
        }

        .data-table th {
            background: #0f172a;
            color: white;
            border: 1px solid #334155;
            padding: 10px 7px;
            text-align: left;
            font-size: 9px;
        }

        .data-table td {
            border: 1px solid #cbd5e1;
            padding: 9px 7px;
            vertical-align: middle;
            font-size: 9px;
            word-wrap: break-word;
        }

        .data-table tbody tr:nth-child(even) {
            background: #f1f5f9;
        }

        .app-image {
            max-width: 40px;
            max-height: 40px;
        }

        .app-name {
            font-weight: bold;
            color: #0f172a;
        }

        .text-center {
            text-align: center;
        }

        .description {
            line-height: 1.6;
            color: #475569;
        }

        .signature-table {
            width: 100%;
            margin-top: 30px;
            page-break-inside: avoid;
        }

        .footer {
            position: fixed;
            bottom: -24px;
            left: 0;
            right: 0;
            border-top: 1px solid #cbd5e1;
            padding-top: 8px;
            text-align: center;
            font-size: 8px;
            color: #64748b;
        }

        .page-number:after {
            content: counter(page);
        }
    </style>

</head>

<body>

<!-- FOOTER SETIAP HALAMAN -->
<div class="footer">
    MobileHub | Universitas Pamulang |
    UAS Rekayasa Web 2026 |
    Halaman <span class="page-number"></span>
</div>

<!-- KOP LAPORAN -->
<table class="header-table">

    <tr>

        <td>

            <div class="brand">
                Mobile<span>Hub</span>
            </div>

            <div class="subtitle">
                Sistem Informasi Katalog Aplikasi Mobile
                Berbasis Laravel
            </div>

        </td>

        <td class="header-right">

            <strong>LAPORAN DATA APLIKASI</strong>

            <br>

            Universitas Pamulang

            <br>

            Fakultas Ilmu Komputer

        </td>

    </tr>

</table>

<!-- JUDUL -->
<div class="report-title">

    LAPORAN DATA APLIKASI MOBILE

</div>

<!-- IDENTITAS -->
<table class="identity-table">

    <tr>

        <td style="width:55%;">

            <strong>Nama:</strong>
            Alfian Dewa Permana

            <br>

            <strong>NIM:</strong>
            251011700203

            <br>

            <strong>Kelas:</strong>
            CS03SIFE002

            <br>

            <strong>Mata Kuliah:</strong>
            Rekayasa Web

        </td>

        <td style="width:45%; vertical-align:top;">

            <strong>Program Studi:</strong>
            Sistem Informasi

            <br>

            <strong>Dosen:</strong>
            Afif Efendi, S.Kom., M.Kom.

            <br>

            <strong>Tanggal Cetak:</strong>
            {{ $tanggalCetak }} WIB

            <br>

            <strong>Total Data:</strong>
            {{ $totalAplikasi }} Aplikasi

        </td>

    </tr>

</table>

<!-- RINGKASAN -->
<div class="summary">

    Total aplikasi yang terdaftar dalam sistem MobileHub:
    {{ $totalAplikasi }} aplikasi.

</div>

<!-- TABEL DATA -->
<table class="data-table">

    <thead>

        <tr>

            <th style="width:5%;" class="text-center">
                ID
            </th>

            <th style="width:8%;" class="text-center">
                Gambar
            </th>

            <th style="width:14%;">
                Nama Aplikasi
            </th>

            <th style="width:16%;">
                Developer
            </th>

            <th style="width:8%;">
                Versi
            </th>

            <th style="width:12%;">
                Kategori
            </th>

            <th style="width:37%;">
                Deskripsi
            </th>

        </tr>

    </thead>

    <tbody>

        @forelse($aplikasi as $item)

            <tr>

                <td class="text-center">

                    {{ $item->id_aplikasi }}

                </td>

                <td class="text-center">

                    @if($item->gambar_pdf)

                        <img src="{{ $item->gambar_pdf }}"
                             class="app-image"
                             alt="Logo aplikasi">

                    @else

                        -

                    @endif

                </td>

                <td class="app-name">

                    {{ $item->nama_aplikasi }}

                </td>

                <td>

                    {{ $item->developer }}

                </td>

                <td>

                    {{ $item->versi }}

                </td>

                <td>

                    {{ $item->kategori }}

                </td>

                <td class="description">

                    {{ $item->deskripsi }}

                </td>

            </tr>

        @empty

            <tr>

                <td colspan="7"
                    class="text-center"
                    style="padding:25px;">

                    Belum ada data aplikasi.

                </td>

            </tr>

        @endforelse

    </tbody>

</table>

<!-- TANDA TANGAN -->
<table class="signature-table">

    <tr>

        <td style="width:70%;">

            <div style="font-size:9px;color:#64748b;">

                Laporan ini dihasilkan secara otomatis
                melalui sistem MobileHub.

            </div>

        </td>

        <td class="text-center">

            Pengelola MobileHub

            <br><br><br><br>

            <strong>
                <u>Alfian Dewa Permana</u>
            </strong>

            <br>

            NIM: 251011700203

        </td>

    </tr>

</table>

</body>
</html>

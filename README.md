
# MobileHub

## Sistem Informasi Katalog Aplikasi Mobile Berbasis Laravel

MobileHub merupakan aplikasi berbasis web untuk menampilkan
dan mengelola katalog aplikasi mobile. Project ini dikembangkan
untuk memenuhi Ujian Akhir Semester (UAS) mata kuliah Rekayasa Web.

## Identitas Mahasiswa

| Keterangan | Informasi |
|---|---|
| Nama | Alfian Dewa Permana |
| NIM | 251011700203 |
| Kelas | CS03SIFE002 |
| Program Studi | Sistem Informasi |
| Fakultas | Ilmu Komputer |
| Universitas | Universitas Pamulang |
| Mata Kuliah | Rekayasa Web |
| Dosen | Afif Efendi, S.Kom., M.Kom. |
| Tahun Akademik | 2026/2027 |

## Link Project

- Website: https://crud-uas-251011700203.wasmer.app/
- GitHub: https://github.com/AlfiandewaPermana/crud_uas_251011700203

## Fitur Frontend

- Halaman Beranda
- Halaman Katalog Aplikasi
- Halaman Detail Aplikasi
- Halaman Tentang
- Pencarian aplikasi
- Filter kategori
- Pagination
- Responsive design

## Fitur Backend

- Login administrator menggunakan username dan password
- Middleware autentikasi
- Dashboard statistik
- Create, Read, Update, Delete (CRUD)
- Upload dan preview gambar
- Validasi input
- DataTables
- Export laporan PDF
- Logout

## Teknologi yang Digunakan

- Laravel 12
- PHP
- MySQL
- HTML dan CSS
- Bootstrap 5.3.3
- Bootstrap Icons
- JavaScript dan jQuery
- DataTables
- Blade Template
- Dompdf
- GitHub
- Wasmer

## Struktur Data Aplikasi

| Kolom | Keterangan |
|---|---|
| id_aplikasi | ID aplikasi |
| gambar | Gambar atau logo aplikasi |
| nama_aplikasi | Nama aplikasi |
| developer | Pengembang aplikasi |
| versi | Versi aplikasi |
| deskripsi | Deskripsi aplikasi |
| kategori | Kategori aplikasi |

## Persyaratan Instalasi

- PHP 8.3 atau versi kompatibel
- Composer
- MySQL
- Laragon atau XAMPP
- Git
- Ekstensi PHP sesuai kebutuhan Laravel dan Dompdf

## Cara Instalasi Lokal

### 1. Clone repository

```bash
git clone https://github.com/AlfiandewaPermana/crud_uas_251011700203.git
cd crud_uas_251011700203
```

### 2. Install dependency

```bash
composer install
```

### 3. Buat file environment

Untuk Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

### 4. Buat database MySQL

Buat database melalui HeidiSQL atau phpMyAdmin dengan nama:

```text
db_uas_251011700203
```

### 5. Konfigurasi environment

Sesuaikan koneksi database pada file .env.

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_uas_251011700203
DB_USERNAME=root
DB_PASSWORD=
ADMIN_PASSWORD=
```

Isi ADMIN_PASSWORD dengan password administrator lokal
yang diinginkan sebelum menjalankan seeder.

### 6. Generate application key

```bash
php artisan key:generate
```

### 7. Migration dan seeder

```bash
php artisan migrate --seed
```

Perintah ini membuat tabel database, akun administrator,
dan data contoh aplikasi.

### 8. Storage

```bash
php artisan storage:link
```

Apabila symbolic link sudah tersedia, langkah ini dapat dilewati.

### 9. Jalankan aplikasi

```bash
php artisan serve
```

Buka browser:

http://127.0.0.1:8000

## Login Administrator Lokal

- URL: http://127.0.0.1:8000/login
- Username: admin
- Email: admin@example.test
- Password: sesuai ADMIN_PASSWORD saat seeder dijalankan

Kredensial akun administrator online disampaikan secara
terpisah melalui dokumen pengumpulan UAS.

## Deployment

MobileHub telah dideploy menggunakan Wasmer dengan database
MySQL dan persistent volume untuk penyimpanan gambar aplikasi.

## Catatan

Data aplikasi yang digunakan merupakan data demonstrasi
untuk kebutuhan akademik dan pengujian sistem.

## Pengembang

Alfian Dewa Permana
251011700203 - CS03SIFE002

Universitas Pamulang
2026

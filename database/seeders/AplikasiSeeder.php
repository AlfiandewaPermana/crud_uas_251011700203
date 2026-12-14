<?php

namespace Database\Seeders;

use App\Models\Aplikasi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use RuntimeException;

class AplikasiSeeder extends Seeder
{
    public function run(): void
    {
        $data = [

            [
                'nama_aplikasi' => 'TaskFlow',
                'developer' => 'Flow Digital Studio',
                'versi' => '1.1.0',
                'kategori' => 'Produktivitas',
                'gambar' => 'taskflow.png',
                'deskripsi' => 'Aplikasi manajemen tugas harian yang membantu pengguna mengatur jadwal, membuat daftar pekerjaan, menentukan prioritas, dan meningkatkan produktivitas.',
            ],

            [
                'nama_aplikasi' => 'MoneyTrack',
                'developer' => 'Finova Labs',
                'versi' => '2.3.0',
                'kategori' => 'Keuangan',
                'gambar' => 'moneytrack.png',
                'deskripsi' => 'Aplikasi pencatatan keuangan pribadi untuk mengelola pemasukan, pengeluaran, anggaran bulanan, dan memantau kondisi keuangan secara praktis.',
            ],

            [
                'nama_aplikasi' => 'LearnSpace',
                'developer' => 'EduSpace Technology',
                'versi' => '1.5.2',
                'kategori' => 'Pendidikan',
                'gambar' => 'learnspace.png',
                'deskripsi' => 'Platform pembelajaran digital yang menyediakan materi edukasi, latihan soal, catatan pembelajaran, dan pemantauan perkembangan belajar pengguna.',
            ],

            [
                'nama_aplikasi' => 'FitDaily',
                'developer' => 'ActiveLife Studio',
                'versi' => '2.0.1',
                'kategori' => 'Kesehatan',
                'gambar' => 'fitdaily.png',
                'deskripsi' => 'Aplikasi pendamping aktivitas olahraga untuk mencatat latihan harian, jumlah langkah, target kebugaran, dan perkembangan pola hidup sehat.',
            ],

            [
                'nama_aplikasi' => 'RideLog',
                'developer' => 'RideMotion Labs',
                'versi' => '1.2.0',
                'kategori' => 'Otomotif',
                'gambar' => 'ridelog.png',
                'deskripsi' => 'Aplikasi pencatatan perjalanan kendaraan bermotor yang dilengkapi riwayat touring, konsumsi bahan bakar, pengeluaran perjalanan, dan pengingat jadwal servis kendaraan.',
            ],

            [
                'nama_aplikasi' => 'StockMate',
                'developer' => 'Inventra Digital',
                'versi' => '3.1.0',
                'kategori' => 'Bisnis',
                'gambar' => 'stockmate.png',
                'deskripsi' => 'Aplikasi pengelolaan inventaris untuk membantu pelaku usaha mencatat stok barang, barang masuk, barang keluar, dan memantau persediaan produk.',
            ],

            [
                'nama_aplikasi' => 'TravelMate',
                'developer' => 'Explore Nusantara',
                'versi' => '2.2.0',
                'kategori' => 'Travel',
                'gambar' => 'travelmate.png',
                'deskripsi' => 'Aplikasi perencanaan perjalanan wisata yang membantu pengguna menyusun itinerary, mencatat destinasi, mengelola anggaran, dan menyimpan dokumentasi perjalanan.',
            ],

            [
                'nama_aplikasi' => 'FamilyNote',
                'developer' => 'Family Digital Labs',
                'versi' => '1.4.0',
                'kategori' => 'Keluarga',
                'gambar' => 'familynote.png',
                'deskripsi' => 'Aplikasi pengelolaan aktivitas keluarga untuk mencatat agenda bersama, kebutuhan rumah tangga, jadwal kegiatan, dan berbagai informasi penting keluarga.',
            ],

            [
                'nama_aplikasi' => 'FoodSnap',
                'developer' => 'Culinary Studio',
                'versi' => '1.3.1',
                'kategori' => 'Kuliner',
                'gambar' => 'foodsnap.png',
                'deskripsi' => 'Aplikasi dokumentasi kuliner yang memungkinkan pengguna menyimpan foto makanan, mencatat pengalaman kuliner, memberikan penilaian, dan membuat daftar makanan favorit.',
            ],

            [
                'nama_aplikasi' => 'BirdCare',
                'developer' => 'Avian Digital Studio',
                'versi' => '1.0.0',
                'kategori' => 'Hobi',
                'gambar' => 'birdcare.png',
                'deskripsi' => 'Aplikasi perawatan burung peliharaan untuk mencatat jadwal pemberian pakan, vitamin, kebersihan sangkar, kondisi burung, dan riwayat perawatan harian.',
            ],

        ];

        // Memeriksa kelengkapan file gambar
        foreach ($data as $item) {

            $source = database_path(
                'seeders/assets/aplikasi/' . $item['gambar']
            );

            if (!File::exists($source)) {
                throw new RuntimeException(
                    'File gambar tidak ditemukan: ' . $source
                );
            }

        }

        // Membuat folder penyimpanan gambar
        Storage::disk('public')->makeDirectory('aplikasi');

        // Menyimpan data aplikasi
        foreach ($data as $item) {

            $namaFile = $item['gambar'];

            $source = database_path(
                'seeders/assets/aplikasi/' . $namaFile
            );

            $destination = 'aplikasi/' . $namaFile;

            // Menyalin gambar ke storage Laravel
            $berhasil = Storage::disk('public')->put(
                $destination,
                File::get($source)
            );

            if (!$berhasil) {
                throw new RuntimeException(
                    'Gagal menyimpan gambar: ' . $namaFile
                );
            }

            // Menyimpan path gambar ke database
            $item['gambar'] = $destination;

            // Menambahkan atau memperbarui data
            Aplikasi::updateOrCreate(
                [
                    'nama_aplikasi' => $item['nama_aplikasi']
                ],
                $item
            );

        }

        $this->command->info(
            '10 data aplikasi MobileHub berhasil disimpan.'
        );
    }
}

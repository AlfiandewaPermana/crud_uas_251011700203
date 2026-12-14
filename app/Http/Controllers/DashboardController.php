<?php

namespace App\Http\Controllers;

use App\Models\Aplikasi;

class DashboardController extends Controller
{
    public function index()
    {
        // Menghitung jumlah seluruh aplikasi
        $totalAplikasi = Aplikasi::count();

        // Menghitung jumlah kategori berbeda
        $totalKategori = Aplikasi::distinct()
            ->count('kategori');

        // Menghitung jumlah developer berbeda
        $totalDeveloper = Aplikasi::distinct()
            ->count('developer');

        // Mengambil 5 aplikasi terbaru
        $aplikasiTerbaru = Aplikasi::orderBy('id_aplikasi', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalAplikasi',
            'totalKategori',
            'totalDeveloper',
            'aplikasiTerbaru'
        ));
    }
}

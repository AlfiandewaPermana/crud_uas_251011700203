<?php

namespace App\Http\Controllers;

use App\Models\Aplikasi;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    // Halaman utama katalog
    public function index(Request $request)
    {
        $search = trim($request->string('search')->toString());
        $kategori = $request->string('kategori')->toString();

        $query = Aplikasi::query();

        // Pencarian aplikasi
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_aplikasi', 'like', '%' . $search . '%')
                  ->orWhere('developer', 'like', '%' . $search . '%')
                  ->orWhere('deskripsi', 'like', '%' . $search . '%');
            });
        }

        // Filter kategori
        if ($kategori !== '') {
            $query->where('kategori', $kategori);
        }

        // Daftar aplikasi
        $aplikasi = $query
            ->orderBy('nama_aplikasi', 'asc')
            ->paginate(9)
            ->withQueryString();

        // Daftar kategori untuk filter
        $kategoriList = Aplikasi::select('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        // Statistik website
        $totalAplikasi = Aplikasi::count();

        $totalKategori = Aplikasi::distinct()
            ->count('kategori');

        $totalDeveloper = Aplikasi::distinct()
            ->count('developer');

        return view('home', compact(
            'aplikasi',
            'kategoriList',
            'totalAplikasi',
            'totalKategori',
            'totalDeveloper',
            'search',
            'kategori'
        ));
    }

    // Halaman detail aplikasi
    public function show(Aplikasi $aplikasi)
    {
        $aplikasiLain = Aplikasi::where(
                'id_aplikasi', '!=', $aplikasi->id_aplikasi
            )
            ->orderBy('id_aplikasi', 'desc')
            ->limit(3)
            ->get();

        return view('detail', compact(
            'aplikasi',
            'aplikasiLain'
        ));
    }
}

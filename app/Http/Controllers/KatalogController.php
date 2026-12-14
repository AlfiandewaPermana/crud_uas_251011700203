<?php

namespace App\Http\Controllers;

use App\Models\Aplikasi;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    // Halaman Beranda
    public function index()
    {
        $totalAplikasi = Aplikasi::count();

        $totalKategori = Aplikasi::distinct()
            ->count('kategori');

        $totalDeveloper = Aplikasi::distinct()
            ->count('developer');

        $aplikasiTerbaru = Aplikasi::orderBy('id_aplikasi', 'desc')
            ->limit(3)
            ->get();

        return view('home', compact(
            'totalAplikasi',
            'totalKategori',
            'totalDeveloper',
            'aplikasiTerbaru'
        ));
    }

    // Halaman Katalog
    public function katalog(Request $request)
    {
        $search = trim($request->string('search')->toString());
        $kategori = $request->string('kategori')->toString();

        $query = Aplikasi::query();

        if ($search !== '') {

            $query->where(function ($q) use ($search) {

                $q->where('nama_aplikasi', 'like', '%' . $search . '%')
                  ->orWhere('developer', 'like', '%' . $search . '%')
                  ->orWhere('deskripsi', 'like', '%' . $search . '%');

            });
        }

        if ($kategori !== '') {
            $query->where('kategori', $kategori);
        }

        $aplikasi = $query
            ->orderBy('nama_aplikasi', 'asc')
            ->paginate(9)
            ->withQueryString();

        $kategoriList = Aplikasi::select('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        return view('katalog', compact(
            'aplikasi',
            'kategoriList',
            'search',
            'kategori'
        ));
    }

    // Halaman Tentang
    public function tentang()
    {
        return view('tentang');
    }

    // Halaman Detail Aplikasi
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

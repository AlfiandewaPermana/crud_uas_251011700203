<?php

namespace App\Http\Controllers;

use App\Models\Aplikasi;
use Illuminate\Http\Request;

class AplikasiController extends Controller
{
    // Menampilkan seluruh data aplikasi
    public function index()
    {
        $aplikasi = Aplikasi::orderBy('id_aplikasi', 'desc')->get();

        return view('admin.aplikasi.index', compact('aplikasi'));
    }

    // Menampilkan halaman tambah aplikasi
    public function create()
    {
        return view('admin.aplikasi.create');
    }

    // Menyimpan data aplikasi baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_aplikasi' => 'required|string|max:100',
            'developer' => 'required|string|max:100',
            'versi' => 'required|string|max:50',
            'kategori' => 'required|string|max:100',
            'deskripsi' => 'required|string',
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Mengambil file gambar
        $file = $request->file('gambar');

        // Menyimpan nama dan isi gambar ke database
        $validated['gambar'] = $file->hashName('aplikasi');

        $validated['gambar_data'] = base64_encode(
            $file->getContent()
        );

        Aplikasi::create($validated);

        return redirect()
            ->route('admin.aplikasi.index')
            ->with('success', 'Data aplikasi berhasil ditambahkan.');
    }

    // Menampilkan halaman edit
    public function edit(Aplikasi $aplikasi)
    {
        return view('admin.aplikasi.edit', compact('aplikasi'));
    }

    // Memperbarui data aplikasi
    public function update(Request $request, Aplikasi $aplikasi)
    {
        $validated = $request->validate([
            'nama_aplikasi' => 'required|string|max:100',
            'developer' => 'required|string|max:100',
            'versi' => 'required|string|max:50',
            'kategori' => 'required|string|max:100',
            'deskripsi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Jika admin mengupload gambar baru
        if ($request->hasFile('gambar')) {

            $file = $request->file('gambar');

            $validated['gambar'] = $file->hashName('aplikasi');

            $validated['gambar_data'] = base64_encode(
                $file->getContent()
            );

        } else {

            // Mempertahankan gambar sebelumnya
            unset($validated['gambar']);
        }

        $aplikasi->update($validated);

        return redirect()
            ->route('admin.aplikasi.index')
            ->with('success', 'Data aplikasi berhasil diperbarui.');
    }

    // Menghapus data beserta gambar dari database
    public function destroy(Aplikasi $aplikasi)
    {
        $aplikasi->delete();

        return redirect()
            ->route('admin.aplikasi.index')
            ->with('success', 'Data aplikasi berhasil dihapus.');
    }
}

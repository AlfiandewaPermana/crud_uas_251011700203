<?php

namespace App\Http\Controllers;

use App\Models\Aplikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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

        // Upload gambar
        $validated['gambar'] = $request->file('gambar')
            ->store('aplikasi', 'public');

        // Simpan ke database
        Aplikasi::create($validated);

        return redirect()
            ->route('admin.aplikasi.index')
            ->with('success', 'Data aplikasi berhasil ditambahkan.');
    }

    // Menampilkan halaman edit aplikasi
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

        $gambarLama = $aplikasi->gambar;

        // Jika pengguna mengupload gambar baru
        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')
                ->store('aplikasi', 'public');
        } else {
            unset($validated['gambar']);
        }

        // Update database
        $aplikasi->update($validated);

        // Hapus gambar lama jika diganti
        if ($request->hasFile('gambar') && $gambarLama) {
            Storage::disk('public')->delete($gambarLama);
        }

        return redirect()
            ->route('admin.aplikasi.index')
            ->with('success', 'Data aplikasi berhasil diperbarui.');
    }

    // Menghapus data aplikasi
    public function destroy(Aplikasi $aplikasi)
    {
        $gambar = $aplikasi->gambar;

        // Hapus data dari database
        $aplikasi->delete();

        // Hapus file gambar
        if ($gambar) {
            Storage::disk('public')->delete($gambar);
        }

        return redirect()
            ->route('admin.aplikasi.index')
            ->with('success', 'Data aplikasi berhasil dihapus.');
    }
}

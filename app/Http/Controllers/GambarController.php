<?php

namespace App\Http\Controllers;

use App\Models\Aplikasi;

class GambarController extends Controller
{
    public function show(Aplikasi $aplikasi)
    {
        $gambar = $aplikasi->gambarBytes();

        if (!$gambar) {
            abort(404);
        }

        $info = @getimagesizefromstring($gambar);

        if (!$info) {
            abort(404);
        }

        $mime = $info['mime'];

        if (!in_array($mime, [
            'image/jpeg',
            'image/png',
            'image/webp',
        ], true)) {
            abort(404);
        }

        return response($gambar, 200, [
            'Content-Type' => $mime,
            'Cache-Control' => 'no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}

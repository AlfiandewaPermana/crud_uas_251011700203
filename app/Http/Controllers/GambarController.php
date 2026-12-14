<?php

namespace App\Http\Controllers;

use App\Models\Aplikasi;
use Illuminate\Support\Facades\Storage;

class GambarController extends Controller
{
    public function show(Aplikasi $aplikasi)
    {
        $disk = Storage::disk('public');

        if (!$aplikasi->gambar ||
            !$disk->exists($aplikasi->gambar)) {

            abort(404);
        }

        return $disk->response(
            $aplikasi->gambar,
            null,
            [
                'Cache-Control' => 'no-store',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }
}

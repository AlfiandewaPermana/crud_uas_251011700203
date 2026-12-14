<?php

namespace App\Http\Controllers;

use App\Models\Aplikasi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class LaporanController extends Controller
{
    public function exportPdf()
    {
        // Mengambil seluruh data aplikasi
        $aplikasi = Aplikasi::orderBy('id_aplikasi', 'asc')->get();

        $disk = Storage::disk('public');

        // Menyiapkan gambar untuk laporan PDF
        foreach ($aplikasi as $item) {

            $item->gambar_pdf = null;

            if (!$item->gambar || !$disk->exists($item->gambar)) {
                continue;
            }

            $gambar = $disk->get($item->gambar);

            $info = @getimagesizefromstring($gambar);

            if (!$info) {
                continue;
            }

            $mime = $info['mime'];

            // Konversi WEBP menjadi PNG jika GD mendukung
            if ($mime === 'image/webp') {

                if (!function_exists('imagecreatefromstring')) {
                    continue;
                }

                $image = @imagecreatefromstring($gambar);

                if (!$image) {
                    continue;
                }

                ob_start();

                imagepng($image);

                $gambar = ob_get_clean();

                imagedestroy($image);

                $mime = 'image/png';
            }

            if (!in_array($mime, ['image/png', 'image/jpeg'])) {
                continue;
            }

            $item->gambar_pdf = 'data:' . $mime . ';base64,'
                . base64_encode($gambar);
        }

        // Informasi laporan
        $data = [
            'aplikasi' => $aplikasi,
            'totalAplikasi' => $aplikasi->count(),
            'tanggalCetak' => now('Asia/Jakarta')->format('d/m/Y H:i'),
        ];

        // Membuat PDF dari Blade Template
        $pdf = Pdf::loadView('admin.laporan.pdf', $data)
            ->setPaper('a4', 'landscape');

        // Download laporan
        return $pdf->download(
            'Laporan-Data-Aplikasi-MobileHub-'
            . now('Asia/Jakarta')->format('Y-m-d')
            . '.pdf'
        );
    }
}

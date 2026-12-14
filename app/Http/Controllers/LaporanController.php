<?php

namespace App\Http\Controllers;

use App\Models\Aplikasi;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function exportPdf()
    {
        $aplikasi = Aplikasi::orderBy('id_aplikasi', 'asc')->get();

        foreach ($aplikasi as $item) {

            $item->gambar_pdf = null;

            // Membaca gambar dari database atau storage lama
            $gambar = $item->gambarBytes();

            if (!$gambar) {
                continue;
            }

            $info = @getimagesizefromstring($gambar);

            if (!$info) {
                continue;
            }

            $mime = $info['mime'];

            // Konversi WEBP menjadi PNG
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

        $data = [
            'aplikasi' => $aplikasi,
            'totalAplikasi' => $aplikasi->count(),
            'tanggalCetak' => now('Asia/Jakarta')->format('d/m/Y H:i'),
        ];

        $pdf = Pdf::loadView('admin.laporan.pdf', $data)
            ->setPaper('a4', 'landscape');

        return $pdf->download(
            'Laporan-Data-Aplikasi-MobileHub-'
            . now('Asia/Jakarta')->format('Y-m-d')
            . '.pdf'
        );
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Aplikasi extends Model
{
    protected $table = 'aplikasi';

    protected $primaryKey = 'id_aplikasi';

    protected $fillable = [
        'gambar',
        'gambar_data',
        'nama_aplikasi',
        'developer',
        'versi',
        'deskripsi',
        'kategori',
    ];

    protected $hidden = [
        'gambar_data',
    ];

    public function gambarBytes(): ?string
    {
        // Prioritas gambar dari database
        if (!empty($this->gambar_data)) {

            $bytes = base64_decode($this->gambar_data, true);

            if ($bytes !== false && $bytes !== '') {
                return $bytes;
            }
        }

        // Kompatibilitas dengan gambar lama di storage
        $disk = Storage::disk('public');

        if ($this->gambar && $disk->exists($this->gambar)) {
            return $disk->get($this->gambar);
        }

        return null;
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aplikasi extends Model
{
    protected $table = 'aplikasi';

    protected $primaryKey = 'id_aplikasi';

    protected $fillable = [
        'gambar',
        'nama_aplikasi',
        'developer',
        'versi',
        'deskripsi',
        'kategori',
    ];
}

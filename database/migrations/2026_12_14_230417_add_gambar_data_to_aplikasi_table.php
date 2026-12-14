<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('aplikasi', 'gambar_data')) {
            Schema::table('aplikasi', function (Blueprint $table) {
                $table->longText('gambar_data')
                    ->nullable()
                    ->after('gambar');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('aplikasi', 'gambar_data')) {
            Schema::table('aplikasi', function (Blueprint $table) {
                $table->dropColumn('gambar_data');
            });
        }
    }
};

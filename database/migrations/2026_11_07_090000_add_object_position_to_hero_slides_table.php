<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah kolom object_position ke hero_slides.
     *
     * Kolom ini dipakai untuk mengatur titik
     * fokus gambar saat di-crop (object-fit:
     * cover) supaya wajah atau objek utama
     * tetap terlihat di semua ukuran layar.
     */
    public function up(): void
    {
        Schema::table(
            'hero_slides',
            function (Blueprint $table) {
                $table->string('object_position')
                    ->default('center 25%')
                    ->after('image');
            }
        );
    }

    public function down(): void
    {
        Schema::table(
            'hero_slides',
            function (Blueprint $table) {
                $table->dropColumn('object_position');
            }
        );
    }
};

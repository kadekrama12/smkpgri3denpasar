<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah kolom object_position ke seragam.
     *
     * Nilai ini dipakai sebagai style inline
     * object-position pada elemen <img>,
     * supaya wajah siswa tetap terlihat saat
     * foto di-crop (object-fit: cover).
     */
    public function up(): void
    {
        Schema::table(
            'seragam',
            function (Blueprint $table) {
                $table->string('object_position')
                    ->default('center center')
                    ->after('image');
            }
        );
    }

    public function down(): void
    {
        Schema::table(
            'seragam',
            function (Blueprint $table) {
                $table->dropColumn('object_position');
            }
        );
    }
};
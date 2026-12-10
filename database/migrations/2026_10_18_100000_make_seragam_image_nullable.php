<?php

use App\Models\Seragam;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Kolom image dibuat boleh kosong.
     *
     * Alasannya:
     * - Daftar seragam sekarang berisi 8 item
     *   (4 hari + 4 kegiatan), sedangkan foto
     *   yang tersedia baru 5.
     * - Data bisa disimpan dulu tanpa foto,
     *   lalu foto diunggah lewat
     *   Dashboard Admin.
     */
    public function up(): void
    {
        Schema::table(
            (new Seragam())->getTable(),
            function (Blueprint $table) {
                $table->string('image')
                    ->nullable()
                    ->change();
            }
        );
    }

    public function down(): void
    {
        Schema::table(
            (new Seragam())->getTable(),
            function (Blueprint $table) {
                $table->string('image')
                    ->nullable(false)
                    ->change();
            }
        );
    }
};
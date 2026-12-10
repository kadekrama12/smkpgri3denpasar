<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah kolom untuk struktur organisasi OSIS.
     *
     * - jabatan: posisi/jabatan (Ketua OSIS, Sekretaris, ...)
     * - tingkat: level hierarki (1 = Palinying)
     *
     * Kolom ini nullable supaya kategori lain
     * (ekstrakurikuler, tata tertib) tidak terpengaruh.
     */
    public function up(): void
    {
        Schema::table(
            'kesiswaan',
            function (Blueprint $table) {
                $table->string('jabatan')
                    ->nullable()
                    ->after('nama');

                $table->unsignedTinyInteger('tingkat')
                    ->default(1)
                    ->after('jabatan');

                $table->index([
                    'kategori',
                    'tingkat',
                ]);
            }
        );
    }

    public function down(): void
    {
        Schema::table(
            'kesiswaan',
            function (Blueprint $table) {
                $table->dropIndex(
                    'kesiswaan_kategori_tingkat_index'
                );

                $table->dropColumn([
                    'jabatan',
                    'tingkat',
                ]);
            }
        );
    }
};

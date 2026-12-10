<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel dokumen humas.
     *
     * Satu tabel dipakai untuk tiga kategori
     * (partnership, prakrin, bkk) supaya tidak
     * ada tabel duplikat.
     *
     * Satu baris = satu file PDF.
     * Hanya dokumen dengan is_active = true
     * yang tampil di halaman publik.
     */
    public function up(): void
    {
        Schema::create(
            'humas_dokumen',
            function (Blueprint $table) {

                $table->id();

                $table->string('judul');

                $table->enum(
                    'kategori',
                    [
                        'partnership',
                        'prakrin',
                        'bkk',
                    ]
                );

                $table->string(
                    'deskripsi',
                    500
                )->nullable();

                $table->string(
                    'tahun',
                    20
                )->nullable();

                $table->string('file_path');

                $table->unsignedBigInteger(
                    'file_size'
                )->nullable();

                $table->boolean('is_active')
                    ->default(true);

                $table->timestamps();

                /* Index untuk pencarian & urutan. */
                $table->index('judul');

                $table->index('created_at');

                $table->index(
                    ['kategori', 'is_active']
                );

            }
        );
    }

    public function down(): void
    {
        Schema::dropIfExists(
            'humas_dokumen'
        );
    }
};

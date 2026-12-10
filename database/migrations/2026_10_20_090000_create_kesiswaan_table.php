<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel kegiatan kesiswaan.
     *
     * Satu tabel dipakai untuk tiga kategori:
     * - ekstrakurikuler
     * - tataterib_siswa
     * - osis
     *
     * Dipisah lewat kolom kategori supaya
     * admin bisa menambah kegiatan baru
     * tanpa membuat tabel baru.
     */
    public function up(): void
    {
        Schema::create(
            'kesiswaan',
            function (Blueprint $table) {
                $table->id();

                $table->string('kategori')
                    ->default('ekstrakurikuler')
                    ->index();

                $table->string('nama');

                $table->string('image');

                $table->text('deskripsi')
                    ->nullable();

                $table->integer('sort_order')
                    ->default(0);

                $table->boolean('is_active')
                    ->default(true);

                $table->timestamps();

                $table->index([
                    'kategori',
                    'is_active',
                    'sort_order',
                ]);
            }
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('kesiswaan');
    }
};
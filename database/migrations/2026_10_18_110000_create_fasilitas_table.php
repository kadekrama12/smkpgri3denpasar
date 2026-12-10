<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel fasilitas sekolah.
     *
     * Isi utama sesuai kebutuhan:
     * - nama fasilitas
     * - foto fasilitas
     *
     * Ditambah beberapa kolom pendukung
     * supaya daftar bisa diatur urutannya
     * dan disembunyikan bila perlu.
     */
    public function up(): void
    {
        Schema::create(
            'fasilitas',
            function (Blueprint $table) {
                $table->id();

                $table->string('nama')
                    ->unique();

                $table->string('image');

                $table->text('deskripsi')
                    ->nullable();

                $table->integer('sort_order')
                    ->default(0);

                $table->boolean('is_active')
                    ->default(true);

                $table->timestamps();

                $table->index([
                    'is_active',
                    'sort_order',
                ]);
            }
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('fasilitas');
    }
};
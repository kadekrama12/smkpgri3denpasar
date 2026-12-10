<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel jadwal pelajaran.
     *
     * Satu baris = satu file PDF jadwal.
     * File disimpan di storage/app/public/jadwal
     * dan hanya file dengan is_active = true yang
     * tampil di halaman publik.
     */
    public function up(): void
    {
        Schema::create(
            'jadwal_pelajaran',
            function (Blueprint $table) {

                $table->id();

                $table->string('judul');

                $table->enum(
                    'kategori',
                    [
                        'kelas_x',
                        'kelas_xi',
                        'kelas_xii',
                        'praktik_perhotelan',
                        'praktik_kuliner',
                    ]
                );

                $table->string(
                    'tahun_ajaran',
                    20
                );

                $table->string(
                    'semester',
                    30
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
            'jadwal_pelajaran'
        );
    }
};

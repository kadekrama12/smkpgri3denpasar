<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Memperlebar beberapa kolom yang
     * terlalu sempit dibanding aturan
     * validasi di controller.
     *
     * ERROR yang muncul sebelumnya:
     *   "Data too long for column 'excerpt'"
     *
     * Penyebabnya:
     *   Database  : varchar(255)
     *   Validasi  : max:500
     *
     * Jadi teks yang lolos validasi
     * tetap gagal saat disimpan.
     */
    public function up(): void
    {
        $tabel = (new \App\Models\Berita())->getTable();

        Schema::table($tabel, function (Blueprint $table) {
            /*
             | Excerpt diubah jadi TEXT, bukan
             | varchar(500).
             |
             | Batas 500 dari validasi
             | terlalu rapuh: teks sedikit
             | lebih panjang akan gagal
             | dengan error membingungkan.
             |
             | TEXT aman sampai 65.535
             | karakter.
            */
            $table->text('excerpt')
                ->nullable()
                ->change();

            /* Kategori dibatasi 100 di
               validasi, jadi cukup 100 */
            $table->string('kategori', 100)
                ->nullable()
                ->change();
        });


        /*
         | Dua kolom lain punya masalah
         | yang sama: kolomnya varchar(255)
         | tapi validasi mengizinkan lebih.
         |
         | - galeri.caption        max:500
         | - hero_slides.button_url max:500
         |
         | Link YouTube atau website
         | sering melewati 255 karakter.
        */

        Schema::table(
            (new \App\Models\Galeri())->getTable(),
            function (Blueprint $table) {
                $table->text('caption')
                    ->nullable()
                    ->change();
            }
        );

        Schema::table(
            (new \App\Models\HeroSlide())->getTable(),
            function (Blueprint $table) {
                $table->string('button_url', 500)
                    ->nullable()
                    ->change();
            }
        );
    }

    public function down(): void
    {
        $tabel = (new \App\Models\Berita())->getTable();

        Schema::table($tabel, function (Blueprint $table) {
            $table->string('excerpt', 255)
                ->nullable()
                ->change();

            $table->string('kategori', 255)
                ->nullable()
                ->change();
        });

        Schema::table(
            (new \App\Models\Galeri())->getTable(),
            function (Blueprint $table) {
                $table->string('caption', 255)
                    ->nullable()
                    ->change();
            }
        );

        Schema::table(
            (new \App\Models\HeroSlide())->getTable(),
            function (Blueprint $table) {
                $table->string('button_url', 255)
                    ->nullable()
                    ->change();
            }
        );
    }
};
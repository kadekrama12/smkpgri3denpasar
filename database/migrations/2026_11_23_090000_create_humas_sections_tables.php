<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel untuk halaman(provider) humas:
     *   - prakerin_info      : satu baris (tentang prakerin)
     *   - prakerin_alur      : daftar langkah kegiatan
     *   - prakerin_dokumen   : dokumen prakerin (link / upload)
     *   - bkk_info           : satu baris (tentang BKK)
     *   - bkk_fungsi         : tujuan & fungsi BKK
     *   - bkk_lowongan       : info lowongan kerja
     *
     * Tabel mitra PAKAI ULANG tabel "partnership"
     * yang sudah ada, jadi tidak ada data ganda.
     * Kolom yang kurang saja (deskripsi) yang
     * ditambahkan di migration ini.
     *
     * Pemetaan kolom tabel partnership ke
     * spesifikasi baru:
     *   name        -> nama_mitra
     *   logo        -> logo
     *   kategori    -> kategori
     *   url         -> website_url
     *   sort_order  -> urutan
     *   is_active   -> is_active
     */
    public function up(): void
    {
        /* ---------- MITRA: TAMBAH FIELD YANG KURANG ---------- */

        if (Schema::hasTable('partnership')
            && ! Schema::hasColumn('partnership', 'deskripsi')
        ) {
            Schema::table(
                'partnership',
                function (Blueprint $table) {
                    $table->text('deskripsi')
                        ->nullable()
                        ->after('kategori');
                }
            );
        }

        if (Schema::hasTable('partnership')) {
            Schema::table(
                'partnership',
                function (Blueprint $table) {
                    $table->index(
                        ['kategori', 'is_active'],
                        'partnership_kategori_is_active_index'
                    );
                }
            );
        }

        /* ---------- PRAKERIN ---------- */

        if (! Schema::hasTable('prakerin_info')) {
            Schema::create(
                'prakerin_info',
                function (Blueprint $table) {

                    $table->id();

                    $table->string('judul');

                    $table->text('deskripsi');

                    $table->timestamps();

                }
            );
        }

        if (! Schema::hasTable('prakerin_alur')) {
            Schema::create(
                'prakerin_alur',
                function (Blueprint $table) {

                    $table->id();

                    $table->integer('urutan')
                        ->default(0);

                    $table->string('judul');

                    $table->text('deskripsi');

                    $table->boolean('is_active')
                        ->default(true);

                    $table->timestamps();

                    $table->index('urutan');

                }
            );
        }

        if (! Schema::hasTable('prakerin_dokumen')) {
            Schema::create(
                'prakerin_dokumen',
                function (Blueprint $table) {

                    $table->id();

                    $table->string('judul');

                    $table->text('deskripsi')
                        ->nullable();

                    $table->string('tipe_label')
                        ->nullable();

                    /*
                     | sumber:
                     |   link   -> tautan eksternal (https)
                     |   upload -> file diunggah (PDF/DOC/DOCX)
                     */
                    $table->enum('sumber', [
                        'link',
                        'upload',
                    ]);

                    $table->string('url')
                        ->nullable();

                    $table->string('file_path')
                        ->nullable();

                    $table->string('tombol_teks')
                        ->default('Download');

                    $table->boolean('is_active')
                        ->default(true);

                    $table->integer('urutan')
                        ->default(0);

                    $table->timestamps();

                    $table->index('urutan');

                }
            );
        }

        /* ---------- BKK ---------- */

        if (! Schema::hasTable('bkk_info')) {
            Schema::create(
                'bkk_info',
                function (Blueprint $table) {

                    $table->id();

                    $table->string('judul');

                    $table->text('deskripsi');

                    $table->timestamps();

                }
            );
        }

        if (! Schema::hasTable('bkk_fungsi')) {
            Schema::create(
                'bkk_fungsi',
                function (Blueprint $table) {

                    $table->id();

                    $table->integer('urutan')
                        ->default(0);

                    $table->string('judul');

                    $table->text('deskripsi');

                    $table->string('ikon')
                        ->nullable();

                    $table->boolean('is_active')
                        ->default(true);

                    $table->timestamps();

                    $table->index('urutan');

                }
            );
        }

        if (! Schema::hasTable('bkk_lowongan')) {
            Schema::create(
                'bkk_lowongan',
                function (Blueprint $table) {

                    $table->id();

                    $table->string('posisi');

                    $table->string('perusahaan');

                    $table->enum('tipe_kerja', [
                        'Full Time',
                        'Part Time',
                        'Magang',
                        'Kontrak',
                        'Freelance',
                    ]);

                    /* Skill disimpan sebagai JSON array. */
                    $table->json('skills')
                        ->nullable();

                    $table->text('deskripsi')
                        ->nullable();

                    $table->string('link_detail')
                        ->nullable();

                    $table->string('logo_perusahaan')
                        ->nullable();

                    $table->date('batas_waktu')
                        ->nullable();

                    $table->string('jurusan')
                        ->nullable();

                    $table->boolean('is_active')
                        ->default(true);

                    $table->timestamps();

                    $table->index([
                        'is_active',
                        'batas_waktu',
                    ]);

                }
            );
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('bkk_lowongan');
        Schema::dropIfExists('bkk_fungsi');
        Schema::dropIfExists('bkk_info');
        Schema::dropIfExists('prakerin_dokumen');
        Schema::dropIfExists('prakerin_alur');
        Schema::dropIfExists('prakerin_info');

        if (Schema::hasTable('partnership')
            && Schema::hasColumn('partnership', 'deskripsi')
        ) {
            Schema::table(
                'partnership',
                function (Blueprint $table) {
                    $table->dropIndex(
                        'partnership_kategori_is_active_index'
                    );

                    $table->dropColumn('deskripsi');
                }
            );
        }
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel pendukung untuk interaksi berita:
     *
     * - berita_likes    : siapa yang utcobi berita
     * - berita_comments : komentar pembaca
     * - berita_views    : berapa kali dibaca
     *
     *(created_at)
     */
    public function up(): void
    {
        /* ---------- LIKE ---------- */

        Schema::create(
            'berita_likes',
            function (Blueprint $table) {
                $table->id();

                $table->foreignId('berita_id')
                    ->constrained('berita')
                    ->cascadeOnDelete();

                /*
                 | Sidik uniquе pembaca. Satu
                 | orang hanya bisa like satu
                 | kali untuk berita yang sama.
                 */
                $table->string('fingerprint', 64);

                $table->timestamps();

                $table->unique(
                    ['berita_id', 'fingerprint']
                );
            }
        );


        /* ---------- KOMENTAR ---------- */

        Schema::create(
            'berita_comments',
            function (Blueprint $table) {
                $table->id();

                $table->foreignId('berita_id')
                    ->constrained('berita')
                    ->cascadeOnDelete();

                $table->string('nama', 100);

                $table->text('pesan');

                $table->string('email', 150)
                    ->nullable();

                $table->boolean('is_active')
                    ->default(true);

                $table->string('fingerprint', 64)
                    ->nullable();

                $table->timestamps();

                $table->index(
                    ['berita_id', 'is_active']
                );
            }
        );


        /* ---------- DILIHAT ---------- */

        Schema::create(
            'berita_views',
            function (Blueprint $table) {
                $table->id();

                $table->foreignId('berita_id')
                    ->constrained('berita')
                    ->cascadeOnDelete();

                $table->string('fingerprint', 64);

                $table->timestamps();

                /*
                 | Unik per berita + pembaca +
                 | tanggal. Supaya satu orang
                 | dihitung satu kali sehari,
                 | bukan tiap refresh.
                 */
                $table->unique(
                    ['berita_id', 'fingerprint'],
                    'berita_views_unik_harian'
                );
            }
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('berita_views');
        Schema::dropIfExists('berita_comments');
        Schema::dropIfExists('berita_likes');
    }
};
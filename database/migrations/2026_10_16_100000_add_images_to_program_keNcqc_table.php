<?php

use App\Models\ProgramKeahlian;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Nama tabel diambil dari model supaya
     * pasti sama dengan yang dipakai
     * aplikasi, tanpa perlu mengetiknya
     * ulang di sini.
     */
    protected function table(): string
    {
        return (new ProgramKeahlian())->getTable();
    }

    /**
     * Menambah kolom images (JSON).
     *
     * Kolom image yang lama tetap dipakai
     * sebagai foto utama di kartu. Kolom
     * images untuk foto tambahan yang
     * ditampilkan sebagai slider di halaman
     * detail program.
     */
    public function up(): void
    {
        $tabel = $this->table();

        if (Schema::hasColumn($tabel, 'images')) {
            return;
        }

        Schema::table(
            $tabel,
            function (Blueprint $table) {
                $table->json('images')
                    ->nullable()
                    ->after('image');
            }
        );
    }

    public function down(): void
    {
        $tabel = $this->table();

        if (! Schema::hasColumn($tabel, 'images')) {
            return;
        }

        Schema::table(
            $tabel,
            function (Blueprint $table) {
                $table->dropColumn('images');
            }
        );
    }
};
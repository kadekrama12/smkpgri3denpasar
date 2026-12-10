<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Index untuk pencarian & pengurutan di
     * Dashboard Admin.
     *
     * Halaman daftar memakai:
     *  - pencarian LIKE pada kolom utama
     *  - pengurutan A-Z / Z-A pada kolom utama
     *  - pengurutan terbaru / terlama (created_at)
     *  - filter rentang tanggal (created_at)
     *
     * Tanpa index, tiap filter membuat
     * database memindai seluruh tabel.
     */
    public function up(): void
    {
        foreach ($this->daftarIndex() as $tabel => $kolom) {

            if (! Schema::hasTable($tabel)) {
                continue;
            }

            foreach ($kolom as $satu) {

                if (! Schema::hasColumn($tabel, $satu)) {
                    continue;
                }

                $nama = $tabel . '_' . $satu . '_index';

                if ($this->sudahAda($tabel, $nama)) {
                    continue;
                }

                Schema::table(
                    $tabel,
                    function (Blueprint $table) use ($satu) {
                        $table->index($satu);
                    }
                );

            }

        }
    }

    public function down(): void
    {
        foreach ($this->daftarIndex() as $tabel => $kolom) {

            if (! Schema::hasTable($tabel)) {
                continue;
            }

            foreach ($kolom as $satu) {

                $nama = $tabel . '_' . $satu . '_index';

                if (! $this->sudahAda($tabel, $nama)) {
                    continue;
                }

                Schema::table(
                    $tabel,
                    function (Blueprint $table) use ($nama) {
                        $table->dropIndex($nama);
                    }
                );

            }

        }
    }

    /**
     * Daftar kolom yang diindeks.
     *
     * @return array<string, array<int, string>>
     */
    protected function daftarIndex(): array
    {
        return [
            'berita' => ['title', 'published_at', 'created_at'],
            'berita_comments' => ['nama', 'created_at'],
            'galeri' => ['title', 'created_at'],
            'hero_slides' => ['title', 'created_at'],
            'sejarah' => ['title', 'created_at'],
            'alumni' => ['nama', 'created_at'],
            'partnership' => ['name', 'created_at'],
            'program_keahlian' => ['title', 'created_at'],
            'fasilitas' => ['created_at'],
            'seragam' => ['title', 'created_at'],
            'kesiswaan' => ['nama', 'created_at'],
        ];
    }

    /**
     * Cek apakah index sudah ada.
     *
     * Nama index dicek langsung ke database
     * supaya migrasi aman dijalankan ulang.
     */
    protected function sudahAda(
        string $tabel,
        string $nama
    ): bool {
        try {
            $index = DB::select(
                'SHOW INDEX FROM `' . $tabel
                . "` WHERE Key_name = ?",
                [$nama]
            );

            return count($index) > 0;
        } catch (\Throwable $e) {
            return false;
        }
    }
};

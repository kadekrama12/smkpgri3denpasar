<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * PENYESUAIAN tabel humas_dokumen (LEGACY / ARSIP).
 *
 * KEPUTUSAN:
 *   Tabel humas_dokumen dibuat untuk versi
 *   pertama halaman humas (dokumen PDF untuk
 *   partnership / prakrin / bkk).
 *
 *   Rancangan terbaru memakai tabel khusus
 *   per bagian, jadi humas_dokumen TIDAK lagi
 *   dipakai halaman publik.
 *
 *   Supaya tidak ada data yang hilang:
 *   1. Tabel humas_dokumen TIDAK dihapus dan
 *      datanya TIDAK dihapus (Tetap sebagai
 *      arsip / cadangan).
 *   2. Baris kategori "prakrin" disalin ke
 *      tabel prakerin_dokumen supaya isi
 *      praktikannya tetap bisa tampil di
 *      halaman /humas/prakrin.
 *   3. Ditambah index untuk pencarian arsip.
 *
 *   Data kategori "partnership" dan "bkk"
 *   tetap utuh di tabel aslinya, karena
 *   keduanya kini dikelola oleh tabel mitra
 *   (partnership) dan tabel lowongan (bkk).
 */
return new class extends Migration
{
    public function up(): void
    {
        /*
         | Index kategori + is_active sudah dibuat
         | saat tabel humas_dokumen dibuat, jadi
         | tidak perlu dibuat ulang di sini.
         */

        /* ---------- 1. SALIN DATA PRAKRIN ---------- */

        if (! Schema::hasTable('humas_dokumen')
            || ! Schema::hasTable('prakerin_dokumen')
        ) {
            return;
        }

        $lama = DB::table('humas_dokumen')
            ->where('kategori', 'prakrin')
            ->orderBy('id')
            ->get();

        foreach ($lama as $baris) {

            /* Jangan duplikat judul yang sudah ada. */
            $sudah = DB::table('prakerin_dokumen')
                ->where('judul', $baris->judul)
                ->exists();

            if ($sudah) {
                continue;
            }

            DB::table('prakerin_dokumen')->insert([
                'judul' => $baris->judul,
                'deskripsi' => $baris->deskripsi,
                'tipe_label' => 'PDF',
                'sumber' => 'upload',
                'url' => null,
                'file_path' => $baris->file_path,
                'tombol_teks' => 'Download',
                'is_active' => $baris->is_active,
                'urutan' => $baris->id,
                'created_at' => $baris->created_at,
                'updated_at' => $baris->updated_at,
            ]);
        }
    }

    public function down(): void
    {
        /* Data salinan dihapus, data asal tetap. */
        if (Schema::hasTable('prakerin_dokumen')) {
            DB::table('prakerin_dokumen')
                ->where('sumber', 'upload')
                ->where('tipe_label', 'PDF')
                ->delete();
        }

        /* Index dibuat di migration tabel asal,
           jadi tidak dilepas di sini. */
    }
};

<?php

namespace Database\Seeders;

use App\Models\Seragam;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Mengisi daftar seragam sekolah.
 *
 * Daftar terdiri dari 4 hari chia dan
 * 4 kegiatan/praktek.
 * Foto sengaja dikosongkan karena
 * belum tersedia 8 file gambar.
 * Foto bisa diunggah lewat
 * Dashboard Admin > Seragam.
 */
class SeragamSeeder extends Seeder
{
    public function run(): void
    {
        $tabel = (new Seragam())->getTable();

        DB::table($tabel)->truncate();

        $items = [
            [
                'day' => 'SENIN-SELASA',
                'title' => 'Seragam Hari Biasa',
                'description' =>
                    'Memakai seragam sekolah lengkap '
                    . 'sesuai ketentuan.',
            ],
            [
                'day' => 'RABU',
                'title' => 'Seragam Hari Biasa',
                'description' =>
                    'Memakai seragam sekolah lengkap '
                    . 'sesuai ketentuan.',
            ],
            [
                'day' => 'KAMIS',
                'title' => 'Seragam Hari Biasa',
                'description' =>
                    'Memakai seragam sekolah lengkap '
                    . 'sesuai ketentuan.',
            ],
            [
                'day' => 'JUMAT-SABTU',
                'title' => 'Seragam Hari Biasa',
                'description' =>
                    'Memakai seragam sekolah lengkap '
                    . 'sesuai ketentuan.',
            ],
            [
                'day' => 'OLAHRAGA',
                'title' => 'Olahraga',
                'description' =>
                    'Hari khusus untuk '
                    . 'kegiatan olahraga sekolah.',
            ],
            [
                'day' => 'PRAKTEK PERHOTELAN',
                'title' => 'Praktek Perhotelan',
                'description' =>
                    'Praktik langsung di bidang '
                    . 'front office dan housekeeping.',
            ],
            [
                'day' => 'PRAKTEK KITCHEN',
                'title' => 'Praktek Kitchen',
                'description' =>
                    'Praktik pengolahan makanan di '
                    . 'dapur sekolah.',
            ],
            [
                'day' => 'PRAKTEK F&B SERVICE',
                'title' => 'Praktek F&B Service',
                'description' =>
                    'Praktik penyajian dan pelayanan '
                    . 'makanan serta minuman.',
            ],
        ];

        foreach ($items as $i => $item) {
            Seragam::create([
                'day' => $item['day'],
                'title' => $item['title'],
                'description' => $item['description'],
                'image' => null,
                'sort_order' => $i + 1,
                'is_active' => true,
            ]);
        }

        $this->command?->info(
            count($items)
            . ' item seragam dibuat.'
        );
    }
}
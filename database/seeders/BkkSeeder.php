<?php

namespace Database\Seeders;

use App\Models\BkkFungsi;
use App\Models\BkkInfo;
use Illuminate\Database\Seeder;

class BkkSeeder extends Seeder
{
    /**
     * Isi data awal halaman BKK:
     *   1. Tentang BKK (data tunggal)
     *   2. 3 tujuan & fungsi
     *
     * Info lowongan kerja TIDAK ikut di-seed
     * supaya admin yang mengisinya sendiri.
     */
    public function run(): void
    {
        $this->seedInfo();
        $this->seedFungsi();
    }

    protected function seedInfo(): void
    {
        BkkInfo::query()->delete();

        BkkInfo::create([
            'judul' => 'Bursa Kerja Khusus (BKK)',
            'deskripsi' =>
                'Bursa Kerja Khusus (BKK) adalah unit pelaksana '
                . 'yang memberikan pelayanan dan informasi lowongan '
                . 'kerja, pelaksana pemasaran,اعبين dan penempatan '
                . 'tenaga kerja, serta merupakan mitra Dinas Tenaga '
                . 'Kerja dan Transmigrasi.',
        ]);

        $this->command?->info(
            'Tentang BKK dibuat.'
        );
    }

    protected function seedFungsi(): void
    {
        BkkFungsi::query()->delete();

        $items = [
            [
                'urutan' => 1,
                'judul' => 'Penyaluran',
                'deskripsi' =>
                    'Mempertemukan tamatan dengan pencari kerja dan '
                    . 'menyalurkan lulusan.',
                'ikon' => 'bi-people-fill',
            ],
            [
                'urutan' => 2,
                'judul' => 'Pelatihan',
                'deskripsi' =>
                    'Melaksanakan pelatihan keterampilan tambahan dan '
                    . 'wirausaha bagi tamatan.',
                'ikon' => 'bi-mortarboard-fill',
            ],
            [
                'urutan' => 3,
                'judul' => 'Database',
                'deskripsi' =>
                    'Mengelola database alumni dan pemetaan dunia '
                    . 'usaha/industri (DU/DI).',
                'ikon' => 'bi-database-fill',
            ],
        ];

        foreach ($items as $item) {
            BkkFungsi::create($item + ['is_active' => true]);
        }

        $this->command?->info(
            count($items) . ' fungsi BKK dibuat.'
        );
    }
}

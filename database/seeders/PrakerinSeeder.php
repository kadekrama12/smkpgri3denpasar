<?php

namespace Database\Seeders;

use App\Models\PrakerinAlur;
use App\Models\PrakerinDokumen;
use App\Models\PrakerinInfo;
use Illuminate\Database\Seeder;

class PrakerinSeeder extends Seeder
{
    /**
     * Isi data awal halaman Prakrin (Prakerin):
     *   1. Tentang Prakerin (data tunggal)
     *   2. 4 langkah alur kegiatan
     *   3. 1 dokumen: Jurnal Kegiatan Siswa
     *
     * Lowongan BKK TIDAK ikut di-seed karena
     * lowongan harus diisi admin.
     */
    public function run(): void
    {
        $this->seedInfo();
        $this->seedAlur();
        $this->seedDokumen();
    }

    protected function seedInfo(): void
    {
        PrakerinInfo::query()->delete();

        PrakerinInfo::create([
            'judul' => 'Praktek Kerja Industri (Prakerin)',
            'deskripsi' =>
                'Praktek Kerja Industri (Prakerin) adalah kegiatan '
                . 'pendidikan, pelatihan, dan pembelajaran yang '
                . 'dilaksanakan di Dunia Usaha atau Dunia Industri '
                . '(DU/DI). Kegiatan ini bertujuan meningkatkan '
                . 'mutu siswa-siswi SMK sesuai kompetensi keahliannya '
                . 'dan menambah bekal masa depan.',
        ]);

        $this->command?->info(
            'Tentang Prakerin dibuat.'
        );
    }

    protected function seedAlur(): void
    {
        PrakerinAlur::query()->delete();

        $items = [
            [
                'urutan' => 1,
                'judul' => 'Persiapan & Pembekalan',
                'deskripsi' =>
                    'Siswa menerima materi pembekalan, tata tertib, '
                    . 'dan etika kerja sebelum terbuat ke industri.',
            ],
            [
                'urutan' => 2,
                'judul' => 'Pelaksanaan',
                'deskripsi' =>
                    'Siswa melaksanakan kegiatan prakerin di lokasi '
                    . 'mitra industri selama periode yang ditentukan '
                    . '(biasanya 3-6 bulan).',
            ],
            [
                'urutan' => 3,
                'judul' => 'Monitoring',
                'deskripsi' =>
                    'Guru pembimbing melakukan monitoring berkala '
                    . 'untuk memastikan kegiatan berjalan lancar.',
            ],
            [
                'urutan' => 4,
                'judul' => 'Laporan & Ujian',
                'deskripsi' =>
                    'Siswa menyusun laporan kegiatan dan '
                    . 'mempresentasikannya di hadapan penguji.',
            ],
        ];

        foreach ($items as $item) {
            PrakerinAlur::create($item + ['is_active' => true]);
        }

        $this->command?->info(
            count($items) . ' langkah alur dibuat.'
        );
    }

    protected function seedDokumen(): void
    {
        PrakerinDokumen::query()->delete();

        PrakerinDokumen::create([
            'judul' => 'Jurnal Kegiatan Siswa',
            'deskripsi' => 'Panduan dan logbook harian',
            'tipe_label' => 'DOC/PDF',
            'sumber' => 'link',
            'url' =>
                'https://drive.google.com/file/d/'
                . '1MJMWIJ4HZwjf1vZnCiEZrxkg_ljLL5lk/view'
                . '?usp=sharing',
            'file_path' => null,
            'tombol_teks' => 'Download Jurnal',
            'is_active' => true,
            'urutan' => 1,
        ]);

        $this->command?->info(
            'Dokumen Jurnal Kegiatan Siswa dibuat.'
        );
    }
}

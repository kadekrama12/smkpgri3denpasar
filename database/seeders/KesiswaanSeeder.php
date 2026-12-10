<?php

namespace Database\Seeders;

use App\Models\Kesiswaan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Mengisi contoh kegiatan kesiswaan.
 *
 * Satu tabel dipakai untuk tiga kategori:
 * - ekstrakurikuler
 * - tataterib_siswa
 * - osis
 *
 * Untuk OSIS, isi tabel berisi struktur
 * organisasi. Kolom jabatan dan tingkat
 * dipakai untuk menggambar hierarki.
 *
 * Foto diambil dari gambar yang sudah ada di
 * storage supaya halaman langsung rapi.
 * Admin tetap bisa mengganti fotonya lewat
 * Dashboard Admin.
 */
class KesiswaanSeeder extends Seeder
{
    public function run(): void
    {
        $tabel = (new Kesiswaan())->getTable();

        DB::table($tabel)->truncate();

        $gambar = $this->kumpulanGambar();

        $items = $this->items();

        foreach ($items as $i => $item) {
            Kesiswaan::create([
                'kategori' => $item['kategori'],
                'nama' => $item['nama'],
                'jabatan' => $item['jabatan'] ?? null,
                'tingkat' => $item['tingkat'] ?? 1,
                'image' => $gambar[$i % count($gambar)],
                'deskripsi' => $item['deskripsi'],
                'sort_order' => $i + 1,
                'is_active' => true,
            ]);
        }

        $this->command?->info(
            count($items)
            . ' item kesiswaan dibuat.'
        );
    }

    /**
     * Seluruh data contoh.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function items(): array
    {
        $hasil = [];

        $ekstrakurikuler = [
            ['Pencak Silat', 'Latihan rutin dua kali sepekan.'],
            ['Basket', 'Pembinaan atlet basket sekolah.'],
            ['Futsal', 'Latihan dan pertandingan tim futsal.'],
            ['Pramuka', 'Perkemahan dan kegiatan kepanduan.'],
            ['PMR', 'Pelatihan pertolongan pertama.'],
            ['Rohis', 'Kajian keislaman dan pembinaan akhlak.'],
            ['Marching Band', 'Penampilan pada upacara sekolah.'],
            ['Karate', 'Latihan teknik dan keterampilan karate.'],
            ['Robotika', 'Perancangan dan perlombaan robotika.'],
            ['Taekwondo', 'Pelatihan stamina dan sportivitas.'],
        ];

        $tataterib = [
            ['Seragam Harian', 'Wajib mengenakan seragam lengkap.'],
            ['Atribut Sekolah', 'Lambang sekolah dipakai rapi.'],
            ['Absensi Fingerprint', 'Kehadiran dicatat saat masuk.'],
            ['Keterlambatan', 'Wajib melapor ke piket.'],
            ['Rambut Panjang', 'Rambut wajib pendek dan rapi.'],
            ['Rokok dan Minuman Keras', 'Dilarang di area sekolah.'],
            ['Tindik dan Tato', 'Dilarang memakai di tubuh.'],
            ['Bekerja Setelah Sekolah', 'Dilarang bekerja saat jam belajar.'],
            ['Pemakaian Handphone', 'Hanya pada jam istirahat.'],
        ];

        $osis = [
            ['Ayu Lestari', 'Ketua OSIS', 1, 'Koordinator seluruh kegiatan OSIS.'],
            ['Bagus Prasetyo', 'Wakil Ketua OSIS', 2, 'Membantu ketua dalam koordinasi.'],
            ['Citra Dewi', 'Wakil Ketua OSIS', 2, 'Mengawal program antar bidang.'],
            ['Dewi Anggraini', 'Sekretaris', 3, 'Notulen rapat dan dokumentasi.'],
            ['Eka Putri', 'Bendahara', 3, 'Mengelola kas dan laporan keuangan.'],
            ['Fajar Nugroho', 'Divisi Pendidikan', 4, 'Program bimbingan belajar siswa.'],
            ['Gita Maharani', 'Divisi HUMAS', 4, 'Penyebaran informasi kegiatan.'],
            ['Hendra Wijaya', 'Divisi Olahraga', 4, 'Latihan dan lomba antar kelas.'],
            ['Indah Permata', 'Divisi Seni Budaya', 4, 'Pentas seni dan karya siswa.'],
        ];

        foreach ($ekstrakurikuler as $item) {
            $hasil[] = [
                'kategori' => 'ekstrakurikuler',
                'nama' => $item[0],
                'deskripsi' => $item[1],
            ];
        }

        foreach ($tataterib as $item) {
            $hasil[] = [
                'kategori' => 'tataterib_siswa',
                'nama' => $item[0],
                'deskripsi' => $item[1],
            ];
        }

        foreach ($osis as $item) {
            $hasil[] = [
                'kategori' => 'osis',
                'nama' => $item[0],
                'jabatan' => $item[1],
                'tingkat' => $item[2],
                'deskripsi' => $item[3],
            ];
        }

        return $hasil;
    }

    /**
     * Ambil gambar yang tersedia di storage.
     *
     * @return array<int, string>
     */
    protected function kumpulanGambar(): array
    {
        $hasil = [];

        foreach (['galeri', 'fasilitas', 'alumni'] as $folder) {
            $path = storage_path('app/public/' . $folder);

            if (! is_dir($path)) {
                continue;
            }

            $file = glob(
                $path . '/*.{jpg,jpeg,png,webp}',
                GLOB_BRACE
            ) ?: [];

            foreach ($file as $f) {
                $hasil[] = $folder . '/' . basename($f);
            }
        }

        if ($hasil === []) {
            return [''];
        }

        return $hasil;
    }
}

<?php

namespace Database\Seeders;

use App\Models\Berita;
use Illuminate\Database\Seeder;

/**
 * Isi 10 berita contoh untuk halaman Berita.
 *
 * Seeder aman dijalankan berulang kali karena
 * data dicocokkan lewat slug.
 */
class BeritaSeeder extends Seeder
{
    public function run(): void
    {
        $items = $this->items();

        foreach ($items as $item) {
            Berita::updateOrCreate(
                ['slug' => $item['slug']],
                $item
            );
        }

        $this->command?->info(
            count($items) . ' berita dibuat.'
        );
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function items(): array
    {
        return [
            [
                'slug' => 'juara-1-lomba-memasak-kota-denpasar',
                'title' => 'Juara 1 Lomba Memasak Tingkat Kota Denpasar',
                'kategori' => 'Prestasi',
                'excerpt' => 'Siswa SMK PGRI 3 Denpasar meraih juara pertama lomba memasak tingkat Kota Denpasar lewat hidangan nusantara.',
                'content' => '<p>Siswa SMK PGRI 3 Denpasar berhasil meraih juara pertama lomba memasak tingkat Kota Denpasar yang diikuti siswa SMK se-Kota Denpasar.</p><p>Kompetisi ini menguji keterampilan mengolah bahan pangan lokal, higienitas dapur, dan teknik penyajian hidangan.</p><p>Persiapan dilakukan selama satu semester dengan pendampingan guru masak dan mentor dari mitra industri.</p>',
                'image' => 'berita/berita-01.jpg',
                'published_at' => '2026-11-10',
                'is_featured' => true,
            ],

            [
                'slug' => 'penerimaan-peserta-didik-baru-2026-2027',
                'title' => 'Penerimaan Peserta Didik Baru Tahun Ajaran 2026/2027',
                'kategori' => 'Pendidikan',
                'excerpt' => 'Sekolah membuka pendaftaran peserta didik baru untuk tahun ajaran 2026/2027 dengan dua jalur pendaftaran.',
                'content' => '<p>Sekolah membuka pendaftaran peserta didik baru untuk tahun ajaran 2026/2027. Pendaftaran dilakukan secara online melalui situs sekolah.</p><p>Calon peserta didik dapat memilih jalur pendaftaran reguler atau jalur undangan sesuai kondisi dan prestasi akademik.</p><p>Panitia menyediakan sesi konsultasi bersama orang tua pada akhir pekan agar calon peserta didik memahami program studi yang ditawarkan.</p>',
                'image' => 'berita/berita-02.jpg',
                'published_at' => '2026-11-08',
                'is_featured' => false,
            ],

            [
                'slug' => 'pelatihan-kompetensi-industri-siswa-kelas-xii',
                'title' => 'Pelatihan Kompetensi Industri untuk Siswa Kelas XII',
                'kategori' => 'Pendidikan',
                'excerpt' => 'Mitra industri membuka program pelatihan kompetensi bagi siswa kelas XII yang akan memasuki dunia kerja.',
                'content' => '<p>Mitra industri membuka program pelatihan kompetensi bagi siswa kelas XII. Program ini bertujuan agar siswa siap bekerja sesuai bidang keahliannya.</p><p>Materi mencakup praktik lapangan, komunikasi profesional, dan prosedur kerja yang dipakai industri.</p><p>Setiap siswa memperoleh sertifikat kompetensi setelah mengikuti pelatihan.</p>',
                'image' => 'berita/berita-03.jpg',
                'published_at' => '2026-11-05',
                'is_featured' => false,
            ],

            [
                'slug' => 'kunjungan-mitra-industri-perhotelan-ke-sekolah',
                'title' => 'Kunjungan Mitra Industri Perhotelan ke Sekolah',
                'kategori' => 'Kerja Sama',
                'excerpt' => 'Mitra industri perhotelanibert Visiting sekolah untuk berdiskusi program magang dan peluang karier bagi tamatan.',
                'content' => '<p>Mitra industri perhotelan Visits sekolah untuk berdiskusi tentang program magang dan peluang karier bagi tamatan.</p><p>Pertemuan membahas kebutuhan kompetensi, standar higienitas, serta residensi yang akan dilepas.</p><p>Kesepakatan awal akan ditindaklanjuti dengan penjadwalan magang pada semester genap.</p>',
                'image' => 'berita/berita-04.jpg',
                'published_at' => '2026-11-03',
                'is_featured' => false,
            ],

            [
                'slug' => 'bkk-luncurkan-portal-lowongan-kerja',
                'title' => 'BKK SMK PGRI 3 Denpasar Luncurkan Portal Lowongan Kerja',
                'kategori' => 'Lowongan',
                'excerpt' => 'Bursa Kerja Khusus sekolah meluncurkan portal lowongan kerja yang bisa diakses siswa dan alumni.',
                'content' => '<p>Bursa Kerja Khusus sekolah meluncurkan portal lowongan kerja. Portal ini dapat diakses siswa aktif maupun alumni yang ingin mencari pekerjaan.</p><p>Setiap lowongan dilengkapi posisi, tipe kerja, skill yang dibutuhkan, batas waktu, dan tautan ke perusahaan.</p><p>Siswa yang berminat dapat membuat lamaran secara langsung melalui tautan yang tersedia.</p>',
                'image' => 'berita/berita-05.jpg',
                'published_at' => '2026-10-30',
                'is_featured' => false,
            ],

            [
                'slug' => 'pekan-literasi-siswa-menulis-puisi-dan-cerita',
                'title' => 'Pekan Literasi: Siswa Menulis Puisi dan Cerita',
                'kategori' => 'Pendidikan',
                'excerpt' => 'Pekan literasi siswa menulis puisi dan cerita tentang pengalamannya di sekolah.',
                'content' => '<p>Pekan literasi berlangsung selama lima hari dengan tema menulis puisi dan cerita. Setiap kelas berbagi cerita bersama.</p><p>Siswa menuliskan pengalaman inspiratif yang mereka temui selama masa sekolah, mulai dari perjalanan belajar hingga kegiatan favorit.</p><p>Karya terbaik dari setiap kelas dipamerkan di galeri sekolah dan dibaca oleh siswa lain.</p>',
                'image' => 'berita/berita-06.jpg',
                'published_at' => '2026-10-28',
                'is_featured' => false,
            ],

            [
                'slug' => 'juara-2-lomba-barista-tingkat-provinsi',
                'title' => 'Juara 2 Lomba Barista Tingkat Provinsi',
                'kategori' => 'Prestasi',
                'excerpt' => 'Tim barista sekolah meraih juara kedua tingkat provinsi lewat menu kopi dengan racikan khas.',
                'content' => '<p>Tim barista SMK PGRI 3 Denpasar meraih juara kedua lomba barista tingkat provinsi yang diikuti barista dari sekolah kejuruan.</p><p>Babak final menguji peserta untuk mempresentasikan kopi dengan bean single origin dari Indonesia.</p><p>Juri menilai rasa, aroma, dan teknik pencampuran yang dikuasai tim sekolah.</p>',
                'image' => 'berita/berita-07.jpg',
                'published_at' => '2026-10-25',
                'is_featured' => false,
            ],

            [
                'slug' => 'classroom-program-siswa-difasilitasi-mentor-du-di',
                'title' => 'Classroom Program: Kelas Praktik Difasilitasi Mentor DU/DI',
                'kategori' => 'Praktik',
                'excerpt' => 'Program kelas praktik dibimbing mentor dari DU/DI mendampingi siswa di lokasi usaha masing-masing.',
                'content' => '<p>Program kelas praktik yang dibimbing mentor DU/DI mendampingi siswa secara langsung di lokasi usaha masing-masing.</p><p>Siswa belajar langsung dari mentor, mulai dari prosedur kerja, contoh produk hingga layanan pelanggan.</p><p>Kegiatan ini menjadi persiapan PKL sebelum semester berikutnya.</p>',
                'image' => 'berita/berita-08.jpg',
                'published_at' => '2026-10-23',
                'is_featured' => false,
            ],

            [
                'slug' => 'pameran-proyek-siswa-karya-kreatif',
                'title' => 'Pameran Karya Proyek Siswa Menampilkan Potensi Anak SMK',
                'kategori' => 'Kegiatan',
                'excerpt' => 'Pameran karya proyek siswa dibuka dengan display dari berbagai program keahlian sekolah.',
                'content' => '<p>Pameran karya proyek siswa dibuka dengan display karya dari berbagai program keahlian sekolah.</p><p>Karya yang ditampilkan mulai dari proyek kuliner, perhotelan, hingga produk kreatif dari kelas desain.</p><p>Pengunjung dapat mencoba langsung produk yang dipamerkan seperti makanan dan hidangan pilihan siswa.</p>',
                'image' => 'berita/berita-09.jpg',
                'published_at' => '2026-10-20',
                'is_featured' => false,
            ],

            [
                'slug' => 'pertemuan-wali-murid-dan-orang-tua-siswa',
                'title' => 'Pertemuan Wali Murid dan Orang Tua Siswa',
                'kategori' => 'Kegiatan',
                'excerpt' => 'Sekolah mengadakan pertemuan wali murid untuk menyampaikan evaluasi pembelajaran dan program tahun ajaran.',
                'content' => '<p>Sekolah mengadakan pertemuan wali murid dan orang tua siswa. Pertemuan membahas evaluasi pembelajaran sepanjang satu semester.</p><p>Kepala sekolah menyampaikan capaian akademik, kegiatan prakerin, serta program pengembangan karakter siswa.</p><p>Orang tua diberi kesempatan berdiskusi langsung dengan pembina kelas terkait perkembangan anaknya.</p>',
                'image' => 'berita/berita-10.jpg',
                'published_at' => '2026-10-18',
                'is_featured' => false,
            ],
        ];
    }
}

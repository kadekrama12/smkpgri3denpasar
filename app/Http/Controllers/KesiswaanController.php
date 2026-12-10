<?php

namespace App\Http\Controllers;

use App\Models\Kesiswaan;
use Illuminate\Http\Request;

class KesiswaanController extends Controller
{
    /**
     * Halaman publik untuk satu kategori
     * kegiatan kesiswaan.
     *
     * Contoh URL:
     * - /kesiswaan/ekstrakurikuler
     * - /kesiswaan/tataterib-siswa
     * - /kesiswaan/osis
     *
     * 9 data per halaman supaya grid
     * 3 kolom tetap rapi.
     *
     * OSIS memakai tampilan berbeda:
     * halaman tersebut menampilkan
     * struktur organisasi, bukan daftar
     * kegiatan.
     */
    public function index(Request $request, string $kategori)
    {
        $kunci = str_replace(
            '-',
            '_',
            $kategori
        );

        /*
         | Kategori tidak dikenal -> 404,
         | supaya tidak ada halaman kosong
         | yang bisa nyasar di URL.
         */
        abort_if(
            ! array_key_exists(
                $kunci,
                Kesiswaan::KATEGORI
            ),
            404
        );

        $data = [
            'kategori' => $kunci,
            'judulKategori' =>
                Kesiswaan::KATEGORI[$kunci],
            'deskripsiKategori' =>
                $this->deskripsi($kunci),
            'ikonKategori' =>
                $this->ikon($kunci),
        ];

        /*
         | OSIS: tampilkan struktur organisasi.
         |
         | Semua anggota ditampilkan sekaligus
         | supaya hierarki tidak terpotong
         | oleh pagination.
         */
        if ($kunci === 'osis') {
            $items = Kesiswaan::aktif()
                ->kategori('osis')
                ->struktur()
                ->get();

            $data['items'] = $items;

            $data['perTingkat'] = $items
                ->groupBy('tingkat')
                ->sortKeys();

            return view(
                'kesiswaan.struktur',
                $data
            );
        }

        $items = Kesiswaan::aktif()
            ->kategori($kunci)
            ->ordered()
            ->paginate(9);

        $data['items'] = $items;

        return view(
            'kesiswaan.index',
            $data
        );
    }

    /**
     * Deskripsi singkat per kategori.
     */
    protected function deskripsi(string $kategori): string
    {
        return match ($kategori) {
            'ekstrakurikuler' =>
                'Kegiatan ekstrakurikuler yang '
                . 'mengembangkan bakat dan minat '
                . 'siswa di luar jam pelajaran.',
            'tataterib_siswa' =>
                'Peraturan dan tata tertib yang '
                . 'disepakati bersama untuk '
                . 'menciptakan lingkungan belajar '
                . 'yang tertib dan nyaman.',
            'osis' =>
                'Organisasi Siswa Intra Sekolah '
                . 'yang menghimpun kegiatan dan '
                . 'kreativitas siswa.',
            default =>
                'Kegiatan kesiswaan SMK PGRI 3 '
                . 'Denpasar.',
        };
    }

    /**
     * Ikon per kategori.
     */
    protected function ikon(string $kategori): string
    {
        return match ($kategori) {
            'ekstrakurikuler' => 'bi-trophy',
            'tataterib_siswa' => 'bi-shield-check',
            'osis' => 'bi-megaphone',
            default => 'bi-stars',
        };
    }
}

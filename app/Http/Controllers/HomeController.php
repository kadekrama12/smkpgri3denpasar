<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\HeroSlide;
use App\Models\Partnership;
use App\Models\ProgramKeahlian;
use App\Models\SchoolProfile;
use App\Models\Seragam;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        /*
         | HERO SLIDER
        */
        $heroSlides = HeroSlide::where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        /*
         | PROFIL SINGKAT
        */
        $schoolProfile = SchoolProfile::where('is_active', true)
            ->first();

        /*
         | BERITA
         |
         | Yang featured mendapat prioritas,
         | laludiurutkan berdasartanggal.
        */
        $berita = Berita::aktif()
            ->orderByDesc('is_featured')
            ->terbaru()
            ->paginate(6);

        /*
         | GALERI
         |
         | Slider membutuhkan lebih banyak foto
         | dibanding grid, jadi diambil lebih banyak.
        */
        $galeri = Galeri::aktif()
            ->ordered()
            ->take(30)
            ->get();

        /*
         | PARTNERSHIP
        */
        $partnership = Partnership::aktif()
            ->ordered()
            ->take(12)
            ->get();

        /*
         | SERAGAM
         |
         | Disiapkan sebagai array biasa
         | untuk dikirim ke slider JS.
        */
        $seragam = Seragam::aktif()
            ->ordered()
            ->get()
            ->map(function ($item, $index) {
                return [
                    'day' => $item->day,

                    /* Kode singkat yang unik
                       untuk tombol slider */
                    'short' => $this->kodeSeragam(
                        $item->day
                    ),

                    'number' => str_pad(
                        $index + 1,
                        2,
                        '0',
                        STR_PAD_LEFT
                    ),
                    'title' => $item->title,

                    /* Foto boleh kosong */
                    'image' => $item->image
                        ? asset(
                            'storage/' . $item->image
                        )
                        : null,

                    /*
                     | Varian WebP responsif.
                     |
                     | Kalau file variannya belum
                     | dibuat, array ini kosong dan
                     | <picture> otomatis memakai
                     | foto JPG asli.
                     */
                    'variants' => $item->image
                        ? $this->varianSeragam(
                            $item->image
                        )
                        : [],

                    /*
                     | Ukuran gambar asli untuk
                     | mencegah layout shift.
                     */
                    'width' => $item->image
                        ? 4000
                        : null,

                    'height' => $item->image
                        ? 6000
                        : null,

                    /*
                     | Titik fokus foto per slide.
                     | Default "center top" supaya
                     | wajah siswa selalu terlihat.
                     */
                    'object_position' =>
                        $item->object_position
                            ?: 'center center',

                    'description' => $item->description
                        ?: 'Seragam sekolah.',
                ];
            })
            ->values();

        /*
         | PROGRAMKEAHLIAN
         |
         | Diambil dari modul Program Keahlian
         | di Dashboard Admin.
         |
         | aktif() sudah mengembalikan Collection,
         | jadi tidak boleh memanggil get() lagi.
        */
        $programs = ProgramKeahlian::aktif()
            ->take(12);

        /*
         | STATISTIK
        */
        $statistik = [
            'siswa' => '1.000+',
            'guru' => '50+',
            'program' => max(
                ProgramKeahlian::aktif()->count(),
                1
            ) . '+',
            'alumni' => Alumni::aktif()->count() . '+',
        ];

        return view('home.index', compact(
            'heroSlides',
            'schoolProfile',
            'berita',
            'galeri',
            'partnership',
            'seragam',
            'programs',
            'statistik'
        ));
    }

    /**
     * Daftar varian WebP untuk foto seragam.
     *
     * @return array<string, string>
     */
    protected function varianSeragam(
        string $path
    ): array {
        $nama = pathinfo(
            $path,
            PATHINFO_FILENAME
        );

        $hasil = [];

        foreach (['mobile', 'tablet', 'desktop'] as $varian) {

            $file = 'seragam/variants/'
                . $nama . '-' . $varian . '.webp';

            $lokasi = storage_path(
                'app/public/' . $file
            );

            if (file_exists($lokasi)) {
                $hasil[$varian] = asset(
                    'storage/' . $file
                );
            }

        }

        return $hasil;
    }

    /**
     * Kode singkat untuk tombol slider seragam.
     *
     * Daftar seragam sekarang berisi nama hari
     * (Senin-Selasa) sekaligus nama kegiatan
     * (Praktek Perhotelan). Kalau diambil 3
     * karakter pertama, tiga item "Praktek ..."
     * akan sama-sama jadi "PRA" dan tidak
     * bisa dibedakan.
     *
     * Karena itu kata "PRAKTEK" dilewati,
     * dan yang dipakai justru kata
     * berikutnya.
     */
    protected function kodeSeragam(string $day): string
    {
        $day = trim($day);

        $kata = preg_split(
            '/\s+/',
            $day
        ) ?: [];

        /*
         | Buang kata generik supaya
         | kode diambil dari kata yang
         * membedakan.
         */
        $generik = ['PRAKTEK', 'SERAGAM', 'HARI'];

        $kataBeda = array_values(
            array_filter(
                $kata,
                fn ($k) => ! in_array(
                    strtoupper($k),
                    $generik,
                    true
                )
            )
        );

        if ($kataBeda === []) {
            $kataBeda = $kata ?: ['-'];
        }

        /*
         | Untuk nama berstrip
         | (Senin-Selasa, Jumat-Sabtu)
         | ambil bagian sebelum tanda hubung.
        */
        $awal = explode('-', $kataBeda[0])[0];

        $kode = strtoupper(
            mb_substr(trim($awal), 0, 3)
        );

        return $kode !== '' ? $kode : '-';
    }
}
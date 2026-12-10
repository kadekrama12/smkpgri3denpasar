<?php

namespace App\Support;

use App\Models\HeroSlide;

/**
 * Pembantu untuk gambar hero slider.
 *
 * Tujuannya:
 *  - tidak mengubah file gambar asli di storage
 *  - menghasilkan URL varian WebP yang
 *    sudah disiapkan (mobile / tablet /
 *    desktop) untuk dipakai <picture>
 *  - aman kalau varian belum ada:
 *    otomatis jatuh ke gambar asli
 */
class HeroImage
{
    /**
     * Lebar tiap varian (px).
     */
    public const WIDTHS = [
        'mobile' => 768,
        'tablet' => 1280,
        'desktop' => 1920,
    ];

    /**
     * Rasio gambar tiap varian.
     *
     * Rasio dibuat berbeda supaya saat
     * gambar di-crop, wajah / subjek utama
     * tetap terlihat di setiap ukuran.
     */
    public const RATIOS = [
        'mobile' => '4 / 5',
        'tablet' => '4 / 3',
        'desktop' => '16 / 9',
    ];

    /**
     * Daftar nama file varian WebP
     * yang tersedia untuk sebuah slide.
     *
     * @return array<string, string>
     */
    public static function variants(HeroSlide $slide): array
    {
        if (! $slide->image) {
            return [];
        }

        $nama = pathinfo(
            $slide->image,
            PATHINFO_FILENAME
        );

        $hasil = [];

        foreach (array_keys(self::WIDTHS) as $varian) {
            $file = 'hero/variants/'
                . $nama . '-' . $varian . '.webp';

            $path = storage_path(
                'app/public/' . $file
            );

            if (file_exists($path)) {
                $hasil[$varian] = $file;
            }
        }

        return $hasil;
    }

    /**
     * URL gambar asli (fallback).
     */
    public static function original(HeroSlide $slide): string
    {
        return asset('storage/' . $slide->image);
    }

    /**
     * Sumber <source> untuk <picture>.
     *
     * @return array<string, string>
     */
    public static function sources(HeroSlide $slide): array
    {
        $hasil = [];

        foreach (self::variants($slide) as $varian => $file) {
            $hasil[$varian] = asset('storage/' . $file);
        }

        return $hasil;
    }

    /**
     * Lebar atribut "sizes".
     */
    public static function sizes(): string
    {
        return '(max-width: 767px) 100vw, '
            . '(max-width: 1199px) 100vw, '
            . '100vw';
    }
}

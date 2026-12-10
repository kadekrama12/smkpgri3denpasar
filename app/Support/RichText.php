<?php

namespace App\Support;

/**
 * Helper untuk teks kaya dari editor Quill.
 *
 * Editor Quill menandai perataan teks dengan
 * CLASS (ql-align-justify, ql-align-center, ...)
 * bukan style inline. Class itu hanya berarti
 * kalau CSS Quill ikut dimuat, sedangkan halaman
 * publik tidak memuat CSS Quill. Karena itu isi
 * dari editor bisa terlihat "tidak justify"
 * padahal di dashboard sudah justifies.
 *
 * Helper ini:
 *  1. Menulis perataan teks sebagai style inline,
 *     jadi hasil di website selalu sama dengan
 *     yang dilihat di editor.
 *  2. Membuang tag & atribut berbahaya (script,
 *     event handler, javascript:) tanpa mengubah
 *     format lain seperti tebal, miring, daftar.
 *  3. Menampilkan teks polos apa adanya
 *     (dibungkus paragraf).
 */
class RichText
{
    /**
     * Perataan yang didukung editor.
     */
    protected const PERATAAN = [
        'left',
        'center',
        'right',
        'justify',
    ];

    /**
     * Tag yang boleh ikut apa adanya.
     */
    protected const TAG_BERBAHAYA = [
        'script',
        'style',
        'iframe',
        'object',
        'embed',
        'form',
        'base',
        'link',
        'meta',
    ];

    /**
     * Siapkan isi editor untuk ditampilkan.
     *
     * @param  string|null  $html
     */
    public static function render(?string $html): string
    {
        $html = trim((string) $html);

        if ($html === '') {
            return '';
        }

        $html = self::normalisasi($html);

        $html = self::bersihkan($html);

        /*
         | Teks polos (tidak punya tag paragraf)
         | dibungkus paragraf supaya rapi.
         */
        if (! self::punyaTagBlok($html)) {
            $html = '<p>' . nl2br(e($html)) . '</p>';
        }

        return $html;
    }

    /**
     * Ringkasan teks polos untuk daftar berita.
     */
    public static function ringkas(
        ?string $html,
        int $limit = 120
    ): string {
        $html = (string) $html;

        if (trim($html) === '') {
            return '';
        }

        $teks = trim(
            html_entity_decode(
                strip_tags($html),
                ENT_QUOTES | ENT_HTML5,
                'UTF-8'
            )
        );

        $teks = trim(
            preg_replace('/\s+/u', ' ', $teks) ?? $teks
        );

        if (mb_strlen($teks) <= $limit) {
            return $teks;
        }

        return rtrim(
            mb_substr($teks, 0, $limit)
        ) . '...';
    }

    /**
     * Ubah perataan class Quill menjadi style
     * inline supaya berlaku di semua halaman.
     */
    public static function normalisasi(string $html): string
    {
        if (stripos($html, 'ql-align-') === false) {
            return $html;
        }

        return preg_replace_callback(
            '/<([a-z][a-z0-9]*)\b([^>]*)>/i',
            function (array $m): string {

                $tag = $m[1];

                $atribut = $m[2];

                if (! preg_match(
                    '/\bql-align-(left|center|right|justify)\b/i',
                    $atribut,
                    $cocok
                )) {
                    return $m[0];
                }

                $perataan = strtolower($cocok[1]);

                if (! in_array($perataan, self::PERATAAN, true)) {
                    return $m[0];
                }

                /* Sudah ada perataan -> jangan diubah. */
                if (stripos($atribut, 'text-align') !== false) {
                    return $m[0];
                }

                /* Style sudah ada -> digabung ke dalamnya. */
                if (preg_match(
                    '/\sstyle="([^"]*)"/i',
                    $atribut,
                    $style
                )) {
                    $atribut = str_replace(
                        $style[0],
                        ' style="' . rtrim($style[1], ' ;')
                            . '; text-align: ' . $perataan . '"',
                        $atribut
                    );
                } else {
                    $atribut .= ' style="text-align: '
                        . $perataan . '"';
                }

                return '<' . $tag . $atribut . '>';
            },
            $html
        ) ?? $html;
    }

    /**
     * Buang tag & atribut berbahaya tanpa
     * menyentuh format lain.
     */
    public static function bersihkan(string $html): string
    {
        if ($html === '') {
            return '';
        }

        /* Elemen berbahaya beserta isinya. */
        foreach (self::TAG_BERBAHAYA as $tag) {
            $html = preg_replace(
                '#<\s*' . $tag . '\b[^>]*>.*?<\s*/\s*'
                    . $tag . '\s*>#is',
                '',
                $html
            ) ?? $html;

            $html = preg_replace(
                '#<\s*' . $tag . '\b[^>]*>#i',
                '',
                $html
            ) ?? $html;
        }

        /* Atribut event (onclick, onerror, ...). */
        $html = preg_replace(
            '#\son[a-z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)#i',
            '',
            $html
        ) ?? $html;

        /* Tautan javascript:. */
        $html = preg_replace(
            '#(href|src)\s*=\s*(["\']?)\s*javascript:[^"\'>\s]*\2#i',
            '$1="#"',
            $html
        ) ?? $html;

        return $html;
    }

    /**
     * Apakah isi ini sudah berupa HTML?
     */
    protected static function punyaTagBlok(string $html): bool
    {
        return (bool) preg_match(
            '#<(p|div|br|h[1-6]|ul|ol|li|blockquote|table|tr|td|th|'
                . 'pre|figure|img|hr|section|article|a|span)\b#i',
            $html
        );
    }
}

<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

/**
 * Scope bersama untuk halaman daftar di
 * Dashboard Admin (pencarian, pengurutan,
 * dan filter rentang tanggal).
 *
 * Catatan keamanan:
 *  - Pencarian memakai parameter binding
 *    (Laravel otomatis), jadi tanda kutip
 *    dan karakter % aman.
 *  - Nama kolom untuk pengurutan TIDAK
 *    boleh diambil langsung dari input.
 *    Column diambil dari whitelist yang
 *    dikirim controller (lihat scopeSortBy).
 */
trait Filterable
{
    /**
     * Pencarian bebas pada beberapa kolom.
     *
     * @param  array<int, string>  $kolom
     */
    public function scopeSearch(
        Builder $query,
        ?string $keyword,
        array $kolom
    ): Builder {
        $keyword = trim((string) $keyword);

        if ($keyword === '' || empty($kolom)) {
            return $query;
        }

        return $query->where(
            function (Builder $query) use ($keyword, $kolom) {

                foreach ($kolom as $satu) {

                    $query->orWhere(
                        $satu,
                        'like',
                        '%' . $keyword . '%'
                    );

                }

            }
        );
    }

    /**
     * Urutkan data berdasarkan whitelist.
     *
     * $peta berisi pasangan:
     *   'az' => ['title', 'asc']
     *
     * Kunci yang tidak ada di whitelist
     * diabaikan, sehingga nama kolom
     * mentah dari URL tidak pernah dipakai.
     *
     * @param  array<string, array{0: string, 1: string}>  $peta
     */
    public function scopeSortBy(
        Builder $query,
        ?string $urut,
        array $peta
    ): Builder {
        $urut = (string) $urut;

        if (! isset($peta[$urut])) {
            return $query;
        }

        [$kolom, $arah] = $peta[$urut];

        return $query->orderBy($kolom, $arah);
    }

    /**
     * Filter rentang tanggal pada satu kolom.
     *
     * Tanggal tidak valid diabaikan supaya
     * halaman tidak error saat url diedit
     * manual.
     */
    public function scopeDateRange(
        Builder $query,
        ?string $dari,
        ?string $sampai,
        string $kolom = 'created_at'
    ): Builder {
        if ($this->validTanggal($dari)) {
            $query->whereDate(
                $kolom,
                '>=',
                $dari
            );
        }

        if ($this->validTanggal($sampai)) {
            $query->whereDate(
                $kolom,
                '<=',
                $sampai
            );
        }

        return $query;
    }

    /**
     * Cek format tanggal Y-m-d.
     */
    protected function validTanggal(?string $tanggal): bool
    {
        if ($tanggal === null || trim($tanggal) === '') {
            return false;
        }

        $tanggal = trim($tanggal);

        $waktu = \DateTime::createFromFormat(
            'Y-m-d',
            $tanggal
        );

        return $waktu
            && $waktu->format('Y-m-d') === $tanggal;
    }
}

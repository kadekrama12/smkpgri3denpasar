<?php

namespace App\Traits;

/**
 * Membantu membuat "sidik jari" pembaca.
 *
 * Dipakai untuk:
 * - mencegah satu orang like
 *   berulang kali
 * - menghitung satu kali dilihat
 *   per hari, bukan tiap refresh
 *
 * Untuk pengguna yang sudah login
 * dipakai user id-nya. Untuk pengunjung
 * umum dipakai kombinasi IP dan browser.
 */
trait IdentifiesVisitor
{
    protected function visitorFingerprint(): string
    {
        if (auth()->check()) {
            return 'user-' . auth()->id();
        }

        $ip = request()->ip() ?: 'unknown';

        $agent = substr(
            (string) request()->userAgent(),
            0,
            120
        );

        /*
         | Kolom fingerprint panjangnya 64.
         | Prefix "guest-" makan 6 karakter,
         | jadi hash-nya cukup 50 supaya
         | totalnya tidak melebihi kolom.
         */
        return 'guest-' . substr(
            hash(
                'sha256',
                $ip . '|' . $agent
            ),
            0,
            50
        );
    }
}
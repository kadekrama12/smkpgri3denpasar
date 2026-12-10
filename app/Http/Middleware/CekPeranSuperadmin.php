<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Penjaga halaman khusus Super Admin.
 *
 * Middleware ini dijalankan SEBELUM route model
 * binding, supaya akun yang tidak berhak
 * tidak bisa menebak-nebak id akun yang ada
 * lewat perbedaan 403 (ada) dan 404 (tidak ada).
 *
 * Daftar halaman yang dilindungi:
 *  - admin.akun.*  (Kelola Akun)
 *  - admin.fitur.* (Akses CRUD)
 */
class CekPeranSuperadmin
{
    /**
     * Awalan nama route yang hanya boleh
     * dibuka Super Admin.
     */
    protected array $khususSuperadmin = [
        'admin.akun.',
        'admin.fitur.',
    ];

    public function handle(
        Request $request,
        Closure $next
    ) {
        $nama = (string) ($request->route()?->getName());

        if (! $this->perluDijaga($nama)) {
            return $next($request);
        }

        $user = $request->user();

        /*
         | Belum login? Biarkan middleware 'auth'
         | yang mengarahkan ke halaman login.
         */
        if (! $user) {
            return $next($request);
        }

        if (! $user->isSuperadmin()) {
            abort(
                403,
                'Halaman ini hanya bisa dibuka '
                . 'oleh Super Admin.'
            );
        }

        return $next($request);
    }

    /**
     * Apakah route ini hanya untuk Super Admin?
     */
    protected function perluDijaga(string $nama): bool
    {
        foreach ($this->khususSuperadmin as $prefix) {
            if (str_starts_with($nama, $prefix)) {
                return true;
            }
        }

        return false;
    }
}

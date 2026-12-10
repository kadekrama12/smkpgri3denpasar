<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Middleware hak akses dashboard admin.
 *
 * Aturan:
 *  1. Superadmin bebas ke semua halaman.
 *  2. Peran lain hanya boleh ke halaman yang
 *     listed di parameter middleware.
 *  3. Akun OSIS hanya boleh membuka menu Berita
 *     dan dashboard.
 *  4. Fitur tambah / ubah / hapus bisa
 *     dinonaktifkan superadmin untuk peran
 *     admin dan osis.
 */
class CekAkses
{
    /**
     * Prefix nama route yang boleh dibuka OSIS.
     */
    protected array $osisBoleh = [
        'admin.dashboard',
        'admin.berita.',
    ];

    public function handle(
        Request $request,
        Closure $next,
        string ...$peran
    ) {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        /*
         | Akun yang dinonaktifkan tidak boleh
         | masuk dashboard.
         */
        if (property_exists($user, 'is_active')
            && ! $user->is_active
        ) {
            auth()->logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->withErrors([
                    'username' =>
                        'Akun ini sedang dinonaktifkan. '
                        . 'Hubungi Super Admin.',
                ]);
        }

        /* Superadmin bebas. */
        if ($user->isSuperadmin()) {
            return $next($request);
        }

        /* Peran harus sesuai. */
        if (! empty($peran)
            && ! in_array($user->role, $peran, true)
        ) {
            abort(
                403,
                'Anda tidak punya akses ke halaman ini.'
            );
        }

        /* OSIS hanya boleh di menu Berita. */
        if ($user->isOsis()
            && ! $this->osisBoleh($request)
        ) {
            abort(
                403,
                'Akun OSIS hanya bisa mengakses menu Berita.'
            );
        }

        /*
         | Cek fitur CRUD yang mungkin dinonaktifkan
         | oleh superadmin.
         */
        $fitur = $this->fiturDipakai($request);

        if ($fitur && ! $user->bolehFitur($fitur)) {
            abort(
                403,
                'Fitur ini sedang dinonaktifkan '
                . 'oleh Super Admin.'
            );
        }

        return $next($request);
    }

    /**
     * OSIS boleh membuka halaman ini?
     */
    protected function osisBoleh(
        Request $request
    ): bool {
        $nama = (string) ($request->route()?->getName());

        foreach ($this->osisBoleh as $prefix) {
            if (str_starts_with($nama, $prefix)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Fitur CRUD yang dipakai request ini.
     */
    protected function fiturDipakai(
        Request $request
    ): ?string {
        $method = strtoupper($request->method());

        $nama = (string) ($request->route()?->getName());

        if ($method === 'POST') {
            return 'create';
        }

        if ($method === 'PUT' || $method === 'PATCH') {
            return 'update';
        }

        if ($method === 'DELETE') {
            return 'delete';
        }

        if (str_ends_with($nama, '.create')) {
            return 'create';
        }

        if (str_ends_with($nama, '.edit')) {
            return 'update';
        }

        return null;
    }
}

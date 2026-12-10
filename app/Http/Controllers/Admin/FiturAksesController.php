<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RoleFitur;
use Illuminate\Http\Request;

class FiturAksesController extends Controller
{
    /**
     * Halaman pengaturan akses CRUD.
     *
     * Superadmin bisa MENONAKTIFKAN fitur
     * tambah / ubah / hapus untuk peran admin
     * dan osis.
     */
    public function index()
    {
        return view(
            'admin.fitur.index',
            [
                'data' => $this->status(),
                'daftarPeran' => $this->daftarPeran(),
                'daftarFitur' => RoleFitur::FITUR,
            ]
        );
    }

    /**
     * Simpan pengaturan akses.
     */
    public function update(Request $request)
    {
        $data = $request->input('fitur', []);

        foreach ($data as $key => $nilai) {

            $bagian = explode('.', (string) $key);

            if (count($bagian) !== 2) {
                continue;
            }

            [$role, $fitur] = $bagian;

            if (! in_array($role, RoleFitur::ROLE, true)) {
                continue;
            }

            if (! array_key_exists($fitur, RoleFitur::FITUR)) {
                continue;
            }

            RoleFitur::set(
                $role,
                $fitur,
                (bool) $nilai
            );
        }

        return redirect()
            ->route('admin.fitur.index')
            ->with(
                'success',
                'Akses CRUD berhasil diperbarui.'
            );
    }

    /**
     * Status fitur per peran.
     *
     * @return array<string, array<string, bool>>
     */
    protected function status(): array
    {
        $hasil = [];

        foreach (RoleFitur::ROLE as $role) {

            foreach (array_keys(RoleFitur::FITUR) as $fitur) {
                $hasil[$role][$fitur] =
                    RoleFitur::aktif($role, $fitur);
            }
        }

        return $hasil;
    }

    /**
     * Nama peran yang enak dibaca.
     */
    protected function daftarPeran(): array
    {
        return [
            'admin' => 'Admin',
            'osis' => 'OSIS',
        ];
    }
}

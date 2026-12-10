<?php

namespace Database\Seeders;

use App\Models\RoleFitur;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Akun bawaan untuk tiga peran dashboard.
     *
     *  - superadmin : akun 'admin' (sudah ada)
     *  - admin      : akun 'operator'
     *  - osis       : akun 'osis'
     *
     * Jalankan:
     *   php artisan db:seed --class=UserSeeder
     */
    public function run(): void
    {
        /* Akun admin yang ada menjadi superadmin. */
        User::query()
            ->where('username', 'admin')
            ->update([
                'role' => User::ROLE_SUPERADMIN,
                'is_active' => true,
            ]);

        $daftar = [
            [
                'name' => 'Operator Sekolah',
                'username' => 'operator',
                'email' => 'operator@smkpgr3denpasar.sch.id',
                'password' => 'Admin2026!',
                'role' => User::ROLE_ADMIN,
            ],

            [
                'name' => 'Panitia OSIS',
                'username' => 'osis',
                'email' => 'osis@smkpgr3denpasar.sch.id',
                'password' => 'Osis2026!',
                'role' => User::ROLE_OSIS,
            ],
        ];

        foreach ($daftar as $item) {

            User::updateOrCreate(
                ['username' => $item['username']],
                [
                    'name' => $item['name'],
                    'email' => $item['email'],
                    'password' => Hash::make(
                        $item['password']
                    ),
                    'role' => $item['role'],
                    'is_active' => true,
                ]
            );
        }

        /* Default: semua fitur CRUD aktif. */
        foreach (RoleFitur::ROLE as $role) {
            foreach (array_keys(RoleFitur::FITUR) as $fitur) {
                RoleFitur::set($role, $fitur, true);
            }
        }

        $this->command?->info(
            'Akun dashboard siap: admin (superadmin), '
            . 'operator (admin), osis (osis).'
        );
    }
}

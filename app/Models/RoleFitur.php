<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Pengaturan akses CRUD per peran.
 *
 * Superadmin memakai tabel ini untuk
 * menonaktifkan fitur tambah / ubah / hapus
 * untuk peran admin dan osis.
 */
class RoleFitur extends Model
{
    use HasFactory;

    protected $table = 'role_fitur';

    protected $fillable = [
        'role',
        'fitur',
        'aktif',
    ];

    protected $casts = [
        'aktif' => 'boolean',
    ];

    /**
     * Daftar peran yang punya pengaturan.
     */
    public const ROLE = [
        'admin',
        'osis',
    ];

    /**
     * Daftar fitur yang bisa dimatikan.
     */
    public const FITUR = [
        'create' => 'Tambah Data',
        'update' => 'Ubah Data',
        'delete' => 'Hapus Data',
    ];

    /**
     * Apakah fitur tertentu aktif untuk peran?
     *
     * Kalau barisnya belum ada, fitur dianggap
     * aktif (setting default).
     */
    public static function aktif(
        string $role,
        string $fitur
    ): bool {
        $baris = static::query()
            ->where('role', $role)
            ->where('fitur', $fitur)
            ->first();

        if (! $baris) {
            return true;
        }

        return (bool) $baris->aktif;
    }

    /**
     * Simpan status fitur untuk peran.
     */
    public static function set(
        string $role,
        string $fitur,
        bool $aktif
    ): void {
        static::query()->updateOrCreate(
            [
                'role' => $role,
                'fitur' => $fitur,
            ],
            [
                'aktif' => $aktif,
            ]
        );
    }
}

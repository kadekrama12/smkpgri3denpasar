<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Traits\Filterable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;



class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, Filterable;

    /**
     * Peran yang tersedia.
     */
    public const ROLE_SUPERADMIN = 'superadmin';

    public const ROLE_ADMIN = 'admin';

    public const ROLE_OSIS = 'osis';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */

    protected $fillable = [
          'name',
          'username',
          'email',
          'password',
          'role',
          'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
    ];


    /* =====================================================
       PERAN
    ===================================================== */

    public function isSuperadmin(): bool
    {
        return $this->role === self::ROLE_SUPERADMIN;
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isOsis(): bool
    {
        return $this->role === self::ROLE_OSIS;
    }

    /**
     * Nama peran yang enak dibaca.
     */
    public function getRoleLabelAttribute(): string
    {
        return [
            self::ROLE_SUPERADMIN => 'Super Admin',
            self::ROLE_ADMIN => 'Admin',
            self::ROLE_OSIS => 'OSIS',
        ][$this->role] ?? 'Admin';
    }

    /**
     * Warna badge peran.
     */
    public function getRoleBadgeAttribute(): string
    {
        return [
            self::ROLE_SUPERADMIN => 'danger',
            self::ROLE_ADMIN => 'primary',
            self::ROLE_OSIS => 'info',
        ][$this->role] ?? 'secondary';
    }

    /**
     * Daftar peran yang boleh dibuat admin.
     *
     * Akun superadmin hanya boleh dibuat
     * oleh superadmin lain.
     */
    public static function daftarPeran(bool $bolehSuperadmin = true): array
    {
        $peran = [
            self::ROLE_ADMIN => 'Admin',
            self::ROLE_OSIS => 'OSIS',
        ];

        if ($bolehSuperadmin) {
            $peran = [
                self::ROLE_SUPERADMIN => 'Super Admin',
            ] + $peran;
        }

        return $peran;
    }

    /* =====================================================
       AKSES FITUR CRUD
    ===================================================== */

    /**
     * Apakah peran ini boleh memakai fitur
     * tertentu (tambah / ubah / hapus)?
     *
     * Superadmin selalu boleh. Peran lain
     * mengikuti pengaturan di tabel role_fitur
     * yang bisa diubah superadmin.
     */
    public function bolehFitur(string $fitur): bool
    {
        if ($this->isSuperadmin()) {
            return true;
        }

        if (! in_array(
            $this->role,
            RoleFitur::ROLE,
            true
        )) {
            return true;
        }

        return RoleFitur::aktif(
            (string) $this->role,
            $fitur
        );
    }
}

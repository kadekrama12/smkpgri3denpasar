<?php

namespace App\Models;

use App\Traits\Filterable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Tujuan & fungsi BKK.
 */
class BkkFungsi extends Model
{
    use Filterable;
    use HasFactory;

    protected $table = 'bkk_fungsi';

    protected $fillable = [
        'urutan',
        'judul',
        'deskripsi',
        'ikon',
        'is_active',
    ];

    protected $casts = [
        'urutan' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Hanya fungsi aktif.
     */
    public function scopeAktif($query)
    {
        return $query->where(
            'is_active',
            true
        );
    }

    /**
     * Urutan fungsi.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('urutan')
            ->orderBy('id');
    }

    /**
     * Ikon Bootstrap yang dipakai.
     */
    public function getIkonAttribute(?string $nilai): string
    {
        if ($nilai) {
            return $nilai;
        }

        return 'bi-check-circle';
    }
}

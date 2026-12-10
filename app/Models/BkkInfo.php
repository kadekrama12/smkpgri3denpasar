<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Data tunggal "Tentang BKK".
 *
 * Hanya dipakai satu baris: id = 1.
 */
class BkkInfo extends Model
{
    use HasFactory;

    protected $table = 'bkk_info';

    protected $fillable = [
        'judul',
        'deskripsi',
    ];

    /**
     * Ambil data tunggal (baris pertama).
     */
    public static function tunggal(): ?self
    {
        return static::query()
            ->orderBy('id')
            ->first();
    }
}

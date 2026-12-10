<?php

namespace App\Models;

use App\Traits\Filterable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Langkah "Alur Kegiatan" Prakerin.
 */
class PrakerinAlur extends Model
{
    use Filterable;
    use HasFactory;

    protected $table = 'prakerin_alur';

    protected $fillable = [
        'urutan',
        'judul',
        'deskripsi',
        'is_active',
    ];

    protected $casts = [
        'urutan' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Hanya langkah aktif.
     */
    public function scopeAktif($query)
    {
        return $query->where(
            'is_active',
            true
        );
    }

    /**
     * Urutan langkah.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('urutan')
            ->orderBy('id');
    }
}

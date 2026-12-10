<?php

namespace App\Models;

use App\Traits\Filterable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Info lowongan kerja BKK.
 */
class BkkLowongan extends Model
{
    use Filterable;
    use HasFactory;

    protected $table = 'bkk_lowongan';

    protected $fillable = [
        'posisi',
        'perusahaan',
        'tipe_kerja',
        'skills',
        'deskripsi',
        'link_detail',
        'logo_perusahaan',
        'batas_waktu',
        'jurusan',
        'is_active',
    ];

    protected $casts = [
        'skills' => 'array',
        'batas_waktu' => 'date',
        'is_active' => 'boolean',
    ];

    /**
     * Hanya lowongan aktif.
     */
    public function scopeAktif($query)
    {
        return $query->where(
            'is_active',
            true
        );
    }

    /**
     * Lowongan yang belum kedaluwarsa.
     *
     * Lowongan tanpa batas waktu dianggap
     * masih berjalan.
     */
    public function scopeBelumKedaluwarsa($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('batas_waktu')
                ->orWhereDate(
                    'batas_waktu',
                    '>=',
                    now()->toDateString()
                );
        });
    }

    /**
     * Urutan: yang paling baru dulu.
     */
    public function scopeTerbaru($query)
    {
        return $query->orderByDesc(
            'created_at'
        );
    }

    /**
     * Daftar skill (array).
     */
    public function getDaftarSkillAttribute(): array
    {
        if (! is_array($this->skills)) {
            return [];
        }

        return array_values(
            array_filter(
                array_map(
                    'trim',
                    $this->skills
                )
            )
        );
    }

    /**
     * Sudah lewat batas waktu?
     */
    public function getKedaluwarsaAttribute(): bool
    {
        if (! $this->batas_waktu) {
            return false;
        }

        return $this->batas_waktu->lt(
            now()->startOfDay()
        );
    }
}

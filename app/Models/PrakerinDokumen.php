<?php

namespace App\Models;

use App\Traits\Filterable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Dokumen Prakerin.
 *
 * Dua jenis sumber:
 *   - link   : tautan eksternal (wajib https)
 *   - upload : file diunggah (PDF/DOC/DOCX)
 */
class PrakerinDokumen extends Model
{
    use Filterable;
    use HasFactory;

    protected $table = 'prakerin_dokumen';

    protected $fillable = [
        'judul',
        'deskripsi',
        'tipe_label',
        'sumber',
        'url',
        'file_path',
        'tombol_teks',
        'is_active',
        'urutan',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'urutan' => 'integer',
    ];

    /**
     * Hanya dokumen aktif.
     */
    public function scopeAktif($query)
    {
        return $query->where(
            'is_active',
            true
        );
    }

    /**
     * Urutan dokumen.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('urutan')
            ->orderBy('id');
    }

    /**
     * Tautan tujuan tombol.
     */
    public function getTautanAttribute(): string
    {
        if ($this->sumber === 'upload'
            && $this->file_path
        ) {
            return asset(
                'storage/' . $this->file_path
            );
        }

        return $this->url ?: '#';
    }
}

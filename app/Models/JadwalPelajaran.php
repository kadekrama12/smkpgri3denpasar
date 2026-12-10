<?php

namespace App\Models;

use App\Traits\Filterable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalPelajaran extends Model
{
    use Filterable;
    use HasFactory;

    protected $table = 'jadwal_pelajaran';

    protected $fillable = [
        'judul',
        'kategori',
        'tahun_ajaran',
        'semester',
        'file_path',
        'file_size',
        'is_active',
    ];

    protected $casts = [
        'file_size' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Hanya data aktif.
     */
    public function scopeAktif($query)
    {
        return $query->where(
            'is_active',
            true
        );
    }

    /**
     * Filter per kategori.
     */
    public function scopeKategori(
        $query,
        string $kategori
    ) {
        return $query->where(
            'kategori',
            $kategori
        );
    }

    /**
     * Urutan terbaru (created_at desc).
     */
    public function scopeTerbaru($query)
    {
        return $query->orderByDesc(
            'created_at'
        );
    }

    /**
     * Nama kategori yang ditampilkan.
     */
    public function getKategoriLabelAttribute(): string
    {
        $daftar = config(
            'jadwal.kategori',
            []
        );

        return $daftar[$this->kategori]['label']
            ?? ucfirst(
                str_replace(
                    '_',
                    ' ',
                    (string) $this->kategori
                )
            );
    }

    /**
     * Nama singkat kategori.
     */
    public function getKategoriRingkasAttribute(): string
    {
        $daftar = config(
            'jadwal.kategori',
            []
        );

        return $daftar[$this->kategori]['ringkas']
            ?? $this->kategori_label;
    }

    /**
     * Warna badge Bootstrap untuk kategori.
     */
    public function getKategoriBadgeAttribute(): string
    {
        $daftar = config(
            'jadwal.kategori',
            []
        );

        return $daftar[$this->kategori]['badge']
            ?? 'secondary';
    }

    /**
     * Ikon kategori.
     */
    public function getKategoriIconAttribute(): string
    {
        $daftar = config(
            'jadwal.kategori',
            []
        );

        return $daftar[$this->kategori]['icon']
            ?? 'bi-file-earmark-pdf';
    }

    /**
     * Tautan file PDF (publik).
     */
    public function getUrlAttribute(): string
    {
        if (! $this->file_path) {
            return '#';
        }

        return asset(
            'storage/' . $this->file_path
        );
    }

    /**
     * Ukuran file yang mudah dibaca.
     */
    public function getUkuranAttribute(): string
    {
        $bytes = (int) $this->file_size;

        if ($bytes <= 0) {
            return '-';
        }

        if ($bytes < 1024) {
            return $bytes . ' B';
        }

        if ($bytes < 1048576) {
            return round(
                $bytes / 1024,
                1
            ) . ' KB';
        }

        return round(
            $bytes / 1048576,
            2
        ) . ' MB';
    }
}

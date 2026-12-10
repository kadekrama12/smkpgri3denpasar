<?php

namespace App\Models;

use App\Traits\Filterable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kesiswaan extends Model
{
    use Filterable;

    /**
     * Daftar kategori kegiatan kesiswaan.
     */
    public const KATEGORI = [
        'ekstrakurikuler' => 'Ekstrakurikuler',
        'tataterib_siswa' => 'Tata Tertib Siswa',
        'osis' => 'OSIS',
    ];

    /**
     * Tingkat struktur organisasi OSIS.
     *
     * Dipakai untuk menggambar hierarki
     * dari pimip leadership ke bidang.
     */
    public const TINGKAT = [
        1 => 'Pimpinan',
        2 => 'Wakil Ketua',
        3 => 'Sekretariat',
        4 => 'Divisi / Bidang',
    ];

    /**
     * Nama tabel memakai bentuk tunggal
     * supaya tidak menjadi "kesiswaans".
     */
    protected $table = 'kesiswaan';

    protected $fillable = [
        'kategori',
        'nama',
        'jabatan',
        'tingkat',
        'image',
        'deskripsi',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'tingkat' => 'integer',
    ];

    /**
     * Filter berdasarkan kategori.
     */
    public function scopeKategori($query, string $kategori)
    {
        return $query->where(
            'kategori',
            $kategori
        );
    }

    public function scopeAktif($query)
    {
        return $query->where(
            'is_active',
            true
        );
    }

    public function scopeOrdered($query)
    {
        return $query
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    /**
     * Urutan untuk struktur organisasi:
     * level paling atas dulu.
     */
    public function scopeStruktur($query)
    {
        return $query
            ->orderBy('tingkat')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    /**
     * Label kategori yang rapi.
     */
    public function getLabelKategoriAttribute(): string
    {
        return self::KATEGORI[$this->kategori]
            ?? 'Lainnya';
    }

    /**
     * Ikon sesuai kategori.
     */
    public function getIkonKategoriAttribute(): string
    {
        return self::ikonFor($this->kategori);
    }

    /**
     * Label tingkat struktur.
     */
    public function getLabelTingkatAttribute(): string
    {
        return self::TINGKAT[$this->tingkat]
            ?? 'Lainnya';
    }

    /**
     * Ikon untuk sebuah nilai kategori.
     *
     * Dipakai juga di view supaya ikon
     * tidak ditulis ulang di beberapa
     * tempat.
     */
    public static function ikonFor(string $kategori): string
    {
        return match ($kategori) {
            'ekstrakurikuler' => 'bi-trophy',
            'tataterib_siswa' => 'bi-shield-check',
            'osis' => 'bi-megaphone',
            default => 'bi-stars',
        };
    }

    /**
     * Slug URL untuk sebuah kategori.
     *
     * underscore diganti strip supaya
     * URL terlihat rapi:
     * /kesiswaan/tataterib-siswa
     */
    public static function slugFor(string $kategori): string
    {
        return str_replace('_', '-', $kategori);
    }
}

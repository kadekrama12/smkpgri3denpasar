<?php

namespace App\Models;

use App\Traits\Filterable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Partnership extends Model
{
    use Filterable;

    protected $table = 'partnership';

    protected $fillable = [
        'name',
        'logo',
        'url',
        'kategori',
        'deskripsi',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function scopeAktif($query)
    {
        return $query
            ->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    /**
     * Urutan untuk halaman publik: kolom
     * urutan dulu, lalu nama mitra.
     */
    public function scopeUrutanPublik($query)
    {
        return $query
            ->orderBy('sort_order')
            ->orderBy('name');
    }
}
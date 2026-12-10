<?php

namespace App\Models;

use App\Traits\Filterable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Galeri extends Model
{
    use Filterable;

    protected $table = 'galeri';

    protected $fillable = [
        'title',
        'caption',
        'image',
        'album',
        'lokasi',
        'is_large',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_large' => 'boolean',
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
            ->orderByDesc('id');
    }
}
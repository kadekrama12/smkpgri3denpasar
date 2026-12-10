<?php

namespace App\Models;

use App\Traits\Filterable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProgramKeahlian extends Model
{
    use Filterable;

    protected $table = 'program_keahlian';

    protected $fillable = [
        'slug',
        'title',
        'icon',
        'tagline',
        'description',
        'overview',
        'image',
        'images',
        'hero_image',
        'kompetensi',
        'fasilitas',
        'karier',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'images' => 'array',
        'kompetensi' => 'array',
        'fasilitas' => 'array',
        'karier' => 'array',
        'is_active' => 'boolean',
    ];

    public function scopeOrdered($query)
    {
        return $query
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public static function aktif()
    {
        return static::query()
            ->where('is_active', true)
            ->ordered()
            ->get();
    }
}
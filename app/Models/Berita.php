<?php

namespace App\Models;

use App\Traits\Filterable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Berita extends Model
{
    use Filterable;

    protected $table = 'berita';

    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'image',
        'kategori',
        'penulis',
        'published_at',
        'is_featured',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'published_at' => 'date',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function ($berita) {
            $berita->slug ??= static::makeSlug(
                $berita->title
            );
        });

        static::updating(function ($berita) {
            if (
                $berita->isDirty('title')
                && !$berita->isDirty('slug')
            ) {
                $berita->slug =
                    static::makeSlug(
                        $berita->title
                    );
            }
        });
    }

    public static function makeSlug($source)
    {
        $base = Str::slug($source);

        $slug = $base;
        $counter = 2;

        while (
            static::where('slug', $slug)
                ->exists()
        ) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    public function scopeAktif($query)
    {
        return $query
            ->where('is_active', true);
    }

    public function scopeTerbaru($query)
    {
        return $query
            ->orderByDesc(
                'published_at'
            )
            ->orderByDesc('id');
    }

    public function scopeFeatured($query)
    {
        return $query->where(
            'is_featured', true
        );
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

    /* =====================================================
       INTERAKSI: like, komentar, dilihat
    ===================================================== */

    public function likes()
    {
        return $this->hasMany(BeritaLike::class);
    }

    public function comments()
    {
        return $this->hasMany(BeritaComment::class);
    }

    public function views()
    {
        return $this->hasMany(BeritaView::class);
    }

    public function jumlahLike(): int
    {
        return $this->likes()->count();
    }

    public function jumlahKomentar(): int
    {
        return $this->comments()->aktif()->count();
    }

    public function jumlahDilihat(): int
    {
        return $this->views()->count();
    }
}
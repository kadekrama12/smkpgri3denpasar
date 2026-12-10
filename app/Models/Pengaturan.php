<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    protected $table = 'pengaturan';

    protected $fillable = [
        'site_name',
        'meta_title',
        'meta_description',
        'email',
        'telepon',
        'whatsapp',
        'alamat',
        'maps_url',
        'facebook',
        'instagram',
        'youtube',
        'tiktok',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public static function active()
    {
        return static::query()
            ->where('is_active', true)
            ->first();
    }
}
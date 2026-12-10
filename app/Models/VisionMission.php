<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisionMission extends Model
{
    protected $table = 'visi_misi';

    protected $fillable = [
        'title',
        'subtitle',
        'visi',
        'misi',
        'image',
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
<?php

namespace App\Models;

use App\Traits\Filterable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alumni extends Model
{
    use Filterable;

    protected $table = 'alumni';

    protected $fillable = [
        'nama',
        'nis',
        'program',
        'tahun_lulus',
        'jabatan',
        'perusahaan',
        'foto',
        'testimoni',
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
            ->orderByDesc('id');
    }

    public function getRouteKeyName()
    {
        return 'id';
    }
}
<?php

namespace App\Models;

use App\Traits\Filterable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BeritaComment extends Model
{
    use Filterable;

    protected $fillable = [
        'berita_id',
        'nama',
        'pesan',
        'email',
        'is_active',
        'fingerprint',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function berita()
    {
        return $this->belongsTo(Berita::class);
    }

    /**
     * Hanya komentar yang disetujui
     * yang tampil di halaman depan.
     */
    public function scopeAktif($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeTerbaru($query)
    {
        return $query
            ->orderByDesc('created_at')
            ->orderByDesc('id');
    }
}
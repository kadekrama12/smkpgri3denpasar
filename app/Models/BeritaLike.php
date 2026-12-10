<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BeritaLike extends Model
{
    protected $fillable = [
        'berita_id',
        'fingerprint',
    ];

    public function berita()
    {
        return $this->belongsTo(Berita::class);
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Fasilitas;
use Illuminate\Http\Request;

class FasilitasController extends Controller
{
    /**
     * Halaman publik daftar fasilitas.
     *
     * 5 data per halaman. Tombol
     * pagination otomatis muncul kalau
     * data sudah lebih dari 5.
     */
    public function index()
    {
        $items = Fasilitas::aktif()
            ->ordered()
            ->paginate(5);

        return view(
            'fasilitas.index',
            compact('items')
        );
    }
}
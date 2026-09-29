<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function profil()
    {
        return view('tentang.profil');
    }


    /**
     * Sejarah Sekolah
     */
    public function sejarah()
    {
        return view('tentang.sejarah');
    }


    /**
     * Visi & Misi
     */
    public function visiMisi()
    {
        return view('tentang.visi-misi');
    }
}

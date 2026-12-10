<?php

namespace App\Http\Controllers;

use App\Models\SchoolProfile;

class ProfilController extends Controller
{
    public function index()
    {
        $schoolProfile = SchoolProfile::where('is_active', true)
            ->first();

        return view('profil.index', compact('schoolProfile'));
    }
}
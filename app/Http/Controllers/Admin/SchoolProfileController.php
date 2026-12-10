<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolProfile;
use Illuminate\Http\Request;

class SchoolProfileController extends Controller
{
    public function index()
    {
        $profile = SchoolProfile::first();

        return view('admin.beranda.profil.index', compact('profile'));
    }

    public function create()
    {
        $profile = SchoolProfile::first();

        if ($profile) {
            return redirect()
                ->route('admin.beranda.profil.index')
                ->with(
                    'info',
                    'Profil Singkat sudah tersedia. Silakan gunakan tombol Edit.'
                );
        }

        return view('admin.beranda.profil.create');
    }

    public function store(Request $request)
    {
        if (SchoolProfile::exists()) {
            return redirect()
                ->route('admin.beranda.profil.index')
                ->with('info', 'Profil Singkat sudah tersedia.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',

            'description' => 'required|string',

            'youtube_url' => [
                'nullable',
                'url',
                'max:500',
            ],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        SchoolProfile::create($validated);

        return redirect()
            ->route('admin.beranda.profil.index')
            ->with(
                'success',
                'Profil Singkat berhasil ditambahkan.'
            );
    }

    public function edit(SchoolProfile $profile)
    {
        return view(
            'admin.beranda.profil.edit',
            compact('profile')
        );
    }

    public function update(Request $request, SchoolProfile $profile)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',

            'description' => 'required|string',

            'youtube_url' => [
                'nullable',
                'url',
                'max:500',
            ],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $profile->update($validated);

        return redirect()
            ->route('admin.beranda.profil.index')
            ->with(
                'success',
                'Profil Singkat berhasil diperbarui.'
            );
    }

    public function destroy(SchoolProfile $profile)
    {
        $profile->delete();

        return redirect()
            ->route('admin.beranda.profil.index')
            ->with(
                'success',
                'Profil Singkat berhasil dihapus.'
            );
    }

    public function toggle(SchoolProfile $profile)
    {
        $profile->update([
            'is_active' => !$profile->is_active,
        ]);

        return back()->with(
            'success',
            $profile->is_active
                ? 'Profil Singkat diaktifkan.'
                : 'Profil Singkat dinonaktifkan.'
        );
    }
}
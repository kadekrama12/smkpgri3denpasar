<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan;
use Illuminate\Http\Request;

class PengaturanController extends Controller
{
    public function index()
    {
        $settings =
            Pengaturan::first();

        return view(
            'admin.pengaturan.index',
            compact('settings')
        );
    }

    public function edit()
    {
        $settings =
            Pengaturan::first();

        return view(
            'admin.pengaturan.edit',
            compact('settings')
        );
    }

    public function update(
        Request $request
    ) {
        $settings =
            Pengaturan::first();

        $validated = $request->validate([
            'site_name' =>
                'required|string|max:255',

            'meta_title' =>
                'nullable|string|max:255',

            'meta_description' =>
                'nullable|string|max:500',

            'email' =>
                'nullable|email|max:255',

            'telepon' =>
                'nullable|string|max:50',

            'whatsapp' =>
                'nullable|string|max:50',

            'alamat' =>
                'nullable|string',

            'maps_url' =>
                'nullable|url|max:500',

            'facebook' =>
                'nullable|url|max:500',

            'instagram' =>
                'nullable|url|max:500',

            'youtube' =>
                'nullable|url|max:500',

            'tiktok' =>
                'nullable|url|max:500',
        ]);

        $validated['is_active'] =
            $request->boolean('is_active');


        if ($settings) {
            $settings->update($validated);
        } else {
            Pengaturan::create($validated);
        }

        return redirect()
            ->route('admin.pengaturan.index')
            ->with(
                'success',
                'Pengaturan berhasil disimpan.'
            );
    }
}
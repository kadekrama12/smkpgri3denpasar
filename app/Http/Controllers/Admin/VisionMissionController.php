<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VisionMission;
use App\Traits\HandlesImageUpload;
use Illuminate\Http\Request;

class VisionMissionController extends Controller
{
    use HandlesImageUpload;

    public function index()
    {
        $visiMisi =
            VisionMission::first();

        return view(
            'admin.visi.index',
            compact('visiMisi')
        );
    }

    public function edit()
    {
        $visiMisi =
            VisionMission::first();

        return view(
            'admin.visi.edit',
            compact('visiMisi')
        );
    }

    public function update(
        Request $request
    ) {
        $visiMisi =
            VisionMission::first();

        $validated = $request->validate([
            'title' =>
                'required|string|max:255',

            'subtitle' =>
                'nullable|string|max:255',

            'visi' => 'nullable|string',

            'misi' => 'nullable|string',

            'image' =>
                'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $validated['image'] =
            $this->resolveImage(
                $request,
                $visiMisi?->image,
                'image',
                'visi'
            );

        $validated['is_active'] =
            $request->boolean('is_active');


        if ($visiMisi) {
            $visiMisi->update($validated);
        } else {
            VisionMission::create($validated);
        }

        return redirect()
            ->route('admin.visi.index')
            ->with(
                'success',
                'Visi & misi berhasil disimpan.'
            );
    }
}
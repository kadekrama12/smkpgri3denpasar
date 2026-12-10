<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\ListFilter;
use App\Models\Alumni;
use App\Traits\HandlesImageUpload;
use Illuminate\Http\Request;

class AlumniController extends Controller
{
    use HandlesImageUpload;

    public function index(Request $request)
    {
        $filter = new ListFilter([
            'search' => [
                'nama',
                'nis',
                'program',
                'jabatan',
                'perusahaan',
            ],

            'sort' => [
                'az' => ['nama', 'asc'],
                'za' => ['nama', 'desc'],
                'terbaru' => ['created_at', 'desc'],
                'terlama' => ['created_at', 'asc'],
            ],

            'date' => 'created_at',

            'status' => 'is_active',
        ]);

        $items = $filter->apply(
                Alumni::query(),
                $request
            )
            ->paginate($filter->perPage($request))
            ->withQueryString();

        return view(
            'admin.alumni.index',
            [
                'items' => $items,
                'filter' => $filter->meta($request),
            ]
        );
    }

    public function create()
    {
        return view('admin.alumni.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' =>
                'required|string|max:255',

            'nis' =>
                'nullable|string|max:50',

            'program' =>
                'nullable|string|max:255',

            'tahun_lulus' =>
                'nullable|string|max:20',

            'jabatan' =>
                'nullable|string|max:255',

            'perusahaan' =>
                'nullable|string|max:255',

            'testimoni' =>
                'nullable|string',

            'sort_order' =>
                'nullable|integer|min:0',

            'foto' =>
                'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $validated['foto'] =
            $this->storeImage(
                $request,
                'foto',
                'alumni'
            );

        $validated['is_active'] =
            $request->boolean('is_active');

        Alumni::create($validated);

        return redirect()
            ->route('admin.alumni.index')
            ->with(
                'success',
                'Alumni berhasil ditambahkan.'
            );
    }

    public function edit(Alumni $alumni)
    {
        return view(
            'admin.alumni.edit',
            [
                'item' => $alumni,
            ]
        );
    }

    public function update(
        Request $request,
        Alumni $alumni
    ) {
        $validated = $request->validate([
            'nama' =>
                'required|string|max:255',

            'nis' =>
                'nullable|string|max:50',

            'program' =>
                'nullable|string|max:255',

            'tahun_lulus' =>
                'nullable|string|max:20',

            'jabatan' =>
                'nullable|string|max:255',

            'perusahaan' =>
                'nullable|string|max:255',

            'testimoni' =>
                'nullable|string',

            'sort_order' =>
                'nullable|integer|min:0',

            'foto' =>
                'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $validated['foto'] =
            $this->resolveImage(
                $request,
                $alumni->foto,
                'foto',
                'alumni'
            );

        $validated['is_active'] =
            $request->boolean('is_active');

        $alumni->update($validated);

        return redirect()
            ->route('admin.alumni.index')
            ->with(
                'success',
                'Alumni berhasil diperbarui.'
            );
    }

    public function destroy(Alumni $alumni)
    {
        $this->deleteImage(
            $alumni->foto
        );

        $alumni->delete();

        return back()->with(
            'success',
            'Alumni berhasil dihapus.'
        );
    }

    public function toggle(Alumni $alumni)
    {
        $alumni->update([
            'is_active' => !$alumni->is_active,
        ]);

        return back()->with(
            'success',
            $alumni->is_active
                ? 'Alumni diaktifkan.'
                : 'Alumni dinonaktifkan.'
        );
    }

    /**
     * Halaman publik daftar alumni.
     *
     * 6 data per halaman supaya grid-nya
     * tetap rapi (3 kolom x 2 baris).
     * Tombol pagination otomatis muncul
     * kalau data sudah lebih dari 6.
     */
    public function publicIndex()
    {
        $items = Alumni::aktif()
            ->ordered()
            ->paginate(6);

        return view(
            'alumnis.alumni',
            compact('items')
        );
    }
}
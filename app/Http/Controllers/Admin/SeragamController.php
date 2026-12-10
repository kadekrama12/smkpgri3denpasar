<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\ListFilter;
use App\Models\Seragam;
use App\Traits\HandlesImageUpload;
use Illuminate\Http\Request;

class SeragamController extends Controller
{
    use HandlesImageUpload;

    public function index(Request $request)
    {
        $filter = new ListFilter([
            'search' => [
                'day',
                'title',
                'description',
            ],

            'sort' => [
                'az' => ['title', 'asc'],
                'za' => ['title', 'desc'],
                'terbaru' => ['created_at', 'desc'],
                'terlama' => ['created_at', 'asc'],
            ],

            'date' => 'created_at',

            'status' => 'is_active',
        ]);

        $items = $filter->apply(
                Seragam::query(),
                $request
            )
            ->paginate($filter->perPage($request))
            ->withQueryString();

        return view(
            'admin.seragam.index',
            [
                'items' => $items,
                'filter' => $filter->meta($request),
            ]
        );
    }

    public function create()
    {
        return view('admin.seragam.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'day' =>
                'required|string|max:50',

            'title' =>
                'required|string|max:255',

            'sort_order' =>
                'nullable|integer|min:0',

            /*
             | Foto tidak wajib diunggah.
             | Daftar seragam bisa diisi
             | lebih dulu tanpa foto, lalu
             | foto ditambahkan dari halaman
             | edit.
             */
            'image' =>
                'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',

            /*
             | Titik fokus foto saat di-crop.
             | Hanya nilai yang didukung yang
             | boleh dipakai.
             */
            'object_position' =>
                'nullable|string|max:50',
        ]);

        $validated['object_position'] =
            $this->validasiPosisi(
                $validated['object_position'] ?? null
            );

        $validated['image'] =
            $this->storeImage(
                $request,
                'image',
                'seragam'
            );

        $validated['is_active'] =
            $request->boolean('is_active');

        Seragam::create($validated);

        return redirect()
            ->route('admin.seragam.index')
            ->with(
                'success',
                'Data seragam berhasil ditambahkan.'
            );
    }

    public function edit(Seragam $seragam)
    {
        return view(
            'admin.seragam.edit',
            [
                'item' => $seragam,
            ]
        );
    }

    public function update(
        Request $request,
        Seragam $seragam
    ) {
        $validated = $request->validate([
            'day' =>
                'required|string|max:50',

            'title' =>
                'required|string|max:255',

            'sort_order' =>
                'nullable|integer|min:0',

            /*
             | Foto tidak wajib diunggah.
             | Daftar seragam bisa diisi
             | lebih dulu tanpa foto, lalu
             | foto ditambahkan dari halaman
             | edit.
             */
            'image' =>
                'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',

            /*
             | Titik fokus foto saat di-crop.
             | Hanya nilai yang didukung yang
             | boleh dipakai.
             */
            'object_position' =>
                'nullable|string|max:50',
        ]);

        $validated['object_position'] =
            $this->validasiPosisi(
                $validated['object_position'] ?? null
            );

        $validated['image'] =
            $this->resolveImage(
                $request,
                $seragam->image,
                'image',
                'seragam'
            );

        $validated['is_active'] =
            $request->boolean('is_active');

        $seragam->update($validated);

        return redirect()
            ->route('admin.seragam.index')
            ->with(
                'success',
                'Data seragam berhasil diperbarui.'
            );
    }

    /**
     * Pastikan nilai object_position didukung.
     *
     * Nilai yang tidak dikenal diganti ke
     * "center center" supaya style inline tetap
     * valid.
     */
    protected function validasiPosisi(
        ?string $nilai
    ): string {
        $nilai = trim((string) $nilai);

        $pilihan = [
            'center center',
            'center top',
            'center 25%',
            'center bottom',
            'left center',
            'right center',
        ];

        if ($nilai === '') {
            return 'center center';
        }

        if (! in_array($nilai, $pilihan, true)) {
            return 'center center';
        }

        return $nilai;
    }


    public function destroy(Seragam $seragam)
    {
        $this->deleteImage(
            $seragam->image
        );

        $seragam->delete();

        return back()->with(
            'success',
            'Data seragam berhasil dihapus.'
        );
    }

    public function toggle(Seragam $seragam)
    {
        $seragam->update([
            'is_active' => !$seragam->is_active,
        ]);

        return back()->with(
            'success',
            $seragam->is_active
                ? 'Data seragam diaktifkan.'
                : 'Data seragam dinonaktifkan.'
        );
    }
}
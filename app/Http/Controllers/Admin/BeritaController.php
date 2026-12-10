<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\ListFilter;
use App\Models\Berita;
use App\Traits\HandlesImageUpload;
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    use HandlesImageUpload;

    public function index(Request $request)
    {
        $filter = new ListFilter([
            'search' => [
                'title',
                'kategori',
                'penulis',
                'excerpt',
            ],

            'sort' => [
                'az' => ['title', 'asc'],
                'za' => ['title', 'desc'],
                'terbaru' => ['created_at', 'desc'],
                'terlama' => ['created_at', 'asc'],
            ],

            /* Berita memakai tanggal publikasi. */
            'date' => 'published_at',

            'status' => 'is_active',
        ]);

        $items = $filter->apply(
                Berita::query(),
                $request
            )
            ->paginate($filter->perPage($request))
            ->withQueryString();

        return view(
            'admin.berita.index',
            [
                'items' => $items,
                'filter' => $filter->meta($request),
            ]
        );
    }

    /**
     * Public methods (index, show, like, komentar)
     * sudah dipindah ke
     * App\Http\Controllers\BeritaController
     * supaya halaman depan tidak
     * bergantung pada controller admin.
     */
    public function create()
    {
        return view('admin.berita.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' =>
                'required|string|max:255',

            'slug' =>
                'nullable|string|max:180',

            'excerpt' =>
                'nullable|string|max:500',

            'content' =>
                'nullable|string',

            'kategori' =>
                'nullable|string|max:100',

            'penulis' =>
                'nullable|string|max:255',

            'published_at' =>
                'nullable|date',

            'sort_order' =>
                'nullable|integer|min:0',

            'image' =>
                'required|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $validated['image'] =
            $this->storeImage(
                $request,
                'image',
                'berita'
            );

        $validated['is_active'] =
            $request->boolean('is_active');

        $validated['is_featured'] =
            $request->boolean('is_featured');

        Berita::create($validated);

        return redirect()
            ->route('admin.berita.index')
            ->with(
                'success',
                'Berita berhasil ditambahkan.'
            );
    }

    public function edit(Berita $berita)
    {
        return view(
            'admin.berita.edit',
            [
                'item' => $berita,
            ]
        );
    }

    public function update(
        Request $request,
        Berita $berita
    ) {
        $validated = $request->validate([
            'title' =>
                'required|string|max:255',

            'slug' =>
                'nullable|string|max:180',

            'excerpt' =>
                'nullable|string|max:500',

            'content' =>
                'nullable|string',

            'kategori' =>
                'nullable|string|max:100',

            'penulis' =>
                'nullable|string|max:255',

            'published_at' =>
                'nullable|date',

            'sort_order' =>
                'nullable|integer|min:0',

            'image' =>
                'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $validated['image'] =
            $this->resolveImage(
                $request,
                $berita->image,
                'image',
                'berita'
            );

        $validated['is_active'] =
            $request->boolean('is_active');

        $validated['is_featured'] =
            $request->boolean('is_featured');

        $berita->update($validated);

        return redirect()
            ->route('admin.berita.index')
            ->with(
                'success',
                'Berita berhasil diperbarui.'
            );
    }

    public function destroy(Berita $berita)
    {
        $this->deleteImage(
            $berita->image
        );

        $berita->delete();

        return back()->with(
            'success',
            'Berita berhasil dihapus.'
        );
    }

    public function toggle(Berita $berita)
    {
        $berita->update([
            'is_active' => !$berita->is_active,
        ]);

        return back()->with(
            'success',
            $berita->is_active
                ? 'Berita diaktifkan.'
                : 'Berita dinonaktifkan.'
        );
    }
}
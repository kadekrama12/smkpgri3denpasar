<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\ListFilter;
use App\Models\Fasilitas;
use App\Traits\HandlesImageUpload;
use Illuminate\Http\Request;

class FasilitasController extends Controller
{
    use HandlesImageUpload;

    /**
     * Daftar fasilitas.
     *
     * 5 data per halaman. Tombol pagination
     * otomatis muncul kalau data sudah
     * lebih dari 5.
     */
    public function index(Request $request)
    {
        $filter = new ListFilter([
            'search' => [
                'nama',
                'deskripsi',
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
                Fasilitas::query(),
                $request
            )
            ->paginate($filter->perPage($request))
            ->withQueryString();

        $total = Fasilitas::query()->count();

        return view(
            'admin.fasilitas.index',
            [
                'items' => $items,
                'filter' => $filter->meta($request),
                'total' => $total,
            ]
        );
    }

    /**
     * Form tambah.
     */
    public function create()
    {
        return view('admin.fasilitas.create');
    }

    /**
     * Simpan data baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string|max:500',
            'sort_order' => 'nullable|integer|min:0',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $validated['image'] =
            $this->storeImage(
                $request,
                'image',
                'fasilitas'
            );

        $validated['is_active'] =
            $request->boolean('is_active');

        Fasilitas::create($validated);

        return redirect()
            ->route('admin.fasilitas.index')
            ->with(
                'success',
                'Fasilitas berhasil ditambahkan.'
            );
    }

    /**
     * Form ubah.
     */
    public function edit(Fasilitas $fasilitas)
    {
        return view(
            'admin.fasilitas.edit',
            compact('fasilitas')
        );
    }

    /**
     * Simpan perubahan.
     */
    public function update(
        Request $request,
        Fasilitas $fasilitas
    ) {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string|max:500',
            'sort_order' => 'nullable|integer|min:0',
            'image' =>
                'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $validated['image'] =
            $this->resolveImage(
                $request,
                $fasilitas->image,
                'image',
                'fasilitas'
            );

        $validated['is_active'] =
            $request->boolean('is_active');

        $fasilitas->update($validated);

        return redirect()
            ->route('admin.fasilitas.index')
            ->with(
                'success',
                'Fasilitas berhasil diperbarui.'
            );
    }

    /**
     * Hapus fasilitas beserta fotonya.
     */
    public function destroy(Fasilitas $fasilitas)
    {
        $this->deleteImage(
            $fasilitas->image
        );

        $fasilitas->delete();

        return back()->with(
            'success',
            'Fasilitas berhasil dihapus.'
        );
    }

    /**
     * Sembunyikan / tampilkan.
     */
    public function toggle(Fasilitas $fasilitas)
    {
        $fasilitas->update([
            'is_active' => !$fasilitas->is_active,
        ]);

        return back()->with(
            'success',
            $fasilitas->is_active
                ? 'Fasilitas ditampilkan.'
                : 'Fasilitas disembunyikan.'
        );
    }
}
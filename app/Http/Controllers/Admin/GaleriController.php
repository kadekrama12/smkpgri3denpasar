<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\ListFilter;
use App\Models\Galeri;
use App\Traits\HandlesImageUpload;
use Illuminate\Http\Request;

class GaleriController extends Controller
{
    use HandlesImageUpload;

    public function index(Request $request)
    {
        $filter = new ListFilter([
            'search' => [
                'title',
                'caption',
                'album',
                'lokasi',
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
                Galeri::query(),
                $request
            )
            ->paginate($filter->perPage($request))
            ->withQueryString();

        return view(
            'admin.galeri.index',
            [
                'items' => $items,
                'filter' => $filter->meta($request),
            ]
        );
    }

    public function create()
    {
        return view('admin.galeri.create');
    }

    public function store(Request $request)
    {
        /*
         | Form galeri sengaja hanya punya
         | satu isian: file foto.
         |
         | Kolom title tetap terisi otomatis
         | dari nama file karena kolomnya di
         | database tidak boleh kosong.
        */
        $validated = $request->validate([
            'image' =>
                'required|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $validated['image'] =
            $this->storeImage(
                $request,
                'image',
                'galeri'
            );

        $validated['title'] =
            $this->titleFromFile($request);

        /* Kolom ini tidak lagi diisi
           dari form */
        $validated['album'] = null;
        $validated['caption'] = null;
        $validated['lokasi'] = null;

        $validated['sort_order'] = 0;

        $validated['is_active'] = true;
        $validated['is_large'] = false;

        Galeri::create($validated);

        return redirect()
            ->route('admin.galeri.index')
            ->with(
                'success',
                'Foto berhasil diunggah.'
            );
    }

    /**
     * Ambil judul otomatis dari nama file.
     *
     * Contoh: "Foto-Praktik-Kejuruan.jpg"
     * menjadi "Foto Praktik Kejuruan".
     *
     * Dipakai karena kolom title di database
     * tidak boleh kosong, sementara form
     * sekarang hanya berisi file foto.
     */
    protected function titleFromFile(Request $request): string
    {
        $file = $request->file('image');

        if (! $file) {
            return 'Foto Galeri';
        }

        $nama = pathinfo(
            $file->getClientOriginalName(),
            PATHINFO_FILENAME
        );

        $nama = str_replace(
            ['-', '_'],
            ' ',
            $nama
        );

        $nama = trim(
            preg_replace('/\s+/', ' ', $nama)
        );

        if ($nama === '') {
            return 'Foto Galeri';
        }

        return \Illuminate\Support\Str::limit(
            $nama,
            255,
            ''
        );
    }

    public function edit(Galeri $galeri)
    {
        return view(
            'admin.galeri.edit',
            [
                'item' => $galeri,
            ]
        );
    }

    public function update(
        Request $request,
        Galeri $galeri
    ) {
        /*
         | Halaman edit hanya berfungsi
         | mengganti file foto.
        */
        $validated = $request->validate([
            'image' =>
                'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $validated['image'] =
            $this->resolveImage(
                $request,
                $galeri->image,
                'image',
                'galeri'
            );

        /*
         | is_active dan is_large tidak lagi
         | diatur dari form. Status aktif
         | hanya berubah lewat tombol
         | toggle di halaman daftar.
        */
        $galeri->update($validated);

        return redirect()
            ->route('admin.galeri.index')
            ->with(
                'success',
                'Foto galeri berhasil diperbarui.'
            );
    }

    public function destroy(Galeri $galeri)
    {
        $this->deleteImage(
            $galeri->image
        );

        $galeri->delete();

        return back()->with(
            'success',
            'Foto galeri berhasil dihapus.'
        );
    }

    public function toggle(Galeri $galeri)
    {
        $galeri->update([
            'is_active' => !$galeri->is_active,
        ]);

        return back()->with(
            'success',
            $galeri->is_active
                ? 'Foto diaktifkan.'
                : 'Foto dinonaktifkan.'
        );
    }
}
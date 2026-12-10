<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\ListFilter;
use App\Models\Kesiswaan;
use App\Traits\HandlesImageUpload;
use Illuminate\Http\Request;

class KesiswaanController extends Controller
{
    use HandlesImageUpload;

    /**
     * Daftar kegiatan kesiswaan.
     *
     * Bisa difilter per kategori lewat
     * query ?kategori=osis.
     *
     * 9 per halaman supaya grid di
     * dashboard tetap rapi (3 kolom).
     */
    public function index(Request $request)
    {
        $filter = new ListFilter([
            'search' => [
                'nama',
                'jabatan',
                'tingkat',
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

            'categoryColumn' => 'kategori',

            'category' => array_keys(
                Kesiswaan::KATEGORI
            ),
        ]);

        $items = $filter->apply(
                Kesiswaan::query(),
                $request
            )
            ->ordered()
            ->paginate($filter->perPage($request))
            ->withQueryString();

        $jumlahPerKategori = [];

        foreach (array_keys(Kesiswaan::KATEGORI) as $key) {
            $jumlahPerKategori[$key] =
                Kesiswaan::query()
                    ->kategori($key)
                    ->count();
        }

        return view(
            'admin.kesiswaan.index',
            [
                'items' => $items,
                'filter' => $filter->meta($request),
                'kategori' => $filter->meta($request)['kategori'],
                'jumlahPerKategori' => $jumlahPerKategori,
            ]
        );
    }

    /**
     * Form tambah.
     */
    public function create(Request $request)
    {
        return view(
            'admin.kesiswaan.create',
            [
                'kategoriTerpilih' =>
                    $request->query('kategori')
                    ?? 'ekstrakurikuler',
            ]
        );
    }

    /**
     * Simpan data baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori' =>
                'required|string|in:' .
                implode(
                    ',',
                    array_keys(Kesiswaan::KATEGORI)
                ),

            'nama' => 'required|string|max:255',

            'jabatan' =>
                'nullable|string|max:100',

            'tingkat' =>
                'nullable|integer|min:1|max:' .
                count(Kesiswaan::TINGKAT),

            'deskripsi' =>
                'nullable|string|max:500',

            'sort_order' =>
                'nullable|integer|min:0',

            'image' =>
                'required|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $validated['image'] =
            $this->storeImage(
                $request,
                'image',
                'kesiswaan'
            );

        $validated['tingkat'] =
            $validated['tingkat'] ?? 1;

        $validated['is_active'] =
            $request->boolean('is_active');

        Kesiswaan::create($validated);

        return redirect()
            ->route('admin.kesiswaan.index')
            ->with(
                'success',
                'Kegiatan kesiswaan berhasil ditambahkan.'
            );
    }

    /**
     * Form ubah.
     */
    public function edit(Kesiswaan $kesiswaan)
    {
        return view(
            'admin.kesiswaan.edit',
            compact('kesiswaan')
        );
    }

    /**
     * Simpan perubahan.
     */
    public function update(
        Request $request,
        Kesiswaan $kesiswaan
    ) {
        $validated = $request->validate([
            'kategori' =>
                'required|string|in:' .
                implode(
                    ',',
                    array_keys(Kesiswaan::KATEGORI)
                ),

            'nama' => 'required|string|max:255',

            'jabatan' =>
                'nullable|string|max:100',

            'tingkat' =>
                'nullable|integer|min:1|max:' .
                count(Kesiswaan::TINGKAT),

            'deskripsi' =>
                'nullable|string|max:500',

            'sort_order' =>
                'nullable|integer|min:0',

            'image' =>
                'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $validated['image'] =
            $this->resolveImage(
                $request,
                $kesiswaan->image,
                'image',
                'kesiswaan'
            );

        $validated['tingkat'] =
            $validated['tingkat'] ?? 1;

        $validated['is_active'] =
            $request->boolean('is_active');

        $kesiswaan->update($validated);

        return redirect()
            ->route('admin.kesiswaan.index')
            ->with(
                'success',
                'Kegiatan kesiswaan berhasil diperbarui.'
            );
    }

    /**
     * Hapus kegiatan beserta fotonya.
     */
    public function destroy(Kesiswaan $kesiswaan)
    {
        $this->deleteImage(
            $kesiswaan->image
        );

        $kesiswaan->delete();

        return back()->with(
            'success',
            'Kegiatan kesiswaan berhasil dihapus.'
        );
    }

    /**
     * Sembunyikan / tampilkan.
     */
    public function toggle(Kesiswaan $kesiswaan)
    {
        $kesiswaan->update([
            'is_active' => !$kesiswaan->is_active,
        ]);

        return back()->with(
            'success',
            $kesiswaan->is_active
                ? 'Kegiatan ditampilkan.'
                : 'Kegiatan disembunyikan.'
        );
    }
}
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PartnershipRequest;
use App\Models\Partnership;
use App\Support\ListFilter;
use App\Traits\HandlesImageUpload;
use Illuminate\Http\Request;

class PartnershipController extends Controller
{
    use HandlesImageUpload;

    public function index(Request $request)
    {
        /*
         | Kategori diambil dari data yang ada,
         | supaya kategori custom dari admin
         | juga bisa dipakai sebagai filter.
         */
        $daftarKategori = $this->daftarKategori();

        $filter = new ListFilter([
            'search' => [
                'name',
                'kategori',
                'deskripsi',
                'url',
            ],

            'sort' => [
                'az' => ['name', 'asc'],
                'za' => ['name', 'desc'],
                'terbaru' => ['created_at', 'desc'],
                'terlama' => ['created_at', 'asc'],
            ],

            'date' => 'created_at',

            'status' => 'is_active',

            'categoryColumn' => 'kategori',

            'category' => $daftarKategori,
        ]);

        $items = $filter->apply(
                Partnership::query(),
                $request
            )
            ->paginate($filter->perPage($request))
            ->withQueryString();

        return view(
            'admin.partnership.index',
            [
                'items' => $items,
                'filter' => $filter->meta($request),
                'opsiKategori' => $this->opsiKategori(),
            ]
        );
    }

    public function create()
    {
        return view(
            'admin.partnership.create',
            [
                'item' => new Partnership(),
                'opsiKategori' => $this->opsiKategori(),
            ]
        );
    }

    public function store(PartnershipRequest $request)
    {
        $validated = $request->validated();

        $validated['logo'] =
            $this->storeImage(
                $request,
                'logo',
                config('humas.folder_mitra', 'partnership')
            );

        $validated['is_active'] =
            $request->boolean('is_active');

        Partnership::create($validated);

        return redirect()
            ->route('admin.partnership.index')
            ->with(
                'success',
                'Mitra berhasil ditambahkan.'
            );
    }

    public function edit(Partnership $partnership)
    {
        return view(
            'admin.partnership.edit',
            [
                'item' => $partnership,
                'opsiKategori' => $this->opsiKategori(),
            ]
        );
    }

    public function update(
        PartnershipRequest $request,
        Partnership $partnership
    ) {
        $validated = $request->validated();

        $validated['logo'] =
            $this->resolveImage(
                $request,
                $partnership->logo,
                'logo',
                config('humas.folder_mitra', 'partnership')
            );

        $validated['is_active'] =
            $request->boolean('is_active');

        $partnership->update($validated);

        return redirect()
            ->route('admin.partnership.index')
            ->with(
                'success',
                'Mitra berhasil diperbarui.'
            );
    }

    public function destroy(Partnership $partnership)
    {
        /* File logo ikut dihapus. */
        $this->deleteImage(
            $partnership->logo
        );

        $partnership->delete();

        return back()->with(
            'success',
            'Mitra berhasil dihapus.'
        );
    }

    public function toggle(Partnership $partnership)
    {
        $partnership->update([
            'is_active' => !$partnership->is_active,
        ]);

        return back()->with(
            'success',
            $partnership->is_active
                ? 'Mitra diaktifkan.'
                : 'Mitra dinonaktifkan.'
        );
    }

    /**
     * Saran kategori (datalist) untuk form.
     */
    protected function opsiKategori(): array
    {
        return config(
            'humas.kategori_mitra',
            []
        );
    }

    /**
     * Nilai kategori yang boleh dipakai di
     * query string (whitelist).
     *
     * Diambil dari data yang ada supaya
     * kategori custom dari admin ikut bisa
     * difilter.
     */
    protected function daftarKategori(): array
    {
        $nilai = [];

        $daftar = Partnership::query()
            ->whereNotNull('kategori')
            ->where('kategori', '!=', '')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori')
            ->all();

        foreach ($daftar as $satu) {
            $nilai[$satu] = $satu;
        }

        return $nilai;
    }
}

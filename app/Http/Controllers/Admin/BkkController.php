<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BkkFungsiRequest;
use App\Http\Requests\Admin\BkkInfoRequest;
use App\Http\Requests\Admin\BkkLowonganRequest;
use App\Models\BkkFungsi;
use App\Models\BkkInfo;
use App\Models\BkkLowongan;
use App\Support\ListFilter;
use App\Traits\HandlesImageUpload;
use Illuminate\Http\Request;

class BkkController extends Controller
{
    use HandlesImageUpload;

    /*
    |=======================================================================
    | TENTANG BKK (DATA TUNGGAL)
    |=======================================================================
    */

    public function index()
    {
        $info = BkkInfo::tunggal()
            ?: new BkkInfo();

        return view(
            'admin.bkk.index',
            [
                'info' => $info,
            ]
        );
    }

    public function updateInfo(BkkInfoRequest $request)
    {
        $validated = $request->validated();

        $info = BkkInfo::tunggal();

        if (! $info) {
            BkkInfo::create($validated);

            $pesan =
                'Tentang BKK berhasil ditambahkan.';
        } else {
            $info->update($validated);

            $pesan =
                'Tentang BKK berhasil diperbarui.';
        }

        return redirect()
            ->route('admin.bkk.index')
            ->with('success', $pesan);
    }

    /*
    |=======================================================================
    | TUJUAN & FUNGSI
    |=======================================================================
    */

    public function fungsi(Request $request)
    {
        $filter = new ListFilter([
            'search' => [
                'judul',
                'deskripsi',
            ],

            'sort' => [
                'az' => ['judul', 'asc'],
                'za' => ['judul', 'desc'],
                'terbaru' => ['created_at', 'desc'],
                'terlama' => ['created_at', 'asc'],
            ],

            'date' => 'created_at',

            'status' => 'is_active',
        ]);

        $items = $filter->apply(
                BkkFungsi::query(),
                $request
            )
            ->ordered()
            ->paginate($filter->perPage($request))
            ->withQueryString();

        return view(
            'admin.bkk.fungsi',
            [
                'items' => $items,
                'filter' => $filter->meta($request),
            ]
        );
    }

    public function fungsiStore(BkkFungsiRequest $request)
    {
        $validated = $request->validated();

        $validated['is_active'] =
            $request->boolean('is_active');

        BkkFungsi::create($validated);

        return redirect()
            ->route('admin.bkk.fungsi.index')
            ->with(
                'success',
                'Fungsi berhasil ditambahkan.'
            );
    }

    public function fungsiCreate()
    {
        return view(
            'admin.bkk.fungsi-create'
        );
    }

    public function fungsiEdit(BkkFungsi $fungsi)
    {
        return view(
            'admin.bkk.fungsi-edit',
            [
                'item' => $fungsi,
            ]
        );
    }

    public function fungsiUpdate(
        BkkFungsiRequest $request,
        BkkFungsi $fungsi
    ) {
        $validated = $request->validated();

        $validated['is_active'] =
            $request->boolean('is_active');

        $fungsi->update($validated);

        return redirect()
            ->route('admin.bkk.fungsi.index')
            ->with(
                'success',
                'Fungsi berhasil diperbarui.'
            );
    }

    public function fungsiDestroy(BkkFungsi $fungsi)
    {
        $fungsi->delete();

        return back()->with(
            'success',
            'Fungsi berhasil dihapus.'
        );
    }

    public function fungsiToggle(BkkFungsi $fungsi)
    {
        $fungsi->update([
            'is_active' => !$fungsi->is_active,
        ]);

        return back()->with(
            'success',
            $fungsi->is_active
                ? 'Fungsi diaktifkan.'
                : 'Fungsi dinonaktifkan.'
        );
    }

    /*
    |=======================================================================
    | LOWONGAN KERJA
    |=======================================================================
    */

    public function lowongan(Request $request)
    {
        $filter = new ListFilter([
            'search' => [
                'posisi',
                'perusahaan',
                'deskripsi',
            ],

            'sort' => [
                'az' => ['posisi', 'asc'],
                'za' => ['posisi', 'desc'],
                'terbaru' => ['created_at', 'desc'],
                'terlama' => ['created_at', 'asc'],
            ],

            'date' => 'created_at',

            'status' => 'is_active',

            'categoryColumn' => 'jurusan',

            'category' => $this->nilaiJurusan(),
        ]);

        $items = $filter->apply(
                BkkLowongan::query(),
                $request
            )
            ->paginate($filter->perPage($request))
            ->withQueryString();

        return view(
            'admin.bkk.lowongan',
            [
                'items' => $items,
                'filter' => $filter->meta($request),
            ]
        );
    }

    public function lowonganStore(
        BkkLowonganRequest $request
    ) {
        $validated = $request->validated();

        $validated['skills'] =
            $request->daftarSkill();

        $validated['logo_perusahaan'] =
            $this->storeImage(
                $request,
                'logo_perusahaan',
                config('humas.folder_bkk', 'bkk')
            );

        $validated['is_active'] =
            $request->boolean('is_active');

        BkkLowongan::create($validated);

        return redirect()
            ->route('admin.bkk.lowongan.index')
            ->with(
                'success',
                'Lowongan berhasil ditambahkan.'
            );
    }

    public function lowonganCreate()
    {
        return view(
            'admin.bkk.lowongan-create'
        );
    }

    public function lowonganEdit(
        BkkLowongan $lowongan
    ) {
        return view(
            'admin.bkk.lowongan-edit',
            [
                'item' => $lowongan,
            ]
        );
    }

    public function lowonganUpdate(
        BkkLowonganRequest $request,
        BkkLowongan $lowongan
    ) {
        $validated = $request->validated();

        $validated['skills'] =
            $request->daftarSkill();

        $validated['logo_perusahaan'] =
            $this->resolveImage(
                $request,
                $lowongan->logo_perusahaan,
                'logo_perusahaan',
                config('humas.folder_bkk', 'bkk')
            );

        $validated['is_active'] =
            $request->boolean('is_active');

        $lowongan->update($validated);

        return redirect()
            ->route('admin.bkk.lowongan.index')
            ->with(
                'success',
                'Lowongan berhasil diperbarui.'
            );
    }

    public function lowonganDestroy(
        BkkLowongan $lowongan
    ) {
        /* File logo ikut dihapus. */
        $this->deleteImage(
            $lowongan->logo_perusahaan
        );

        $lowongan->delete();

        return back()->with(
            'success',
            'Lowongan berhasil dihapus.'
        );
    }

    public function lowonganToggle(
        BkkLowongan $lowongan
    ) {
        $lowongan->update([
            'is_active' => !$lowongan->is_active,
        ]);

        return back()->with(
            'success',
            $lowongan->is_active
                ? 'Lowongan diaktifkan.'
                : 'Lowongan dinonaktifkan.'
        );
    }

    /**
     * Nilai jurusan yang boleh dipakai di
     * query string (whitelist).
     */
    protected function nilaiJurusan(): array
    {
        $nilai = [];

        foreach (
            config('humas.jurusan', [])
            as $satu
        ) {
            $nilai[$satu] = $satu;
        }

        return $nilai;
    }
}

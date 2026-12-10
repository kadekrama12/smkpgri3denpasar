<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PrakerinAlurRequest;
use App\Http\Requests\Admin\PrakerinDokumenRequest;
use App\Http\Requests\Admin\PrakerinInfoRequest;
use App\Models\PrakerinAlur;
use App\Models\PrakerinDokumen;
use App\Models\PrakerinInfo;
use App\Support\ListFilter;
use App\Traits\HandlesFileUpload;
use Illuminate\Http\Request;

class PrakerinController extends Controller
{
    use HandlesFileUpload;

    /*
    |=======================================================================
    | TENTANG PRAKERIN (DATA TUNGGAL)
    |=======================================================================
    */

    public function index()
    {
        $info = PrakerinInfo::tunggal()
            ?: new PrakerinInfo();

        return view(
            'admin.prakerin.index',
            [
                'info' => $info,
            ]
        );
    }

    public function updateInfo(
        PrakerinInfoRequest $request
    ) {
        $validated = $request->validated();

        $info = PrakerinInfo::tunggal();

        if (! $info) {
            PrakerinInfo::create($validated);

            $pesan =
                'Tentang Prakerin berhasil ditambahkan.';
        } else {
            $info->update($validated);

            $pesan =
                'Tentang Prakerin berhasil diperbarui.';
        }

        return redirect()
            ->route('admin.prakerin.index')
            ->with('success', $pesan);
    }

    /*
    |=======================================================================
    | ALUR KEGIATAN
    |=======================================================================
    */

    public function alur(Request $request)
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
                PrakerinAlur::query(),
                $request
            )
            ->ordered()
            ->paginate($filter->perPage($request))
            ->withQueryString();

        return view(
            'admin.prakerin.alur',
            [
                'items' => $items,
                'filter' => $filter->meta($request),
            ]
        );
    }

    public function alurStore(
        PrakerinAlurRequest $request
    ) {
        $validated = $request->validated();

        $validated['is_active'] =
            $request->boolean('is_active');

        PrakerinAlur::create($validated);

        return redirect()
            ->route('admin.prakerin.alur.index')
            ->with(
                'success',
                'Langkah kegiatan berhasil ditambahkan.'
            );
    }

    public function alurCreate()
    {
        return view(
            'admin.prakerin.alur-create'
        );
    }

    public function alurEdit(PrakerinAlur $alur)
    {
        return view(
            'admin.prakerin.alur-edit',
            [
                'item' => $alur,
            ]
        );
    }

    public function alurUpdate(
        PrakerinAlurRequest $request,
        PrakerinAlur $alur
    ) {
        $validated = $request->validated();

        $validated['is_active'] =
            $request->boolean('is_active');

        $alur->update($validated);

        return redirect()
            ->route('admin.prakerin.alur.index')
            ->with(
                'success',
                'Langkah kegiatan berhasil diperbarui.'
            );
    }

    public function alurDestroy(PrakerinAlur $alur)
    {
        $alur->delete();

        return back()->with(
            'success',
            'Langkah kegiatan berhasil dihapus.'
        );
    }

    public function alurToggle(PrakerinAlur $alur)
    {
        $alur->update([
            'is_active' => !$alur->is_active,
        ]);

        return back()->with(
            'success',
            $alur->is_active
                ? 'Langkah kegiatan diaktifkan.'
                : 'Langkah kegiatan dinonaktifkan.'
        );
    }

    /*
    |=======================================================================
    | DOKUMEN PRAKERIN
    |=======================================================================
    */

    public function dokumen(Request $request)
    {
        $filter = new ListFilter([
            'search' => [
                'judul',
                'deskripsi',
                'tipe_label',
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
                PrakerinDokumen::query(),
                $request
            )
            ->ordered()
            ->paginate($filter->perPage($request))
            ->withQueryString();

        return view(
            'admin.prakerin.dokumen',
            [
                'items' => $items,
                'filter' => $filter->meta($request),
            ]
        );
    }

    public function dokumenStore(
        PrakerinDokumenRequest $request
    ) {
        $validated = $request->validated();

        if ($validated['sumber'] === 'upload') {
            $validated['file_path'] =
                $this->storePdf(
                    $request,
                    'file',
                    config(
                        'humas.folder_prakerin',
                        'prakerin'
                    )
                );

            $validated['url'] = null;
        } else {
            $validated['file_path'] = null;
        }

        $validated['tombol_teks'] =
            $validated['tombol_teks']
            ?: 'Download';

        $validated['is_active'] =
            $request->boolean('is_active');

        PrakerinDokumen::create($validated);

        return redirect()
            ->route('admin.prakerin.dokumen.index')
            ->with(
                'success',
                'Dokumen berhasil ditambahkan.'
            );
    }

    public function dokumenCreate()
    {
        return view(
            'admin.prakerin.dokumen-create'
        );
    }

    public function dokumenEdit(
        PrakerinDokumen $dokumen
    ) {
        return view(
            'admin.prakerin.dokumen-edit',
            [
                'item' => $dokumen,
            ]
        );
    }

    public function dokumenUpdate(
        PrakerinDokumenRequest $request,
        PrakerinDokumen $dokumen
    ) {
        $validated = $request->validated();

        if ($validated['sumber'] === 'upload') {
            $validated['file_path'] =
                $this->resolvePdf(
                    $request,
                    $dokumen->file_path,
                    'file',
                    config(
                        'humas.folder_prakerin',
                        'prakerin'
                    )
                );

            $validated['url'] = null;
        } else {
            $validated['file_path'] = null;
        }

        $validated['tombol_teks'] =
            $validated['tombol_teks']
            ?: 'Download';

        $validated['is_active'] =
            $request->boolean('is_active');

        $dokumen->update($validated);

        return redirect()
            ->route('admin.prakerin.dokumen.index')
            ->with(
                'success',
                'Dokumen berhasil diperbarui.'
            );
    }

    public function dokumenDestroy(
        PrakerinDokumen $dokumen
    ) {
        /* File fisik ikut dihapus. */
        $this->deletePdf(
            $dokumen->file_path
        );

        $dokumen->delete();

        return back()->with(
            'success',
            'Dokumen berhasil dihapus.'
        );
    }

    public function dokumenToggle(
        PrakerinDokumen $dokumen
    ) {
        $dokumen->update([
            'is_active' => !$dokumen->is_active,
        ]);

        return back()->with(
            'success',
            $dokumen->is_active
                ? 'Dokumen diaktifkan.'
                : 'Dokumen dinonaktifkan.'
        );
    }
}

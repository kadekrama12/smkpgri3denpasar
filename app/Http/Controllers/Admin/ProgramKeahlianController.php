<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\ListFilter;
use App\Models\ProgramKeahlian;
use App\Traits\HandlesImageUpload;
use Illuminate\Http\Request;

class ProgramKeahlianController extends Controller
{
    use HandlesImageUpload;

    public function index(Request $request)
    {
        $filter = new ListFilter([
            'search' => [
                'title',
                'tagline',
                'description',
                'slug',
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
                ProgramKeahlian::query(),
                $request
            )
            ->paginate($filter->perPage($request))
            ->withQueryString();

        return view(
            'admin.program.index',
            [
                'items' => $items,
                'filter' => $filter->meta($request),
            ]
        );
    }

    public function create()
    {
        return view('admin.program.create');
    }

    public function store(Request $request)
    {
        $validated =
            $this->validateData($request);

        $validated['image'] =
            $this->storeImage(
                $request,
                'image',
                'program'
            );

        $validated['hero_image'] =
            $this->storeImage(
                $request,
                'hero_image',
                'program'
            );

        /* Foto tambahan untuk slider */
        $validated['images'] =
            $this->mergeImages($request);

        $validated['is_active'] =
            $request->boolean('is_active');

        ProgramKeahlian::create($validated);

        return redirect()
            ->route('admin.program.index')
            ->with(
                'success',
                'Program keahlian berhasil ditambahkan.'
            );
    }

    public function edit(
        ProgramKeahlian $program
    ) {
        return view(
            'admin.program.edit',
            [
                'item' => $program,
            ]
        );
    }

    public function update(
        Request $request,
        ProgramKeahlian $program
    ) {
        $validated =
            $this->validateData($request);

        $validated['image'] =
            $this->resolveImage(
                $request,
                $program->image,
                'image',
                'program'
            );

        $validated['hero_image'] =
            $this->resolveImage(
                $request,
                $program->hero_image,
                'hero_image',
                'program'
            );

        /*
         | Foto tambahan untuk slider.
         | Foto lama dipertahankan, lalu
         | file baru ditambahkan di
         | belakang.
         */
        $validated['images'] =
            $this->mergeImages(
                $request,
                $program->images ?? []
            );

        $validated['is_active'] =
            $request->boolean('is_active');

        $program->update($validated);

        return redirect()
            ->route('admin.program.index')
            ->with(
                'success',
                'Program keahlian berhasil diperbarui.'
            );
    }

    public function destroy(
        ProgramKeahlian $program
    ) {
        $this->deleteImage($program->image);
        $this->deleteImage(
            $program->hero_image
        );

        /* Hapus juga foto tambahan slider */
        foreach ($program->images ?? [] as $img) {
            $this->deleteImage($img);
        }

        $program->delete();

        return back()->with(
            'success',
            'Program keahlian berhasil dihapus.'
        );
    }

    public function toggle(
        ProgramKeahlian $program
    ) {
        $program->update([
            'is_active' => !$program->is_active,
        ]);

        return back()->with(
            'success',
            $program->is_active
                ? 'Program diaktifkan.'
                : 'Program dinonaktifkan.'
        );
    }

    /**
     * Halaman publik untuk programPilihan
     * yang dibuat dari dashboard.
     */
    public function show(
        ProgramKeahlian $program
    ) {
        abort_unless(
            $program->is_active,
            404
        );

        return view(
            'program.show',
            compact('program')
        );
    }


    /**
     * Halaman publik untuk slug tertentu.
     *
     * Dipakai route /program/perhotelan dan
     * /program/kuliner supaya URL lama tetap
     * hidup, tetapi isinya tetap berasal
     * dari database.
     */
    public function showBySlug(string $slug)
    {
        $program = ProgramKeahlian::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->first();

        abort_if(
            !$program,
            404,
            'Program keahlian tidak ditemukan.'
        );

        return view(
            'program.show',
            compact('program')
        );
    }


    /**
 * Gabungkan foto lama dengan file baru.
 *
 * Foto lama tidak dihapus supaya admin
 * tidak kehilangan foto hanya karena
 * mengunggah foto tambahan.
 */
protected function mergeImages(
    Request $request,
    array $lama = []
): array {
    $baru = [];

    if ($request->hasFile('images')) {
        foreach (
            (array) $request->file('images') as $file
        ) {
            $path = $file->store(
                'program',
                'public'
            );

            if ($path) {
                $baru[] = $path;
            }
        }
    }

    return array_values(
        array_unique(
            array_merge($lama, $baru)
        )
    );
}


    /**
     * Validasi data program.
     *
     * competence/fasilitas/karier dikirim
     * sebagai textarea baris-per-baris lalu
     * diubah menjadi array.
     */
    protected function validateData(
        Request $request
    ): array {
        $validated = $request->validate([
            'slug' =>
                'required|string|max:150',

            'title' =>
                'required|string|max:255',

            'icon' =>
                'nullable|string|max:100',

            'tagline' =>
                'nullable|string|max:255',

            'description' =>
                'nullable|string',

            'overview' =>
                'nullable|string',

            'sort_order' =>
                'nullable|integer|min:0',

            'kompetensi_list' =>
                'nullable|string',

            'fasilitas_list' =>
                'nullable|string',

            'karier_list' =>
                'nullable|string',

            'image' =>
                'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',

            'hero_image' =>
                'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',

            'images' =>
                'nullable|array|max:10',

            'images.*' =>
                'image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        unset(
            $validated['kompetensi_list'],
            $validated['fasilitas_list'],
            $validated['karier_list']
        );

        $validated['kompetensi'] =
            $this->toList(
                $request->input('kompetensi_list')
            );

        $validated['fasilitas'] =
            $this->toList(
                $request->input('fasilitas_list')
            );

        $validated['karier'] =
            $this->toList(
                $request->input('karier_list')
            );

        return $validated;
    }

    /**
     * Ubah teks baris-per-baris
     * menjadi array rapi.
     */
    protected function toList(
        ?string $text
    ): array {
        if (!$text) {
            return [];
        }

        $lines = preg_split(
            '/\r\n|\r|\n/',
            $text
        );

        return array_values(
            array_filter(
                array_map(
                    'trim',
                    $lines
                ),
                fn ($line) => $line !== ''
            )
        );
    }
}
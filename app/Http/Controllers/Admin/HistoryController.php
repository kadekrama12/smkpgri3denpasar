<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\ListFilter;
use App\Models\History;
use App\Traits\HandlesImageUpload;
use Illuminate\Http\Request;

class HistoryController extends Controller
{
    use HandlesImageUpload;

    public function index(Request $request)
    {
        $filter = new ListFilter([
            'search' => [
                'tahun',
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
                History::query(),
                $request
            )
            ->paginate($filter->perPage($request))
            ->withQueryString();

        return view(
            'admin.sejarah.index',
            [
                'items' => $items,
                'filter' => $filter->meta($request),
            ]
        );
    }

    public function create()
    {
        return view('admin.sejarah.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tahun' => 'nullable|string|max:50',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['image'] =
            $this->storeImage(
                $request,
                'image',
                'sejarah'
            );

        $validated['is_active'] =
            $request->boolean('is_active');

        History::create($validated);

        return redirect()
            ->route('admin.sejarah.index')
            ->with(
                'success',
                'Riwayat berhasil ditambahkan.'
            );
    }

    public function edit(History $sejarah)
    {
        return view(
            'admin.sejarah.edit',
            [
                'item' => $sejarah,
            ]
        );
    }

    public function update(
        Request $request,
        History $sejarah
    ) {
        $validated = $request->validate([
            'tahun' => 'nullable|string|max:50',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
            'image' =>
                'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $validated['image'] =
            $this->resolveImage(
                $request,
                $sejarah->image,
                'image',
                'sejarah'
            );

        $validated['is_active'] =
            $request->boolean('is_active');

        $sejarah->update($validated);

        return redirect()
            ->route('admin.sejarah.index')
            ->with(
                'success',
                'Riwayat berhasil diperbarui.'
            );
    }

    public function destroy(History $sejarah)
    {
        $this->deleteImage(
            $sejarah->image
        );

        $sejarah->delete();

        return back()->with(
            'success',
            'Riwayat berhasil dihapus.'
        );
    }

    public function toggle(History $sejarah)
    {
        $sejarah->update([
            'is_active' => !$sejarah->is_active,
        ]);

        return back()->with(
            'success',
            $sejarah->is_active
                ? 'Riwayat diaktifkan.'
                : 'Riwayat dinonaktifkan.'
        );
    }
}
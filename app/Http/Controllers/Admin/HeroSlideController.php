<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\ListFilter;
use App\Models\HeroSlide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HeroSlideController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filter = new ListFilter([
            'search' => [
                'title',
                'subtitle',
                'description',
                'button_text',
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

        $slides = $filter->apply(
                HeroSlide::query(),
                $request
            )
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate($filter->perPage($request))
            ->withQueryString();

        return view(
            'admin.beranda.hero.index',
            [
                'slides' => $slides,
                'filter' => $filter->meta($request),
            ]
        );
    }

    public function create()
    {
        return view('admin.beranda.hero.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'button_text' => 'nullable|string|max:100',
            'button_url' => 'nullable|string|max:500',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
            'object_position' => 'nullable|string|max:50',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        /* Posisi fokus harus salah satu nilai
           yang memang didukung supaya style
           inline tidak jadi rusak. */
        $validated['object_position'] = $this->validasiPosisi(
            $validated['object_position'] ?? null
        );

        if ($request->hasFile('image')) {
            $validated['image'] = $request
                ->file('image')
                ->store('hero', 'public');
        }

        $validated['is_active'] =
            $request->boolean('is_active');

        HeroSlide::create($validated);

        return redirect()
            ->route('admin.beranda.hero.index')
            ->with(
                'success',
                'Hero slider berhasil ditambahkan.'
            );
    }

    public function edit(HeroSlide $hero)
    {
        return view(
            'admin.beranda.hero.edit',
            compact('hero')
        );
    }

    public function update(
        Request $request,
        HeroSlide $hero
    ) {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'button_text' => 'nullable|string|max:100',
            'button_url' => 'nullable|string|max:500',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'object_position' => 'nullable|string|max:50',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        /* Posisi fokus harus salah satu nilai
           yang memang didukung. */
        $validated['object_position'] = $this->validasiPosisi(
            $validated['object_position'] ?? null
        );

        if ($request->hasFile('image')) {

            if (
                $hero->image &&
                Storage::disk('public')
                    ->exists($hero->image)
            ) {
                Storage::disk('public')
                    ->delete($hero->image);
            }

            $validated['image'] = $request
                ->file('image')
                ->store('hero', 'public');

        } else {
            /*
             | Tidak ada file baru yang diunggah.
             | Nilai image dari validasi bernilai
             | null, jadi harus dibuang supaya
             | gambar lama tidak terhapus.
             */
            unset($validated['image']);
        }

        $validated['is_active'] =
            $request->boolean('is_active');

        $hero->update($validated);

        return redirect()
            ->route('admin.beranda.hero.index')
            ->with(
                'success',
                'Hero slider berhasil diperbarui.'
            );
    }

    public function destroy(HeroSlide $hero)
    {
        if (
            $hero->image &&
            Storage::disk('public')
                ->exists($hero->image)
        ) {
            Storage::disk('public')
                ->delete($hero->image);
        }

        $hero->delete();

        return redirect()
            ->route('admin.beranda.hero.index')
            ->with(
                'success',
                'Hero slider berhasil dihapus.'
            );
    }

    /**
     * Pastikan nilai object_position memang
     * salah satu yang didukung.
     *
     * Kalau nilainya tidak dikenal, dipakai
     * nilai bawaan supaya style inline tetap
     * valid.
     */
    protected function validasiPosisi(
        ?string $nilai
    ): string {
        $nilai = trim((string) $nilai);

        if ($nilai === '') {
            return 'center 25%';
        }

        if (
            ! in_array(
                $nilai,
                HeroSlide::posisiValid(),
                true
            )
        ) {
            return 'center 25%';
        }

        return $nilai;
    }


    public function toggle(HeroSlide $hero)    {
        $hero->update([
            'is_active' => !$hero->is_active,
        ]);

        return back()->with(
            'success',
            $hero->is_active
                ? 'Hero slider diaktifkan.'
                : 'Hero slider dinonaktifkan.'
        );
    }
}

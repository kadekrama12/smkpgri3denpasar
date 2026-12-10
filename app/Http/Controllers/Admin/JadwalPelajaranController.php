<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\JadwalPelajaranRequest;
use App\Models\JadwalPelajaran;
use App\Support\ListFilter;
use App\Traits\HandlesFileUpload;
use Illuminate\Http\Request;

class JadwalPelajaranController extends Controller
{
    use HandlesFileUpload;

    /**
     * Daftar jadwal pelajaran.
     */
    public function index(Request $request)
    {
        $kategori = config(
            'jadwal.kategori',
            []
        );

        $filter = new ListFilter([
            'search' => [
                'judul',
                'kategori',
                'tahun_ajaran',
                'semester',
            ],

            'sort' => [
                'az' => ['judul', 'asc'],
                'za' => ['judul', 'desc'],
                'terbaru' => ['created_at', 'desc'],
                'terlama' => ['created_at', 'asc'],
            ],

            'date' => 'created_at',

            'status' => 'is_active',

            'categoryColumn' => 'kategori',

            'category' => $this->nilaiKategori(),
        ]);

        $items = $filter->apply(
                JadwalPelajaran::query(),
                $request
            )
            ->paginate($filter->perPage($request))
            ->withQueryString();

        return view(
            'admin.jadwal.index',
            [
                'items' => $items,
                'filter' => $filter->meta($request),
                'kategori' => $kategori,
            ]
        );
    }

    public function create()
    {
        return view(
            'admin.jadwal.create',
            [
                'item' => new JadwalPelajaran(),
                'kategori' => config(
                    'jadwal.kategori',
                    []
                ),
            ]
        );
    }

    public function store(
        JadwalPelajaranRequest $request
    ) {
        $validated = $request->validated();

        $validated['file_path'] =
            $this->storePdf($request);

        $validated['file_size'] =
            $request->file('file')
                ? $request->file('file')
                    ->getSize()
                : null;

        $validated['is_active'] =
            $request->boolean('is_active');

        JadwalPelajaran::create($validated);

        return redirect()
            ->route('admin.jadwal.index')
            ->with(
                'success',
                'Jadwal pelajaran berhasil ditambahkan.'
            );
    }

    public function edit(
        JadwalPelajaran $jadwal
    ) {
        return view(
            'admin.jadwal.edit',
            [
                'item' => $jadwal,
                'kategori' => config(
                    'jadwal.kategori',
                    []
                ),
            ]
        );
    }

    public function update(
        JadwalPelajaranRequest $request,
        JadwalPelajaran $jadwal
    ) {
        $validated = $request->validated();

        /*
         | File baru opsional. Kalau tidak ada
         | file baru, file lama tetap dipakai.
         */
        $validated['file_path'] =
            $this->resolvePdf(
                $request,
                $jadwal->file_path
            );

        if ($request->hasFile('file')) {
            $validated['file_size'] =
                $request->file('file')
                    ->getSize();
        }

        $validated['is_active'] =
            $request->boolean('is_active');

        $jadwal->update($validated);

        return redirect()
            ->route('admin.jadwal.index')
            ->with(
                'success',
                'Jadwal pelajaran berhasil diperbarui.'
            );
    }

    public function destroy(
        JadwalPelajaran $jadwal
    ) {
        /* File fisik ikut dihapus. */
        $this->deletePdf(
            $jadwal->file_path
        );

        $jadwal->delete();

        return back()->with(
            'success',
            'Jadwal pelajaran berhasil dihapus.'
        );
    }

    public function toggle(
        JadwalPelajaran $jadwal
    ) {
        $jadwal->update([
            'is_active' => !$jadwal->is_active,
        ]);

        return back()->with(
            'success',
            $jadwal->is_active
                ? 'Jadwal pelajaran diaktifkan.'
                : 'Jadwal pelajaran dinonaktifkan.'
        );
    }

    /**
     * Nilai kategori untuk filter.
     *
     * Kunci query string sama dengan nilai
     * di database.
     */
    protected function nilaiKategori(): array
    {
        $nilai = [];

        foreach (array_keys(
            config('jadwal.kategori', [])
        ) as $key) {
            $nilai[$key] = $key;
        }

        return $nilai;
    }
}

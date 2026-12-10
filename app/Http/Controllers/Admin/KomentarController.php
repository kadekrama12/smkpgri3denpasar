<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\ListFilter;
use App\Models\BeritaComment;
use Illuminate\Http\Request;

class KomentarController extends Controller
{
    /**
     * Daftar semua komentar.
     */
    public function index(Request $request)
    {
        $filter = new ListFilter([
            'search' => [
                'nama',
                'pesan',
                'email',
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
                BeritaComment::query()
                    ->with('berita:id,title,slug'),
                $request
            )
            ->paginate($filter->perPage($request))
            ->withQueryString();

        $total = BeritaComment::query()->count();

        $aktif = BeritaComment::query()
            ->where('is_active', true)
            ->count();

        $disembunyikan = $total - $aktif;

        return view(
            'admin.komentar.index',
            [
                'items' => $items,
                'filter' => $filter->meta($request),
                'total' => $total,
                'aktif' => $aktif,
                'disembunyikan' => $disembunyikan,
            ]
        );
    }

    /**
     * Form ubah komentar.
     */
    public function edit(BeritaComment $komentar)
    {
        return view(
            'admin.komentar.edit',
            compact('komentar')
        );
    }

    /**
     * Simpan perubahan.
     */
    public function update(
        Request $request,
        BeritaComment $komentar
    ) {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'nullable|email|max:150',
            'pesan' => 'required|string|min:3|max:1000',
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'pesan.required' => 'Isi komentar wajib diisi.',
            'pesan.min' => 'Isi komentar minimal 3 karakter.',
            'email.email' => 'Format email tidak valid.',
        ]);

        $komentar->update($validated);

        return redirect()
            ->route('admin.komentar.index')
            ->with(
                'success',
                'Komentar berhasil diperbarui.'
            );
    }

    /**
     * Hapus komentar.
     */
    public function destroy(BeritaComment $komentar)
    {
        $komentar->delete();

        return back()->with(
            'success',
            'Komentar berhasil dihapus.'
        );
    }

    /**
     * Sembunyikan / tampilkan komentar.
     */
    public function toggle(BeritaComment $komentar)
    {
        $komentar->update([
            'is_active' => !$komentar->is_active,
        ]);

        return back()->with(
            'success',
            $komentar->is_active
                ? 'Komentar ditampilkan kembali.'
                : 'Komentar disembunyikan.'
        );
    }
}
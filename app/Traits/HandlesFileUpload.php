<?php

namespace App\Traits;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Helper untuk mengelola file PDF pada
 * modul jadwal pelajaran.
 *
 * Nama file di-randomize supaya nama file
 * asli (yang bisa berisi spasi atau karakter
 * aneh) tidak pernah dipakai di server.
 */
trait HandlesFileUpload
{
    /**
     * Simpan file PDF baru ke disk public.
     */
    protected function storePdf(
        Request $request,
        string $field = 'file',
        ?string $folder = null
    ): ?string {
        if (! $request->hasFile($field)) {
            return null;
        }

        $folder = $folder
            ?? config('jadwal.folder', 'jadwal');

        return $request
            ->file($field)
            ->store($folder, 'public');
    }

    /**
     * Ganti file lama dengan file baru
     * (file lama dihapus dari storage).
     */
    protected function replacePdf(
        Request $request,
        ?string $oldPath = null,
        string $field = 'file',
        ?string $folder = null
    ): ?string {
        $newPath = $this->storePdf(
            $request,
            $field,
            $folder
        );

        if ($newPath !== null) {
            $this->deletePdf($oldPath);
        }

        return $newPath;
    }

    /**
     * Nilai file untuk proses update.
     *
     * Bila admin tidak mengunggah file baru,
     * file lama harus dipertahankan.
     */
    protected function resolvePdf(
        Request $request,
        ?string $oldPath = null,
        string $field = 'file',
        ?string $folder = null
    ): ?string {
        $newPath = $this->replacePdf(
            $request,
            $oldPath,
            $field,
            $folder
        );

        return $newPath ?? $oldPath;
    }

    /**
     * Hapus file dari disk public.
     */
    protected function deletePdf(?string $path): void
    {
        if ($path
            && Storage::disk('public')
                ->exists($path)
        ) {
            Storage::disk('public')
                ->delete($path);
        }
    }
}

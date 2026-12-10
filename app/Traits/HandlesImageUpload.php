<?php

namespace App\Traits;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Helper untuk mengelola file gambar pada modul CRUD.
 *
 * Tujuannya: setiap controller tidak perlu mengulang
 * logika upload dan hapus file yang sama.
 */
trait HandlesImageUpload
{
    /**
     * Validasi aturan gambar yang seragam.
     *
     * @param  string  $field
     * @param  bool  $required
     */
    protected function imageRules(
        $field = 'image',
        $required = false
    ): array {
        $rules = [
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:4096',
        ];

        if ($required) {
            array_unshift(
                $rules,
                'required'
            );
        } else {
            array_unshift(
                $rules,
                'nullable'
            );
        }

        return [$field => $rules];
    }

    /**
     * Simpan file gambar baru ke disk public.
     *
     * @param  string  $folder
     */
    protected function storeImage(
        Request $request,
        string $field = 'image',
        string $folder = 'uploads'
    ): ?string {
        if (!$request->hasFile($field)) {
            return null;
        }

        return $request
            ->file($field)
            ->store($folder, 'public');
    }

    /**
     * Ganti gambar lama dengan yang baru.
     *
     * @param  string|null  $oldPath
     */
    protected function replaceImage(
        Request $request,
        ?string $oldPath = null,
        string $field = 'image',
        string $folder = 'uploads'
    ): ?string {
        $newPath = $this->storeImage(
            $request,
            $field,
            $folder
        );

        if ($newPath !== null) {
            $this->deleteImage($oldPath);
        }

        return $newPath;
    }

    /**
     * Tentukan nilai gambar untuk proses update.
     *
     * PENTING: bila tidak ada file baru yang
     * diunggah, nilai lama harus dipertahankan.
     * Mengembalikan null di sini akan menghapus
     * gambar lama dari database setiap kali
     * admin menyimpan form tanpa ganti gambar.
     */
    protected function resolveImage(
        Request $request,
        ?string $oldPath = null,
        string $field = 'image',
        string $folder = 'uploads'
    ): ?string {
        $newPath = $this->replaceImage(
            $request,
            $oldPath,
            $field,
            $folder
        );

        return $newPath ?? $oldPath;
    }

    /**
     * Hapus file gambar dari disk public.
     */
    protected function deleteImage(
        ?string $path
    ): void {
        if (
            $path
            && Storage::disk('public')
                ->exists($path)
        ) {
            Storage::disk('public')
                ->delete($path);
        }
    }
}
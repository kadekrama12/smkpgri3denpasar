<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class HumasDokumenRequest extends FormRequest
{
    /**
     * Hanya admin yang sudah login yang boleh
     * mengakses form ini.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Aturan validasi.
     */
    public function rules(): array
    {
        $maxKb = (int) config(
            'humas.max_kb',
            5120
        );

        $kategori = implode(
            ',',
            array_keys(
                config(
                    'humas.kategori',
                    []
                )
            )
        );

        return [
            'judul' => [
                'required',
                'string',
                'max:255',
            ],

            'kategori' => [
                'required',
                'string',
                'in:' . $kategori,
            ],

            'deskripsi' => [
                'nullable',
                'string',
                'max:500',
            ],

            'tahun' => [
                'nullable',
                'string',
                'max:20',
            ],

            /*
             | Saat membuat data, file PDF wajib
             | diunggah. Saat mengubah data, file
             | boleh dikosongkan (file lama
             | dipertahankan).
             */
            'file' => [
                $this->isMethod('POST')
                    ? 'required'
                    : 'nullable',

                'file',
                'mimes:pdf',
                'mimetypes:application/pdf',
                'max:' . $maxKb,
            ],

            'is_active' => [
                'nullable',
                'boolean',
            ],
        ];
    }

    /**
     * Pesan validasi Bahasa Indonesia.
     */
    public function messages(): array
    {
        return [
            'judul.required' =>
                'Judul dokumen wajib diisi.',

            'judul.max' =>
                'Judul dokumen maksimal 255 karakter.',

            'kategori.required' =>
                'Kategori dokumen wajib dipilih.',

            'kategori.in' =>
                'Kategori dokumen yang dipilih tidak valid.',

            'deskripsi.max' =>
                'Deskripsi maksimal 500 karakter.',

            'tahun.max' =>
                'Tahun maksimal 20 karakter.',

            'file.required' =>
                'File PDF wajib diunggah.',

            'file.file' =>
                'File yang dipilih tidak valid.',

            'file.mimes' =>
                'File harus berformat PDF.',

            'file.mimetypes' =>
                'File harus berformat PDF.',

            'file.max' =>
                'Ukuran file PDF maksimal :max KB.',
        ];
    }

    /**
     * Nama field untuk pesan error.
     */
    public function attributes(): array
    {
        return [
            'judul' => 'judul dokumen',
            'kategori' => 'kategori',
            'deskripsi' => 'deskripsi',
            'tahun' => 'tahun',
            'file' => 'file PDF',
        ];
    }
}

<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class JadwalPelajaranRequest extends FormRequest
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
            'jadwal.max_kb',
            5120
        );

        $kategori = implode(
            ',',
            array_keys(
                config(
                    'jadwal.kategori',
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

            'tahun_ajaran' => [
                'required',
                'string',
                'max:20',
                'regex:/^\d{4}[\/\-]\d{4}$/',
            ],

            'semester' => [
                'nullable',
                'string',
                'max:30',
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
                'Judul jadwal wajib diisi.',

            'judul.max' =>
                'Judul jadwal maksimal 255 karakter.',

            'kategori.required' =>
                'Kategori jadwal wajib dipilih.',

            'kategori.in' =>
                'Kategori jadwal yang dipilih tidak valid.',

            'tahun_ajaran.required' =>
                'Tahun ajaran wajib diisi.',

            'tahun_ajaran.regex' =>
                'Format tahun ajaran harus seperti 2026/2027.',

            'semester.max' =>
                'Semester maksimal 30 karakter.',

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
            'judul' => 'judul jadwal',
            'kategori' => 'kategori',
            'tahun_ajaran' => 'tahun ajaran',
            'semester' => 'semester',
            'file' => 'file PDF',
        ];
    }
}

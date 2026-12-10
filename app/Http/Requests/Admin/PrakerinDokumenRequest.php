<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class PrakerinDokumenRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $maxKb = (int) config(
            'humas.max_kb',
            5120
        );

        $mimes = config(
            'humas.dokumen_mimes',
            'pdf,doc,docx'
        );

        return [
            'judul' => [
                'required',
                'string',
                'max:255',
            ],

            'deskripsi' => [
                'nullable',
                'string',
                'max:500',
            ],

            'tipe_label' => [
                'nullable',
                'string',
                'max:50',
            ],

            'sumber' => [
                'required',
                'in:link,upload',
            ],

            /*
             | Link eksternal wajib https.
             */
            'url' => [
                'nullable',
                'required_if:sumber,link',
                'url:https',
                'max:500',
            ],

            'file' => [
                'nullable',
                'required_if:sumber,upload',
                'file',
                'mimes:' . $mimes,
                'max:' . $maxKb,
            ],

            'tombol_teks' => [
                'nullable',
                'string',
                'max:50',
            ],

            'is_active' => [
                'nullable',
                'boolean',
            ],

            'urutan' => [
                'nullable',
                'integer',
                'min:0',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'judul.required' =>
                'Judul dokumen wajib diisi.',

            'judul.max' =>
                'Judul dokumen maksimal 255 karakter.',

            'deskripsi.max' =>
                'Deskripsi maksimal 500 karakter.',

            'sumber.required' =>
                'Sumber dokumen wajib dipilih.',

            'sumber.in' =>
                'Sumber dokumen yang dipilih tidak valid.',

            'url.required_if' =>
                'Tautan wajib diisi untuk dokumen bertipe link.',

            'url.url' =>
                'Tautan harus berupa URL yang valid dan memakai https.',

            'url.max' =>
                'Tautan maksimal 500 karakter.',

            'file.required_if' =>
                'File wajib diunggah untuk dokumen bertipe upload.',

            'file.file' =>
                'File yang dipilih tidak valid.',

            'file.mimes' =>
                'Format file harus PDF, DOC, atau DOCX.',

            'file.max' =>
                'Ukuran file maksimal :max KB.',

            'tombol_teks.max' =>
                'Teks tombol maksimal 50 karakter.',

            'urutan.integer' =>
                'Urutan harus berupa angka.',

            'urutan.min' =>
                'Urutan minimal 0.',
        ];
    }

    public function attributes(): array
    {
        return [
            'judul' => 'judul dokumen',
            'deskripsi' => 'deskripsi',
            'tipe_label' => 'tipe dokumen',
            'sumber' => 'sumber dokumen',
            'url' => 'tautan',
            'file' => 'file dokumen',
            'tombol_teks' => 'teks tombol',
            'urutan' => 'urutan',
        ];
    }
}

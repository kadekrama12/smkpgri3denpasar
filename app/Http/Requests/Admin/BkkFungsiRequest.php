<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class BkkFungsiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $ikon = implode(
            ',',
            array_keys(
                config(
                    'humas.ikon_fungsi',
                    []
                )
            )
        );

        return [
            'urutan' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'judul' => [
                'required',
                'string',
                'max:255',
            ],

            'deskripsi' => [
                'required',
                'string',
                'max:1000',
            ],

            'ikon' => [
                'nullable',
                'string',
                'in:' . $ikon,
            ],

            'is_active' => [
                'nullable',
                'boolean',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'urutan.integer' =>
                'Urutan harus berupa angka.',

            'urutan.min' =>
                'Urutan minimal 0.',

            'judul.required' =>
                'Judul fungsi wajib diisi.',

            'judul.max' =>
                'Judul fungsi maksimal 255 karakter.',

            'deskripsi.required' =>
                'Deskripsi fungsi wajib diisi.',

            'deskripsi.max' =>
                'Deskripsi fungsi maksimal 1000 karakter.',

            'ikon.in' =>
                'Ikon yang dipilih tidak tersedia.',
        ];
    }

    public function attributes(): array
    {
        return [
            'urutan' => 'urutan',
            'judul' => 'judul fungsi',
            'deskripsi' => 'deskripsi fungsi',
            'ikon' => 'ikon',
        ];
    }
}

<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class PrakerinAlurRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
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
                'Judul langkah wajib diisi.',

            'judul.max' =>
                'Judul langkah maksimal 255 karakter.',

            'deskripsi.required' =>
                'Deskripsi langkah wajib diisi.',

            'deskripsi.max' =>
                'Deskripsi langkah maksimal 1000 karakter.',
        ];
    }

    public function attributes(): array
    {
        return [
            'urutan' => 'urutan',
            'judul' => 'judul langkah',
            'deskripsi' => 'deskripsi langkah',
        ];
    }
}

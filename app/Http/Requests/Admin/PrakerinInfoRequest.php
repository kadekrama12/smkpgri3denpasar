<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class PrakerinInfoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'judul' => [
                'required',
                'string',
                'max:255',
            ],

            'deskripsi' => [
                'required',
                'string',
                'max:5000',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'judul.required' =>
                'Judul wajib diisi.',

            'judul.max' =>
                'Judul maksimal 255 karakter.',

            'deskripsi.required' =>
                'Deskripsi wajib diisi.',

            'deskripsi.max' =>
                'Deskripsi maksimal 5000 karakter.',
        ];
    }

    public function attributes(): array
    {
        return [
            'judul' => 'judul',
            'deskripsi' => 'deskripsi',
        ];
    }
}

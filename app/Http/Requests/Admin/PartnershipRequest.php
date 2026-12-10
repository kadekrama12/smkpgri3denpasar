<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class PartnershipRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $maxKb = (int) config(
            'humas.logo_max_kb',
            2048
        );

        return [
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'kategori' => [
                'nullable',
                'string',
                'max:100',
            ],

            'deskripsi' => [
                'nullable',
                'string',
                'max:500',
            ],

            'url' => [
                'nullable',
                'url:http,https',
                'max:500',
            ],

            'sort_order' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'logo' => [
                $this->isMethod('POST')
                    ? 'required'
                    : 'nullable',

                'image',
                'mimes:jpg,jpeg,png,webp,svg',
                'max:' . $maxKb,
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
            'name.required' =>
                'Nama mitra wajib diisi.',

            'name.max' =>
                'Nama mitra maksimal 255 karakter.',

            'kategori.max' =>
                'Kategori maksimal 100 karakter.',

            'deskripsi.max' =>
                'Deskripsi maksimal 500 karakter.',

            'url.url' =>
                'Tautan website harus berupa URL yang valid.',

            'url.max' =>
                'Tautan website maksimal 500 karakter.',

            'sort_order.integer' =>
                'Urutan harus berupa angka.',

            'sort_order.min' =>
                'Urutan minimal 0.',

            'logo.required' =>
                'Logo mitra wajib diunggah.',

            'logo.image' =>
                'File logo harus berupa gambar.',

            'logo.mimes' =>
                'Format logo harus jpg, png, webp, atau svg.',

            'logo.max' =>
                'Ukuran logo maksimal :max KB.',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nama mitra',
            'kategori' => 'kategori',
            'deskripsi' => 'deskripsi',
            'url' => 'tautan website',
            'sort_order' => 'urutan',
            'logo' => 'logo mitra',
        ];
    }
}

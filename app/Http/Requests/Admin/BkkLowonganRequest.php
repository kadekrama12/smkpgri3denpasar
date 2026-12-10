<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class BkkLowonganRequest extends FormRequest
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

        $tipe = implode(
            ',',
            config('humas.tipe_kerja', [])
        );

        $jurusan = implode(
            ',',
            config('humas.jurusan', [])
        );

        return [
            'posisi' => [
                'required',
                'string',
                'max:255',
            ],

            'perusahaan' => [
                'required',
                'string',
                'max:255',
            ],

            'tipe_kerja' => [
                'required',
                'in:' . $tipe,
            ],

            /*
             | Skills diisi sebagai tag (dipisah
             | koma). Disimpan sebagai array.
             */
            'skills' => [
                'nullable',
                'string',
                'max:500',
            ],

            'deskripsi' => [
                'nullable',
                'string',
                'max:3000',
            ],

            'link_detail' => [
                'nullable',
                'url:http,https',
                'max:500',
            ],

            'logo_perusahaan' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp,svg',
                'max:' . $maxKb,
            ],

            'batas_waktu' => [
                'nullable',
                'date',
            ],

            'jurusan' => [
                'nullable',
                'string',
                'in:' . $jurusan,
            ],

            'is_active' => [
                'nullable',
                'boolean',
            ],
        ];
    }

    /**
     * Skills diubah jadi array sebelum disimpan.
     */
    public function prepareForValidation(): void
    {
        if (! $this->has('skills')) {
            return;
        }

        $skills = $this->input('skills');

        if (is_array($skills)) {
            $skills = implode(', ', $skills);
        }

        $this->merge([
            'skills' => is_string($skills) ? $skills : null,
        ]);
    }

    /**
     * Skills jadi array untuk disimpan.
     */
    public function daftarSkill(): array
    {
        $skills = (string) $this->input('skills', '');

        $pisah = preg_split(
            '/[,;\n]+/',
            $skills
        );

        $hasil = [];

        foreach ((array) $pisah as $satu) {
            $satu = trim($satu);

            if ($satu !== '') {
                $hasil[] = $satu;
            }
        }

        return array_values(
            array_unique($hasil)
        );
    }

    public function messages(): array
    {
        return [
            'posisi.required' =>
                'Posisi lowongan wajib diisi.',

            'posisi.max' =>
                'Posisi lowongan maksimal 255 karakter.',

            'perusahaan.required' =>
                'Nama perusahaan wajib diisi.',

            'perusahaan.max' =>
                'Nama perusahaan maksimal 255 karakter.',

            'tipe_kerja.required' =>
                'Tipe kerja wajib dipilih.',

            'tipe_kerja.in' =>
                'Tipe kerja yang dipilih tidak valid.',

            'skills.max' =>
                'Daftar skill maksimal 500 karakter.',

            'deskripsi.max' =>
                'Deskripsi maksimal 3000 karakter.',

            'link_detail.url' =>
                'Tautan detail harus berupa URL yang valid.',

            'link_detail.max' =>
                'Tautan detail maksimal 500 karakter.',

            'logo_perusahaan.image' =>
                'File logo perusahaan harus berupa gambar.',

            'logo_perusahaan.mimes' =>
                'Format logo harus jpg, png, webp, atau svg.',

            'logo_perusahaan.max' =>
                'Ukuran logo maksimal :max KB.',

            'batas_waktu.date' =>
                'Batas waktu harus berupa tanggal yang valid.',

            'jurusan.in' =>
                'Jurusan yang dipilih tidak valid.',
        ];
    }

    public function attributes(): array
    {
        return [
            'posisi' => 'posisi lowongan',
            'perusahaan' => 'perusahaan',
            'tipe_kerja' => 'tipe kerja',
            'skills' => 'skill',
            'deskripsi' => 'deskripsi',
            'link_detail' => 'tautan detail',
            'logo_perusahaan' => 'logo perusahaan',
            'batas_waktu' => 'batas waktu',
            'jurusan' => 'jurusan',
        ];
    }
}

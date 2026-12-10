<?php

namespace App\Http\Requests\Admin;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AkunRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isSuperadmin() === true;
    }

    public function rules(): array
    {
        $akun = $this->route('akun');

        $idAkun = $akun?->id;

        return [
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'username' => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                Rule::unique('users', 'username')->ignore($idAkun),
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($idAkun),
            ],

            'password' => [
                $idAkun ? 'nullable' : 'required',
                'string',
                'min:8',
            ],

            'role' => [
                'required',
                Rule::in([
                    User::ROLE_SUPERADMIN,
                    User::ROLE_ADMIN,
                    User::ROLE_OSIS,
                ]),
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
            'name.required' => 'Nama wajib diisi.',

            'name.max' => 'Nama maksimal 255 karakter.',

            'username.required' => 'Username wajib diisi.',

            'username.max' => 'Username maksimal 50 karakter.',

            'username.alpha_dash' =>
                'Username hanya boleh huruf, angka, '
                . 'tanda hubung, dan garis bawah.',

            'username.unique' =>
                'Username ini sudah dipakai.',

            'email.required' => 'Email wajib diisi.',

            'email.email' => 'Format email tidak valid.',

            'email.unique' => 'Email ini sudah dipakai.',

            'password.required' => 'Password wajib diisi.',

            'password.min' =>
                'Password minimal 8 karakter.',

            'role.required' => 'Peran wajib dipilih.',

            'role.in' => 'Peran yang dipilih tidak valid.',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nama',
            'username' => 'username',
            'email' => 'email',
            'password' => 'password',
            'role' => 'peran',
        ];
    }
}

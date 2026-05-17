<?php

namespace App\Http\Requests\Api\Manager;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->role === 'pengelola';
    }

    public function rules(): array
    {
        return [
            'nama_lengkap'  => 'sometimes|string|max:255',
            'no_telepon'    => 'sometimes|string|max:20',
            'foto_profil'   => 'sometimes|file|mimes:jpg,jpeg,png|max:5120',
            'izin_usaha'    => 'sometimes|file|mimes:jpg,jpeg,png,pdf|max:10240',
        ];
    }
}

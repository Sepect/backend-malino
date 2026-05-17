<?php

namespace App\Http\Requests\Api\Manager;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePropertyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->role === 'pengelola';
    }

    public function rules(): array
    {
        return [
            'nama_penginapan'   => 'sometimes|string|max:255',
            'deskripsi'         => 'nullable|string',
            'alamat_lengkap'    => 'nullable|string',
            'titik_koordinat'   => 'nullable|string|max:100',
            'foto'              => 'sometimes|array',
            'foto.*'            => 'file|mimes:jpg,jpeg,png|max:5120',
            'existing_foto'     => 'sometimes|array',
            'existing_foto.*'   => 'string',
        ];
    }
}

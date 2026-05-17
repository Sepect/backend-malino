<?php

namespace App\Http\Requests\Api\Manager;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRoomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->role === 'pengelola';
    }

    public function rules(): array
    {
        return [
            'tipe_kamar'        => 'sometimes|string|max:100',
            'kapasitas'         => 'sometimes|integer|min:1',
            'harga'             => 'sometimes|integer|min:0',
            'fasilitas'         => 'nullable|string',
            'foto'              => 'sometimes|array',
            'foto.*'            => 'file|mimes:jpg,jpeg,png|max:5120',
            'existing_foto'     => 'sometimes|array',
            'existing_foto.*'   => 'string',
        ];
    }
}

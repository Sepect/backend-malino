<?php

namespace App\Http\Requests\Api\Manager;

use Illuminate\Foundation\Http\FormRequest;

class StorePropertyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->role === 'pengelola';
    }

    public function rules(): array
    {
        return [
            'nama_penginapan' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'alamat_lengkap' => 'nullable|string',
            'titik_koordinat' => 'nullable|string|max:100',
            'foto' => 'nullable|array',
            'foto.*' => 'image|mimes:jpeg,png,jpg|max:5120',
        ];
    }
}

<?php

namespace App\Http\Requests\Api\Manager;

use Illuminate\Foundation\Http\FormRequest;

class StoreRoomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->role === 'pengelola';
    }

    public function rules(): array
    {
        return [
            'tipe_kamar' => 'required|string|max:100',
            'kapasitas' => 'required|integer|min:1',
            'harga' => 'required|integer|min:0',
            'fasilitas' => 'nullable|string',
            'foto' => 'nullable|array',
            'foto.*' => 'image|mimes:jpeg,png,jpg|max:5120',
        ];
    }
}

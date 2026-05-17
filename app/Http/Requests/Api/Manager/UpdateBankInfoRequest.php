<?php

namespace App\Http\Requests\Api\Manager;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBankInfoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->role === 'pengelola';
    }

    public function rules(): array
    {
        return [
            'nama_bank' => 'required|string|max:100',
            'no_rekening' => 'required|string|max:50',
            'nama_pemilik_rekening' => 'sometimes|string|max:255',
        ];
    }
}

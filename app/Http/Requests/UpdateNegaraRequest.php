<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateNegaraRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kode_negara' => ['required', 'string', 'max:2'],
            'nama_negara' => ['required', 'string', 'max:60'],
        ];
    }
}



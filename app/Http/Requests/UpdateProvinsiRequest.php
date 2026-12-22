<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProvinsiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_provinsi' => ['required', 'string', 'max:3'],
            'nama_provinsi' => ['required', 'string', 'max:200'],
        ];
    }
}




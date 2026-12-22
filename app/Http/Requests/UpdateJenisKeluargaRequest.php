<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateJenisKeluargaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_jenis_keluarga' => ['required', 'string', 'max:10'],
            'label' => ['required', 'string', 'max:60'],
        ];
    }
}




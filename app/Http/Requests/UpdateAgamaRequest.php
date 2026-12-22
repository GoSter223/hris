<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAgamaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_agama' => ['required', 'string', 'max:3'],
            'label' => ['required', 'string', 'max:30'],
        ];
    }
}




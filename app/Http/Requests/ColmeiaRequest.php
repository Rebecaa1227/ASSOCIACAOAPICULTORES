<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ColmeiaRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'apicultor_id' => 'required|exists:apicultores,id',
            'identificacao' => 'required|string|max:255',
            'tipo' => 'nullable|string|max:100',
            'quantidade' => 'nullable|integer|min:1',
            'localizacao' => 'nullable|string|max:255',
        ];
    }
}

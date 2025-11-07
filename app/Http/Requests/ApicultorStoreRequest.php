<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ApicultorStoreRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'nome' => 'required|string|max:255',
            'cpf' => 'nullable|string|max:20|unique:apicultores,cpf',
            'telefone' => 'nullable|string|max:20',
            'foto' => 'nullable|image|max:2048',
            'logradouro' => 'nullable|string|max:255',
            'bairro' => 'nullable|string|max:255',
            'cidade' => 'nullable|string|max:255',
            'uf' => 'nullable|string|max:2',
            'cep' => 'nullable|string|max:10',
        ];
    }
}

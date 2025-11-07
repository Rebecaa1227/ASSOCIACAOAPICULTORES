<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;

class CadastroController extends Controller
{
    public function index()
    {
        return view('cadastro');
    }

    public function store(Request $request)
    {
        $validado = $request->validate([
            'nome' => 'required|string|max:255',
            'cpf' => 'required|string|size:11',
            'data_nascimento' => 'required|date',
            'email' => 'required|email|unique:usuarios',
            'telefone' => 'required|string',
            'cep' => 'required|string|size:8',
            'endereco' => 'required|string|max:255',
        ]);

        $usuario = Usuario::create($validado);

        return redirect()->route('inicio')->with('sucesso', 'Cadastro realizado com sucesso!');
    }
}
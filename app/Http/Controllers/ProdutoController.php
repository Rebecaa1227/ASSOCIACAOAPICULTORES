<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use App\Models\Apicultor;
use App\Http\Requests\ProdutoRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdutoController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');
        $produtos = Produto::with('apicultor')
            ->when($q, fn($query) => $query->where('nome', 'like', "%{$q}%"))
            ->orderBy('nome')
            ->paginate(15);

        return view('produtos.index', compact('produtos', 'q'));
    }

    public function create()
    {
        $apicultores = Apicultor::orderBy('nome')->get();
        return view('produtos.create', compact('apicultores'));
    }

    public function store(ProdutoRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('imagem')) {
            $data['imagem'] = $request->file('imagem')->store('produtos', 'public');
        }

        Produto::create($data);

        return redirect()->route('produtos.index')->with('success', 'Produto criado.');
    }

    public function show(Produto $produto)
    {
        $produto->load('apicultor');
        return view('produtos.show', compact('produto'));
    }

    public function edit(Produto $produto)
    {
        $apicultores = Apicultor::orderBy('nome')->get();
        return view('produtos.edit', compact('produto', 'apicultores'));
    }

    public function update(ProdutoRequest $request, Produto $produto)
    {
        $data = $request->validated();

        if ($request->hasFile('imagem')) {
            $produto->deleteImagem();
            $data['imagem'] = $request->file('imagem')->store('produtos', 'public');
        }

        $produto->update($data);

        return redirect()->route('produtos.index')->with('success', 'Produto atualizado.');
    }

    public function destroy(Produto $produto)
    {
        $produto->deleteImagem();
        $produto->delete();
        return redirect()->route('produtos.index')->with('success', 'Produto removido.');
    }
}

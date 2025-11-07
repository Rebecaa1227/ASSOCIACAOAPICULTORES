<?php

namespace App\Http\Controllers;

use App\Models\Colmeia;
use App\Models\Apicultor;
use App\Http\Requests\ColmeiaRequest;
use Illuminate\Http\Request;

class ColmeiaController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');
        $colmeias = Colmeia::with('apicultor')
            ->when($q, fn($query) => $query->where('identificacao', 'like', "%{$q}%"))
            ->orderBy('identificacao')
            ->paginate(15);

        return view('colmeias.index', compact('colmeias', 'q'));
    }

    public function create()
    {
        $apicultores = Apicultor::orderBy('nome')->get();
        return view('colmeias.create', compact('apicultores'));
    }

    public function store(ColmeiaRequest $request)
    {
        $data = $request->validated();

        Colmeia::create($data);

        return redirect()->route('colmeias.index')->with('success', 'Colmeia criada.');
    }

    public function show(Colmeia $colmeia)
    {
        $colmeia->load('apicultor');
        return view('colmeias.show', compact('colmeia'));
    }

    public function edit(Colmeia $colmeia)
    {
        $apicultores = Apicultor::orderBy('nome')->get();
        return view('colmeias.edit', compact('colmeia', 'apicultores'));
    }

    public function update(ColmeiaRequest $request, Colmeia $colmeia)
    {
        $data = $request->validated();

        $colmeia->update($data);

        return redirect()->route('colmeias.index')->with('success', 'Colmeia atualizada.');
    }

    public function destroy(Colmeia $colmeia)
    {
        $colmeia->delete();
        return redirect()->route('colmeias.index')->with('success', 'Colmeia removida.');
    }
}

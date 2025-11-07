<?php

namespace App\Http\Controllers;

use App\Models\Apicultor;
use App\Models\Endereco;
use Illuminate\Http\Request;
use App\Http\Requests\ApicultorStoreRequest;
use App\Http\Requests\ApicultorUpdateRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ApicultorController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');
        $apicultores = Apicultor::with('endereco')
            ->when($q, fn($query) => $query->where('nome', 'like', "%{$q}%"))
            ->orderBy('nome')
            ->paginate(15);

        return view('apicultores.index', compact('apicultores', 'q'));
    }

    public function create()
    {
        return view('apicultores.create');
    }

    public function store(ApicultorStoreRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('apicultores', 'public');
        }

        $apicultor = Apicultor::create($data);

        // criar endereco se preenchido
        if (!empty($data['logradouro']) || !empty($data['cidade'])) {
            $apicultor->endereco()->create([
                'logradouro' => $data['logradouro'] ?? null,
                'bairro' => $data['bairro'] ?? null,
                'cidade' => $data['cidade'] ?? null,
                'uf' => $data['uf'] ?? null,
                'cep' => $data['cep'] ?? null,
            ]);
        }

        return redirect()->route('apicultores.index')->with('success', 'Apicultor criado.');
    }

    public function show(Apicultor $apicultor)
    {
        $apicultor->load('endereco', 'colmeias', 'produtos');
        return view('apicultores.show', compact('apicultor'));
    }

    public function edit(Apicultor $apicultor)
    {
        $apicultor->load('endereco');
        return view('apicultores.edit', compact('apicultor'));
    }

    public function update(ApicultorUpdateRequest $request, Apicultor $apicultor)
    {
        $data = $request->validated();

        // Extrair dados do endereco e limpar do array principal
        $enderecoData = array_filter([
            'logradouro' => $data['logradouro'] ?? null,
            'bairro' => $data['bairro'] ?? null,
            'cidade' => $data['cidade'] ?? null,
            'uf' => $data['uf'] ?? null,
            'cep' => $data['cep'] ?? null,
        ]);

        unset($data['logradouro'], $data['bairro'], $data['cidade'], $data['uf'], $data['cep']);
        $apicultorData = $data;

        if ($request->hasFile('foto')) {
            $apicultor->deleteFoto();
            $apicultorData['foto'] = $request->file('foto')->store('apicultores', 'public');
        }

        $apicultor->update($apicultorData);

        if (!empty($enderecoData)) {
            // Insert/update endereço directly via query builder to avoid Eloquent binding issues in sqlite tests
            $exists = DB::table('enderecos')->where('apicultor_id', $apicultor->id)->exists();
            $now = now();
            if ($exists) {
                DB::table('enderecos')->where('apicultor_id', $apicultor->id)->update(array_merge($enderecoData, ['updated_at' => $now]));
            } else {
                DB::table('enderecos')->insert(array_merge($enderecoData, ['apicultor_id' => $apicultor->id, 'created_at' => $now, 'updated_at' => $now]));
            }
        } elseif ($apicultor->endereco) {
            // Se não vier endereco, remove o existente
            $apicultor->endereco->delete();
        }

        return redirect()->route('apicultores.index')->with('success', 'Apicultor atualizado.');
    }

    public function destroy(Apicultor $apicultor)
    {
        // Apagar foto primeiro para não deixar arquivos órfãos
        $apicultor->deleteFoto();

        return DB::transaction(function () use ($apicultor) {
            if ($apicultor->endereco()->exists()) {
                $apicultor->endereco()->delete();
            }

            if ($apicultor->colmeias()->exists()) {
                $apicultor->colmeias()->delete();
            }

            if ($apicultor->produtos()->exists()) {
                $apicultor->produtos()->delete();
            }

            $apicultor->delete();

            return redirect()->route('apicultores.index')->with('success', 'Apicultor removido.');
        });
    }

    public function relatorioPdf()
    {
        $apicultores = Apicultor::with('endereco')->orderBy('nome')->get();

        if (class_exists('\\Barryvdh\\DomPDF\\Facade')) {
            return \Barryvdh\DomPDF\Facade::loadView('apicultores.pdf', compact('apicultores'))
                ->setPaper('a4', 'portrait')
                ->download('relatorio_apicultores.pdf');
        }

        return view('apicultores.pdf', compact('apicultores'));
    }
}

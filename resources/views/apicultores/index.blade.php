@extends('layouts.app')

@section('title', 'Apicultores')
@section('header', 'Lista de Apicultores')

@section('content')
<div class="container">
    <div class="row mb-3">
        <div class="col-md-8">
            <form method="GET" class="d-flex" action="{{ route('apicultores.index') }}">
                <input name="q" class="form-control me-2" placeholder="Buscar por nome" value="{{ request('q') }}">
                <button class="btn btn-outline-primary">Buscar</button>
            </form>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('apicultores.create') }}" class="btn btn-primary">Novo Apicultor</a>
            <a href="{{ route('apicultores.relatorio') }}" class="btn btn-secondary">Relatório PDF</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Nome</th>
                        <th>Telefone</th>
                        <th>Endereço</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($apicultores as $a)
                        <tr>
                            <td style="width:80px">
                                @if($a->foto)
                                    <img src="{{ Storage::url($a->foto) }}" class="img-fluid" style="max-height:60px">
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>{{ $a->nome }}</td>
                            <td>{{ $a->telefone }}</td>
                            <td>{{ optional($a->endereco)->logradouro }} {{ optional($a->endereco)->cidade }}</td>
                            <td class="text-end">
                                <a href="{{ route('apicultores.show', $a) }}" class="btn btn-sm btn-outline-primary">Ver</a>
                                <a href="{{ route('apicultores.edit', $a) }}" class="btn btn-sm btn-outline-secondary">Editar</a>
                                <form action="{{ route('apicultores.destroy', $a) }}" method="POST" class="d-inline" onsubmit="return confirm('Remover?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Excluir</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{ $apicultores->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection
@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Apicultores</h1>

        <form method="get" action="{{ route('apicultores.index') }}">
            <input type="search" name="q" value="{{ $consulta ?? '' }}" placeholder="Buscar apicultor...">
            <button>Buscar</button>
            <a href="{{ route('apicultores.create') }}">Novo</a>
            <a href="{{ route('apicultores.relatorio') }}">Relatório PDF</a>
        </form>

        @if(session('sucesso'))<div style="color:green">{{ session('sucesso') }}</div>@endif

        <table border="1" cellpadding="6" cellspacing="0">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Telefone</th>
                    <th>Foto</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($apicultores as $a)
                    <tr>
                        <td>{{ $a->nome }}</td>
                        <td>{{ $a->email }}</td>
                        <td>{{ $a->telefone }}</td>
                        <td>
                            @if($a->foto)
                                <img src="{{ asset('storage/' . $a->foto) }}" alt="foto" style="height:60px">
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('apicultores.edit', $a) }}">Editar</a>
                            <form method="post" action="{{ route('apicultores.destroy', $a) }}" style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Remover?')">Remover</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $apicultores->links() }}
    </div>
@endsection

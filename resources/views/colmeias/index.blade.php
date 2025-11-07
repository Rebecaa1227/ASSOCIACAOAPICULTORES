@extends('layouts.app')

@section('title','Colmeias')
@section('header','Lista de Colmeias')

@section('content')
<div class="container">
    <div class="row mb-3">
        <div class="col-md-8">
            <form method="GET" class="d-flex" action="{{ route('colmeias.index') }}">
                <input name="q" class="form-control me-2" placeholder="Buscar por identificação" value="{{ request('q') }}">
                <button class="btn btn-outline-primary">Buscar</button>
            </form>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('colmeias.create') }}" class="btn btn-primary">Nova Colmeia</a>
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
                        <th>Identificação</th>
                        <th>Tipo</th>
                        <th>Quantidade</th>
                        <th>Apicultor</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($colmeias as $c)
                        <tr>
                            <td>{{ $c->identificacao }}</td>
                            <td>{{ $c->tipo }}</td>
                            <td>{{ $c->quantidade }}</td>
                            <td>{{ optional($c->apicultor)->nome }}</td>
                            <td class="text-end">
                                <a href="{{ route('colmeias.edit', $c) }}" class="btn btn-sm btn-outline-secondary">Editar</a>
                                <form action="{{ route('colmeias.destroy', $c) }}" method="POST" class="d-inline" onsubmit="return confirm('Remover?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Excluir</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{ $colmeias->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection
@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Colmeias</h1>
        <form method="get" action="{{ route('colmeias.index') }}">
            <input type="search" name="q" value="{{ $consulta ?? '' }}" placeholder="Buscar...">
            <button>Buscar</button>
            <a href="{{ route('colmeias.create') }}">Novo</a>
        </form>

        @if(session('sucesso'))<div style="color:green">{{ session('sucesso') }}</div>@endif

        <table border="1" cellpadding="6" cellspacing="0">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Apicultor</th>
                    <th>Localização</th>
                    <th>Imagem</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($colmeias as $c)
                    <tr>
                        <td>{{ $c->nome }}</td>
                        <td>{{ $c->apicultor->nome ?? '-' }}</td>
                        <td>{{ $c->localizacao }}</td>
                        <td>@if($c->imagem)<img src="{{ asset('storage/' . $c->imagem) }}" style="height:60px">@endif</td>
                        <td>
                            <a href="{{ route('colmeias.edit', $c) }}">Editar</a>
                            <form method="post" action="{{ route('colmeias.destroy', $c) }}" style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Remover?')">Remover</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $colmeias->links() }}
    </div>
@endsection

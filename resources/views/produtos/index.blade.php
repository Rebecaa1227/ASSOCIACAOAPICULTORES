@extends('layouts.app')

@section('title', 'Produtos')
@section('header', 'Lista de Produtos')

@section('content')
<div class="container">
    <div class="row mb-3">
        <div class="col-md-8">
            <form method="GET" class="d-flex" action="{{ route('produtos.index') }}">
                <input name="q" class="form-control me-2" placeholder="Buscar por nome" value="{{ request('q') }}">
                <button class="btn btn-outline-primary">Buscar</button>
            </form>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('produtos.create') }}" class="btn btn-primary">Novo Produto</a>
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
                        <th>Imagem</th>
                        <th>Nome</th>
                        <th>Preço</th>
                        <th>Apicultor</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($produtos as $p)
                        <tr>
                            <td style="width:80px">
                                @if($p->imagem)
                                    <img src="{{ Storage::url($p->imagem) }}" class="img-fluid" style="max-height:60px">
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>{{ $p->nome }}</td>
                            <td>R$ {{ number_format($p->preco,2,',','.') }}</td>
                            <td>{{ optional($p->apicultor)->nome }}</td>
                            <td class="text-end">
                                <a href="{{ route('produtos.edit', $p) }}" class="btn btn-sm btn-outline-secondary">Editar</a>
                                <form action="{{ route('produtos.destroy', $p) }}" method="POST" class="d-inline" onsubmit="return confirm('Remover?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Excluir</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{ $produtos->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection
@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Produtos</h1>
        <form method="get" action="{{ route('produtos.index') }}">
            <input type="search" name="q" value="{{ $consulta ?? '' }}" placeholder="Buscar...">
            <button>Buscar</button>
            <a href="{{ route('produtos.create') }}">Novo</a>
        </form>

        @if(session('sucesso'))<div style="color:green">{{ session('sucesso') }}</div>@endif

        <table border="1" cellpadding="6" cellspacing="0">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Apicultor</th>
                    <th>Preço</th>
                    <th>Imagem</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($produtos as $p)
                    <tr>
                        <td>{{ $p->nome }}</td>
                        <td>{{ $p->apicultor->nome ?? '-' }}</td>
                        <td>{{ $p->preco }}</td>
                        <td>@if($p->imagem)<img src="{{ asset('storage/' . $p->imagem) }}" style="height:60px">@endif</td>
                        <td>
                            <a href="{{ route('produtos.edit', $p) }}">Editar</a>
                            <form method="post" action="{{ route('produtos.destroy', $p) }}" style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Remover?')">Remover</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $produtos->links() }}
    </div>
@endsection

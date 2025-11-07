@extends('layouts.app')

@section('title','Editar Produto')
@section('header','Editar Produto')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-body">
            <form action="{{ route('produtos.update', $produto) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nome *</label>
                    <input type="text" name="nome" class="form-control" value="{{ old('nome', $produto->nome) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Descrição</label>
                    <textarea name="descricao" class="form-control">{{ old('descricao', $produto->descricao) }}</textarea>
                </div>

                <div class="mb-3 row">
                    <div class="col-md-4">
                        <label class="form-label">Preço</label>
                        <input type="number" step="0.01" name="preco" class="form-control" value="{{ old('preco', $produto->preco) }}">
                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Apicultor</label>
                        <select name="apicultor_id" class="form-select">
                            <option value="">—</option>
                            @foreach($apicultores as $a)
                                <option value="{{ $a->id }}" @selected(old('apicultor_id', $produto->apicultor_id)==$a->id)>{{ $a->nome }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Imagem</label>
                    @if($produto->imagem)
                        <div class="mb-2"><img src="{{ Storage::url($produto->imagem) }}" style="max-height:80px"></div>
                    @endif
                    <input type="file" name="imagem" class="form-control">
                </div>

                <div class="text-end">
                    <a href="{{ route('produtos.index') }}" class="btn btn-secondary">Voltar</a>
                    <button class="btn btn-primary">Salvar</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Editar Produto</h1>
        @if($errors->any())<div style="color:red"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
        <form method="post" action="{{ route('produtos.update', $produto) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div>
                <label>Apicultor</label>
                <select name="apicultor_id" required>
                    @foreach($apicultores as $ap)
                        <option value="{{ $ap->id }}" @if($ap->id == $produto->apicultor_id) selected @endif>{{ $ap->nome }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Nome</label>
                <input name="nome" value="{{ old('nome', $produto->nome) }}" required>
            </div>
            <div>
                <label>Descrição</label>
                <textarea name="descricao">{{ old('descricao', $produto->descricao) }}</textarea>
            </div>
            <div>
                <label>Preço</label>
                <input name="preco" type="number" step="0.01" value="{{ old('preco', $produto->preco) }}">
            </div>
            <div>
                <label>Imagem</label>
                @if($produto->imagem)<div><img src="{{ asset('storage/' . $produto->imagem) }}" style="height:70px"></div>@endif
                <input type="file" name="imagem" accept="image/*">
            </div>
            <div>
                <button type="submit">Salvar</button>
                <a href="{{ route('produtos.index') }}">Voltar</a>
            </div>
        </form>
    </div>
@endsection

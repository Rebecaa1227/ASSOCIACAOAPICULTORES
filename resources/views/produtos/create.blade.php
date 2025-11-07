@extends('layouts.app')

@section('title','Novo Produto')
@section('header','Criar Produto')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-body">
            <form action="{{ route('produtos.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nome *</label>
                    <input type="text" name="nome" class="form-control" value="{{ old('nome') }}" required>
                    @error('nome')<div class="text-danger">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Descrição</label>
                    <textarea name="descricao" class="form-control">{{ old('descricao') }}</textarea>
                </div>

                <div class="mb-3 row">
                    <div class="col-md-4">
                        <label class="form-label">Preço</label>
                        <input type="number" step="0.01" name="preco" class="form-control" value="{{ old('preco') }}">
                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Apicultor</label>
                        <select name="apicultor_id" class="form-select">
                            <option value="">—</option>
                            @foreach($apicultores as $a)
                                <option value="{{ $a->id }}">{{ $a->nome }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Imagem</label>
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
        <h1>Novo Produto</h1>
        @if($errors->any())<div style="color:red"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
        <form method="post" action="{{ route('produtos.store') }}" enctype="multipart/form-data">
            @csrf
            <div>
                <label>Apicultor</label>
                <select name="apicultor_id" required>
                    @foreach($apicultores as $ap)
                        <option value="{{ $ap->id }}">{{ $ap->nome }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Nome</label>
                <input name="nome" value="{{ old('nome') }}" required>
            </div>
            <div>
                <label>Descrição</label>
                <textarea name="descricao">{{ old('descricao') }}</textarea>
            </div>
            <div>
                <label>Preço</label>
                <input name="preco" type="number" step="0.01" value="{{ old('preco') }}">
            </div>
            <div>
                <label>Imagem</label>
                <input type="file" name="imagem" accept="image/*">
            </div>
            <div>
                <button type="submit">Criar</button>
                <a href="{{ route('produtos.index') }}">Voltar</a>
            </div>
        </form>
    </div>
@endsection

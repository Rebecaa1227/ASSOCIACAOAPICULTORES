@extends('layouts.app')

@section('title','Editar Colmeia')
@section('header','Editar Colmeia')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-body">
            <form action="{{ route('colmeias.update', $colmeia) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Apicultor *</label>
                    <select name="apicultor_id" class="form-select" required>
                        <option value="">Selecione</option>
                        @foreach($apicultores as $a)
                            <option value="{{ $a->id }}" @selected(old('apicultor_id', $colmeia->apicultor_id)==$a->id)>{{ $a->nome }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Identificação *</label>
                    <input type="text" name="identificacao" class="form-control" value="{{ old('identificacao', $colmeia->identificacao) }}" required>
                </div>

                <div class="mb-3 row">
                    <div class="col-md-4">
                        <label class="form-label">Quantidade</label>
                        <input type="number" name="quantidade" class="form-control" value="{{ old('quantidade', $colmeia->quantidade) }}">
                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Tipo</label>
                        <input type="text" name="tipo" class="form-control" value="{{ old('tipo', $colmeia->tipo) }}">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Localização</label>
                    <input type="text" name="localizacao" class="form-control" value="{{ old('localizacao', $colmeia->localizacao) }}">
                </div>

                <div class="text-end">
                    <a href="{{ route('colmeias.index') }}" class="btn btn-secondary">Voltar</a>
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
        <h1>Editar Colmeia</h1>
        @if($errors->any())<div style="color:red"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
        <form method="post" action="{{ route('colmeias.update', $colmeia) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div>
                <label>Apicultor</label>
                <select name="apicultor_id" required>
                    @foreach($apicultores as $ap)
                        <option value="{{ $ap->id }}" @if($ap->id == $colmeia->apicultor_id) selected @endif>{{ $ap->nome }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>Nome</label>
                <input name="nome" value="{{ old('nome', $colmeia->nome) }}" required>
            </div>
            <div>
                <label>Localização</label>
                <input name="localizacao" value="{{ old('localizacao', $colmeia->localizacao) }}">
            </div>
            <div>
                <label>Imagem</label>
                @if($colmeia->imagem)<div><img src="{{ asset('storage/' . $colmeia->imagem) }}" style="height:70px"></div>@endif
                <input type="file" name="imagem" accept="image/*">
            </div>
            <div>
                <button type="submit">Salvar</button>
                <a href="{{ route('colmeias.index') }}">Voltar</a>
            </div>
        </form>
    </div>
@endsection

@extends('layouts.app')

@section('title','Editar Apicultor')
@section('header','Editar Apicultor')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-body">
            <form action="{{ route('apicultores.update', $apicultor) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nome *</label>
                    <input type="text" name="nome" class="form-control" value="{{ old('nome', $apicultor->nome) }}" required>
                    @error('nome')<div class="text-danger">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3 row">
                    <div class="col-md-6">
                        <label class="form-label">CPF</label>
                        <input type="text" name="cpf" class="form-control" value="{{ old('cpf', $apicultor->cpf) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Telefone</label>
                        <input type="text" name="telefone" class="form-control" value="{{ old('telefone', $apicultor->telefone) }}">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Foto</label>
                    @if($apicultor->foto)
                        <div class="mb-2"><img src="{{ Storage::url($apicultor->foto) }}" style="max-height:80px"></div>
                    @endif
                    <input type="file" name="foto" class="form-control">
                </div>

                <h5>Endereço</h5>
                <div class="mb-3">
                    <label class="form-label">Logradouro</label>
                    <input type="text" name="logradouro" class="form-control" value="{{ old('logradouro', optional($apicultor->endereco)->logradouro) }}">
                </div>

                <div class="mb-3 row">
                    <div class="col-md-6">
                        <label class="form-label">Cidade</label>
                        <input type="text" name="cidade" class="form-control" value="{{ old('cidade', optional($apicultor->endereco)->cidade) }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">UF</label>
                        <input type="text" name="uf" class="form-control" value="{{ old('uf', optional($apicultor->endereco)->uf) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">CEP</label>
                        <input type="text" name="cep" class="form-control" value="{{ old('cep', optional($apicultor->endereco)->cep) }}">
                    </div>
                </div>

                <div class="text-end">
                    <a href="{{ route('apicultores.index') }}" class="btn btn-secondary">Voltar</a>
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
        <h1>Editar Apicultor</h1>

        @if($errors->any())
            <div style="color:red">
                <ul>
                    @foreach($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="post" action="{{ route('apicultores.update', $apicultor) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div>
                <label>Nome</label>
                <input name="nome" value="{{ old('nome', $apicultor->nome) }}" required>
            </div>
            <div>
                <label>Email</label>
                <input name="email" type="email" value="{{ old('email', $apicultor->email) }}" required>
            </div>
            <div>
                <label>Telefone</label>
                <input name="telefone" value="{{ old('telefone', $apicultor->telefone) }}">
            </div>
            <div>
                <label>Foto</label>
                @if($apicultor->foto)
                    <div><img src="{{ asset('storage/' . $apicultor->foto) }}" style="height:70px" alt="foto"></div>
                @endif
                <input type="file" name="foto" accept="image/*">
            </div>
            <div>
                <button type="submit">Salvar</button>
                <a href="{{ route('apicultores.index') }}">Voltar</a>
            </div>
        </form>
    </div>
@endsection

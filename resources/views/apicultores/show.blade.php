@extends('layouts.app')

@section('title', $apicultor->nome)
@section('header', 'Detalhes do Apicultor')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    @if($apicultor->foto)
                        <img src="{{ Storage::url($apicultor->foto) }}" class="img-fluid">
                    @endif
                </div>
                <div class="col-md-9">
                    <h3>{{ $apicultor->nome }}</h3>
                    <p><strong>Telefone:</strong> {{ $apicultor->telefone }}</p>
                    <p><strong>CPF:</strong> {{ $apicultor->cpf }}</p>
                    <p><strong>Endereço:</strong> {{ optional($apicultor->endereco)->logradouro }} - {{ optional($apicultor->endereco)->cidade }}</p>
                </div>
            </div>

            <hr>
            <a href="{{ route('apicultores.index') }}" class="btn btn-secondary">Voltar</a>
            <a href="{{ route('apicultores.edit', $apicultor) }}" class="btn btn-primary">Editar</a>
        </div>
    </div>
</div>
@endsection

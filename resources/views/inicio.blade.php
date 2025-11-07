@extends('layouts.app')

@section('title', 'Início')

@section('header', 'Início')

@section('content')
<div class="container">
    @if (session('sucesso'))
        <div class="alert alert-success">
            {{ session('sucesso') }}
        </div>
    @endif

    <div class="text-center">
        <a href="{{ route('cadastro') }}" class="btn btn-warning btn-lg">Realizar Cadastro</a>
    </div>
</div>
@endsection
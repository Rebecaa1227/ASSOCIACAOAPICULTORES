@extends('layouts.app')

@section('title', 'Cadastro')

@section('header', 'Cadastro')

@section('styles')
    <style>
        .cadastro-form {
            background-color: #fff;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .cadastro-title {
            color: #d4a017;
            margin-bottom: 1.5rem;
            text-transform: uppercase;
        }
        .form-label {
            color: #666;
            font-size: 0.9rem;
            text-transform: uppercase;
        }
        .cpf-hint {
            font-size: 0.8rem;
            color: #666;
            margin-top: 0.25rem;
        }
    </style>
@endsection

@section('content')

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="cadastro-form">
                    <h2 class="cadastro-title">Cadastro</h2>
                    
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('cadastro.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="nome" class="form-label">Informe o seu nome completo</label>
                            <input type="text" class="form-control" id="nome" name="nome" value="{{ old('nome') }}" required>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="cpf" class="form-label">Informe o seu CPF</label>
                                <input type="text" class="form-control" id="cpf" name="cpf" value="{{ old('cpf') }}" required>
                                <div class="cpf-hint">nome + 5 últimos dígitos do CPF</div>
                            </div>
                            <div class="col-md-6">
                                <label for="data_nascimento" class="form-label">Data de Nascimento</label>
                                <input type="date" class="form-control" id="data_nascimento" name="data_nascimento" value="{{ old('data_nascimento') }}" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="email" class="form-label">Informe o seu Email</label>
                                <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="telefone" class="form-label">Informe o seu Telefone</label>
                                <input type="tel" class="form-control" id="telefone" name="telefone" value="{{ old('telefone') }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="cep" class="form-label">Informe o seu CEP</label>
                            <input type="text" class="form-control" id="cep" name="cep" value="{{ old('cep') }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="endereco" class="form-label">Informe o seu Endereço</label>
                            <input type="text" class="form-control" id="endereco" name="endereco" value="{{ old('endereco') }}" required>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-warning">Cadastrar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        document.getElementById('cpf').addEventListener('input', function (e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 11) value = value.slice(0, 11);
            e.target.value = value;
        });

        document.getElementById('cep').addEventListener('input', function (e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 8) value = value.slice(0, 8);
            e.target.value = value;
        });

        document.getElementById('telefone').addEventListener('input', function (e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 11) value = value.slice(0, 11);
            e.target.value = value;
        });

        document.getElementById('cep').addEventListener('blur', function(e) {
            const cep = e.target.value.replace(/\D/g, '');
            if (cep.length === 8) {
                fetch(`https://viacep.com.br/ws/${cep}/json/`)
                    .then(response => response.json())
                    .then(data => {
                        if (!data.erro) {
                            document.getElementById('endereco').value = 
                                `${data.logradouro}, ${data.bairro}, ${data.localidade} - ${data.uf}`;
                        }
                    });
            }
        });
    </script>
@endsection
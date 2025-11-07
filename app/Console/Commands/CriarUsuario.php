<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;

class CriarUsuario extends Command
{
    protected $signature = 'usuario:criar';
    protected $description = 'Cria um novo usuário';

    public function handle()
    {
        Usuario::create([
            'nome' => 'Admin',
            'email' => 'admin@exemplo.com',
            'senha' => Hash::make('password')
        ]);

        $this->info('Usuário criado com sucesso!');
    }
}
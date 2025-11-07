<?php

namespace Database\Seeders;

use App\Models\Apicultor;
use App\Models\Colmeia;
use App\Models\Produto;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Criar apicultores com endereços, colmeias e produtos
        Apicultor::factory()
            ->count(8)
            ->create()
            ->each(function (Apicultor $a) {
                // criar endereco simples
                $a->endereco()->create([
                    'logradouro' => 'Rua ' . fake()->streetName(),
                    'bairro' => fake()->citySuffix(),
                    'cidade' => fake()->city(),
                    'uf' => strtoupper(fake()->stateAbbr()),
                    'cep' => fake()->postcode(),
                ]);

                // criar 1-3 colmeias
                Colmeia::factory()->count(rand(1,3))->create([
                    'apicultor_id' => $a->id,
                ]);

                // criar 1-4 produtos
                Produto::factory()->count(rand(1,4))->create([
                    'apicultor_id' => $a->id,
                ]);
            });
    }
}

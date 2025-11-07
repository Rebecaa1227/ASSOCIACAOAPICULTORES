<?php

namespace Database\Factories;

use App\Models\Produto;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProdutoFactory extends Factory
{
    protected $model = Produto::class;

    public function definition()
    {
        return [
            'nome' => $this->faker->word() . ' de Mel',
            'descricao' => $this->faker->sentence(),
            'preco' => $this->faker->randomFloat(2, 5, 200),
            'imagem' => null,
        ];
    }
}

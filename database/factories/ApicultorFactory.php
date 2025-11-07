<?php

namespace Database\Factories;

use App\Models\Apicultor;
use Illuminate\Database\Eloquent\Factories\Factory;

class ApicultorFactory extends Factory
{
    protected $model = Apicultor::class;

    public function definition()
    {
        return [
            'nome' => $this->faker->name(),
            'cpf' => preg_replace('/\D/', '', $this->faker->unique()->numerify('###########')),
            'telefone' => $this->faker->phoneNumber(),
            'foto' => null,
        ];
    }
}

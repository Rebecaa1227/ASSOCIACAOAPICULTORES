<?php

namespace Database\Factories;

use App\Models\Colmeia;
use Illuminate\Database\Eloquent\Factories\Factory;

class ColmeiaFactory extends Factory
{
    protected $model = Colmeia::class;

    public function definition()
    {
        return [
            'identificacao' => strtoupper($this->faker->bothify('COL-###')),
            'tipo' => $this->faker->randomElement(['Langstroth','Top-bar','Warre']),
            'quantidade' => $this->faker->numberBetween(1,5),
            'localizacao' => $this->faker->city(),
        ];
    }
}

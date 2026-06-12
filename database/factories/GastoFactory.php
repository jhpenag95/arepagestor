<?php

namespace Database\Factories;

use App\Models\Gasto;
use App\Models\Periodo;
use Illuminate\Database\Eloquent\Factories\Factory;

class GastoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'periodo_id'    => Periodo::factory(),
            'fecha'         => $this->faker->dateTimeBetween('-2 months', 'now'),
            'categoria'     => $this->faker->randomElement(array_keys(Gasto::CATEGORIAS)),
            'concepto'      => $this->faker->sentence(3),
            'valor'         => $this->faker->numberBetween(3000, 25000),
            'observaciones' => null,
        ];
    }
}

<?php

namespace Database\Factories;

use App\Models\Periodo;
use Illuminate\Database\Eloquent\Factories\Factory;

class CompraFiadaFactory extends Factory
{
    public function definition(): array
    {
        $conceptos = ['Harina', 'Queso', 'Mantequilla', 'Sal', 'Otros'];

        return [
            'periodo_id'    => Periodo::factory(),
            'fecha'         => $this->faker->dateTimeBetween('-2 months', 'now'),
            'concepto'      => $this->faker->randomElement($conceptos),
            'valor'         => $this->faker->numberBetween(5000, 30000),
            'observaciones' => null,
        ];
    }
}

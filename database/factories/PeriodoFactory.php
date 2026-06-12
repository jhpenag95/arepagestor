<?php

namespace Database\Factories;

use App\Models\Cliente;
use Illuminate\Database\Eloquent\Factories\Factory;

class PeriodoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'cliente_id'     => Cliente::factory(),
            'fecha_inicio'   => $this->faker->dateTimeBetween('-3 months', 'now'),
            'fecha_cierre'   => null,
            'saldo_heredado' => 0,
            'estado'         => 'abierto',
        ];
    }

    // Estado cerrado
    public function cerrado(): static
    {
        return $this->state(fn(array $attributes) => [
            'estado'       => 'cerrado',
            'fecha_cierre' => $this->faker->dateTimeBetween('-1 month', 'now'),
        ]);
    }
}

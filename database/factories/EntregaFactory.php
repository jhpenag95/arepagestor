<?php

namespace Database\Factories;

use App\Models\Periodo;
use Illuminate\Database\Eloquent\Factories\Factory;

class EntregaFactory extends Factory
{
    public function definition(): array
    {
        $cantidad       = $this->faker->numberBetween(10, 50);
        $precioUnitario = 2000;

        return [
            'periodo_id'      => Periodo::factory(),
            'fecha'           => $this->faker->dateTimeBetween('-2 months', 'now'),
            'cantidad'        => $cantidad,
            'precio_unitario' => $precioUnitario,
            'total'           => $cantidad * $precioUnitario,
            'observaciones'   => null,
        ];
    }
}

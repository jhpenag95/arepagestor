<?php

namespace Database\Factories;

use App\Models\Periodo;
use Illuminate\Database\Eloquent\Factories\Factory;

class PagoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'periodo_id'      => Periodo::factory(),
            'fecha'           => $this->faker->dateTimeBetween('-1 month', 'now'),
            'valor_recibido'  => $this->faker->numberBetween(20000, 100000),
            'saldo_pendiente' => 0,
            'cierra_periodo'  => true,
            'observaciones'   => null,
        ];
    }
}

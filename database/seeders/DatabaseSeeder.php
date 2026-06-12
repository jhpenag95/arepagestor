<?php

namespace Database\Seeders;

use App\Models\Cliente;
use App\Models\Periodo;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ─── Cliente principal (la panadería) ─────────────────────────
        $panaderia = Cliente::factory()->create([
            'nombre'    => 'Panadería Principal',
            'telefono'  => '3001234567',
            'direccion' => 'Calle 123 # 45-67',
            'activo'    => true,
        ]);

        // ─── 3 periodos cerrados con historial ────────────────────────
        for ($i = 0; $i < 3; $i++) {
            $periodo = Periodo::factory()
                ->cerrado()
                ->create([
                    'cliente_id'     => $panaderia->id,
                    'saldo_heredado' => $i === 0 ? 0 : 5000,
                ]);

            // 8 entregas por periodo
            \App\Models\Entrega::factory(8)->create([
                'periodo_id' => $periodo->id,
            ]);

            // 2 compras fiadas por periodo
            \App\Models\CompraFiada::factory(2)->create([
                'periodo_id' => $periodo->id,
            ]);

            // 1 pago por periodo
            \App\Models\Pago::factory()->create([
                'periodo_id' => $periodo->id,
            ]);

            // 3 gastos por periodo
            \App\Models\Gasto::factory(3)->create([
                'periodo_id' => $periodo->id,
            ]);
        }

        // ─── 1 periodo abierto (el actual) ───────────────────────────
        $periodoActual = Periodo::factory()->create([
            'cliente_id'     => $panaderia->id,
            'saldo_heredado' => 0,
            'estado'         => 'abierto',
            'fecha_inicio'   => now()->startOfMonth(),
            'fecha_cierre'   => null,
        ]);

        // 5 entregas en el periodo actual
        \App\Models\Entrega::factory(5)->create([
            'periodo_id' => $periodoActual->id,
        ]);

        // 1 compra fiada en el periodo actual
        \App\Models\CompraFiada::factory()->create([
            'periodo_id' => $periodoActual->id,
        ]);

        // 2 gastos en el periodo actual
        \App\Models\Gasto::factory(2)->create([
            'periodo_id' => $periodoActual->id,
        ]);
    }
}

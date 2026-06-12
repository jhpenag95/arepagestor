<?php

namespace App\Services;

use App\Models\Pago;
use App\Models\Periodo;
use Illuminate\Support\Facades\DB;

class PagoService
{
    public function registrarPago(Periodo $periodo, string $fecha, float $valorRecibido, ?string $observaciones = null): Pago
    {
        // Verificar que el periodo esté abierto
        if (!$periodo->estaAbierto()) {
            throw new \Exception('No se puede registrar un pago en un periodo cerrado.');
        }

        // Verificar que el valor recibido sea mayor a 0
        if ($valorRecibido <= 0) {
            throw new \Exception('El valor recibido debe ser mayor a 0.');
        }

        return DB::transaction(function () use ($periodo, $fecha, $valorRecibido, $observaciones) {
            // ─── 1. Calcular saldo real del periodo ───────────────
            $saldoReal = $periodo->saldoPendiente();

            // ─── 2. Calcular saldo pendiente después del pago ─────
            $saldoPendiente = max(0, $saldoReal - $valorRecibido);

            // ─── 3. Determinar si el pago cierra el periodo ───────
            $cierraPeriodo = $saldoPendiente == 0;

            // ─── 4. Registrar el pago ─────────────────────────────
            $pago = Pago::create([
                'periodo_id'      => $periodo->id,
                'fecha'           => $fecha,
                'valor_recibido'  => $valorRecibido,
                'saldo_pendiente' => $saldoPendiente,
                'cierra_periodo'  => $cierraPeriodo,
                'observaciones'   => $observaciones,
            ]);

            // ─── 5. Cerrar el periodo actual ──────────────────────
            $periodo->update([
                'estado'       => 'cerrado',
                'fecha_cierre' => $fecha,
            ]);

            // ─── 6. Crear nuevo periodo ───────────────────────────
            Periodo::create([
                'cliente_id'     => $periodo->cliente_id,
                'fecha_inicio'   => now()->toDateString(),
                'fecha_cierre'   => null,
                'saldo_heredado' => $saldoPendiente,
                'estado'         => 'abierto',
            ]);

            return $pago;
        });
    }
}

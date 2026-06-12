<?php

namespace App\Filament\Widgets;

use App\Models\Pago;
use App\Models\Entrega;
use App\Models\Gasto;
use App\Models\Periodo;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ResumenHistorico extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        // Total de todos los pagos recibidos en toda la historia
        $totalPagosHistorico = (float) Pago::sum('valor_recibido');

        // Total de todos los gastos en toda la historia
        $totalGastosHistorico = (float) Gasto::sum('valor');

        // Ganancia real histórica
        $gananciaHistorica = $totalPagosHistorico - $totalGastosHistorico;

        // Total de entregas históricas
        $totalEntregasHistorico = (float) Entrega::sum('total');

        // Cantidad de periodos cerrados
        $periodosCerrados = Periodo::where('estado', 'cerrado')->count();

        // Promedio de pago por periodo
        $promedioPorPeriodo = $periodosCerrados > 0
            ? $totalPagosHistorico / $periodosCerrados
            : 0;

        return [
            Stat::make('Total cobrado', '$' . number_format($totalPagosHistorico, 0, ',', '.'))
                ->description('Suma de todos los pagos recibidos')
                ->color('success')
                ->icon('heroicon-o-banknotes'),

            Stat::make('Total entregado', '$' . number_format($totalEntregasHistorico, 0, ',', '.'))
                ->description('Valor total de todas las entregas')
                ->color('info')
                ->icon('heroicon-o-truck'),

            Stat::make('Total gastos', '$' . number_format($totalGastosHistorico, 0, ',', '.'))
                ->description('Costos operativos historicos')
                ->color('danger')
                ->icon('heroicon-o-receipt-percent'),

            Stat::make('Ganancia historica', '$' . number_format($gananciaHistorica, 0, ',', '.'))
                ->description('Total cobrado menos total gastos')
                ->color($gananciaHistorica >= 0 ? 'success' : 'danger')
                ->icon('heroicon-o-chart-bar'),

            Stat::make('Periodos cerrados', $periodosCerrados)
                ->description('Ciclos de cobro completados')
                ->color('gray')
                ->icon('heroicon-o-calendar-days'),

            Stat::make('Promedio por periodo', '$' . number_format($promedioPorPeriodo, 0, ',', '.'))
                ->description('Promedio de cobro por periodo')
                ->color('warning')
                ->icon('heroicon-o-calculator'),
        ];
    }
}
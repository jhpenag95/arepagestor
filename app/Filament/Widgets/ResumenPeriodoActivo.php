<?php

namespace App\Filament\Widgets;

use App\Models\Periodo;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ResumenPeriodoActivo extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $periodo = Periodo::where('estado', 'abierto')
            ->with(['entregas', 'comprasFiadas', 'pagos', 'gastos'])
            ->first();

        if (!$periodo) {
            return [
                Stat::make('Periodo activo', 'Sin periodo abierto')
                    ->description('No hay periodo activo')
                    ->color('danger'),
            ];
        }

        return [
            Stat::make('Saldo pendiente', '$' . number_format($periodo->saldoPendiente(), 0, ',', '.'))
                ->description('Lo que te debe la panaderia')
                ->color('warning')
                ->icon('heroicon-o-banknotes'),

            Stat::make('Total entregas', '$' . number_format($periodo->totalEntregas(), 0, ',', '.'))
                ->description('Acumulado del periodo actual')
                ->color('success')
                ->icon('heroicon-o-truck'),

            Stat::make('Compras fiadas', '$' . number_format($periodo->totalComprasFiadas(), 0, ',', '.'))
                ->description('Deuda tuya con la panaderia')
                ->color('danger')
                ->icon('heroicon-o-shopping-bag'),

            Stat::make('Gastos del periodo', '$' . number_format($periodo->totalGastos(), 0, ',', '.'))
                ->description('Costos operativos del periodo')
                ->color('gray')
                ->icon('heroicon-o-receipt-percent'),

            Stat::make('Ganancia real', '$' . number_format($periodo->gananciaReal(), 0, ',', '.'))
                ->description('Pagos recibidos menos gastos')
                ->color('primary')
                ->icon('heroicon-o-chart-bar'),
        ];
    }
}

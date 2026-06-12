<?php

namespace App\Filament\Widgets;

use App\Models\Periodo;
use Filament\Widgets\ChartWidget;

class GraficoEntregasPorPeriodo extends ChartWidget
{
    protected ?string $heading = 'Entregas por periodo';

    protected static ?int $sort = 3;

    protected function getData(): array
    {
        $periodos = Periodo::with('entregas')
            ->orderBy('fecha_inicio')
            ->get();

        $labels = $periodos->map(
            fn($p) =>
            $p->fecha_inicio->format('d/m/Y') . ($p->estaAbierto() ? ' (actual)' : '')
        )->toArray();

        $totalEntregas = $periodos->map(
            fn($p) =>
            $p->totalEntregas()
        )->toArray();

        $totalPagos = $periodos->map(
            fn($p) =>
            $p->totalPagos()
        )->toArray();

        $totalGastos = $periodos->map(
            fn($p) =>
            $p->totalGastos()
        )->toArray();

        return [
            'datasets' => [
                [
                    'label'           => 'Entregas',
                    'data'            => $totalEntregas,
                    'backgroundColor' => 'rgba(34, 197, 94, 0.2)',
                    'borderColor'     => 'rgb(34, 197, 94)',
                    'borderWidth'     => 2,
                ],
                [
                    'label'           => 'Pagos recibidos',
                    'data'            => $totalPagos,
                    'backgroundColor' => 'rgba(59, 130, 246, 0.2)',
                    'borderColor'     => 'rgb(59, 130, 246)',
                    'borderWidth'     => 2,
                ],
                [
                    'label'           => 'Gastos',
                    'data'            => $totalGastos,
                    'backgroundColor' => 'rgba(239, 68, 68, 0.2)',
                    'borderColor'     => 'rgb(239, 68, 68)',
                    'borderWidth'     => 2,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}

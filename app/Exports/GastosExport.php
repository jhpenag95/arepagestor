<?php

namespace App\Exports;

use App\Models\Gasto;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class GastosExport implements FromQuery, WithHeadings, WithMapping, WithStyles, WithTitle
{
    public function __construct(
        protected ?int $periodoId = null
    ) {}

    public function query()
    {
        $query = Gasto::with(['periodo.cliente'])
            ->orderBy('fecha', 'desc');

        if ($this->periodoId) {
            $query->where('periodo_id', $this->periodoId);
        }

        return $query;
    }

    public function headings(): array
    {
        return [
            'ID',
            'Cliente',
            'Fecha',
            'Categoria',
            'Concepto',
            'Valor',
            'Observaciones',
        ];
    }

    public function map($gasto): array
    {
        return [
            $gasto->id,
            $gasto->periodo->cliente->nombre ?? 'N/A',
            $gasto->fecha->format('d/m/Y'),
            \App\Models\Gasto::CATEGORIAS[$gasto->categoria] ?? $gasto->categoria,
            $gasto->concepto,
            $gasto->valor,
            $gasto->observaciones ?? '',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true],
                'fill' => [
                    'fillType'   => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'F59E0B'],
                ],
            ],
        ];
    }

    public function title(): string
    {
        return 'Gastos';
    }
}
<?php

namespace App\Exports;

use App\Models\Entrega;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class EntregasExport implements FromQuery, WithHeadings, WithMapping, WithStyles, WithTitle
{
    public function __construct(
        protected ?int $periodoId = null
    ) {}

    public function query()
    {
        $query = Entrega::with(['periodo.cliente'])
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
            'Cantidad',
            'Precio Unitario',
            'Total',
            'Observaciones',
        ];
    }

    public function map($entrega): array
    {
        return [
            $entrega->id,
            $entrega->periodo->cliente->nombre ?? 'N/A',
            $entrega->fecha->format('d/m/Y'),
            $entrega->cantidad,
            $entrega->precio_unitario,
            $entrega->total,
            $entrega->observaciones ?? '',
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
        return 'Entregas';
    }
}
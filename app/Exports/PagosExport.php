<?php

namespace App\Exports;

use App\Models\Pago;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PagosExport implements FromQuery, WithHeadings, WithMapping, WithStyles, WithTitle
{
    public function __construct(
        protected ?int $periodoId = null
    ) {}

    public function query()
    {
        $query = Pago::with(['periodo.cliente'])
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
            'Valor Recibido',
            'Saldo Pendiente',
            'Cerro Periodo',
            'Observaciones',
        ];
    }

    public function map($pago): array
    {
        return [
            $pago->id,
            $pago->periodo->cliente->nombre ?? 'N/A',
            $pago->fecha->format('d/m/Y'),
            $pago->valor_recibido,
            $pago->saldo_pendiente,
            $pago->cierra_periodo ? 'Si' : 'No',
            $pago->observaciones ?? '',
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
        return 'Pagos';
    }
}

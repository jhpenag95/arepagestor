<?php

namespace App\Filament\Resources\Periodos\Pages;

use App\Filament\Resources\Periodos\PeriodoResource;
use Filament\Resources\Pages\ListRecords;

class ListPeriodos extends ListRecords
{
    protected static string $resource = PeriodoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Eliminamos el botón New Periodo
            // Los periodos solo se crean automáticamente via PagoService
        ];
    }
}

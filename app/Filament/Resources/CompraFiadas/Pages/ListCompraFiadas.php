<?php

namespace App\Filament\Resources\CompraFiadas\Pages;

use App\Filament\Resources\CompraFiadas\CompraFiadaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCompraFiadas extends ListRecords
{
    protected static string $resource = CompraFiadaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

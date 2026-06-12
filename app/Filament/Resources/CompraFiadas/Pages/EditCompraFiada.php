<?php

namespace App\Filament\Resources\CompraFiadas\Pages;

use App\Filament\Resources\CompraFiadas\CompraFiadaResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCompraFiada extends EditRecord
{
    protected static string $resource = CompraFiadaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

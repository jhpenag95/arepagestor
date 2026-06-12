<?php

namespace App\Filament\Resources\Periodos\Pages;

use App\Filament\Resources\Periodos\PeriodoResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Infolists\Components\TextEntry;

class ViewPeriodo extends ViewRecord
{
    protected static string $resource = PeriodoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }

    public function infolist(Schema $infolist): Schema
    {
        return $infolist->components([
            Section::make('Resumen del periodo')
                ->schema([
                    Grid::make(3)->schema([
                        TextEntry::make('cliente.nombre')
                            ->label('Cliente'),

                        TextEntry::make('fecha_inicio')
                            ->label('Fecha inicio')
                            ->date('d/m/Y'),

                        TextEntry::make('fecha_cierre')
                            ->label('Fecha cierre')
                            ->date('d/m/Y')
                            ->placeholder('Abierto'),

                        TextEntry::make('estado')
                            ->label('Estado')
                            ->badge()
                            ->color(fn(string $state): string => match ($state) {
                                'abierto' => 'success',
                                'cerrado' => 'gray',
                            }),

                        TextEntry::make('saldo_heredado')
                            ->label('Saldo heredado')
                            ->money('COP'),
                    ]),
                ]),

            Section::make('Calculos del periodo')
                ->schema([
                    Grid::make(3)->schema([
                        TextEntry::make('total_entregas')
                            ->label('Total entregas')
                            ->money('COP')
                            ->state(fn($record) => $record->totalEntregas()),

                        TextEntry::make('total_compras_fiadas')
                            ->label('Compras fiadas')
                            ->money('COP')
                            ->state(fn($record) => $record->totalComprasFiadas()),

                        TextEntry::make('total_pagos')
                            ->label('Pagos recibidos')
                            ->money('COP')
                            ->state(fn($record) => $record->totalPagos()),

                        TextEntry::make('total_gastos')
                            ->label('Total gastos')
                            ->money('COP')
                            ->state(fn($record) => $record->totalGastos()),

                        TextEntry::make('saldo_pendiente')
                            ->label('Saldo pendiente')
                            ->money('COP')
                            ->state(fn($record) => $record->saldoPendiente())
                            ->color('warning'),

                        TextEntry::make('ganancia_real')
                            ->label('Ganancia real')
                            ->money('COP')
                            ->state(fn($record) => $record->gananciaReal())
                            ->color(fn($record) => $record->gananciaReal() >= 0 ? 'success' : 'danger'),
                    ]),
                ]),
        ]);
    }
}

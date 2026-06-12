<?php

namespace App\Filament\Resources\Entregas\Tables;

use App\Exports\EntregasExport;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Maatwebsite\Excel\Facades\Excel;

class EntregasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('periodo.cliente.nombre')
                    ->label('Cliente')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('fecha')
                    ->label('Fecha')
                    ->date('d/m/Y')
                    ->sortable(),

                TextColumn::make('cantidad')
                    ->label('Cantidad')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('precio_unitario')
                    ->label('Precio unitario')
                    ->money('COP')
                    ->sortable(),

                TextColumn::make('total')
                    ->label('Total')
                    ->money('COP')
                    ->sortable(),

                TextColumn::make('periodo.estado')
                    ->label('Periodo')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'abierto' => 'success',
                        'cerrado' => 'gray',
                    }),
            ])
            ->filters([
                SelectFilter::make('periodo.estado')
                    ->label('Estado periodo')
                    ->options([
                        'abierto' => 'Abierto',
                        'cerrado' => 'Cerrado',
                    ]),
            ])
            ->headerActions([
                Action::make('exportar_excel')
                    ->label('Exportar Excel')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->action(fn() => Excel::download(
                        new EntregasExport(),
                        'entregas_' . now()->format('d-m-Y') . '.xlsx'
                    )),

                Action::make('exportar_pdf')
                    ->label('Exportar PDF')
                    ->icon('heroicon-o-document-text')
                    ->color('danger')
                    ->action(function () {
                        $entregas = \App\Models\Entrega::with(['periodo.cliente'])
                            ->orderBy('fecha', 'desc')
                            ->get();

                        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('exports.entregas', [
                            'entregas' => $entregas,
                        ]);

                        return response()->streamDownload(
                            fn() => print($pdf->output()),
                            'entregas_' . now()->format('d-m-Y') . '.pdf'
                        );
                    }),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

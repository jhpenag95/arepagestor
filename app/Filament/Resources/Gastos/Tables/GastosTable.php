<?php

namespace App\Filament\Resources\Gastos\Tables;

use App\Exports\GastosExport;
use App\Models\Gasto;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Maatwebsite\Excel\Facades\Excel;

class GastosTable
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

                TextColumn::make('categoria')
                    ->label('Categoria')
                    ->badge()
                    ->formatStateUsing(fn(string $state): string => Gasto::CATEGORIAS[$state] ?? $state)
                    ->color(fn(string $state): string => match ($state) {
                        'ingredientes' => 'warning',
                        'transporte'   => 'info',
                        'gas'          => 'danger',
                        'empaques'     => 'gray',
                        'servicios'    => 'primary',
                        default        => 'gray',
                    }),

                TextColumn::make('concepto')
                    ->label('Concepto')
                    ->searchable(),

                TextColumn::make('valor')
                    ->label('Valor')
                    ->money('COP')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('categoria')
                    ->label('Categoria')
                    ->options(Gasto::CATEGORIAS),
            ])
            ->headerActions([
                Action::make('exportar_excel')
                    ->label('Exportar Excel')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->action(fn() => Excel::download(
                        new GastosExport(),
                        'gastos_' . now()->format('d-m-Y') . '.xlsx'
                    )),

                Action::make('exportar_pdf')
                    ->label('Exportar PDF')
                    ->icon('heroicon-o-document-text')
                    ->color('danger')
                    ->action(function () {
                        $gastos = \App\Models\Gasto::with(['periodo.cliente'])
                            ->orderBy('fecha', 'desc')
                            ->get();

                        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('exports.gastos', [
                            'gastos' => $gastos,
                        ]);

                        return response()->streamDownload(
                            fn() => print($pdf->output()),
                            'gastos_' . now()->format('d-m-Y') . '.pdf'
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

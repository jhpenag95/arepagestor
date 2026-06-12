<?php

namespace App\Filament\Resources\Pagos\Tables;

use App\Exports\PagosExport;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\Action;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Maatwebsite\Excel\Facades\Excel;

class PagosTable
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

                TextColumn::make('valor_recibido')
                    ->label('Valor recibido')
                    ->money('COP')
                    ->sortable(),

                TextColumn::make('saldo_pendiente')
                    ->label('Saldo pendiente')
                    ->money('COP')
                    ->sortable(),

                IconColumn::make('cierra_periodo')
                    ->label('Cerro periodo')
                    ->boolean(),
            ])
            ->filters([
                SelectFilter::make('cierra_periodo')
                    ->label('Tipo de pago')
                    ->options([
                        '1' => 'Pago completo',
                        '0' => 'Pago parcial',
                    ]),
            ])
            ->headerActions([
                Action::make('exportar_excel')
                    ->label('Exportar Excel')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->action(fn() => Excel::download(
                        new PagosExport(),
                        'pagos_' . now()->format('d-m-Y') . '.xlsx'
                    )),

                Action::make('exportar_pdf')
                    ->label('Exportar PDF')
                    ->icon('heroicon-o-document-text')
                    ->color('danger')
                    ->action(function () {
                        $pagos = \App\Models\Pago::with(['periodo.cliente'])
                            ->orderBy('fecha', 'desc')
                            ->get();

                        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('exports.pagos', [
                            'pagos' => $pagos,
                        ]);

                        return response()->streamDownload(
                            fn() => print($pdf->output()),
                            'pagos_' . now()->format('d-m-Y') . '.pdf'
                        );
                    }),
            ])
            ->recordActions([])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

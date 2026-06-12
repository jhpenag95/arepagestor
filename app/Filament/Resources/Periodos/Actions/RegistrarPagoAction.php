<?php

namespace App\Filament\Resources\Periodos\Actions;

use App\Models\Periodo;
use App\Services\PagoService;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;

class RegistrarPagoAction
{
    public static function make(): Action
    {
        return Action::make('registrarPago')
            ->label('Registrar Pago')
            ->icon('heroicon-o-banknotes')
            ->color('success')
            ->visible(fn (Periodo $record): bool => $record->estaAbierto())
            ->form([
                TextInput::make('saldo_actual')
                    ->label('Saldo actual del periodo')
                    ->prefix('$')
                    ->disabled()
                    ->default(fn (Periodo $record): string =>
                        number_format($record->saldoPendiente(), 0, ',', '.')
                    ),

                DatePicker::make('fecha')
                    ->label('Fecha del pago')
                    ->required()
                    ->default(now()),

                TextInput::make('valor_recibido')
                    ->label('Valor recibido')
                    ->numeric()
                    ->required()
                    ->prefix('$')
                    ->minValue(1),

                Textarea::make('observaciones')
                    ->label('Observaciones')
                    ->nullable(),
            ])
            ->action(function (Periodo $record, array $data): void {
                try {
                    $service = new PagoService();
                    $service->registrarPago(
                        periodo: $record,
                        fecha: $data['fecha'],
                        valorRecibido: (float) $data['valor_recibido'],
                        observaciones: $data['observaciones'] ?? null,
                    );

                    Notification::make()
                        ->title('Pago registrado correctamente')
                        ->body('El periodo fue cerrado y se creo uno nuevo.')
                        ->success()
                        ->send();

                } catch (\Exception $e) {
                    Notification::make()
                        ->title('Error al registrar el pago')
                        ->body($e->getMessage())
                        ->danger()
                        ->send();
                }
            })
            ->modalHeading('Registrar Pago')
            ->modalSubmitActionLabel('Confirmar pago')
            ->modalWidth('lg');
    }
}
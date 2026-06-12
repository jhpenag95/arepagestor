<?php

namespace App\Filament\Resources\Entregas\Schemas;

use App\Models\Periodo;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class EntregaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('periodo_id')
                ->label('Periodo')
                ->options(
                    Periodo::where('estado', 'abierto')
                        ->with('cliente')
                        ->get()
                        ->mapWithKeys(fn($p) => [
                            $p->id => $p->cliente->nombre . ' — desde ' . $p->fecha_inicio->format('d/m/Y')
                        ])
                )
                ->required(),

            DatePicker::make('fecha')
                ->label('Fecha')
                ->required()
                ->default(now()),

            TextInput::make('cantidad')
                ->label('Cantidad')
                ->numeric()
                ->required()
                ->minValue(1),

            TextInput::make('precio_unitario')
                ->label('Precio unitario')
                ->numeric()
                ->required()
                ->prefix('$')
                ->default(2000),

            TextInput::make('total')
                ->label('Total')
                ->numeric()
                ->prefix('$')
                ->disabled()
                ->helperText('Se calcula automaticamente'),

            Textarea::make('observaciones')
                ->label('Observaciones')
                ->nullable()
                ->columnSpanFull(),
        ]);
    }
}

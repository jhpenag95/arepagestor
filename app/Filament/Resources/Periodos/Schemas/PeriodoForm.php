<?php

namespace App\Filament\Resources\Periodos\Schemas;

use App\Models\Cliente;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PeriodoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('cliente_id')
                ->label('Cliente')
                ->relationship('cliente', 'nombre')
                ->required(),

            DatePicker::make('fecha_inicio')
                ->label('Fecha inicio')
                ->required()
                ->default(now()),

            DatePicker::make('fecha_cierre')
                ->label('Fecha cierre')
                ->nullable(),

            TextInput::make('saldo_heredado')
                ->label('Saldo heredado')
                ->numeric()
                ->prefix('$')
                ->default(0)
                ->disabled(),

            Select::make('estado')
                ->label('Estado')
                ->options([
                    'abierto' => 'Abierto',
                    'cerrado' => 'Cerrado',
                ])
                ->default('abierto')
                ->required(),
        ]);
    }
}
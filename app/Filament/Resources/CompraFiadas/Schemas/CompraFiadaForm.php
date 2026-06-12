<?php

namespace App\Filament\Resources\CompraFiadas\Schemas;

use App\Models\Periodo;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CompraFiadaForm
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

            TextInput::make('concepto')
                ->label('Concepto')
                ->required()
                ->placeholder('Ej: Harina, Queso, Mantequilla')
                ->maxLength(255),

            TextInput::make('valor')
                ->label('Valor')
                ->numeric()
                ->required()
                ->prefix('$')
                ->minValue(1),

            Textarea::make('observaciones')
                ->label('Observaciones')
                ->nullable()
                ->columnSpanFull(),
        ]);
    }
}

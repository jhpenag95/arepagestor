<?php

namespace App\Filament\Resources\Clientes\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ClienteForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('nombre')
                ->label('Nombre')
                ->required()
                ->maxLength(255),

            TextInput::make('telefono')
                ->label('Telefono')
                ->tel()
                ->nullable(),

            TextInput::make('direccion')
                ->label('Direccion')
                ->nullable(),

            Toggle::make('activo')
                ->label('Activo')
                ->default(true),
        ]);
    }
}

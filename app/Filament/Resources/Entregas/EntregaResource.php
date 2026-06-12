<?php

namespace App\Filament\Resources\Entregas;

use App\Filament\Resources\Entregas\Pages\CreateEntrega;
use App\Filament\Resources\Entregas\Pages\EditEntrega;
use App\Filament\Resources\Entregas\Pages\ListEntregas;
use App\Filament\Resources\Entregas\Schemas\EntregaForm;
use App\Filament\Resources\Entregas\Tables\EntregasTable;
use App\Models\Entrega;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class EntregaResource extends Resource
{
    protected static ?string $model = Entrega::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTruck;

    protected static ?string $navigationLabel = 'Entregas';

    protected static ?string $modelLabel = 'Entrega';

    protected static ?string $pluralModelLabel = 'Entregas';

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'fecha';

    protected static string|\UnitEnum|null $navigationGroup = 'Operaciones';

    public static function form(Schema $schema): Schema
    {
        return EntregaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return EntregasTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListEntregas::route('/'),
            'create' => CreateEntrega::route('/create'),
            'edit'   => EditEntrega::route('/{record}/edit'),
        ];
    }
}

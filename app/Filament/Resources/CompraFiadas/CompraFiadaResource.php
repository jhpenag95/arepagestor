<?php

namespace App\Filament\Resources\CompraFiadas;

use App\Filament\Resources\CompraFiadas\Pages\CreateCompraFiada;
use App\Filament\Resources\CompraFiadas\Pages\EditCompraFiada;
use App\Filament\Resources\CompraFiadas\Pages\ListCompraFiadas;
use App\Filament\Resources\CompraFiadas\Schemas\CompraFiadaForm;
use App\Filament\Resources\CompraFiadas\Tables\CompraFiadasTable;
use App\Models\CompraFiada;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CompraFiadaResource extends Resource
{
    protected static ?string $model = CompraFiada::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShoppingBag;

    protected static ?string $navigationLabel = 'Compras Fiadas';

    protected static ?string $modelLabel = 'Compra Fiada';

    protected static ?string $pluralModelLabel = 'Compras Fiadas';

    protected static ?int $navigationSort = 4;

    protected static ?string $recordTitleAttribute = 'concepto';

    protected static string|\UnitEnum|null $navigationGroup = 'Operaciones';

    public static function form(Schema $schema): Schema
    {
        return CompraFiadaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CompraFiadasTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListCompraFiadas::route('/'),
            'create' => CreateCompraFiada::route('/create'),
            'edit'   => EditCompraFiada::route('/{record}/edit'),
        ];
    }
}

<?php

namespace App\Filament\Resources\Orderfiles;

use App\Filament\Resources\Orderfiles\Pages\CreateOrderfiles;
use App\Filament\Resources\Orderfiles\Pages\EditOrderfiles;
use App\Filament\Resources\Orderfiles\Pages\ListOrderfiles;
use App\Filament\Resources\Orderfiles\Schemas\OrderfilesForm;
use App\Filament\Resources\Orderfiles\Tables\OrderfilesTable;
use App\Models\Orderfiles;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class OrderfilesResource extends Resource
{
    protected static ?string $model = Orderfiles::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentArrowUp;

    public static function form(Schema $schema): Schema
    {
        return OrderfilesForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return OrderfilesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListOrderfiles::route('/'),
            'create' => CreateOrderfiles::route('/create'),
            'edit' => EditOrderfiles::route('/{record}/edit'),
        ];
    }
}

<?php

namespace App\Filament\Resources\Revisis;

use App\Filament\Resources\Revisis\Pages\CreateRevisi;
use App\Filament\Resources\Revisis\Pages\EditRevisi;
use App\Filament\Resources\Revisis\Pages\ListRevisis;
use App\Filament\Resources\Revisis\Schemas\RevisiForm;
use App\Filament\Resources\Revisis\Tables\RevisisTable;
use App\Models\Revisi;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class RevisiResource extends Resource
{
    protected static ?string $model = Revisi::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowPath;

    public static function form(Schema $schema): Schema
    {
        return RevisiForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RevisisTable::configure($table);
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
            'index' => ListRevisis::route('/'),
            'create' => CreateRevisi::route('/create'),
            'edit' => EditRevisi::route('/{record}/edit'),
        ];
    }
}

<?php

namespace App\Filament\Resources\Orderfiles\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class OrderfilesForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('order_id')
                    ->relationship('order', 'id')
                    ->required(),
                TextInput::make('file_name')
                    ->required(),
                TextInput::make('file_path')
                    ->required(),
                TextInput::make('file_type'),
                TextInput::make('file_size')
                    ->numeric(),
                Select::make('type')
                    ->options(['input' => 'Input', 'output' => 'Output'])
                    ->required(),
            ]);
    }
}

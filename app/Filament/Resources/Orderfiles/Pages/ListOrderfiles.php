<?php

namespace App\Filament\Resources\Orderfiles\Pages;

use App\Filament\Resources\Orderfiles\OrderfilesResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListOrderfiles extends ListRecords
{
    protected static string $resource = OrderfilesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

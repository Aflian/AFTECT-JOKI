<?php

namespace App\Filament\Resources\Revisis\Pages;

use App\Filament\Resources\Revisis\RevisiResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRevisis extends ListRecords
{
    protected static string $resource = RevisiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

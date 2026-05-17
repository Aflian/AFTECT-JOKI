<?php

namespace App\Filament\Resources\Revisis\Pages;

use App\Filament\Resources\Revisis\RevisiResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditRevisi extends EditRecord
{
    protected static string $resource = RevisiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

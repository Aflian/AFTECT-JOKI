<?php

namespace App\Filament\Resources\Orderfiles\Pages;

use App\Filament\Resources\Orderfiles\OrderfilesResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditOrderfiles extends EditRecord
{
    protected static string $resource = OrderfilesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

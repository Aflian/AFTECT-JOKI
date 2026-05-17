<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditOrder extends EditRecord
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('cetak_struk')
                ->label('E-Struk')
                ->icon('heroicon-o-printer')
                ->url(fn () => OrderResource::getUrl('print-struk', [$this->record]))
                ->openUrlInNewTab(),
            Action::make('view')
                ->label('Detail')
                ->icon('heroicon-o-eye')
                ->url(fn () => OrderResource::getUrl('view', [$this->record])),
            DeleteAction::make(),
        ];
    }
}

<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\ViewRecord;

class ViewOrder extends ViewRecord
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('cetak_struk')
                ->label('Cetak Struk')
                ->icon('heroicon-o-printer')
                ->url(fn () => OrderResource::getUrl('print-struk', [$this->record]))
                ->openUrlInNewTab(),
            Action::make('edit')
                ->label('Edit')
                ->url(fn () => OrderResource::getUrl('edit', [$this->record])),
        ];
    }
}

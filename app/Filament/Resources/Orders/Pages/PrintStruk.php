<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page;
use Illuminate\Contracts\Support\Htmlable;

class PrintStruk extends Page
{
    use InteractsWithRecord;

    protected static string $resource = OrderResource::class;

    protected string $view = 'filament.resources.orders.pages.print-struk';

    protected static string $layout = 'layouts.print';

    public function mount(int|string $record): void
    {
        $this->record = $this->resolveRecord($record);
    }

    public function getTitle(): Htmlable|string
    {
        return 'E-Struk #'.$this->record->order_number;
    }

    protected function getLayoutData(): array
    {
        return [
            'title' => $this->getTitle(),
        ];
    }
}

<?php

namespace App\Filament\Resources\OrderResource\Pages;

use App\Filament\Resources\OrderResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewOrder extends ViewRecord
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\EditAction::make(),
            // Actions\Action::make('receipt')
            //     ->icon('heroicon-o-document-text')
            //     ->url(fn () => route('filament.admin.resources.orders.receipt', ['record' => $this->record]))
            //     ->openUrlInNewTab(),
        ];
    }
}

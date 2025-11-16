<?php

namespace App\Filament\Resources\OrderResource\Pages;

use App\Filament\Resources\OrderResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditOrder extends EditRecord
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
            Actions\Action::make('receipt')
                ->icon('heroicon-o-document-text')
                ->url(fn () => route('filament.admin.resources.orders.receipt', ['record' => $this->record]))
                ->openUrlInNewTab(),
            Actions\Action::make('markAsPaid')
                ->label('Mark as Paid')
                ->icon('heroicon-o-check-circle')
                ->action(function () {
                    $this->record->status = 'paid';
                    $this->record->save();
                    
                    $this->notify('success', 'Order marked as paid');
                })
                ->requiresConfirmation()
                ->hidden(fn () => $this->record->status === 'paid'),
        ];
    }
    
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}

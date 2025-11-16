<?php

namespace App\Filament\Resources\WalletResource\Pages;

use App\Enums\TransactionType;
use App\Filament\Resources\WalletResource;
use App\Models\Transaction;
use App\Models\Wallet;
use Filament\Pages\Actions;
use Filament\Resources\Pages\Page;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;

class ViewWalletTransactions extends Page implements HasTable
{
    use InteractsWithTable;
    
    protected static string $resource = WalletResource::class;

    protected static string $view = 'filament.resources.wallet-resource.pages.view-wallet-transactions';
    
    public Wallet $record;
    
    protected function getTableQuery()
    {
        return Transaction::query()->where('user_id', $this->record->user_id);
    }
    
    protected function getTableColumns(): array
    {
        return [
            // // TextColumn::make('id')
            //     ->sortable(),
            TextColumn::make('type')
                ->badge()
                ->color(fn ($state): string => match ($state) {
                    TransactionType::Purchase => 'success',
                    TransactionType::Payout => 'warning',
                    TransactionType::Earning => 'success',
                    TransactionType::Refund => 'danger',
                    TransactionType::PlatformFee => 'info',
                    default => 'gray',
                }),
            TextColumn::make('amount')
                ->money('USD')
                ->sortable(),
            TextColumn::make('order.order_number')
                ->label('Order #')
                ->url(fn ($record) => $record->order_id ? 
                    route('filament.admin.resources.orders.edit', ['record' => $record->order_id]) : 
                    null),
            TextColumn::make('note')
                ->limit(30),
            TextColumn::make('created_at')
                ->dateTime()
                ->sortable(),
        ];
    }
    
    protected function getTableFilters(): array
    {
        return [
            Tables\Filters\SelectFilter::make('type')
                ->options([
                    'purchase' => 'Purchase',
                    'payout' => 'Payout',
                    'refund' => 'Refund',
                ]),
        ];
    }
    
    protected function getActions(): array
    {
        return [
            Actions\Action::make('back')
                ->label('Back to Wallets')
                ->url(route('filament.admin.resources.wallets.index'))
                ->icon('heroicon-o-arrow-left'),
        ];
    }
}

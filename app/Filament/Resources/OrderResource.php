<?php

namespace App\Filament\Resources;

use App\Enums\PaymentStatus;
use Filament\Forms;
use Filament\Tables;
use App\Models\Order;
use Filament\Infolists;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Services\PaymentService;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use App\Filament\Resources\OrderResource\Pages;
use App\Filament\Resources\OrderResource\RelationManagers;
use App\Filament\Resources\OrderResource\Widgets\OrdersStatsWidget;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';

    // protected static ?string $navigationGroup = 'Sales';
    // protected static bool $shouldRegisterNavigation = false;

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Order Information')
                    ->schema([
                        Forms\Components\Select::make('user_id')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        
                        Forms\Components\Select::make('event_id')
                            ->relationship('event', 'title')
                            ->searchable()
                            ->preload()
                            ->required(),
                        
                        Forms\Components\TextInput::make('order_number')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->readOnly()
                            ->default(fn () => 'ORD-' . strtoupper(substr(uniqid(), -8))),
                        
                        Forms\Components\TextInput::make('total_amount')
                            ->numeric()
                            ->prefix('$')
                            ->required(),
                        
                        
                    ])->columns(2),

                    Forms\Components\Section::make('Financial Details')
                    ->schema([
                        Forms\Components\TextInput::make('total_amount')
                            ->required()
                            ->disabled()
                            ->prefix('$'),
                        Forms\Components\TextInput::make('platform_fee')
                            ->required()
                            ->disabled()
                            ->prefix('$'),
                        Forms\Components\TextInput::make('host_earning')
                            ->required()
                            ->disabled()
                            ->prefix('$'),
                    ])->columns(3),
                
                Forms\Components\Section::make('Payment Details')
                    ->schema([
                        Forms\Components\Select::make('payment_method')
                            ->options([
                                'credit_card' => 'Credit Card',
                                'paypal' => 'PayPal',
                                'bank_transfer' => 'Bank Transfer',
                                'cash' => 'Cash',
                            ]),
                        
                        Forms\Components\TextInput::make('payment_id')
                            ->label('Payment Gateway ID')
                            ->helperText('Reference ID from payment provider'),
                        
                        Forms\Components\Select::make('payment_status')
                            ->options([
                                'pending' => 'Pending',
                                'completed' => 'Completed',
                                'failed' => 'Failed',
                                'refunded' => 'Refunded',
                            ])
                            ->default('pending')
                            ->required(),
                    ]),
                
                Forms\Components\Section::make('Order Items')
                    ->schema([
                        Forms\Components\Repeater::make('items')
                            ->relationship()
                            ->schema([
                                Forms\Components\Select::make('ticket_id')
                                    ->relationship('ticket', 'name')
                                    ->disabled(),
                                Forms\Components\TextInput::make('quantity')
                                    ->disabled(),
                                Forms\Components\TextInput::make('price') 
                                    ->disabled()
                                    ->prefix('$'),
                            ])
                            ->columns(3)
                            ->disabled(),
                    ]),
                
                Forms\Components\RichEditor::make('notes')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Date')
                    ->dateTime()
                    ->sortable(),

                Tables\Columns\TextColumn::make('order_number')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('user.name')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('event.title')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('total_amount')
                    ->money('USD')
                    ->sortable(),
                
                // Tables\Columns\SelectColumn::make('payment_status')
                //     ->options([
                //         'pending' => 'Pending',
                //         'paid' => 'Paid',
                //         'cancelled' => 'Cancelled',
                //     ])
                //     ->sortable(),
                Tables\Columns\BadgeColumn::make('payment_status')
                    // ->colors([
                    //     'success' => 'failed',
                    //     'warning' => 'pending',
                    //     'danger' => 'paid',
                    //     'secondary' => 'refunded',
                    // ])
                    ->color(fn ($state): string => match ($state) {
                        PaymentStatus::Paid => 'success',
                        PaymentStatus::Pending => 'warning',
                        PaymentStatus::Refunded => 'secondary',
                        PaymentStatus::Failed => 'danger',
                        default => 'gray'
                    }),
                
                
                
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('payment_status')
                    ->options([
                        'pending' => 'Pending',
                        'paid' => 'Paid',
                        'failed' => 'Failed',
                        'refunded' => 'Refunded',
                    ]),
                
                Tables\Filters\SelectFilter::make('event_id')
                    ->relationship('event', 'title')
                    ->searchable()
                    ->preload()
                    ->label('Event'),
                
                Tables\Filters\Filter::make('created_at')
                    ->form([
                        Forms\Components\DatePicker::make('created_from'),
                        Forms\Components\DatePicker::make('created_until'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['created_from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                            )
                            ->when(
                                $data['created_until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                            );
                    }),
            ])
            ->actions([
                Tables\Actions\Action::make('view')
                    ->url(fn (Order $record): string => route('filament.admin.resources.orders.view', $record))
                    ->icon('heroicon-o-eye'),

                Tables\Actions\Action::make('refund')
                    ->action(function (Order $record) {
                        // Call refund service here
                        $ps = new PaymentService();
                        dd($ps);
                        // $ps->processRefund($record);
                        $record->update(['payment_status' => 'refunded']);
                    })
                    ->requiresConfirmation()
                    ->color('warning')
                    ->icon('heroicon-o-arrow-path')
                    ->visible(fn (Order $record) => $record->payment_status === 'paid'),
                // Tables\Actions\Action::make('receipt')
                //     ->icon('heroicon-o-document-text')
                //     ->url(fn (Order $record): string => route('filament.admin.resources.orders.receipt', $record))
                //     ->openUrlInNewTab(),
                Tables\Actions\DeleteAction::make()->label('Cancel Order'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    // Tables\Actions\BulkAction::make('markAsPaid')
                    //     ->label('Mark as Paid')
                    //     ->icon('heroicon-o-check-circle')
                    //     ->action(function (Collection $records): void {
                    //         foreach ($records as $record) {
                    //             $record->payment_status = 'completed';
                    //             $record->save();
                    //         }
                    //     })
                    //     ->requiresConfirmation(),
                ]),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Order Information')
                    ->schema([
                        Infolists\Components\TextEntry::make('order_number'),
                        Infolists\Components\TextEntry::make('user.name')
                            ->label('Customer'),
                        Infolists\Components\TextEntry::make('event.title')
                            ->label('Event'),
                        Infolists\Components\TextEntry::make('total_amount')
                            ->money('USD'),
                        Infolists\Components\TextEntry::make('payment_status')
                            ->badge()
                            ->color(fn ($state): string => match ($state) {
                                PaymentStatus::Paid => 'success',
                                PaymentStatus::Pending => 'warning',
                                PaymentStatus::Refunded => 'secondary',
                                PaymentStatus::Failed => 'danger',
                            }),
                        Infolists\Components\TextEntry::make('created_at')
                            ->dateTime(),
                    ])
                    ->columns(3),

                Infolists\Components\Section::make('Payment Details')
                    ->schema([
                        // Infolists\Components\TextEntry::make('payment_method'),
                        Infolists\Components\TextEntry::make('payment_id'),
                        // Infolists\Components\TextEntry::make('billing_email'),
                    ])
                    ->columns(3),

                Infolists\Components\Section::make('Order Items')
                    ->schema([
                        Infolists\Components\RepeatableEntry::make('items')
                            ->schema([
                                Infolists\Components\TextEntry::make('ticket.name'),
                                Infolists\Components\TextEntry::make('quantity'),
                                Infolists\Components\TextEntry::make('price')
                                    ->money('USD'),
                                Infolists\Components\TextEntry::make('subtotal')
                                    ->money('USD')
                                    ->state(fn($record): float => $record->price * $record->quantity),
                            ])
                            ->columns(4),
                    ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            // RelationManagers\ItemsRelationManager::class,
            // RelationManagers\PaymentsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
            'view' => Pages\ViewOrder::route('/{record}'),
        ];
    }

    public static function getWidgets(): array
    {
        return [
            OrdersStatsWidget::class,
        ];
    }



    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('payment_status', 'pending')->count() ?: null;
    }

    public static function getNavigationBadgeColor(): string
    {
        return 'warning';
    }

    // public static function canViewAny(): bool
    // {
    //     return auth()->user()->can('view_orders');
    // }
    
    // public static function canCreate(): bool
    // {
    //     return auth()->user()->can('create_orders');
    // }
    
    // public static function canEdit($record): bool
    // {
    //     return auth()->user()->can('edit_orders');
    // }
    
    // public static function canDelete($record): bool
    // {
    //     return auth()->user()->can('delete_orders');
    // }
    
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        
        // If user is not an admin, only show their own orders
        if (!auth()->user()->can('view_all_orders')) {
            $query->where(function ($query) {
                $query->where('user_id', auth()->id())
                      ->orWhereHas('event', function ($query) {
                          $query->where('organizer_id', auth()->id());
                      });
            });
        }
        
        return $query;
    }

    public static function canAccess(): bool
    {
        if (Auth::user()->isHost()) {
            return true;
         }elseif (Auth::user()->isAdmin()) {
            return true;
         }else{
             return false;
         }
    }

    public static function shouldRegisterNavigation(): bool
    {
        $user = auth()->user();
        if (!$user || !$user->hostProfile || $user->hostProfile->approval_status !== 'approved') {
            return false;
        }else {
            return true;
        }
    }


}
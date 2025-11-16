<?php

namespace App\Filament\Resources;

use Filament\Forms;
use App\Models\User;
use Filament\Tables;
use App\Models\Wallet;
use Filament\Forms\Get;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Models\Transaction;
use App\Models\OrganizerPayout;
use Illuminate\Validation\Rule;
use Filament\Resources\Resource;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Builder;
use Filament\Notifications\Actions\Action;
use App\Filament\Resources\OrganizerPayoutResource\Pages;

class OrganizerPayoutResource extends Resource
{
    protected static ?string $model = OrganizerPayout::class;
    protected static ?string $navigationIcon = 'heroicon-o-banknotes';
    protected static ?string $navigationGroup = 'Finance';
    protected static ?string $navigationLabel = 'Payout Requests';
    protected static ?string $modelLabel = 'Payout Requests';

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        
        // If user is an organizer, only show their payouts
        if (Auth::user()->isHost()) {
            return $query->where('user_id', Auth::id());
        }
        
        // Admin sees all payouts
        return $query;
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

    public static function getNavigationBadge(): ?string
    {
        // return static::getModel()::where('status', 'pending')->count() ?: null;
        if (Auth::user()->isAdmin()) {
            return static::getModel()::where('status', 'pending')->count() ?: null;
        }else{
            return '';
        }
        
    }

    public static function getNavigationBadgeColor(): string
    {
        return 'warning';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Payout Request Details')
                    ->schema([
                    Forms\Components\Hidden::make('user_id')
                        ->default(function () {
                            return Auth::id();
                        }),
                        // ->disabled(fn () => !auth()->user()->isAdmin()),
                    
                    Forms\Components\Select::make('user_id')
                        ->label('Organizer')
                        ->options(User::whereHas('organizedEvents')->pluck('name', 'id'))
                        // ->options(User::where('function', 'host')->pluck('name', 'id'))
                        ->searchable()
                        ->required()
                        ->visible(fn () => auth()->user()->isAdmin())
                        ->live()
                        ->afterStateUpdated(function ($state, callable $set) {
                            if ($state) {
                                $wallet = Wallet::where('user_id', $state)->first();
                                $balance = $wallet ? $wallet->balance : 0;
                                $set('amount', $balance);
                            }
                        }),
                    
                    TextInput::make('amount')
                        ->label('Amount')
                        ->numeric()
                        ->prefix('$')
                        ->required()
                        ->readOnly()
                        ->disabled(fn ($livewire) => $livewire instanceof Pages\EditOrganizerPayout)
                        ->default(function (Get $get) {
                            $userId = $get('user_id');
                            if ($userId) {
                                $wallet = Wallet::where('user_id', $userId)->first();
                                return $wallet ? $wallet->balance : 0;
                            }
                            return 0;
                        })
                        ->rules([
                            'numeric',
                            'min:1',
                            Rule::when(
                                request()->routeIs('filament.resources.organizer-payouts.create'),
                                function ($attribute, $value, $fail) {
                                    $userId = Auth::id();
                                    $wallet = Wallet::where('user_id', $userId)->first();
                    
                                    if (!$wallet || $wallet->balance < $value) {
                                        $fail("Insufficient balance. Your current balance is $" . 
                                            ($wallet ? number_format($wallet->balance, 2) : '0.00'));
                                    }
                                }
                            )
                        ]),
                    
                    Forms\Components\Select::make('payment_method')
                        ->label('Payment Method')
                        ->options([
                            'bank' => 'Bank Transfer',
                            'cash' => 'Cash',
                            
                        ])
                        ->required()
                        ->disabled(fn ($livewire) => $livewire instanceof Pages\EditOrganizerPayout && 
                                                    !auth()->user()->isAdmin()),
                    
                    Forms\Components\Select::make('status')
                        ->label('Status')
                        ->options([
                            'pending' => 'Pending',
                            'processing' => 'Processing',
                            'completed' => 'Completed',
                            'failed' => 'Failed',
                        ])
                        ->default('pending')
                        ->disabled(fn () => !auth()->user()->isAdmin())
                        ->required(),
                    
                    Forms\Components\Textarea::make('notes')
                        ->label('Notes')
                        ->placeholder('Additional payment instructions or account details')
                        ->columnSpan(2),
                ])
                ->columns(2)
                ->columnSpan(['lg' => 2]),
                Forms\Components\Section::make('Financial Information')
                ->schema([
                    Forms\Components\Card::make()
                        ->schema([
                            Forms\Components\Placeholder::make('wallet_balance')
                                ->label('Wallet Balance')
                                ->content(function () {
                                    $userId = auth()->user()->isAdmin() 
                                        ? request()->input('data.user_id') 
                                        : Auth::id();
                                    
                                    if (!$userId) {
                                        return 'Select an organizer to view balance';
                                    }
                                    
                                    
                                    $wallet = Wallet::where('user_id', $userId)->first();
                                    $balance = $wallet ? $wallet->balance : 0;
                                    $lastPayout = $wallet && $wallet->last_payout ? $wallet->last_payout->format('M d, Y') : 'Never';
                                    
                                    return new HtmlString('
                                        <div class="bg-white p-4 rounded-lg border border-gray-200 shadow-sm">
                                            <div class="mb-2">
                                                <span class="text-gray-500 text-sm">Available Balance</span>
                                                <div class="text-2xl font-bold text-primary-600">$' . number_format($balance, 2) . '</div>
                                            </div>
                                            <div class="text-xs text-gray-500">
                                                Last payout: ' . $lastPayout . '
                                            </div>
                                        </div>
                                    ');
                                }),

                            
                            Forms\Components\Placeholder::make('transaction_history')
                                ->label('Recent Transactions')
                                ->content(function () {
                                    $userId = auth()->user()->isAdmin() 
                                        ? request()->input('data.user_id') 
                                        : Auth::id();
                                        
                                    if (!$userId) {
                                        return 'Select an organizer to view transactions';
                                    }
                                    
                                    $transactions = Transaction::where('user_id', $userId)
                                        ->orderBy('created_at', 'desc')
                                        ->limit(5)
                                        ->get();
                                        
                                    if ($transactions->isEmpty()) {
                                        return 'No recent transactions found';
                                    }
                                    
                                    $html = '<div class="space-y-3 mt-3">';
                                    
                                    foreach ($transactions as $transaction) {
                                        $amountClass = $transaction->amount >= 0 
                                            ? 'text-emerald-600 font-medium' 
                                            : 'text-red-600 font-medium';
                                            
                                        $amountSign = $transaction->amount >= 0 ? '+' : '';
                                        $amount = $amountSign . '$' . number_format(abs($transaction->amount), 2);
                                        
                                        $iconClass = match ($transaction->type) {
                                            'purchase' => 'text-blue-500',
                                            'payout' => 'text-amber-500',
                                            'refund' => 'text-violet-500',
                                            default => 'text-gray-500',
                                        };
                                        
                                        $icon = match ($transaction->type) {
                                            'purchase' => '<svg class="w-4 h-4 '.$iconClass.'" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>',
                                            'payout' => '<svg class="w-4 h-4 '.$iconClass.'" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>',
                                            'refund' => '<svg class="w-4 h-4 '.$iconClass.'" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 15v-1a4 4 0 00-4-4H8m0 0l3 3m-3-3l3-3m9 14V5a2 2 0 00-2-2H6a2 2 0 00-2 2v16l4-2 4 2 4-2 4 2z"></path></svg>',
                                            default => '<svg class="w-4 h-4 '.$iconClass.'" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>',
                                        };
                                        
                                        $html .= '
                                            <div class="flex items-center p-3 border border-gray-200 rounded-lg shadow-sm bg-white">
                                                <div class="mr-4">
                                                    ' . $icon . '
                                                </div>
                                                <div class="flex-1">
                                                    <div class="flex justify-between items-center">
                                                        <span class="font-medium">' . ucfirst($transaction->type) . '</span>
                                                        <span class="' . $amountClass . '">' . $amount . '</span>
                                                    </div>
                                                    <div class="text-xs text-gray-500 mt-1 flex justify-between">
                                                        <span>' . $transaction->note . '</span>
                                                        <span>' . $transaction->created_at->format('M d, Y') . '</span>
                                                    </div>
                                                </div>
                                            </div>';
                                    }
                                    
                                    $html .= '</div>';
                                    $html .= '<div class="mt-4 text-right">
                                        <a href="' . route('filament.resources.transactions.index', ['tableFilter' => 'user_id:' . $userId]) . '" class="text-primary-600 hover:text-primary-800 text-sm font-medium">
                                            View all transactions →
                                        </a>
                                    </div>';
                                    
                                    return new HtmlString($html);
                                }),
                        ]),
                ])
                ->columnSpan(['lg' => 1])
                ->hidden(fn () => !request()->input('data.user_id') && !Auth::user()->isHost()),
        ])
        ->columns([
            'default' => 1,
            'lg' => 3,
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // Tables\Columns\TextColumn::make('id')
                //     ->label('ID')
                //     ->sortable(),
                
                Tables\Columns\TextColumn::make('organizer.name')
                    ->label('Organizer')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('amount')
                    ->label('Amount')
                    ->money('USD')
                    ->sortable(),
                
                Tables\Columns\BadgeColumn::make('status')
                    ->colors([
                        'warning' => 'pending',
                        'primary' => 'processing',
                        'success' => 'completed',
                        'danger' => 'failed',
                    ]),
                
                Tables\Columns\TextColumn::make('payment_method')
                    ->label('Payment Method')
                    ->formatStateUsing(fn (string $state): string => ucfirst($state)),
                
                Tables\Columns\TextColumn::make('processed_at')
                    ->label('Processed Date')
                    ->dateTime()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Requested Date')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'processing' => 'Processing',
                        'paid' => 'Paid',
                        'failed' => 'Failed',
                    ]),
                
                Tables\Filters\SelectFilter::make('payment_method')
                    ->options([
                        'bank' => 'Bank Transfer',
                        'paypal' => 'PayPal',
                        'stripe' => 'Stripe',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->visible(fn ($record) => 
                        auth()->user()->isAdmin() && $record->status === 'pending'
                    )
                    ->action(function ($record) {
                        $record->update([
                            'status' => 'processing',
                        ]);

                        Notification::make()
                            ->title('Payout request approved')
                            ->body('Your payout has been send for processing.')
                            ->success()
                            ->icon('heroicon-o-banknotes')
                            ->actions([
                                Action::make('View')
                                    ->url(route('filament.admin.resources.organizer-payouts.index')) // customize route
                                    ->button()
                                    ->markAsRead()
                            ])
                            ->sendToDatabase($record->organizer);
                        // ->sendToMail($record->organizer);
                        
                        Notification::make()
                            ->title('Payout request approved')
                            ->success()
                            ->send();
                    }),
                
                Tables\Actions\Action::make('complete')
                    ->label('Mark as Paid')
                    ->icon('heroicon-o-check-badge')
                    ->color('success')
                    ->visible(fn ($record) => 
                        auth()->user()->isAdmin() && $record->status === 'processing'
                    )
                    ->action(function ($record) {
                        $record->update([
                            'status' => 'completed',
                            'processed_at' => now(),
                        ]);
                        
                        // Update wallet balance
                        $wallet = Wallet::where('user_id', $record->user_id)->first();
                        if (!$wallet || $wallet->balance < $record->amount) {
                            Notification::make()
                            ->title('Insufficient balance for paypout')
                            ->body("Your current balance is $" . 
                                            ($wallet ? number_format($wallet->balance, 2) : '0.00'))
                                            ->danger()->send();
                            return;
                            // throw new \Exception('Insufficient balance for payout');
                        }

                        if ($wallet) {
                            $wallet->balance -= $record->amount;
                            $wallet->last_payout = now();
                            $wallet->save();
                            
                            // Create transaction record
                            Transaction::create([
                                'user_id' => $record->user_id,
                                'type' => 'payout',
                                'amount' => -$record->amount,
                                'note' => 'Payout completed - ID: ' . $record->id,
                            ]);
                        }

                        Notification::make()
                            ->title('Payout marked as paid')
                            ->body('Your payout request has been paid successfully.')
                            ->success()
                            ->icon('heroicon-o-banknotes')
                            ->actions([
                                Action::make('View')
                                    ->url(route('filament.admin.resources.organizer-payouts.index')) // customize route
                                    ->button()
                                    ->markAsRead()
                            ])
                            ->sendToDatabase($record->organizer);
                        
                        Notification::make()
                            ->title('Payout marked as paid')
                            ->success()
                            ->send();
                    }),
                
                Tables\Actions\Action::make('reject')
                    ->label('Reject')
                    ->icon('heroicon-o-x-mark')
                    ->color('danger')
                    ->visible(fn ($record) => 
                        auth()->user()->isAdmin() && 
                        in_array($record->status, ['pending', 'processing'])
                    )
                    ->form([
                        Forms\Components\Textarea::make('rejection_reason')
                            ->label('Reason for Rejection')
                            ->placeholder('Please provide a reason for rejecting this payout request')
                            ->required(),
                    ])
                    ->requiresConfirmation()
                    ->action(function ($record, array $data) {
                        $record->update([
                            'status' => 'failed',
                            'processed_at' => now(),
                            'notes' => $data['rejection_reason'], // Save the rejection reason
                        ]);
                        
                        Notification::make()
                            ->title('Payout request rejected')
                            ->body('Your payout request has been rejected. Reason: ' . $record->notes)
                            ->danger()
                            ->icon('heroicon-o-banknotes')
                            ->actions([
                                Action::make('View')
                                    ->url(route('filament.admin.resources.organizer-payouts.index')) // customize route
                                    ->button()
                                    ->markAsRead()
                            ])
                            ->sendToDatabase($record->organizer);

                        Notification::make()
                            ->title('Payout request rejected')
                            ->danger()
                            ->send();
                    }),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make()
                    ->visible(fn () => auth()->user()->isAdmin()),
            ]);
    }
    
    public static function getRelations(): array
    {
        return [];
    }
    
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrganizerPayouts::route('/'),
            'create' => Pages\CreateOrganizerPayout::route('/create'),
            'edit' => Pages\EditOrganizerPayout::route('/{record}/edit'),
        ];
    }
}
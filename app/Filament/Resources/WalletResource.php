<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\Wallet;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Tables\Actions\Action;
use Illuminate\Support\Facades\Auth;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\WalletResource\Pages;
use App\Filament\Resources\WalletResource\RelationManagers\TransactionsRelationManager;

class WalletResource extends Resource
{
    protected static ?string $model = Wallet::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    protected static ?string $navigationGroup = 'Finance';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'name')
                    ->preload()
                    ->required()
                    ->searchable(),
                Forms\Components\TextInput::make('balance')
                    ->required()
                    ->disabled()
                    ->numeric()
                    ->prefix('$'),
                Forms\Components\DateTimePicker::make('last_payout')
                    ->nullable(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // Tables\Columns\TextColumn::make('id')
                //     ->sortable(),
                Tables\Columns\TextColumn::make('user.name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('balance')
                    ->money('USD')
                    ->sortable(),
                Tables\Columns\TextColumn::make('last_payout')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                // Tables\Actions\EditAction::make(),
                Action::make('viewTransactions')
                    ->icon('heroicon-o-document-text') //.view-wallet-transactions
                    ->url(fn (Wallet $record): string => route('filament.admin.resources.wallets.transactions', $record)),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }
    
    public static function getRelations(): array
    {
        return [
            TransactionsRelationManager::class,
        ];
    }
    
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListWallets::route('/'),
            'create' => Pages\CreateWallet::route('/create'),
            'edit' => Pages\EditWallet::route('/{record}/edit'),
            'transactions' => Pages\ViewWalletTransactions::route('/{record}/transactions'),
        ];
    }
    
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

    // public static function canViewAny(): bool
    // {
    //     if(auth()->user()->can('view_wallets')) {
    //         return true;
    //     }elseif(Auth::user()->hasRole('organizer')) {
    //         return true;
    //     }else {
    //         return false;
    //     }
    // }

    public static function canAccess() : bool {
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
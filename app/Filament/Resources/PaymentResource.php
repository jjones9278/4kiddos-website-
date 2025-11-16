<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\Payment;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\PaymentResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\PaymentResource\RelationManagers;

class PaymentResource extends Resource
{
    protected static ?string $model = Payment::class;

    protected static ?string $navigationIcon = 'heroicon-o-currency-dollar';

    public static function form(Form $form): Form
    {
        return $form
        ->schema([
            Forms\Components\Select::make('order_id')
                ->relationship('order', 'order_number')
                ->required(),
            Forms\Components\TextInput::make('payment_amount')
                ->numeric()
                ->required(),
            Forms\Components\Select::make('payment_status')
                ->options([
                    'pending' => 'Pending',
                    'successful' => 'Successful',
                    'failed' => 'Failed',
                ])
                ->required(),
            Forms\Components\TextInput::make('transaction_id'),
            Forms\Components\TextInput::make('payment_method')
                ->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('order.order_number'),
                // Tables\Columns\TextColumn::make('order.event.organi'),
                Tables\Columns\TextColumn::make('payment_amount')
                    ->money('USD')
                    ->sortable(),
                Tables\Columns\BadgeColumn::make('payment_status')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'successful',
                        'danger' => 'failed',
                    ]),
                Tables\Columns\TextColumn::make('transaction_id'),
                Tables\Columns\TextColumn::make('payment_method'),
                Tables\Columns\TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('payment_status')
                    ->options([
                        'pending' => 'Pending',
                        'successful' => 'Successful',
                        'failed' => 'Failed',
                    ]),
                Tables\Filters\SelectFilter::make('payment_method'),
            ])
            ->actions([
                // Tables\Actions\ViewAction::make(),
                // Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPayments::route('/'),
            'create' => Pages\CreatePayment::route('/create'),
            'edit' => Pages\EditPayment::route('/{record}/edit'),
            'view' => Pages\ViewPayment::route('/{record}'),
        ];
    }

    // public static function canViewAny(): bool
    // {
    //     return auth()->user()->can('view_payments');
    // }
    
    // public static function canCreate(): bool
    // {
    //     return auth()->user()->can('create_payments');
    // }
    
    // public static function canEdit($record): bool
    // {
    //     return auth()->user()->can('edit_payments');
    // }
    
    // public static function canDelete($record): bool
    // {
    //     return false; // Payments should generally not be deletable for audit reasons
    // }
    
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        
        // If user is not a financial admin, only show payments related to their events
        if (!auth()->user()->can('view_all_payments')) {
            $query->whereHas('order.event', function ($query): void {
                $query->where('organizer_id', auth()->id());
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

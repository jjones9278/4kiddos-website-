<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\Ticket;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\TicketResource\Pages;

class TicketResource extends Resource
{
    protected static ?string $model = Ticket::class;
    
    protected static ?string $navigationIcon = 'heroicon-o-ticket';
    
    protected static ?string $navigationGroup = 'Event Management';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Card::make()
                    ->schema([
                        Forms\Components\Select::make('event_id')
                            ->relationship('event', 'title')
                            ->preload()
                            ->required()
                            ->searchable(),
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('price')
                            ->required()
                            ->numeric()
                            ->prefix('$'),
                        Forms\Components\TextInput::make('quantity')
                            ->numeric()
                            ->nullable()
                            ->helperText('Leave empty for unlimited tickets'),
                        Forms\Components\DateTimePicker::make('available_from')
                            ->nullable(),
                        Forms\Components\DateTimePicker::make('available_until')
                            ->nullable(),
                         Forms\Components\Textarea::make('description')
                            ->maxLength(65535)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('event.title')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('price')
                    ->money('USD'),
                Tables\Columns\TextColumn::make('quantity')
                    ->label('Available')
                    ->badge()->color('warning')
                    ->formatStateUsing(fn ($state) => $state ?? 'Unlimited'),

                Tables\Columns\TextColumn::make('sold')->label('Sold')->badge()->color('success'),
                Tables\Columns\TextColumn::make('available_from')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('available_until')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('event')
                    ->relationship('event', 'title'),
                Tables\Filters\Filter::make('available_now')
                    ->query(function (Builder $query): Builder {
                        return $query->where(function ($query) {
                            $query->whereNull('available_from')
                                ->orWhere('available_from', '<=', now());
                        })->where(function ($query) {
                            $query->whereNull('available_until')
                                ->orWhere('available_until', '>=', now());
                        });
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make()->label('Update'),
                Tables\Actions\DeleteAction::make()->label('Cancel'),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListTickets::route('/'),
            'create' => Pages\CreateTicket::route('/create'),
            'edit' => Pages\EditTicket::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        
        // If user is not an admin, only show tickets for events they organize
        if (!auth()->user()->can('view_all_tickets')) {
            $query->whereHas('event', function ($query) {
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
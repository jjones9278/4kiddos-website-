<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Forms\Components\Grid;
use Filament\Tables;
use App\Models\Event;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\EventResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\EventResource\RelationManagers;

class EventResource extends Resource
{
    protected static ?string $model = Event::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar';
    
    protected static ?string $navigationGroup = 'Event Management';

    public static function shouldRegisterNavigation(): bool
    {
        $user = auth()->user();
        if (!$user || !$user->hostProfile || $user->hostProfile->approval_status !== 'approved') {
            return false;
        }else {
            return true;
        }
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Card::make()
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('venue')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\RichEditor::make('description')
                            ->required()
                            ->columnSpanFull(),
                        Forms\Components\DateTimePicker::make('start_date')
                            ->required(),
                        Forms\Components\DateTimePicker::make('end_date')
                            ->required(),
                        Forms\Components\Select::make('category_id')
                            ->relationship('category', 'name')
                            ->required(),
                        Forms\Components\TextInput::make('status')
                            // ->options([
                            //     'draft' => 'Draft',
                            //     'published' => 'Published',
                            //     'cancelled' => 'Cancelled',
                            // ])
                            ->readOnly()
                            ->default('draft'),
                        Forms\Components\Hidden::make('organizer_id')
                            ->default(function () {
                                return Auth::id();
                            }),
                        Forms\Components\TextInput::make('max_attendees')
                            ->numeric()
                            ->minValue(1)
                            ->nullable(),

                        Forms\Components\Select::make('event_mode')
                            ->options([
                                'offline' => 'Offline',
                                'online' => 'Online',
                                'hybrid' => 'Hybrid',
                            ])
                            ->required(),
                        Forms\Components\Select::make('age_range')
                            ->options([
                                '5-9' => '5 to 9',
                                '10-15'=> '10 to 15',
                                '16-18' => '16 to 18'
                            ])
                            ->columnSpanFull(),

                        Forms\Components\FileUpload::make('image')
                            ->image()
                            ->columnSpanFull()
                            ->directory('events'),
                    ])
                    ->columns(2),

                    Forms\Components\Section::make('Tickets')
                    ->schema([
                        Forms\Components\Repeater::make('tickets')
                            ->relationship()
                            ->schema([
                                Grid::make()
                                ->schema([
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
                                ])->columns(3),
                                
                                Forms\Components\DateTimePicker::make('available_from')
                                    ->nullable(),
                                Forms\Components\DateTimePicker::make('available_until')
                                    ->nullable(),
                                Forms\Components\Textarea::make('description')
                                    ->maxLength(65535)
                                    ->placeholder('Add some ticket description here...')
                                    ->columnSpanFull(),
                            ])
                            ->columns(2),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->searchable(),
                Tables\Columns\TextColumn::make('venue')
                    ->label('Location')
                    ->searchable(),
                Tables\Columns\TextColumn::make('start_date')
                    ->dateTime()
                    ->sortable(),
                // Tables\Columns\TextColumn::make('end_date')
                //     ->dateTime(),
                Tables\Columns\TextColumn::make('category.name')
                    ->searchable(),
                Tables\Columns\BadgeColumn::make('status')
                    ->colors([
                        'primary' => 'draft',
                        'success' => 'published',
                        'danger' => 'cancelled',
                    ]),
                // Tables\Columns\TextColumn::make('organizer.name')
                //     ->searchable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'published' => 'Published',
                        'cancelled' => 'Cancelled',
                    ]),
                Tables\Filters\SelectFilter::make('category')
                    ->relationship('category', 'name'),
                Tables\Filters\Filter::make('upcoming')
                    ->query(fn (Builder $query): Builder => $query->where('start_date', '>=', now())),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('publish')
                    ->visible(fn (Event $record): bool => $record->status === 'draft')
                    ->color('success')
                    ->icon('heroicon-o-check')
                    ->action(function (Event $record) {
                        $record->update(['status' => 'published']);
                    }),
                Tables\Actions\ViewAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListEvents::route('/'),
            'create' => Pages\CreateEvent::route('/create'),
            'view' => Pages\ViewEvent::route('/{record}'),
            'edit' => Pages\EditEvent::route('/{record}/edit'),
        ];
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
    


    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        
        // If user is not an admin, only show events they organize
        if (!auth()->user()->can('view_all_events')) {
            $query->where('organizer_id', auth()->id());

        }
        
        return $query;
    }
    
    

    
}

<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Infolists;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Models\SalesInquiry;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\SalesInquiryResource\Pages;

class SalesInquiryResource extends Resource
{
    protected static ?string $model = SalesInquiry::class;
    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-right';
    // protected static ?string $navigationGroup = 'Sales';
    protected static ?int $navigationSort = 10;

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('status', 'new')->count() ?: null;
    }

    public static function getNavigationBadgeColor(): string
    {
        return 'warning';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Card::make()
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('email')
                            ->email()
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('company')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('phone')
                            ->tel()
                            ->maxLength(20),
                        Forms\Components\Select::make('interest')
                            ->options([
                                'event_management' => 'Event Management',
                                'ticketing' => 'Ticketing Solution',
                                'attendee_management' => 'Attendee Management',
                                'payment_processing' => 'Payment Processing',
                                'enterprise_solution' => 'Enterprise Solution',
                                'other' => 'Other',
                            ])
                            ->required(),
                        Forms\Components\Select::make('event_size')
                            ->options([
                                'small' => 'Small (< 100 attendees)',
                                'medium' => 'Medium (100-500 attendees)',
                                'large' => 'Large (500-1000 attendees)',
                                'enterprise' => 'Enterprise (1000+ attendees)',
                            ])
                            ->required(),
                        Forms\Components\Textarea::make('message')
                            ->required()
                            ->rows(6),
                        Forms\Components\Select::make('status')
                            ->options([
                                'new' => 'New',
                                'contacted' => 'Contacted',
                                'qualified' => 'Qualified',
                                'converted' => 'Converted',
                                'lost' => 'Lost',
                            ])
                            ->required(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('M d, Y H:i')
                    ->sortable()
                    ->label('Date'),
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('company')
                    ->searchable(),
                Tables\Columns\BadgeColumn::make('interest')
                    ->formatStateUsing(function (string $state): string {
                        return match ($state) {
                            'event_management' => 'Event Management',
                            'ticketing' => 'Ticketing Solution',
                            'attendee_management' => 'Attendee Management',
                            'payment_processing' => 'Payment Processing',
                            'enterprise_solution' => 'Enterprise Solution',
                            'other' => 'Other',
                            default => $state,
                        };
                    })
                    ->color('success'),
                Tables\Columns\BadgeColumn::make('event_size')
                    ->formatStateUsing(function (string $state): string {
                        return match ($state) {
                            'small' => 'Small (< 100)',
                            'medium' => 'Medium (100-500)',
                            'large' => 'Large (500-1000)',
                            'enterprise' => 'Enterprise (1000+)',
                            default => $state,
                        };
                    })
                    ->color('warning'),
                Tables\Columns\BadgeColumn::make('status')
                    ->formatStateUsing(function (string $state): string {
                        return match ($state) {
                            'new' => 'New',
                            'contacted' => 'Contacted',
                            'qualified' => 'Qualified',
                            'converted' => 'Converted',
                            'lost' => 'Lost',
                            default => $state,
                        };
                    })
                    ->colors([
                        'secondary' => 'new',
                        'warning' => 'contacted',
                        'primary' => 'qualified',
                        'success' => 'converted',
                        'danger' => 'lost',
                    ]),

                Tables\Columns\SelectColumn::make('status')
                     ->options([
                        'new' => 'New',
                        'contacted' => 'Contacted',
                        'qualified' => 'Qualified',
                        'converted' => 'Converted',
                        'lost' => 'Lost',
                     ]),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'new' => 'New',
                        'contacted' => 'Contacted',
                        'qualified' => 'Qualified',
                        'converted' => 'Converted',
                        'lost' => 'Lost',
                    ]),
                Tables\Filters\SelectFilter::make('interest')
                    ->options([
                        'event_management' => 'Event Management',
                        'ticketing' => 'Ticketing Solution',
                        'attendee_management' => 'Attendee Management',
                        'payment_processing' => 'Payment Processing',
                        'enterprise_solution' => 'Enterprise Solution',
                        'other' => 'Other',
                    ]),
                Tables\Filters\SelectFilter::make('event_size')
                    ->options([
                        'small' => 'Small (< 100 attendees)',
                        'medium' => 'Medium (100-500 attendees)',
                        'large' => 'Large (500-1000 attendees)',
                        'enterprise' => 'Enterprise (1000+ attendees)',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                // Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Contact Information')
                    ->schema([
                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('name')
                                    ->label('Full Name')
                                    ->icon('heroicon-o-user'),
                                Infolists\Components\TextEntry::make('company')
                                    ->label('Company')
                                    ->icon('heroicon-o-building-office'),
                                Infolists\Components\TextEntry::make('email')
                                    ->label('Email')
                                    ->icon('heroicon-o-envelope')
                                    ->copyable(),
                                Infolists\Components\TextEntry::make('phone')
                                    ->label('Phone')
                                    ->icon('heroicon-o-phone')
                                    ->copyable(),
                            ])
                    ])
                    ->collapsible(),

                Infolists\Components\Section::make('Inquiry Details')
                    ->schema([
                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('interest')
                                    ->label('Area of Interest')
                                    ->formatStateUsing(function (string $state): string {
                                        return match ($state) {
                                            'event_management' => 'Event Management',
                                            'ticketing' => 'Ticketing Solution',
                                            'attendee_management' => 'Attendee Management',
                                            'payment_processing' => 'Payment Processing',
                                            'enterprise_solution' => 'Enterprise Solution',
                                            'other' => 'Other',
                                            default => $state,
                                        };
                                    })
                                    ->badge()
                                    ->color('success'),
                                Infolists\Components\TextEntry::make('event_size')
                                    ->label('Event Size')
                                    ->formatStateUsing(function (string $state): string {
                                        return match ($state) {
                                            'small' => 'Small (< 100 attendees)',
                                            'medium' => 'Medium (100-500 attendees)',
                                            'large' => 'Large (500-1000 attendees)',
                                            'enterprise' => 'Enterprise (1000+ attendees)',
                                            default => $state,
                                        };
                                    })
                                    ->badge()
                                    ->color('warning'),
                            ]),
                        Infolists\Components\TextEntry::make('message')
                            ->label('Message')
                            ->listWithLineBreaks()
                            ->columnSpanFull()
                            ->formatStateUsing(fn (string $state): string => nl2br($state)),
                    ])
                    ->collapsible(),

                Infolists\Components\Section::make('Status & Timeline')
                    ->schema([
                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('status')
                                    ->label('Status')
                                    ->formatStateUsing(function (string $state): string {
                                        return match ($state) {
                                            'new' => 'New',
                                            'contacted' => 'Contacted',
                                            'qualified' => 'Qualified',
                                            'converted' => 'Converted',
                                            'lost' => 'Lost',
                                            default => $state,
                                        };
                                    })
                                    ->badge()
                                    ->colors([
                                        'secondary' => 'new',
                                        'warning' => 'contacted',
                                        'primary' => 'qualified',
                                        'success' => 'converted',
                                        'danger' => 'lost',
                                    ]),
                                Infolists\Components\TextEntry::make('created_at')
                                    ->label('Inquiry Date')
                                    ->dateTime('F j, Y g:i A')
                                    ->icon('heroicon-o-calendar'),
                                Infolists\Components\TextEntry::make('updated_at')
                                    ->label('Last Modified')
                                    ->dateTime('F j, Y g:i A')
                                    ->icon('heroicon-o-clock'),
                            ])
                    ])
                    ->collapsible(),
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
            'index' => Pages\ListSalesInquiries::route('/'),
            'create' => Pages\CreateSalesInquiry::route('/create'),
            'view' => Pages\ViewSalesInquiry::route('/{record}'),
            'edit' => Pages\EditSalesInquiry::route('/{record}/edit'),
        ];
    }

    public static function canAccess(): bool
    {
        if (Auth::user()->isHost()) {
            return false;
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
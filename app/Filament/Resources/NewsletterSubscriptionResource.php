<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use League\Csv\Writer;
use Filament\Infolists;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use App\Services\NewsletterService;
use Filament\Tables\Filters\Filter;
use Illuminate\Support\Facades\Auth;
use App\Models\NewsletterSubscription;
use Filament\Tables\Actions\BulkAction;
use Illuminate\Support\Facades\Storage;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use App\Filament\Resources\NewsletterSubscriptionResource\Pages;

class NewsletterSubscriptionResource extends Resource
{
    protected static ?string $model = NewsletterSubscription::class;
    protected static ?string $navigationIcon = 'heroicon-o-envelope';
    protected static ?string $navigationLabel = 'Newsletter';
    protected static ?string $modelLabel = 'Newsletter Subscription';
    protected static ?string $pluralModelLabel = 'Newsletter Subscriptions';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('email')
                    ->email()
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                    
                Forms\Components\Select::make('status')
                    ->options([
                        NewsletterSubscription::STATUS_ACTIVE => 'Active',
                        NewsletterSubscription::STATUS_PENDING => 'Pending',
                        NewsletterSubscription::STATUS_UNSUBSCRIBED => 'Unsubscribed',
                        NewsletterSubscription::STATUS_BOUNCED => 'Bounced',
                    ])
                    ->required()
                    ->default(NewsletterSubscription::STATUS_ACTIVE),
                    
                Forms\Components\Select::make('subscription_source')
                    ->options([
                        'website' => 'Website',
                        'admin' => 'Admin',
                        'import' => 'Import',
                        'event' => 'Event Registration',
                        'api' => 'API',
                    ])
                    ->default('admin'),
                    
                // Forms\Components\KeyValue::make('preferences')
                //     ->label('Preferences')
                //     ->helperText('Additional subscription preferences'),
                    
                Forms\Components\DateTimePicker::make('subscribed_at')
                    ->default(now())
                    ->required(),
                    
                Forms\Components\DateTimePicker::make('confirmed_at')
                    ->label('Confirmed At'),
                    
                Forms\Components\DateTimePicker::make('unsubscribed_at')
                    ->label('Unsubscribed At'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('email')
                    ->searchable()
                    ->sortable()
                    ->copyable(),
                    
                Tables\Columns\BadgeColumn::make('status')
                    ->colors([
                        'success' => NewsletterSubscription::STATUS_ACTIVE,
                        'warning' => NewsletterSubscription::STATUS_PENDING,
                        'secondary' => NewsletterSubscription::STATUS_UNSUBSCRIBED,
                        'danger' => NewsletterSubscription::STATUS_BOUNCED,
                    ])
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('subscription_source')
                    ->label('Source')
                    ->badge()
                    ->sortable(),
                    
                Tables\Columns\IconColumn::make('confirmed_at')
                    ->label('Confirmed')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger'),
                    
                Tables\Columns\TextColumn::make('subscribed_at')
                    ->label('Subscribed')
                    ->dateTime()
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('ip_address')
                    ->label('IP')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        NewsletterSubscription::STATUS_ACTIVE => 'Active',
                        NewsletterSubscription::STATUS_PENDING => 'Pending',
                        NewsletterSubscription::STATUS_UNSUBSCRIBED => 'Unsubscribed',
                        NewsletterSubscription::STATUS_BOUNCED => 'Bounced',
                    ]),
                    
                SelectFilter::make('subscription_source')
                    ->options([
                        'website' => 'Website',
                        'admin' => 'Admin',
                        'import' => 'Import',
                        'event' => 'Event Registration',
                        'api' => 'API',
                    ]),
                    
                Filter::make('confirmed')
                    ->query(fn (Builder $query): Builder => $query->whereNotNull('confirmed_at'))
                    ->label('Confirmed Only'),
                    
                Tables\Filters\Filter::make('subscribed_this_month')
                    ->query(fn (Builder $query): Builder => $query->where('subscribed_at', '>=', now()->startOfMonth()))
                    ->label('This Month'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                
                Tables\Actions\Action::make('confirm')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (NewsletterSubscription $record) => !$record->isConfirmed())
                    ->action(fn (NewsletterSubscription $record) => $record->confirm())
                    ->requiresConfirmation(),
                    
                Tables\Actions\Action::make('unsubscribe')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (NewsletterSubscription $record) => $record->isActive())
                    ->action(fn (NewsletterSubscription $record) => $record->unsubscribe())
                    ->requiresConfirmation(),
                    
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    BulkAction::make('confirm')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->action(function (Collection $records) {
                            $records->each(fn ($record) => $record->confirm());
                        })
                        ->requiresConfirmation(),
                        
                    BulkAction::make('unsubscribe')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->action(function (Collection $records) {
                            $records->each(fn ($record) => $record->unsubscribe());
                        })
                        ->requiresConfirmation(),
                        
                    BulkAction::make('export')
                        ->icon('heroicon-o-arrow-down-tray')
                        ->action(function (Collection $records) {
                            $csv = Writer::createFromString('');
                            $csv->insertOne(['Email', 'Status', 'Source', 'Subscribed At', 'Confirmed At']);
                            
                            foreach ($records as $record) {
                                $csv->insertOne([
                                    $record->email,
                                    $record->status,
                                    $record->subscription_source,
                                    $record->subscribed_at?->toDateTimeString(),
                                    $record->confirmed_at?->toDateTimeString(),
                                ]);
                            }
                            
                            $filename = 'newsletter-subscribers-' . now()->format('Y-m-d-H-i-s') . '.csv';
                            Storage::disk('public')->put($filename, $csv->toString());
                            
                            return redirect(Storage::disk('public')->url($filename));
                        }),
                        
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('subscribed_at', 'desc');
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Subscription Details')
                    ->schema([
                        Infolists\Components\TextEntry::make('email')
                            ->copyable(),
                        Infolists\Components\TextEntry::make('status')
                            ->color(fn (string $state): string => match ($state) {
                                NewsletterSubscription::STATUS_ACTIVE => 'success',
                                NewsletterSubscription::STATUS_PENDING => 'warning',
                                NewsletterSubscription::STATUS_UNSUBSCRIBED => 'secondary',
                                NewsletterSubscription::STATUS_BOUNCED => 'danger',
                            }),
                        Infolists\Components\TextEntry::make('subscription_source')
                            ->label('Source'),
                    ])
                    ->columns(3),
                    
                Infolists\Components\Section::make('Timestamps')
                    ->schema([
                        Infolists\Components\TextEntry::make('subscribed_at')
                            ->dateTime(),
                        Infolists\Components\TextEntry::make('confirmed_at')
                            ->dateTime()
                            ->placeholder('Not confirmed'),
                        Infolists\Components\TextEntry::make('unsubscribed_at')
                            ->dateTime()
                            ->placeholder('Never unsubscribed'),
                    ])
                    ->columns(3),
                    
                Infolists\Components\Section::make('Technical Details')
                    ->schema([
                        Infolists\Components\TextEntry::make('ip_address'),
                        Infolists\Components\TextEntry::make('user_agent')
                            ->limit(50),
                        // Infolists\Components\KeyValueEntry::make('preferences')
                        //     ->placeholder('No preferences set'),
                    ])
                    ->collapsible(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListNewsletterSubscriptions::route('/'),
            // 'create' => Pages\CreateNewsletterSubscription::route('/create'),
            'view' => Pages\ViewNewsletterSubscription::route('/{record}'),
            'edit' => Pages\EditNewsletterSubscription::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('status', 'pending')->count();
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
        // $user = auth()->user();
        // if (!$user || !$user->hostProfile || $user->hostProfile->approval_status !== 'approved') {
        //     return false;
        // }else {
        //     return true;
        // }

        return false;
    }
}
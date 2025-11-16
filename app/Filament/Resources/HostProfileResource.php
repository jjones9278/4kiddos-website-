<?php

namespace App\Filament\Resources;

use Filament\Forms;
use App\Models\User;
use Filament\Notifications\Notification;
use Filament\Tables;
use App\Models\Event;
use App\Models\Order;
use App\Models\Ticket;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Models\HostProfile;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Infolists\Components\Grid;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use App\Notifications\HostApprovedNotification;
use App\Notifications\HostRejectedNotification;
use Filament\Infolists\Components\RepeatableEntry;
use App\Filament\Resources\HostProfileResource\Pages;

class HostProfileResource extends Resource
{
    protected static ?string $model = HostProfile::class;
    protected static ?string $navigationIcon = 'heroicon-o-identification';
    protected static ?string $navigationLabel = 'Host Applications';
    // protected static ?string $navigationGroup = 'Administration';
    
    // Only available to admins
    public static function canAccess(): bool
    {
        return auth()->user()->isAdmin();
        // return false;
    }
    
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Host Information')
                    ->schema([
                        Forms\Components\TextInput::make('user.name')
                            ->label('Full Name')
                            ->disabled(),
                        Forms\Components\TextInput::make('user.email')
                            ->label('Email')
                            ->disabled(),
                        Forms\Components\TextInput::make('business_name')
                            ->label('Business Name')
                            ->disabled(),
                        Forms\Components\Textarea::make('business_description')
                            ->label('Business Description')
                            ->disabled(),
                        Forms\Components\TextInput::make('phone_number')
                            ->label('Phone Number')
                            ->disabled(),
                        Forms\Components\TextInput::make('website')
                            ->label('Website')
                            ->disabled(),
                        Forms\Components\Textarea::make('event_experience')
                            ->label('Event Experience')
                            ->disabled(),
                    ])->columns(1),
                
                Forms\Components\Section::make('Application Review')
                    ->schema([
                        Forms\Components\Select::make('approval_status')
                            ->label('Status')
                            ->options([
                                'pending' => 'Pending Review',
                                'approved' => 'Approved',
                                'rejected' => 'Rejected',
                            ])
                            ->required(),
                        Forms\Components\Textarea::make('rejection_reason')
                            ->label('Rejection Reason (if applicable)')
                            ->helperText('Provide feedback to the host if rejecting their application')
                            ->visible(fn ($get) => $get('approval_status') === 'rejected'),
                        Forms\Components\Textarea::make('admin_notes')
                            ->label('Admin Notes')
                            ->helperText('Internal notes about this host (not visible to the host)'),
                    ])->columns(1),
            ]);
    }
    
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('business_name')
                    ->label('Business')
                    ->searchable(),
                Tables\Columns\BadgeColumn::make('approval_status')
                    ->label('Status')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'approved',
                        'danger' => 'rejected',
                    ]),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Applied On')
                    ->date(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('approval_status')
                    ->options([
                        'pending' => 'Pending Review',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                    ]),
            ])
            ->actions([
                // Tables\Actions\ViewAction::make(),
                Tables\Actions\Action::make('viewDashboard')
                    ->label('View Dashboard')
                    ->icon('heroicon-o-chart-bar')
                    ->color('success')
                    ->visible(fn (HostProfile $record) => $record->approval_status === 'approved')
                    ->url(fn (HostProfile $record) => route('filament.admin.resources.host-profiles.dashboard', $record)),
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (HostProfile $record) => $record->approval_status === 'pending')
                    ->action(function (HostProfile $record) {
                        $record->approval_status = 'approved';
                        $record->save();


                        $recipient = $record->user;

                        Notification::make()
                            ->title('Host Application Approve!')
                            ->body('Application has been approved successfully.')
                            ->success()
                            ->send();

                        Notification::make()
                            ->title('Host Application Approve!')
                            ->body('You application has been approved successfully.')
                            ->success()
                            ->sendToDatabase($recipient);

                 
                        
                        // Notify the host
                        // $record->user->notify(new HostApprovedNotification());
                    }),
                Tables\Actions\Action::make('reject')
                    ->label('Reject')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (HostProfile $record) => $record->approval_status === 'pending')
                    ->form([
                        Forms\Components\Textarea::make('rejection_reason')
                            ->label('Reason for Rejection')
                            ->required(),
                    ])
                    ->action(function (HostProfile $record, array $data) {
                        $record->approval_status = 'rejected';
                        $record->rejection_reason = $data['rejection_reason'];
                        $record->save();

                        $recipient = $record->user;

                        Notification::make()
                            ->title('Host Application Rejected!')
                            ->body('Application has been rejected.')
                            ->danger()
                            ->send();

                        Notification::make()
                            ->title('Host Application Rejected!')
                            ->body('You application has been rejected. Reason: ' . $record->rejection_reason)
                            ->danger()
                            ->sendToDatabase($recipient);
                        
                        // Notify the host
                        // $record->user->notify(new HostRejectedNotification($data['rejection_reason']));
                    }),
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
            'index' => Pages\ListHostProfiles::route('/'),
            'edit' => Pages\EditHostProfile::route('/{record}/edit'),
            // 'view' => Pages\ViewHostProfile::route('/{record}'),
            'dashboard' => Pages\HostDashboardView::route('/{record}/dashboard'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('approval_status', 'pending')->count() ?: null;
    }

    public static function getNavigationBadgeColor(): string
    {
        return 'warning';
    }

    
    
    private static function getHostEvents($userId)
    {
        return Event::where('organizer_id', $userId);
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

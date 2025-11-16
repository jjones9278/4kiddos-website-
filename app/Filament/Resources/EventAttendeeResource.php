<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use BaconQrCode\Writer;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Models\EventAttendee;
use Filament\Resources\Resource;
use Illuminate\Support\Facades\Auth;
use BaconQrCode\Renderer\ImageRenderer;
use Illuminate\Support\Facades\Storage;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Builder;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use App\Filament\Resources\EventAttendeeResource\Pages;

class EventAttendeeResource extends Resource
{
    protected static ?string $model = EventAttendee::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $modelLabel = 'Attendee';

    // protected static ?string $navigationGroup = 'Events';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('event_id')
                    ->relationship('event', 'title')
                    ->required()
                    ->searchable()
                    ->preload(),
                    
                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required()
                    ->searchable()
                    ->preload(),
                    
                Forms\Components\Select::make('ticket_id')
                    ->relationship('ticket', 'name')
                    ->required()
                    ->searchable()
                    ->preload(),
                    
                Forms\Components\Select::make('status')
                    ->options([
                        'registered' => 'Registered',
                        'confirmed' => 'Confirmed',
                        'checked_in' => 'Checked In',
                        'cancelled' => 'Cancelled',
                        'no_show' => 'No Show',
                    ])
                    ->required(),
                    
                Forms\Components\DateTimePicker::make('check_in_time'),
                
                Forms\Components\Textarea::make('notes')
                    ->maxLength(500)
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // Tables\Columns\TextColumn::make('id')
                //     ->searchable()
                //     ->sortable(),
                    
                Tables\Columns\TextColumn::make('event.title')
                    ->searchable()
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('user.name')
                    ->searchable()
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('ticket.name')
                    ->searchable(),
                    
                // Tables\Columns\TextColumn::make('status')
                //     ->badge()
                //     ->color(fn (string $state): string => match ($state) {
                //         'registered' => 'gray',
                //         'confirmed' => 'info',
                //         'checked_in' => 'success',
                //         'cancelled' => 'danger',
                //         'no_show' => 'warning',
                //     }),
                    
                Tables\Columns\TextColumn::make('check_in_time')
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
                Tables\Filters\SelectFilter::make('event')
                    ->relationship('event', 'title'),
                    
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'registered' => 'Registered',
                        'confirmed' => 'Confirmed',
                        'checked_in' => 'Checked In',
                        'cancelled' => 'Cancelled',
                        'no_show' => 'No Show',
                    ]),
                    
                Tables\Filters\Filter::make('check_in_time')
                    ->form([
                        Forms\Components\DatePicker::make('checked_in_from'),
                        Forms\Components\DatePicker::make('checked_in_until'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['checked_in_from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('check_in_time', '>=', $date),
                            )
                            ->when(
                                $data['checked_in_until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('check_in_time', '<=', $date),
                            );
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                // QR Code Generation - Updated to use BaconQrCode with SVG backend
                // Tables\Actions\Action::make('generateQrCode')
                //     ->label('Generate QR')
                //     ->icon('heroicon-o-qr-code')
                //     ->action(function (EventAttendee $record) {
                //          // Generate unique check-in code
                //         $checkInCode = "attendee-{$record->id}-{$record->event_id}-" . md5($record->user_id . time());
                        
                //         // Generate QR code using BaconQrCode with SVG backend (no Imagick required)
                //         $renderer = new ImageRenderer(
                //             new RendererStyle(200),
                //             new SvgImageBackEnd()
                //         );
                //         $writer = new Writer($renderer);
                //         $qrCode = $writer->writeString(route('attendee.check-in', ['code' => $checkInCode]));
                            
                //         $path = "qrcodes/attendee-{$record->id}.svg";
                //         Storage::disk('public')->put($path, $qrCode);
                        
                //         // Update record with check-in code reference
                //         $record->update(['check_in_code' => $checkInCode]);
                        
                //         // Notify attendee
                //         Notification::make()
                //             ->title('QR Code Ready')
                //             ->body("Your check-in QR code for {$record->event->title} is now available.")
                //             ->actions([
                //                 \Filament\Notifications\Actions\Action::make('download')
                //                     ->label('Download QR Code')
                //                     ->url(Storage::disk('public')->url($path))
                //                     ->openUrlInNewTab(),
                //             ])
                //             ->sendToDatabase($record->user);
                            
                //         return $path;
                //     })
                //     ->successNotificationTitle('QR code has been generated successfully'),
                    
                // Check-in Action
                // Tables\Actions\Action::make('checkIn')
                //     ->label('Check In')
                //     ->icon('heroicon-o-ticket')
                //     ->requiresConfirmation()
                //     ->action(function (EventAttendee $record) {
                //         $record->update([
                //             'status' => 'checked_in',
                //             'check_in_time' => now(),
                //         ]);
                        
                //         // Send notification to attendee
                //         Notification::make()
                //             ->title('Checked In Successfully')
                //             ->body("You have been checked in to {$record->event->title}.")
                //             ->success()
                //             ->sendToDatabase($record->user);
                //     })
                //     ->visible(fn (EventAttendee $record): bool => 
                //         in_array($record->status, ['registered', 'confirmed']) && !$record->check_in_time),
                
                // Cancel Action
                Tables\Actions\Action::make('cancel')
                    ->label('Cancel')
                    ->icon('heroicon-o-x-circle')
                    ->requiresConfirmation()
                    ->color('danger')
                    ->action(function (EventAttendee $record) {
                        $record->update([
                            'status' => 'cancelled',
                        ]);
                        
                        // Send notification to attendee
                        Notification::make()
                            ->title('Registration Cancelled')
                            ->body("Your registration for {$record->event->title} has been cancelled.")
                            ->warning()
                            ->sendToDatabase($record->user);
                    })
                    ->visible(fn (EventAttendee $record): bool => 
                        !in_array($record->status, ['cancelled', 'checked_in'])),
                
                // Mark No-Show Action
                Tables\Actions\Action::make('noShow')
                    ->label('No Show')
                    ->icon('heroicon-o-eye-slash')
                    ->requiresConfirmation()
                    ->color('warning')
                    ->action(function (EventAttendee $record) {
                        $record->update([
                            'status' => 'no_show',
                        ]);
                        
                        // Send notification to attendee
                        Notification::make()
                            ->title('Marked as No-Show')
                            ->body("You've been marked as no-show for {$record->event->title}.")
                            ->warning()
                            ->sendToDatabase($record->user);
                    })
                    ->visible(fn (EventAttendee $record): bool => 
                        in_array($record->status, ['registered', 'confirmed']) && 
                        $record->event->end_date < now()),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    
                    // Bulk Check-in
                    Tables\Actions\BulkAction::make('bulkCheckIn')
                        ->label('Check In Selected')
                        ->icon('heroicon-o-ticket')
                        ->requiresConfirmation()
                        ->action(function ($records) {
                            foreach ($records as $record) {
                                if (in_array($record->status, ['registered', 'confirmed'])) {
                                    $record->update([
                                        'status' => 'checked_in',
                                        'check_in_time' => now(),
                                    ]);
                                    
                                    // Send notification to attendee
                                    Notification::make()
                                        ->title('Checked In Successfully')
                                        ->body("You have been checked in to {$record->event->title}.")
                                        ->success()
                                        ->sendToDatabase($record->user);
                                }
                            }
                        }),
                        
                    // Bulk Send Reminder Notification
                    Tables\Actions\BulkAction::make('sendReminder')
                        ->label('Send Reminder')
                        ->icon('heroicon-o-bell')
                        ->requiresConfirmation()
                        ->action(function ( $records) {
                            foreach ($records as $record) {
                                // Send reminder notification
                                Notification::make()
                                    ->title('Event Reminder')
                                    ->body("Don't forget to attend {$record->event->title} on " . 
                                          $record->event->start_date->format('M d, Y \a\t h:i A'))
                                    ->icon('heroicon-o-calendar')
                                    ->sendToDatabase($record->user);
                            }
                        }),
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
            'index' => Pages\ListEventAttendees::route('/'),
            'create' => Pages\CreateEventAttendee::route('/create'),
            'view' => Pages\ViewEventAttendee::route('/{record}'),
            'edit' => Pages\EditEventAttendee::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        
        // If user is not an admin, only show attendees for events they organize
        // or attendees where the user is the attendee
        if (!auth()->user()->can('view_all_attendees')) {
            $query->where(function ($query) {
                $query->where('user_id', auth()->id())
                      ->orWhereHas('event', function ($query) {
                          $query->where('organizer_id', auth()->id());
                      });
            });
        }
        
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
        
}